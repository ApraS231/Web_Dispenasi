<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Dispensasi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Notifikasi Sukses/Error -->
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Kartu Statistik -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Total Pengajuan -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-medium text-gray-600">Total Pengajuan</h3>
                        <p class="text-4xl font-bold text-blue-600">{{ $total_count ?? 0 }}</p>
                    </div>
                </div>
                <!-- Menunggu Aksi Anda -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-medium text-gray-600">Menunggu Aksi Anda</h3>
                        <p class="text-4xl font-bold text-yellow-500">{{ $pending_count ?? 0 }}</p>
                    </div>
                </div>
                <!-- Telah Disetujui -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-medium text-gray-600">Telah Disetujui (Final)</h3>
                        @php
                            // Admin melihat semua, peran lain melihat yang mereka setujui
                            if(Auth::user()->role === 'admin') {
                                $approved_count = \App\Models\Dispensation::where('final_status', 'approved')->count();
                            } else {
                                $approved_count = \App\Models\Dispensation::where(Auth::user()->role === 'wali_kelas' ? 'guardian_id' : 'picket_teacher_id', Auth::id())
                                                    ->where('final_status', 'approved')->count();
                            }
                        @endphp
                        <p class="text-4xl font-bold text-green-600">{{ $approved_count }}</p>
                    </div>
                </div>
            </div>

            <!-- Daftar Pengajuan Dispensasi (Layout Kartu) -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-semibold mb-6">Daftar Pengajuan</h3>

                    @if($dispensations->isEmpty())
                        <p class="text-gray-500 text-center py-10">Tidak ada data pengajuan untuk ditampilkan.</p>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ($dispensations as $dispensation)
                                <div class="bg-gray-50 border border-gray-200 rounded-lg shadow-md p-5 flex flex-col justify-between" 
                                     x-data="{ showModal: false, dispensationId: {{ $dispensation->id }} }">
                                    <div>
                                        <!-- Header Kartu: Nama & Status -->
                                        <div class="mb-4">
                                            <h4 class="text-xl font-bold text-gray-800">{{ $dispensation->student_name }}</h4>
                                            <p class="text-sm text-gray-500">{{ $dispensation->student_class }}</p>
                                        </div>

                                        <!-- Detail Pengajuan -->
                                        <div class="space-y-3 text-sm mb-5">
                                            <div class="flex justify-between">
                                                <span class="text-gray-600 font-medium">Tanggal:</span>
                                                <span>{{ \Carbon\Carbon::parse($dispensation->dispensation_date)->format('d M Y') }} - {{ $dispensation->dispensation_time }}</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-gray-600 font-medium">Wali Kelas:</span>
                                                <span class="flex items-center">
                                                    {{ $dispensation->guardian->name }}
                                                    @if($dispensation->guardian_status == 'approved')
                                                        <span class="ml-2 text-green-500" title="Disetujui"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg></span>
                                                    @elseif($dispensation->guardian_status == 'rejected')
                                                        <span class="ml-2 text-red-500" title="Ditolak"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" /></svg></span>
                                                    @else
                                                        <span class="ml-2 text-yellow-500" title="Menunggu"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1zM9 9a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1zM9 13a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd" /></svg></span>
                                                    @endif
                                                </span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-gray-600 font-medium">Guru Piket:</span>
                                                <span class="flex items-center">
                                                    {{ $dispensation->picketTeacher->name }}
                                                     @if($dispensation->picket_teacher_status == 'approved')
                                                        <span class="ml-2 text-green-500" title="Disetujui"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg></span>
                                                    @elseif($dispensation->picket_teacher_status == 'rejected')
                                                        <span class="ml-2 text-red-500" title="Ditolak"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" /></svg></span>
                                                    @else
                                                        <span class="ml-2 text-yellow-500" title="Menunggu"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1zM9 9a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1zM9 13a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd" /></svg></span>
                                                    @endif
                                                </span>
                                            </div>
                                            <div class="border-t pt-3">
                                                <span class="text-gray-600 font-medium">Alasan:</span>
                                                <p class="text-gray-700 leading-relaxed">{{ $dispensation->reason }}</p>
                                            </div>
                                            
                                            <!-- Menampilkan Alasan Penolakan jika ada -->
                                            @if($dispensation->final_status == 'rejected' && $dispensation->rejection_reason)
                                            <div class="border-t pt-3 border-red-200 bg-red-50 p-3 rounded">
                                                <span class="text-red-600 font-medium">Alasan Ditolak:</span>
                                                <p class="text-red-700 leading-relaxed">{{ $dispensation->rejection_reason }}</p>
                                            </div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Tombol Aksi -->
                                    <div class="border-t pt-4">
                                        @php
                                            $user = Auth::user();
                                            $canApprove = false;
                                            // Cek apakah Wali Kelas bisa setuju
                                            if ($user->role == 'wali_kelas' && $dispensation->guardian_status == 'pending') $canApprove = true;
                                            // Cek apakah Guru Piket bisa setuju (wali kelas harus sudah setuju)
                                            if ($user->role == 'guru_piket' && $dispensation->guardian_status == 'approved' && $dispensation->picket_teacher_status == 'pending') $canApprove = true;
                                        @endphp

                                        @if($canApprove)
                                            <div class="flex space-x-3">
                                                <!-- Tombol Setuju -->
                                                <form action="{{ route('dispensation.approve', $dispensation->id) }}" method="POST" class="w-1/2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="w-full text-sm font-medium px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-150 ease-in-out">
                                                        Setuju
                                                    </button>
                                                </form>
                                                <!-- Tombol Tolak (membuka modal) -->
                                                <button @click.prevent="showModal = true" class="w-1/2 text-sm font-medium px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-150 ease-in-out">
                                                    Tolak
                                                </button>
                                            </div>
                                        @elseif($dispensation->final_status == 'approved' && $dispensation->pdf_path)
                                            <!-- Tombol Lihat PDF -->
                                            <a href="{{ Storage::url($dispensation->pdf_path) }}" target="_blank" class="w-full text-center block text-sm font-medium px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                                                Lihat PDF
                                            </a>
                                        @else
                                            <!-- Status Akhir (jika sudah ditolak atau selesai) -->
                                            <span class="text-sm font-medium text-gray-500 italic">
                                                @if($dispensation->final_status == 'rejected')
                                                    Telah Ditolak
                                                @elseif($dispensation->final_status == 'approved')
                                                    Selesai Diproses
                                                @else
                                                    Menunggu Persetujuan Lain
                                                @endif
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Modal Penolakan -->
                                    <div x-show="showModal" @click.away="showModal = false" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed z-10 inset-0 overflow-y-auto" style="display: none;">
                                        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                            <!-- Background overlay -->
                                            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                                                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                                            </div>
                                            <!-- Modal panel -->
                                            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                                            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full" role="dialog" aria-modal="true" aria-labelledby="modal-headline">
                                                <form action="{{ route('dispensation.reject', $dispensation->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                                        <div class="sm:flex sm:items-start">
                                                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                                                <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                                                </svg>
                                                            </div>
                                                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-headline">
                                                                    Tolak Pengajuan Dispensasi
                                                                </h3>
                                                                <div class="mt-4">
                                                                    <label for="rejection_reason" class="block text-sm font-medium text-gray-700">Alasan Penolakan</label>
                                                                    <textarea name="rejection_reason" id="rejection_reason" rows="3" class="mt-1 shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md" placeholder="Tuliskan alasan penolakan..." required></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                                                            Tolak Pengajuan
                                                        </button>
                                                        <button @click.prevent="showModal = false" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                                            Batal
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            @endforeach
                        </div>

                        <!-- Paginasi -->
                        <div class="mt-8">
                            {{ $dispensations->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</x-app-layout>

