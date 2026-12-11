{{--
    Modal "Tambah Tim" untuk halaman admin Pendaftar.
    Pasang di akhir pendaftar.blade.php (di dalam @section('content')):
        @include('Admin.pendaftartambah')
    Lalu beri atribut  data-buka-tambah  pada tombol "+ tambah team" yang sudah ada.
--}}
@php $e = $errors->getBag('tambah'); @endphp

<style>
    .tmb-dlg {
        margin: auto;
        width: calc(100% - 1.5rem);
        max-width: 780px;
        max-height: 94vh;
        padding: 0;
        border: 0;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 25px 60px rgba(0, 0, 0, .35);
        overflow: hidden;
    }

    .tmb-dlg[open] {
        display: flex;
        flex-direction: column;
    }

    .tmb-dlg::backdrop {
        background: rgba(17, 24, 39, .55);
    }

    .tmb-form {
        display: flex;
        flex-direction: column;
        min-height: 0;
        flex: 1 1 auto;
    }

    .tmb-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        padding: 22px 24px;
    }

    .tmb-grid {
        display: grid;
        gap: 16px;
        grid-template-columns: 1fr;
    }

    @media (min-width: 640px) {
        .tmb-grid {
            grid-template-columns: 1fr 1fr;
        }

        .tmb-full {
            grid-column: 1 / -1;
        }
    }

    .tmb-lbl {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #4b5563;
    }

    .tmb-in {
        display: block;
        width: 100%;
        margin-top: 6px;
        padding: 10px 14px;
        border: 1px solid #d1d5db;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 400;
        color: #111827;
        background: #fff;
        outline: none;
        transition: .15s;
    }

    .tmb-in:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px #fef3c7;
    }

    .tmb-file {
        padding: 6px;
        font-size: 13px;
        cursor: pointer;
    }

    .tmb-file::file-selector-button {
        margin-right: 12px;
        padding: 7px 14px;
        border: 0;
        border-radius: 8px;
        background: #f59e0b;
        color: #fff;
        font-weight: 600;
        cursor: pointer;
    }

    .tmb-file::file-selector-button:hover {
        background: #d97706;
    }

    .tmb-hint {
        display: block;
        margin-top: 4px;
        font-size: 12px;
        font-weight: 400;
        color: #9ca3af;
    }

    .tmb-seksi {
        margin: 6px 0 0;
        padding-bottom: 8px;
        border-bottom: 2px solid #e5e7eb;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: #6b7280;
    }

    .tmb-opsi {
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 48px;
        padding: 0 14px;
        border: 1px solid #d1d5db;
        border-radius: 12px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        color: #374151;
        transition: .15s;
    }

    .tmb-opsi:hover {
        border-color: #f59e0b;
        background: #fffbeb;
    }

    .tmb-opsi:has(input:checked) {
        border-color: #f59e0b;
        background: #fef3c7;
        color: #92400e;
    }

    .tmb-opsi input {
        width: 18px;
        height: 18px;
        accent-color: #f59e0b;
    }

    #tmbAnggota3[hidden] {
        display: none;
    }

    .tmb-foot {
        display: flex;
        gap: 12px;
        padding: 14px 24px;
        border-top: 1px solid #e5e7eb;
        background: #f9fafb;
    }

    .tmb-btn {
        flex: 1 1 0;
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 700;
        border: 1px solid transparent;
        cursor: pointer;
        transition: .15s;
    }

    .tmb-btn-batal {
        background: #fff;
        color: #4b5563;
        border-color: #d1d5db;
    }

    .tmb-btn-batal:hover {
        background: #f3f4f6;
    }

    .tmb-btn-simpan {
        background: #f59e0b;
        color: #fff;
    }

    .tmb-btn-simpan:hover {
        background: #d97706;
    }

    .tmb-btn-simpan[disabled] {
        opacity: .6;
        cursor: wait;
    }

    .tmb-err {
        display: block;
        margin-top: 4px;
        font-size: 12px;
        color: #dc2626;
    }
</style>

