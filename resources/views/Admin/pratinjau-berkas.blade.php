{{--
    Pratinjau berkas (kartu identitas, pas foto, bukti pembayaran) dalam jendela popup dengan tombol X di pojok kanan atas.
    Semua tautan ke /storage/... di halaman otomatis dibuka di sini (kecuali tautan Unduh), termasuk "Lihat file saat ini" di modal Edit Tim.
    Pasang di halaman Pendaftar, Peserta, dan Status, tepat sebelum @endsection:  @include('Admin.pratinjau-berkas')
--}}
<style>
    #dlgPratinjau { position: fixed; inset: 0; margin: auto; width: fit-content; height: fit-content; border: 0; padding: 0; background: transparent; max-width: 96vw; max-height: 96vh; overflow: visible; }
    #dlgPratinjau::backdrop { background: rgba(17, 24, 39, .82); }
    .pv-kotak { position: relative; display: flex; align-items: center; justify-content: center; min-width: 240px; min-height: 160px; max-width: 96vw; max-height: 92vh; }
    .pv-kotak img { display: block; max-width: 92vw; max-height: 88vh; border-radius: 12px; background: #fff; box-shadow: 0 20px 60px rgba(0, 0, 0, .5); transition: transform .2s; object-fit: contain; }
    .pv-kotak iframe { width: min(92vw, 900px); height: 86vh; border: 0; border-radius: 12px; background: #fff; }
    .pv-tombol { position: absolute; top: 10px; z-index: 2; display: flex; height: 42px; width: 42px; align-items: center; justify-content: center; border: 0; border-radius: 999px; background: #fff; color: #374151; font-size: 26px; line-height: 1; cursor: pointer; box-shadow: 0 4px 14px rgba(0, 0, 0, .35); }
    .pv-tombol:hover { background: #fef3c7; color: #b45309; }
    .pv-tutup { right: 10px; }
    .pv-judul { position: absolute; left: 10px; bottom: 10px; z-index: 2; max-width: calc(100% - 20px); padding: 6px 12px; border-radius: 999px; background: rgba(17, 24, 39, .75); color: #fff; font-size: 12px; font-weight: 600; text-decoration: none; }
    .pv-judul:hover { background: rgba(180, 83, 9, .95); }
</style>

<dialog id="dlgPratinjau" aria-label="Pratinjau berkas">
    <div class="pv-kotak" id="pvKotak">
        <button type="button" class="pv-tombol pv-tutup" id="pvTutup" title="Tutup (Esc)" aria-label="Tutup">&times;</button>
        <a id="pvBuka" class="pv-judul" href="#" target="_blank" rel="noopener">Buka di tab baru</a>
    </div>
</dialog>

<script>
    (function () {
        var dlg = document.getElementById('dlgPratinjau');
        var kotak = document.getElementById('pvKotak');
        var buka = document.getElementById('pvBuka');

        function bersihkan() {
            kotak.querySelectorAll('img, iframe').forEach(function (n) { n.remove(); });
        }

        function tampil(url, jenis) {
            bersihkan();
            var el;
            if (jenis === 'pdf') {
                el = document.createElement('iframe'); el.src = url; el.title = 'Pratinjau PDF';
            } else {
                el = document.createElement('img'); el.src = url; el.alt = 'Pratinjau berkas';
            }
            kotak.insertBefore(el, kotak.firstChild);
            buka.href = url;
            if (!dlg.open) dlg.showModal();
        }

        document.getElementById('pvTutup').addEventListener('click', function () { dlg.close(); });
        // klik area gelap di luar gambar juga menutup
        dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });
        dlg.addEventListener('close', bersihkan);

        // Tangkap semua tautan ke berkas di /storage/
        document.addEventListener('click', function (e) {
            var a = e.target.closest ? e.target.closest('a[href]') : null;
            if (!a || a.id === 'pvBuka' || a.hasAttribute('download') || e.ctrlKey || e.metaKey || e.shiftKey || e.button !== 0) return;

            var u;
            try { u = new URL(a.href, location.href); } catch (_) { return; }
            if (u.origin !== location.origin || u.pathname.indexOf('/storage/') !== 0) return;

            var ext = (u.pathname.split('.').pop() || '').toLowerCase();
            if (['jpg', 'jpeg', 'png', 'gif', 'webp'].indexOf(ext) !== -1) { e.preventDefault(); tampil(u.href, 'gambar'); }
            else if (ext === 'pdf') { e.preventDefault(); tampil(u.href, 'pdf'); }
        }, true);
    })();
</script>
