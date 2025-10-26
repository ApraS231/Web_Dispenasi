<!-- Menggunakan layout guest yang sudah memiliki <head> dan Tailwind -->
<x-guest-layout>
    <div x-data="{ 
            showCheckModal: false, // <-- Menggantikan showSidebar
            showTokenModal: {{ session('show_token_modal') ? 'true' : 'false' }}, 
            token: '{{ session('show_token_modal', '') }}',
            
            // State untuk Toast Notification
            showToast: false,
            toastMessage: '',
            toastType: 'info', // 'info', 'error', 'warning'

            copyToClipboard() {
                // Gunakan document.execCommand untuk kompatibilitas yang lebih baik di iframe
                const el = document.createElement('textarea');
                el.value = this.token;
                document.body.appendChild(el);
                el.select();
                try {
                    document.execCommand('copy');
                    alert('Kode unik berhasil disalin!');
                } catch (err) {
                    alert('Gagal menyalin kode. Coba salin secara manual.');
                }
                document.body.removeChild(el);
            }
         }"
         x-init="
            // Logika untuk memicu Toast Notification saat halaman dimuat
            @if (session('status_pending'))
                showToast = true;
                toastMessage = '{{ session('status_pending') }}';
                toastType = 'info';
            @elseif (session('status_rejection'))
                showToast = true;
                toastMessage = '{{ session('status_rejection') }}';
                toastType = 'error';
            @elseif (session('status_error'))
                showToast = true;
                toastMessage = '{{ session('status_error') }}';
                toastType = 'warning';
            @endif
            
            if (showToast) {
                setTimeout(() => showToast = false, 6000); // Sembunyikan toast setelah 6 detik
            }
         "
         class="relative min-h-screen bg-gradient-to-br from-indigo-100 via-white to-blue-100 font-sans">
        
        <!-- Global Toast Notification -->
        <div x-show="showToast"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform translate-y-2"
             x-transition:enter-end="opacity-100 transform translate-y-0"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 transform translate-y-0"
             x-transition:leave-end="opacity-0 transform translate-y-2"
             @click.away="showToast = false"
             class="fixed top-20 right-4 z-50 w-full max-w-sm"
             x-cloak>
            
            <div class="rounded-lg shadow-lg overflow-hidden border"
                 :class="{
                    'bg-blue-100 border-blue-300 text-blue-800': toastType === 'info',
                    'bg-red-100 border-red-300 text-red-800': toastType === 'error',
                    'bg-yellow-100 border-yellow-300 text-yellow-800': toastType === 'warning'
                 }">
                <div class="p-4 flex items-start">
                    <!-- Icon -->
                    <div class="flex-shrink-0">
                        <!-- Info Icon -->
                        <svg x-show="toastType === 'info'" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <!-- Error Icon -->
                        <svg x-show="toastType === 'error'" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <!-- Warning Icon -->
                        <svg x-show="toastType === 'warning'" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                           <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="ml-3 w-0 flex-1">
                        <strong class="font-bold" x-text="toastType === 'info' ? 'Status: Pending' : (toastType === 'error' ? 'Status: Ditolak' : 'Error')"></strong>
                        <p class="mt-1 text-sm" x-text="toastMessage"></p>
                    </div>
                    <div class="ml-4 flex-shrink-0 flex">
                        <button @click="showToast = false" class="inline-flex rounded-md opacity-70 hover:opacity-100 transition">
                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Navigasi Atas -->
        <nav class="sticky top-0 z-40 w-full bg-white/95 backdrop-blur-sm shadow-md border-b border-gray-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <!-- Logo & Nama Aplikasi -->
                    <div class="flex items-center">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-auto">
                        <span class="ml-3 font-bold text-xl text-indigo-800 hidden sm:block">
                            {{ config('app.name', 'Aplikasi Dispensasi') }}
                        </span>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex items-center space-x-4">
                        <!-- Tombol Cek Status (Membuka Modal) -->
                        <button @click="showCheckModal = true" class="inline-flex items-center justify-center px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                            </svg>
                            Cek Status
                        </button>
                        
                        <!-- Tombol Login Staf -->
                        <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                            Login Staf
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Konten Utama: Form dan Notifikasi -->
        <div class="relative flex justify-center items-start pt-16 pb-24 px-4">
            
            <!-- Card Form Pengajuan -->
            <div class="relative w-full max-w-2xl bg-white/95 shadow-2xl rounded-2xl border border-gray-200/80 backdrop-blur-lg overflow-hidden transition-all duration-300">
                
                <!-- Header Card -->
                <div class="text-center p-8 border-b border-gray-200 bg-gray-50/50">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-20 h-auto mx-auto">
                    <h2 class="text-3xl font-bold text-indigo-800 mt-4">Form Pengajuan Dispensasi</h2>
                    <p class="text-gray-600 mt-2">
                        Silakan isi semua data di bawah ini dengan benar.
                    </p>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('dispensation.store') }}" class="p-8">
                    @csrf
                    
                    <!-- Notifikasi Error Validasi -->
                    @if ($errors->any())
                        <div class="mb-5 p-4 bg-red-100 border border-red-300 text-red-800 rounded-lg">
                            <strong class="font-bold">Oops! Ada kesalahan:</strong>
                            <ul class="mt-2 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Notifikasi Pengecekan Status -->
                    <div class="space-y-3 mb-5">
                        <!-- 
                          HANYA TAMPILKAN status_approved DI SINI.
                          Status 'pending', 'rejection', dan 'error'
                          sekarang ditangani oleh TOAST NOTIFICATION.
                        -->
                        @if (session('status_approved'))
                            <div class="p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <div>
                                    <strong class="font-bold">Status: Disetujui</strong><br>
                                    Pengajuan Anda telah disetujui. Silakan unduh surat Anda.
                                    <a href="{{ route('dispensation.download', ['token' => session('status_approved')->token]) }}" class="inline-flex items-center px-3 py-1 mt-2 bg-green-600 text-white font-bold rounded-md hover:bg-green-700 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                        Download PDF
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    <div class="space-y-5">
                        <!-- Baris 1: Nama dan Kelas -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <!-- Nama Lengkap -->
                            <div>
                                <label for="student_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <input type="text" name="student_name" id="student_name" value="{{ old('student_name') }}"
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-300 transition"
                                        placeholder="Contoh: Budi Santoso">
                                </div>
                            </div>

                            <!-- Kelas -->
                            <div>
                                <label for="student_class" class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <!-- ICON DIGANTI: Ikon Gedung/Sekolah -->
                                        <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                          <path d="M3.25 2.25a.75.75 0 000 1.5v16.5h-.75a.75.75 0 000 1.5h16.5a.75.75 0 000-1.5h-.75V3.75a.75.75 0 000-1.5H3.25zM12 12.25a.75.75 0 000 1.5h.008a.75.75 0 000-1.5H12zM12 6.25a.75.75 0 000 1.5h.008a.75.75 0 000-1.5H12zM16.5 12.25a.75.75 0 000 1.5h.008a.75.75 0 000-1.5H16.5zM16.5 6.25a.75.75 0 000 1.5h.008a.75.75 0 000-1.5H16.5zM7.5 12.25a.75.75 0 000 1.5h.008a.75.75 0 000-1.5H7.5zM7.5 6.25a.75.75 0 000 1.5h.008a.75.75 0 000-1.5H7.5z" />
                                        </svg>
                                    </div>
                                    <input type="text" name="student_class" id="student_class" value="{{ old('student_class') }}"
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-300 transition"
                                        placeholder="Contoh: XII IPA 1">
                                </div>
                            </div>
                        </div>

                        <!-- Baris 2: Wali Kelas dan Guru Piket -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <!-- Wali Kelas -->
                            <div>
                                <label for="guardian_id" class="block text-sm font-medium text-gray-700 mb-1">Wali Kelas</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <!-- ICON DIGANTI: Ikon Topi Toga (Academic Cap) -->
                                        <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                          <path d="M3.5 8.441a1 1 0 00.528.876l6 3.001a1 1 0 00.945 0l6-3.001a1 1 0 00.528-.876V6.03a1 1 0 00-.712-.954l-5.5-2.2a1 1 0 00-.577 0l-5.5 2.2A1 1 0 003.5 6.03v2.411zM14 7.23v2.24l-4 2v-2.24l4-2zm-5 0l-4-2v2.24l4 2v-2.24zM3 13.5a1 1 0 00.712.954l5.5 2.2a1 1 0 00.577 0l5.5-2.2a1 1 0 00.712-.954V10.7a1 1 0 00-1.472-.875L10 12.02l-5.528-2.195A1 1 0 003 10.7v2.8z" />
                                        </svg>
                                    </div>
                                    <select name="guardian_id" id="guardian_id"
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-300 transition appearance-none">
                                        <option value="" disabled selected>-- Pilih Wali Kelas Anda --</option>
                                        @foreach($guardians as $guardian)
                                            <option value="{{ $guardian->id }}" {{ old('guardian_id') == $guardian->id ? 'selected' : '' }}>{{ $guardian->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Guru Piket -->
                            <div>
                                <label for="picket_teacher_id" class="block text-sm font-medium text-gray-700 mb-1">Guru Piket (Hari Ini)</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <select name="picket_teacher_id" id="picket_teacher_id"
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-300 transition appearance-none">
                                        <option value="" disabled selected>-- Pilih Guru Piket --</option>
                                        @foreach($picket_teachers as $teacher)
                                            <option value="{{ $teacher->id }}" {{ old('picket_teacher_id') == $teacher->id ? 'selected' : '' }}>{{ $teacher->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Baris 3: Jam Keluar -->
                        <div>
                            <label for="dispensation_time" class="block text-sm font-medium text-gray-700 mb-1">Jam Keluar</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.414-1.415L11 9.586V6z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <input type="time" name="dispensation_time" id="dispensation_time" value="{{ old('dispensation_time') }}"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-300 transition">
                            </div>
                        </div>

                        <!-- Baris 4: Alasan -->
                        <div>
                            <label for="reason" class="block text-sm font-medium text-gray-700 mb-1">Alasan Dispensasi</label>
                            <div class="relative">
                                <div class="absolute top-4 left-0 pl-3 flex items-start pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <textarea name="reason" id="reason" rows="4"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-300 transition"
                                    placeholder="Tuliskan alasan lengkap Anda...">{{ old('reason') }}</textarea>
                            </div>
                        </div>

                        <!-- Tombol Submit -->
                        <div>
                            <button type="submit"
                                class="w-full flex items-center justify-center px-6 py-4 border border-transparent rounded-lg shadow-lg text-base font-medium text-white bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transform hover:scale-105 transition duration-300 ease-in-out">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009.175 17V4.692l.149-.085a1 1 0 001.57 1.118l4 3A1 1 0 0015.89 8.35l-3.268-2.451L15 4.14a1 1 0 00-1.118-1.587l-3-1z" />
                                </svg>
                                Ajukan Dispensasi
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>


        <!-- Side Panel: Cek Status Pengajuan (DIHAPUS) -->
        <!-- ... -->
        <!-- Kode <aside> ... </aside> dihapus -->


        <!-- Modal Pop-up: Tampilkan Kode Unik (setelah submit) -->
        <div x-show="showTokenModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-90"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-90"
             class="fixed inset-0 z-50 flex items-center justify-center p-4" x-cloak>
            
            <!-- Backdrop -->
            <div @click="showTokenModal = false" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm"></div>
            
            <!-- Konten Modal -->
            <div class="relative bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden border border-gray-200">
                <!-- Header Modal -->
                <div class="p-6 text-center bg-gray-50 border-b border-gray-200">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-16 h-auto mx-auto mb-4">
                    <h3 class="text-2xl font-bold text-indigo-800">Pengajuan Berhasil Terkirim!</h3>
                    <p class="text-gray-600 mt-2">Simpan kode unik ini untuk melacak status pengajuan Anda.</p>
                </div>
                
                <!-- Body Modal -->
                <div class="p-8 text-center">
                    <p class="text-lg text-gray-700">Kode Unik Anda:</p>
                    <div class="my-4 p-4 border-2 border-dashed border-gray-300 bg-gray-100 rounded-lg">
                        <strong class="text-4xl font-mono text-gray-800 tracking-wider" x-text="token"></strong>
                    </div>

                    <div class="flex space-x-4">
                        <button @click="copyToClipboard"
                                class="w-full flex-1 inline-flex items-center justify-center px-4 py-3 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M8 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z" />
                                <path d="M6 3a2 2 0 00-2 2v11a2 2 0 002 2h8a2 2 0 002-2V5a2 2 0 00-2-2 3 3 0 01-3 3H9a3 3 0 01-3-3z" />
                            </svg>
                            Salin Kode
                        </button>
                        <button @click="showTokenModal = false"
                                class="w-full flex-1 inline-flex items-center justify-center px-4 py-3 border border-gray-300 rounded-lg shadow-sm text-base font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Pop-up: Cek Status Pengajuan (BARU) -->
        <div x-show="showCheckModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-90"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-90"
             class="fixed inset-0 z-50 flex items-center justify-center p-4" x-cloak>
            
            <!-- Backdrop -->
            <div @click="showCheckModal = false" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm"></div>
            
            <!-- Konten Modal -->
            <div class="relative bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden border border-gray-200">
                <form action="{{ route('dispensation.track') }}" method="POST">
                    @csrf
                    <!-- Header Modal -->
                    <div class="flex items-center justify-between p-6 border-b border-gray-200 bg-gray-50">
                        <div class="flex items-center">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-10 h-auto">
                            <h3 class="ml-3 text-xl font-bold text-indigo-800">Cek Status Pengajuan</h3>
                        </div>
                        <button type="button" @click="showCheckModal = false" class="p-1 rounded-full text-gray-400 hover:bg-gray-200 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    
                    <!-- Body Modal -->
                    <div class="p-8">
                        <p class="text-gray-600 mb-4">Masukkan kode unik yang Anda terima saat pengajuan untuk melihat status terbaru.</p>
                        
                        <label for="token-modal" class="block text-sm font-medium text-gray-700 mb-1">Kode Unik</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input type="text" name="token" id="token-modal"
                                   class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-300 transition"
                                   placeholder="Contoh: DS-ABC123" required>
                        </div>
                    </div>

                    <!-- Footer Modal (Tombol Submit) -->
                    <div class="p-6 bg-gray-50 border-t border-gray-200 text-right">
                        <button type="submit"
                                class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 border border-transparent rounded-lg shadow-lg text-base font-medium text-white bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                            </svg>
                            Cek Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-guest-layout>

