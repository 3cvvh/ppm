@extends('layout.main')
@section('content')
<div class="flex h-screen bg-gradient-to-br from-blue-50 to-indigo-100">
    <x-sidebar></x-sidebar>
    
    <!-- Main Content -->
    <div class="flex-1 ml-64 p-8">
        <div class="backdrop-blur-lg bg-white/80 rounded-2xl shadow-xl p-8 mb-8 border border-white/20">
            <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                Selamat Datang, {{ auth()->user()->name }}
            </h1>
        </div>

        <div class="backdrop-blur-lg bg-white/80 rounded-2xl shadow-xl p-8 border border-white/20">
            <div class="flex items-center mb-8">
                <div class="bg-gradient-to-r from-blue-500 to-indigo-500 rounded-xl p-3">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold ml-4 bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                    Form Pengaduan
                </h2>
            </div>

            <form id="pengaduanForm" action="/dashboard/pelapor/pengaduan" enctype="multipart/form-data" method="post" 
                class="space-y-8">
                @csrf
                <div class="relative">
                    <input type="text" name="judul" id="judul" placeholder=" " required
                        class="peer w-full px-4 py-3 rounded-xl border-2 border-gray-200 placeholder-transparent
                        focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300">
                    <label for="judul" 
                        class="absolute left-4 -top-2.5 text-sm font-semibold bg-white px-2 transition-all duration-300
                        peer-placeholder-shown:text-gray-400 peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-base
                        peer-focus:-top-2.5 peer-focus:text-sm peer-focus:text-blue-600">
                        Judul Pengaduan
                    </label>
                    @error('judul')
                        <p class="flex items-center text-red-500 text-sm mt-2 animate-shake">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-semibold">Foto Bukti</label>
                    <div class="group relative border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl
                        hover:border-blue-500 hover:bg-blue-50/50 transition-all duration-300" id="dropzone">
                        <input type="file" name="foto" id="foto" class="absolute inset-0 w-full h-full opacity-0 z-50 cursor-pointer" 
                            accept="image/*" onchange="showPreview(event)">
                        <div class="text-center p-8" id="dropzone-text">
                            <div class="mb-4 transform group-hover:scale-110 transition-transform duration-300">
                                <svg class="mx-auto h-12 w-12 text-gray-400 group-hover:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <p class="text-sm text-gray-600 group-hover:text-blue-600 font-medium">
                                Drag and drop atau klik untuk unggah
                            </p>
                            <p class="mt-1 text-xs text-gray-500">PNG, JPG (Maks. 10MB)</p>
                        </div>
                    </div>
                    <div id="imagePreview" class="hidden mt-4">
                        <div class="relative inline-block group">
                            <img id="preview" class="max-h-48 rounded-xl border-2 border-blue-200 transition-all duration-300
                                group-hover:border-red-300">
                            <button type="button" onclick="removeImage()" 
                                class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-2
                                hover:bg-red-600 transform hover:scale-110 transition-all duration-300
                                opacity-0 group-hover:opacity-100">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="isi_laporan" class="text-sm font-semibold text-gray-700">Isi Laporan</label>
                    <div class="relative">
                        <textarea name="isi_laporan" id="isi_laporan" rows="5" 
                            class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300"
                            placeholder="Jelaskan detail pengaduan Anda..." maxlength="1000"></textarea>
                        <div class="absolute bottom-3 right-3 text-xs text-gray-500">
                            <span id="charCount">0</span>/1000
                        </div>
                    </div>
                </div>

                <button type="submit" id="submitBtn"
                    class="w-full group relative px-8 py-4 overflow-hidden rounded-xl bg-gradient-to-r from-blue-500 to-indigo-600
                    text-white font-semibold shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-[1.02]">
                    <span class="relative z-10 flex items-center justify-center">
                        <span id="submitText">Kirim Pengaduan</span>
                        <svg id="loadingIcon" class="hidden animate-spin ml-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </span>
                    <div class="absolute inset-0 bg-gradient-to-r from-indigo-500 to-blue-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-0"></div>
                </button>
            </form>
        </div>
    </div>

    <script>
        const form = document.getElementById('pengaduanForm');
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        const loadingIcon = document.getElementById('loadingIcon');
        const textarea = document.getElementById('isi_laporan');
        const charCount = document.getElementById('charCount');
        const dropzone = document.getElementById('dropzone');

        // Character counter
        textarea.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });

        // Form submit handler
        form.addEventListener('submit', function() {
            submitBtn.disabled = true;
            submitText.textContent = 'Mengirim...';
            loadingIcon.classList.remove('hidden');
        });

        // Drag and drop
        dropzone.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('border-blue-500');
        });

        dropzone.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.classList.remove('border-blue-500');
        });

        // Image preview
        function showPreview(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview').src = e.target.result;
                    document.getElementById('imagePreview').classList.remove('hidden');
                    document.getElementById('dropzone-text').classList.add('hidden');
                }
                reader.readAsDataURL(file);
            }
        }

        // Remove image
        function removeImage() {
            document.getElementById('foto').value = '';
            document.getElementById('imagePreview').classList.add('hidden');
            document.getElementById('dropzone-text').classList.remove('hidden');
        }
    </script>
</div>

<style>
.animate-shake {
    animation: shake 0.82s cubic-bezier(.36,.07,.19,.97) both;
}

@keyframes shake {
    10%, 90% { transform: translate3d(-1px, 0, 0); }
    20%, 80% { transform: translate3d(2px, 0, 0); }
    30%, 50%, 70% { transform: translate3d(-4px, 0, 0); }
    40%, 60% { transform: translate3d(4px, 0, 0); }
}
</style>
@endsection