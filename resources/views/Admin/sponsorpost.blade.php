@extends('Template.template')

@section('content')
    <div class="min-h-screen bg-gray-50 py-2 sm:p-6 lg:p-8">

        <!-- HEADER -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-600">Data Sponsor</h1>
            <p class="text-sm text-gray-400 mt-1">Unggah foto atau logo sponsor lomba robot.</p>
        </div>

        <!-- FORM CARD -->
        <div class="mx-auto w-full max-w-xl bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

            <div class="p-4 sm:p-5 border-b border-gray-100">
                <h2 class="font-semibold text-gray-800">Tambah Sponsor</h2>
                <p class="text-xs text-gray-400 mt-1">Pilih satu foto, lalu tekan Simpan.</p>
            </div>

            <form id="sponsorForm" action="{{ url('sponsor') }}" method="POST" enctype="multipart/form-data"
                class="p-4 sm:p-5 space-y-5">
                @csrf

                @if (session('success'))
                    <p role="status" class="rounded-xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                        {{ session('success') }}
                    </p>
                @endif

                <!-- FOTO SPONSOR -->
                <div>
                    <label for="foto_sponsor" class="mb-2 block text-sm font-medium text-gray-700">Foto Sponsor</label>

                    <div
                        class="relative flex min-h-[14rem] flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 p-4 text-center transition hover:border-amber-500 hover:bg-amber-50 focus-within:border-amber-500 focus-within:ring-2 focus-within:ring-amber-200">

                        <input type="file" id="foto_sponsor" name="foto_sponsor" accept=".jpg,.jpeg,.png,.webp" required
                            aria-describedby="fotoInfo" class="absolute inset-0 z-10 h-full w-full cursor-pointer opacity-0">

                        <div id="fotoKosong">
                            <svg class="mx-auto h-12 w-12 text-amber-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 16V4m0 0L7 9m5-5 5 5M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2" />
                            </svg>
                            <p class="mt-3 text-sm font-semibold text-gray-700">Klik atau seret foto ke sini</p>
                        </div>

                        <img id="fotoPratinjau" alt="Pratinjau foto sponsor" class="hidden max-h-48 max-w-full object-contain">
                        <p id="fotoNama" class="mt-3 hidden w-full truncate text-sm font-medium text-gray-600"></p>
                        <p id="fotoInfo" class="mt-1 text-xs text-gray-400">JPG, PNG, atau WEBP, maksimal 2 MB</p>
                    </div>

                    @error('foto_sponsor')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- TOMBOL -->
                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="reset"
                        class="px-5 py-2.5 text-sm text-gray-600 border border-gray-200 hover:bg-gray-50 rounded-xl transition">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-6 py-2.5 text-sm font-medium text-white bg-amber-500 hover:bg-amber-600 rounded-xl transition">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (() => {
            const form = document.getElementById('sponsorForm');
            const input = document.getElementById('foto_sponsor');
            const kosong = document.getElementById('fotoKosong');
            const gambar = document.getElementById('fotoPratinjau');
            const nama = document.getElementById('fotoNama');

            function tampilkan() {
                const file = input.files[0];
                input.setCustomValidity('');

                if (gambar.src) URL.revokeObjectURL(gambar.src);
                gambar.removeAttribute('src');
                kosong.classList.toggle('hidden', !!file);
                gambar.classList.toggle('hidden', !file);
                nama.classList.toggle('hidden', !file);
                if (!file) return;

                gambar.src = URL.createObjectURL(file);
                nama.textContent = file.name;

                if (file.size > 2 * 1024 * 1024) {
                    input.setCustomValidity('Ukuran foto maksimal 2 MB.');
                    input.reportValidity();
                }
            }

            input.addEventListener('change', tampilkan);
            form.addEventListener('reset', () => setTimeout(tampilkan));
        })();
    </script>
@endsection
