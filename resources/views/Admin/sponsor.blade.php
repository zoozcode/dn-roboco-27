@extends('Template.template')

@section('content')
    <div class="min-h-screen bg-gray-50 py-2 sm:p-6 lg:p-8">

        <!-- HEADER -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-bold text-2xl text-gray-600 sm:text-4xl">Sponsor</h1>
                <p class="text-sm text-gray-400 mt-1">Daftar foto sponsor lomba robot.</p>
            </div>

            <button type="button" id="bukaForm"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-medium text-white bg-amber-500 hover:bg-amber-600 rounded-xl transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-width="2" stroke-linecap="round" d="M12 5v14M5 12h14" />
                </svg>
                Tambah Sponsor
            </button>
        </div>

        @if (session('success'))
            <p role="status" class="mb-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                {{ session('success') }}
            </p>
        @endif

        <!-- TABLE CARD -->
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead class="bg-gray-50 text-gray-500 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-3 sm:px-6 py-4 font-semibold">No</th>
                            <th class="px-3 sm:px-6 py-4 font-semibold">Foto Sponsor</th>
                            <th class="hidden md:table-cell px-6 py-4 font-semibold">Ditambahkan</th>
                            <th class="px-3 sm:px-6 py-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($sponsor as $spon)
                            <tr class="hover:bg-gray-50 transition">

                                <td class="px-3 sm:px-6 py-4 text-gray-400">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-3 sm:px-6 py-4">
                                    <a href="{{ asset('storage/' . $spon->foto_sponsor) }}" target="_blank"
                                        class="inline-block">
                                        <img src="{{ asset('storage/' . $spon->foto_sponsor) }}"
                                            alt="Foto sponsor"
                                            class="h-14 w-24 sm:h-16 sm:w-32 rounded-xl border border-gray-200 bg-white object-contain p-1">
                                    </a>
                                </td>

                                <td class="hidden md:table-cell px-6 py-4 text-gray-600 whitespace-nowrap">
                                    {{ $spon->created_at?->timezone('Asia/Jakarta')->format('d-m-Y H:i') }}
                                </td>

                                <td class="px-3 sm:px-6 py-4 text-right">
                                    <form action="{{ url('sponsor/' . $spon->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus foto sponsor ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-4 py-2 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded-xl transition">
                                            Hapus
                                        </button>
                                    </form>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center">
                                    <p class="font-semibold text-gray-600">Belum Ada Sponsor</p>
                                    <p class="text-sm text-gray-400 mt-1">Tekan Tambah Sponsor untuk mengunggah foto.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="px-5 py-4 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-2">
                <p class="text-xs text-gray-400">
                    Menampilkan {{ $sponsor->count() }} sponsor
                </p>
                <div>
                    {{ $sponsor->links() }}
                </div>
            </div>

        </div>
    </div>

    <!-- POP-UP FORM TAMBAH SPONSOR -->
    <dialog id="dialogSponsor" aria-labelledby="judulForm" data-buka="{{ $errors->has('foto_sponsor') ? '1' : '0' }}"
        class="m-auto w-[calc(100%-2rem)] max-w-xl rounded-2xl bg-white p-0 shadow-xl backdrop:bg-black/50">

        <div class="p-4 sm:p-5 border-b border-gray-100">
            <h2 id="judulForm" class="font-semibold text-gray-800">Tambah Sponsor</h2>
            <p class="text-xs text-gray-400 mt-1">Pilih satu foto, lalu tekan Simpan.</p>
        </div>

        <form id="sponsorForm" action="{{ url('sponsor') }}" method="POST" enctype="multipart/form-data"
            class="p-4 sm:p-5 space-y-5">
            @csrf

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

            <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <button type="button" id="tutupForm"
                    class="px-5 py-2.5 text-sm text-gray-600 border border-gray-200 hover:bg-gray-50 rounded-xl transition">
                    Batal
                </button>
                <button type="submit"
                    class="px-6 py-2.5 text-sm font-medium text-white bg-amber-500 hover:bg-amber-600 rounded-xl transition">
                    Simpan
                </button>
            </div>
        </form>
    </dialog>

    <script>
        (() => {
            const dialog = document.getElementById('dialogSponsor');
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

            document.getElementById('bukaForm').addEventListener('click', () => dialog.showModal());
            document.getElementById('tutupForm').addEventListener('click', () => dialog.close());
            dialog.addEventListener('close', () => form.reset());
            input.addEventListener('change', tampilkan);
            form.addEventListener('reset', () => setTimeout(tampilkan));

            // Buka lagi pop-up kalau validasi server gagal
            if (dialog.dataset.buka === '1') dialog.showModal();
        })();
    </script>
@endsection