<dialog id="dlgTambahTim" class="tmb-dlg" aria-labelledby="tmbJudul">
    <form action="{{ url('pendaftar/tambah') }}" method="POST" enctype="multipart/form-data" class="tmb-form"
        id="formTambahTim">
        @csrf

        <div class="flex items-start justify-between gap-4 border-b border-gray-200 px-6 py-4">
            <div>
                <h3 id="tmbJudul" class="text-lg font-bold text-gray-800">Registrasi Peserta</h3>
                <p class="mt-1 text-sm text-gray-500">Isi data tim seperti formulir pendaftaran. Semua file maksimal 2
                    MB.</p>
            </div>
            <button type="button" data-tmb-tutup aria-label="Tutup"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-gray-200 text-2xl leading-none text-gray-500 hover:bg-gray-50">&times;</button>
        </div>

        <div class="tmb-body">
            @if ($e->any())
                <ul role="alert"
                    class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    @foreach ($e->all() as $pesan)
                        <li>{{ $pesan }}</li>
                    @endforeach
                    <li class="mt-1 text-xs text-red-500">Pilih ulang file yang diunggah, karena browser tidak
                        menyimpannya.</li>
                </ul>
            @endif

            <div class="tmb-grid">
                <label class="tmb-lbl tmb-full">Nama tim
                    <input name="nama_tim" value="{{ old('nama_tim') }}" required autocomplete="off" maxlength="255"
                        class="tmb-in">
                </label>

                <label class="tmb-lbl">Email ketua tim
                    <input type="email" name="email_tim" value="{{ old('email_tim') }}" required
                        placeholder="nama@email.com" class="tmb-in">
                </label>
                <label class="tmb-lbl">No. WhatsApp ketua tim
                    <input type="tel" name="no_telpon" value="{{ old('no_telpon') }}" required inputmode="tel"
                        placeholder="08xxxxxxxxxx" minlength="9" maxlength="20" pattern="[0-9+\-\s]{9,20}"
                        oninput="this.value = this.value.replace(/[^0-9+\-\s]/g, '').slice(0, 20)" class="tmb-in">
                </label>

                <fieldset class="tmb-full" style="border:0;padding:0;margin:0;min-width:0">
                    <legend class="tmb-lbl">Kategori lomba</legend>
                    <div class="tmb-grid" style="margin-top:6px">
                        <label class="tmb-opsi"><input type="radio" name="kategori" value="Robot Sumo" required
                                @checked(old('kategori') === 'Robot Sumo')> Robot Sumo</label>
                        <label class="tmb-opsi"><input type="radio" name="kategori" value="Robot Soccer"
                                @checked(old('kategori') === 'Robot Soccer')> Robot Soccer</label>
                    </div>
                </fieldset>

                @foreach ([1, 2] as $n)
                    <p class="tmb-seksi tmb-full">Anggota {{ $n }}</p>
                    <label class="tmb-lbl tmb-full">Nama anggota {{ $n }}
                        <input name="anggota{{ $n }}" type="text" value="{{ old('anggota' . $n) }}"
                            required autocomplete="off" maxlength="255" class="tmb-in">
                    </label>
                    <label class="tmb-lbl">Kartu identitas anggota {{ $n }}
                        <input name="identitas{{ $n }}" type="file" required
                            accept=".jpg,.jpeg,.png,.pdf" class="tmb-in tmb-file">
                        <span class="tmb-hint">JPG, PNG, atau PDF.</span>
                    </label>
                    <label class="tmb-lbl">Pas foto anggota {{ $n }}
                        <input name="foto{{ $n }}" type="file" required accept=".jpg,.jpeg,.png"
                            class="tmb-in tmb-file">
                        <span class="tmb-hint">JPG atau PNG.</span>
                    </label>
                @endforeach

                {{-- Anggota 3: hanya Robot Soccer --}}
                <fieldset id="tmbAnggota3" class="tmb-full" style="border:0;padding:0;margin:0;min-width:0" hidden
                    disabled>
                    <div class="tmb-grid">
                        <p class="tmb-seksi tmb-full">Anggota 3</p>
                        <label class="tmb-lbl tmb-full">Nama anggota 3
                            <input name="anggota3" type="text" value="{{ old('anggota3') }}" required
                                autocomplete="off" maxlength="255" class="tmb-in">
                        </label>
                        <label class="tmb-lbl">Kartu identitas anggota 3
                            <input name="identitas3" type="file" required accept=".jpg,.jpeg,.png,.pdf"
                                class="tmb-in tmb-file">
                            <span class="tmb-hint">JPG, PNG, atau PDF.</span>
                        </label>
                        <label class="tmb-lbl">Pas foto anggota 3
                            <input name="foto3" type="file" required accept=".jpg,.jpeg,.png"
                                class="tmb-in tmb-file">
                            <span class="tmb-hint">JPG atau PNG.</span>
                        </label>
                    </div>
                </fieldset>

                <p class="tmb-seksi tmb-full">Pembayaran &amp; status</p>
                <label class="tmb-lbl tmb-full">Bukti pembayaran
                    <input name="bukti_pembayaran" type="file" required accept=".jpg,.jpeg,.png"
                        class="tmb-in tmb-file">
                    <span class="tmb-hint">JPG atau PNG.</span>
                </label>
                {{-- <label class="tmb-lbl tmb-full">Status awal
                    <select name="status" class="tmb-in">
                        <option value="pending" @selected(old('status', 'pending') === 'pending')>Pending (menunggu verifikasi)</option>
                        <option value="approved" @selected(old('status') === 'approved')>Approved (langsung disetujui, tanpa email)</option>
                    </select>
                    <span class="tmb-hint">Email pemberitahuan hanya dikirim lewat halaman Status.</span>
                </label> --}}
            </div>
        </div>

        <div class="tmb-foot">
            <button type="button" data-tmb-tutup class="tmb-btn tmb-btn-batal">Batal</button>
            <button type="submit" id="tmbSimpan" class="tmb-btn tmb-btn-simpan">Simpan pendaftaran</button>
        </div>
    </form>
</dialog>

<script>
    (function() {
        var dlg = document.getElementById('dlgTambahTim');
        var form = document.getElementById('formTambahTim');
        var blok3 = document.getElementById('tmbAnggota3');

        // Anggota 3 hanya tampil dan wajib untuk Robot Soccer
        function aturAnggota3() {
            var soccer = form.querySelector('input[name="kategori"][value="Robot Soccer"]').checked;
            blok3.hidden = !soccer;
            blok3.disabled = !soccer; // fieldset disabled: tidak wajib dan tidak terkirim
        }
        form.querySelectorAll('input[name="kategori"]').forEach(function(r) {
            r.addEventListener('change', aturAnggota3);
        });
        aturAnggota3();

        document.addEventListener('click', function(e) {
            if (e.target.closest('[data-buka-tambah]')) {
                dlg.showModal();
                return;
            }
            if (e.target.closest('[data-tmb-tutup]') || e.target === dlg) {
                dlg.close();
            }
        });

        // Cegah klik ganda saat mengunggah
        form.addEventListener('submit', function() {
            var b = document.getElementById('tmbSimpan');
            b.disabled = true;
            b.textContent = 'Menyimpan...';
        });

        @if ($e->any())
            dlg.showModal(); // ada error validasi: buka lagi modalnya
        @endif
    })();
</script>
