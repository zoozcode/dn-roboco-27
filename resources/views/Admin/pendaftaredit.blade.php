{{--
    Modal "Edit Tim" + konfirmasi hapus (SweetAlert2) untuk halaman admin Pendaftar.
    Dipasang setelah @include('Admin.pendaftartambah'), karena memakai CSS .tmb-* yang sama.
--}}
@php $eEdit = $errors->getBag('edit'); @endphp

<dialog id="dlgEditTim" class="tmb-dlg" aria-labelledby="edJudul">
    <form method="POST" enctype="multipart/form-data" class="tmb-form" id="formEditTim">
        @csrf
        @method('PUT')
        <input type="hidden" name="_edit_id" id="edId" value="{{ old('_edit_id') }}">

        <div class="flex items-start justify-between gap-4 border-b border-gray-200 px-6 py-4">
            <div class="min-w-0">
                <h3 id="edJudul" class="text-lg font-bold text-gray-800">Edit Tim</h3>
                <p class="mt-1 text-sm text-gray-500">Ubah data tim. File boleh dikosongkan bila tidak ingin diganti.</p>
            </div>
            <button type="button" data-ed-tutup aria-label="Tutup"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-gray-200 text-2xl leading-none text-gray-500 hover:bg-gray-50">&times;</button>
        </div>

        <div class="tmb-body">
            @if ($eEdit->any())
                <ul role="alert" class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    @foreach ($eEdit->all() as $pesan) <li>{{ $pesan }}</li> @endforeach
                </ul>
            @endif

            <div class="tmb-grid">
                <label class="tmb-lbl tmb-full">Nama tim
                    <input name="nama_tim" id="edNama" required autocomplete="off" maxlength="255" class="tmb-in">
                </label>

                <label class="tmb-lbl">Email ketua tim
                    <input type="email" name="email_tim" id="edEmail" required class="tmb-in">
                </label>
                <label class="tmb-lbl">No. WhatsApp ketua tim
                    <input type="tel" name="no_telpon" id="edTelpon" required inputmode="tel" minlength="9" maxlength="20" pattern="[0-9+\-\s]{9,20}"
                        oninput="this.value = this.value.replace(/[^0-9+\-\s]/g, '').slice(0, 20)" class="tmb-in">
                </label>

                <fieldset class="tmb-full" style="border:0;padding:0;margin:0;min-width:0">
                    <legend class="tmb-lbl">Kategori lomba</legend>
                    <div class="tmb-grid" style="margin-top:6px">
                        <label class="tmb-opsi"><input type="radio" name="kategori" value="Robot Sumo" required> Robot Sumo <span class="ml-auto text-xs font-normal text-gray-400">2 anggota</span></label>
                        <label class="tmb-opsi"><input type="radio" name="kategori" value="Robot Soccer"> Robot Soccer <span class="ml-auto text-xs font-normal text-gray-400">3 anggota</span></label>
                    </div>
                    <span id="edPeringatanKat" class="tmb-hint" style="display:none;color:#b45309">
                        Mengubah kategori setelah grup dibuat bisa membuat tim tidak sesuai grupnya. Cek halaman Grup setelahnya.
                    </span>
                </fieldset>

                @foreach ([1, 2] as $n)
                    <p class="tmb-seksi tmb-full">Anggota {{ $n }}</p>
                    <label class="tmb-lbl tmb-full">Nama anggota {{ $n }}
                        <input name="anggota{{ $n }}" id="edAnggota{{ $n }}" type="text" required autocomplete="off" maxlength="255" class="tmb-in">
                    </label>
                    <label class="tmb-lbl">Kartu identitas anggota {{ $n }}
                        <input name="identitas{{ $n }}" type="file" accept=".jpg,.jpeg,.png,.pdf" class="tmb-in tmb-file">
                        <span class="tmb-hint" data-saatini="identitas{{ $n }}"></span>
                    </label>
                    <label class="tmb-lbl">Pas foto anggota {{ $n }}
                        <input name="foto{{ $n }}" type="file" accept=".jpg,.jpeg,.png" class="tmb-in tmb-file">
                        <span class="tmb-hint" data-saatini="foto{{ $n }}"></span>
                    </label>
                @endforeach

                <fieldset id="edAnggota3Blok" class="tmb-full" style="border:0;padding:0;margin:0;min-width:0" hidden disabled>
                    <div class="tmb-grid">
                        <p class="tmb-seksi tmb-full">Anggota 3</p>
                        <label class="tmb-lbl tmb-full">Nama anggota 3
                            <input name="anggota3" id="edAnggota3" type="text" required autocomplete="off" maxlength="255" class="tmb-in">
                        </label>
                        <label class="tmb-lbl">Kartu identitas anggota 3
                            <input name="identitas3" type="file" accept=".jpg,.jpeg,.png,.pdf" class="tmb-in tmb-file">
                            <span class="tmb-hint" data-saatini="identitas3"></span>
                        </label>
                        <label class="tmb-lbl">Pas foto anggota 3
                            <input name="foto3" type="file" accept=".jpg,.jpeg,.png" class="tmb-in tmb-file">
                            <span class="tmb-hint" data-saatini="foto3"></span>
                        </label>
                    </div>
                </fieldset>

                <p class="tmb-seksi tmb-full">Pembayaran</p>
                <label class="tmb-lbl tmb-full">Bukti pembayaran
                    <input name="bukti_pembayaran" type="file" accept=".jpg,.jpeg,.png" class="tmb-in tmb-file">
                    <span class="tmb-hint" data-saatini="bukti_pembayaran"></span>
                </label>
                <p class="tmb-full tmb-hint" style="margin-top:-4px">Status verifikasi diubah lewat halaman Status, supaya email pemberitahuan ikut terkirim.</p>
            </div>
        </div>

        <div class="tmb-foot">
            <button type="button" data-ed-tutup class="tmb-btn tmb-btn-batal">Batal</button>
            <button type="submit" id="edSimpan" class="tmb-btn tmb-btn-simpan">Simpan perubahan</button>
        </div>
    </form>
