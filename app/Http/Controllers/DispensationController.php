<?php

namespace App\Http\Controllers;

use App\Models\Dispensation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log; // Kita masih butuh Log untuk error PDF
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str; // Import Str untuk generate token
use Barryvdh\DomPDF\Facade\Pdf;

class DispensationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function logs()
    {
        $dispensations = Dispensation::all();
        return view('dispensations.logs', compact('dispensations'));
    }

    /**
     * Menampilkan halaman form publik untuk pengajuan dispensasi.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $guardians = User::where('role', 'wali_kelas')->get();
        $picket_teachers = User::where('role', 'guru_piket')->get();

        return view('dispensation.create', compact('guardians', 'picket_teachers'));
    }

    /**
     * Menyimpan data pengajuan dispensasi baru dari form publik.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(\Illuminate\Http\Request $request)
    {
        // Validasi, hilangkan 'student_whatsapp_number'
        $validatedData = $request->validate([
            'student_name' => 'required|string|max:255',
            'student_class' => 'required|string|max:255',
            'dispensation_time' => 'required|date_format:H:i',
            'reason' => 'required|string|min:10',
            'guardian_id' => 'required|exists:users,id',
            'picket_teacher_id' => 'required|exists:users,id',
        ]);

        // Buat token unik
        $token = 'DS-' . Str::upper(Str::random(8));

        // Membuat record baru di tabel dispensations
        $dispensation = Dispensation::create($validatedData + [
            'dispensation_date' => now()->toDateString(),
            'guardian_status' => 'pending',
            'picket_teacher_status' => 'pending',
            'final_status' => 'pending',
            'token' => $token, // Simpan token ke database
        ]);

        // Kirim token ke session untuk ditampilkan di modal pop-up
        return redirect()->route('dispensation.create')
                         ->with('show_token_modal', $token);
    }

    /**
     * Menampilkan dashboard berdasarkan peran user yang login.
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        $user = Auth::user();
        $query = Dispensation::with(['guardian', 'picketTeacher']);

        $baseQuery = match ($user->role) {
            'wali_kelas' => $query->where('guardian_id', $user->id),
            'guru_piket' => $query->where('guardian_status', 'approved')->where('picket_teacher_id', $user->id),
            default => $query, // Admin melihat semua
        };

        $statsQuery = clone $baseQuery;

        $total_count = $statsQuery->count();
        $pending_count = match($user->role) {
            'wali_kelas' => $statsQuery->where('guardian_status', 'pending')->count(),
            'guru_piket' => $statsQuery->where('picket_teacher_status', 'pending')->count(),
            default => Dispensation::where('final_status', 'pending')->count(),
        };
        
        $dispensations = $baseQuery->latest()->paginate(9);

        return view('dashboard', compact('dispensations', 'total_count', 'pending_count'));
    }

    /**
     * Memproses aksi persetujuan (approval).
     *
     * @param  \App\Models\Dispensation  $dispensation
     * @return \Illuminate\Http\RedirectResponse
     */
    public function approve(\App\Models\Dispensation $dispensation)
    {
        $user = Auth::user();

        // Alur persetujuan untuk Wali Kelas
        if ($user->role === 'wali_kelas' && $dispensation->guardian_id === $user->id) {
            $dispensation->update(['guardian_status' => 'approved']);
            return back()->with('success', 'Pengajuan berhasil disetujui.');
        }

        // Alur persetujuan untuk Guru Piket (final)
        if ($user->role === 'guru_piket' && $dispensation->picket_teacher_id === $user->id) {
            if ($dispensation->guardian_status !== 'approved') {
                return back()->with('error', 'Persetujuan Wali Kelas masih tertunda.');
            }

            $dispensation->update([
                'picket_teacher_status' => 'approved',
                'final_status' => 'approved'
            ]);

            // PDF sekarang di-generate saat disetujui guru piket
            try {
                $this->generatePdf($dispensation);
            } catch (\Exception $e) {
                Log::error('Gagal generate PDF untuk ID ' . $dispensation->id . ': ' . $e->getMessage());
                return back()->with('error', 'Persetujuan berhasil, namun gagal generate PDF. Harap hubungi admin.');
            }

            return back()->with('success', 'Persetujuan final berhasil. PDF telah dibuat.');
        }

        return back()->with('error', 'Anda tidak memiliki hak untuk melakukan aksi ini.');
    }

    /**
     * Memproses aksi penolakan (rejection).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Dispensation  $dispensation
     * @return \Illuminate\Http\RedirectResponse
     */
    public function reject(\Illuminate\Http\Request $request, \App\Models\Dispensation $dispensation)
    {
        $request->validate(['rejection_reason' => 'required|string|min:10']);
        $user = Auth::user();
        $updateData = ['final_status' => 'rejected'];

        if ($user->role === 'wali_kelas' && $dispensation->guardian_id === $user->id) {
            $updateData['guardian_status'] = 'rejected';
            $updateData['rejection_reason'] = "Ditolak oleh Wali Kelas: " . $request->rejection_reason;
        } elseif ($user->role === 'guru_piket' && $dispensation->picket_teacher_id === $user->id) {
            $updateData['picket_teacher_status'] = 'rejected';
            $updateData['rejection_reason'] = "Ditolak oleh Guru Piket: " . $request->rejection_reason;
        } else {
            return back()->with('error', 'Anda tidak memiliki hak untuk melakukan aksi ini.');
        }
        
        $dispensation->update($updateData);
        return back()->with('success', 'Pengajuan berhasil ditolak.');
    }

    /**
     * Memeriksa status pengajuan berdasarkan token.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function track(Request $request)
    {
        $request->validate(['token' => 'required|string']);
        $token = $request->token;

        $dispensation = Dispensation::where('token', $token)->first();

        if (!$dispensation) {
            return redirect()->route('dispensation.create')
                         ->with('status_error', 'Kode unik tidak ditemukan.');
        }

        if ($dispensation->final_status === 'rejected') {
            return redirect()->route('dispensation.create')
                         ->with('status_rejection', 'Pengajuan Anda ditolak. Alasan: ' . $dispensation->rejection_reason);
        }

        if ($dispensation->final_status === 'pending') {
            $status = 'Menunggu Persetujuan Guru Piket.';
            if($dispensation->guardian_status === 'pending') {
                $status = 'Menunggu Persetujuan Wali Kelas.';
            }
            return redirect()->route('dispensation.create')
                         ->with('status_pending', 'Pengajuan Anda masih diproses. Status saat ini: ' . $status);
        }

        // Jika disetujui
        return redirect()->route('dispensation.create')
                         ->with('status_approved', $dispensation);
    }

    /**
     * Mengunduh file PDF yang sudah disetujui.
     *
     * @param  string  $token
     * @return \Symfony\Component\HttpFoundation\StreamedResponse|\Illuminate\Http\RedirectResponse
     */
    public function downloadPdf($token)
    {
        $dispensation = Dispensation::where('token', $token)->first();

        if (!$dispensation || $dispensation->final_status !== 'approved' || !$dispensation->pdf_path) {
            return redirect()->route('dispensation.create')
                         ->with('status_error', 'Surat tidak ditemukan atau belum siap.');
        }

        $path = 'public/' . $dispensation->pdf_path;

        if (!Storage::exists($path)) {
            Log::error('File PDF tidak ditemukan di storage untuk ID: ' . $dispensation->id);
            return redirect()->route('dispensation.create')
                         ->with('status_error', 'Terjadi kesalahan: File surat tidak ditemukan.');
        }

        return Storage::download($path, 'surat-dispensasi-' . $dispensation->student_name . '.pdf');
    }

    /**
     * Fungsi private untuk generate PDF.
     * Dipanggil saat persetujuan final oleh Guru Piket.
     */
    private function generatePdf(Dispensation $dispensation)
    {
        $dispensation->load(['guardian', 'picketTeacher']);
        $pdf = Pdf::loadView('dispensation.pdf_template', compact('dispensation'));
        
        $filename = 'surat-dispensasi-' . $dispensation->id . '-' . time() . '.pdf';
        // Path disimpan tanpa 'public/' untuk konsistensi
        $relativePath = 'dispensasi/' . $filename; 
        
        Storage::put('public/' . $relativePath, $pdf->output());
        
        // Update path PDF di database
        $dispensation->update(['pdf_path' => $relativePath]);
    }
}