</dialog>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
<script>
    (function () {
        var dlg = document.getElementById('dlgEditTim');
        var form = document.getElementById('formEditTim');
        var blok3 = document.getElementById('edAnggota3Blok');
        var baseUrl = "{{ url('pendaftar') }}";
        var baseStorage = "{{ asset('storage') }}";
        var kategoriAwal = null;
        var lama = @json(old());
        var idError = @json($eEdit->any() ? old('_edit_id') : null);

        function aturAnggota3() {
            var soccer = form.querySelector('input[name="kategori"][value="Robot Soccer"]').checked;
            blok3.hidden = !soccer;
            blok3.disabled = !soccer;
            document.getElementById('edPeringatanKat').style.display =
                (kategoriAwal && form.querySelector('input[name="kategori"]:checked') &&
                 form.querySelector('input[name="kategori"]:checked').value !== kategoriAwal) ? 'block' : 'none';
        }
        form.querySelectorAll('input[name="kategori"]').forEach(function (r) { r.addEventListener('change', aturAnggota3); });

        function isi(reg, dariOld) {
            var v = function (k) { return dariOld && lama[k] !== undefined ? lama[k] : reg[k]; };
            form.action = baseUrl + '/' + reg.id;
            document.getElementById('edId').value = reg.id;
            document.getElementById('edJudul').textContent = 'Edit Tim · ' + reg.nama_tim;
            document.getElementById('edNama').value = v('nama_tim') || '';
            document.getElementById('edEmail').value = v('email_tim') || '';
            document.getElementById('edTelpon').value = v('no_telpon') || '';
            [1, 2, 3].forEach(function (n) { document.getElementById('edAnggota' + n).value = v('anggota' + n) || ''; });

            kategoriAwal = reg.kategori;
            form.querySelectorAll('input[name="kategori"]').forEach(function (r) { r.checked = (r.value === v('kategori')); });

            // File lama: kosongkan input file, tampilkan tautan file saat ini
            form.querySelectorAll('input[type=file]').forEach(function (f) { f.value = ''; });
            form.querySelectorAll('[data-saatini]').forEach(function (el) {
                var path = reg[el.dataset.saatini];
                el.textContent = '';
                if (path) {
                    var a = document.createElement('a');
                    a.href = baseStorage + '/' + path; a.target = '_blank';
                    a.textContent = 'Lihat file saat ini';
                    a.style.cssText = 'color:#d97706;text-decoration:underline';
                    el.appendChild(a);
                    el.appendChild(document.createTextNode(' · kosongkan jika tidak diganti'));
                } else {
                    el.textContent = 'Belum ada file';
                }
            });
            aturAnggota3();
        }

        var lolos = false;
        document.addEventListener('click', function (e) {
            var ed = e.target.closest('[data-edit-reg]');
            if (ed) { isi(JSON.parse(ed.dataset.reg), false); dlg.showModal(); return; }
            if (e.target.closest('[data-ed-tutup]') || e.target === dlg) { dlg.close(); return; }

            // Konfirmasi hapus
            var b = e.target.closest('[data-konfirmasi-hapus]');
            if (!b) return;
            if (lolos) { lolos = false; return; }
            e.preventDefault();
            var nama = (b.dataset.nama || '').replace(/&/g, '&amp;').replace(/</g, '&lt;');
            Swal.fire({
                icon: 'warning',
                title: 'Yakin ingin menghapus?',
                html: '<b>' + nama + '</b><br>Data pendaftaran, bukti pembayaran, dan semua foto anggota dihapus permanen.' +
                      '<br><span style="color:#dc2626;font-weight:600;font-size:13px">Tindakan ini tidak dapat dibatalkan.</span>',
                showCancelButton: true, confirmButtonColor: '#dc2626', cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, hapus', cancelButtonText: 'Batal', reverseButtons: true, focusCancel: true
            }).then(function (r) { if (r.isConfirmed) { lolos = true; b.form.requestSubmit(b); } });
        });

        form.addEventListener('submit', function () {
            var s = document.getElementById('edSimpan'); s.disabled = true; s.textContent = 'Menyimpan...';
        });

        // Validasi gagal: buka lagi modal edit untuk tim yang sama, isian teks dikembalikan
        if (idError) {
            var tombol = document.querySelector('[data-edit-reg]');
            document.querySelectorAll('[data-edit-reg]').forEach(function (t) {
                if (String(JSON.parse(t.dataset.reg).id) === String(idError)) tombol = t;
            });
            if (tombol) { isi(JSON.parse(tombol.dataset.reg), true); dlg.showModal(); }
        }
    })();
</script>
