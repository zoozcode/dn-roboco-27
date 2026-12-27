<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Layar Skor · DN Roboco 2027</title>
    <link rel="icon" type="image/x-icon" href="image/logo_dn-roboco.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --volt: #f0e100; --ink: #0a0a0a; --panel: #141414; --garis: #2a2a2a; --abu: #9a9a9a; --merah: #ff3b3b; --hijau: #2ee59d; }
        * { box-sizing: border-box; margin: 0; }
        body { min-height: 100vh; background: var(--ink); color: #f4f4f4; font-family: 'Chakra Petch', ui-sans-serif, system-ui, sans-serif;
               background-image: linear-gradient(rgba(255,255,255,.035) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.035) 1px, transparent 1px);
               background-size: 44px 44px; }
        .wrap { max-width: 1400px; margin: 0 auto; padding: 20px 20px 60px; }

        /* Kepala */
        .kepala { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; padding-bottom: 18px; border-bottom: 1px solid var(--garis); }
        .merek { display: flex; align-items: center; gap: 14px; }
        .logo { width: 46px; height: 46px; display: grid; place-items: center; background: var(--volt); color: #000; font-weight: 700; font-size: 18px; clip-path: polygon(0 0, 100% 0, 100% 70%, 70% 100%, 0 100%); }
        .merek h1 { font-size: 22px; letter-spacing: .12em; text-transform: uppercase; line-height: 1.1; }
        .merek h1 span { color: var(--volt); }
        .merek p { font-size: 12px; letter-spacing: .2em; color: var(--abu); text-transform: uppercase; margin-top: 3px; }
        .kontrol { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
        .tab { padding: 9px 16px; border: 1px solid var(--garis); background: var(--panel); color: #ddd; font: inherit; font-size: 13px; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; cursor: pointer; transition: .15s; }
        .tab:hover { border-color: var(--volt); color: var(--volt); }
        .tab.aktif { background: var(--volt); border-color: var(--volt); color: #000; }
        .koneksi { display: inline-flex; align-items: center; gap: 8px; font-size: 12px; color: var(--abu); letter-spacing: .06em; }
        .koneksi i { width: 9px; height: 9px; border-radius: 99px; background: var(--hijau); box-shadow: 0 0 10px var(--hijau); }
        .koneksi.putus i { background: var(--merah); box-shadow: 0 0 10px var(--merah); }

        /* Judul seksi */
        .seksi { margin-top: 34px; }
        .seksi > h2 { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; font-size: 14px; font-weight: 700; letter-spacing: .24em; text-transform: uppercase; color: var(--volt); }
        .seksi > h2::before { content: ''; width: 34px; height: 2px; background: var(--volt); }
        .seksi > h2 .jml { margin-left: 4px; padding: 2px 9px; background: var(--volt); color: #000; font-size: 12px; letter-spacing: 0; }

        /* Pertandingan LIVE */
        .live-grid { display: grid; gap: 18px; grid-template-columns: repeat(auto-fit, minmax(min(100%, 460px), 1fr)); }
        .papan { position: relative; background: var(--panel); border: 1px solid #3a3300; padding: 20px 20px 18px;
                 clip-path: polygon(0 0, calc(100% - 26px) 0, 100% 26px, 100% 100%, 0 100%); box-shadow: inset 0 0 60px rgba(240,225,0,.05); }
        .papan::before { content: ''; position: absolute; inset: 0 0 auto 0; height: 3px; background: linear-gradient(90deg, var(--volt), transparent); }
        .papan-atas { display: flex; align-items: center; justify-content: space-between; gap: 10px; font-size: 12px; letter-spacing: .14em; text-transform: uppercase; color: var(--abu); }
        .badge-live { display: inline-flex; align-items: center; gap: 7px; padding: 3px 10px; background: var(--merah); color: #fff; font-weight: 700; letter-spacing: .16em; }
        .badge-live i { width: 7px; height: 7px; border-radius: 99px; background: #fff; animation: kedip 1s infinite; }
        @keyframes kedip { 50% { opacity: .2; } }
        .skor-baris { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 12px; margin: 22px 0 6px; }
        .tim { text-align: center; min-width: 0; }
        .tim .nama { min-height: 2.4em; display: flex; align-items: center; justify-content: center; font-size: clamp(15px, 2vw, 22px); font-weight: 700; line-height: 1.2; overflow-wrap: anywhere; text-transform: uppercase; letter-spacing: .03em; }
        .angka { font-size: clamp(54px, 9vw, 104px); font-weight: 700; line-height: 1; font-variant-numeric: tabular-nums; color: #fff; display: inline-block; }
        .angka.naik { animation: naik .9s ease-out; }
        @keyframes naik { 0% { transform: scale(1.5); color: var(--volt); text-shadow: 0 0 30px var(--volt); } 100% { transform: scale(1); } }
        .pemisah { font-size: 30px; color: var(--abu); font-weight: 300; }
        .titik { display: flex; justify-content: center; gap: 6px; margin-top: 10px; }
        .titik b { width: 30px; height: 6px; background: #333; }
        .titik b.isi { background: var(--volt); box-shadow: 0 0 10px rgba(240,225,0,.6); }
        .tb-kecil { display: flex; justify-content: center; flex-wrap: wrap; gap: 6px; margin-top: 12px; }
        .tb-kecil span { padding: 3px 10px; border: 1px solid #3a3300; background: rgba(240,225,0,.08); color: var(--volt); font-size: 13px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; font-variant-numeric: tabular-nums; }
        .tb-kecil .pen { background: var(--volt); color: #000; border-color: var(--volt); font-size: 15px; }
        body.tv .tb-kecil span { font-size: 18px; } body.tv .tb-kecil .pen { font-size: 22px; }
        .papan-tb { margin-top: 12px; text-align: center; font-size: 14px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: var(--volt); }
        .papan-jam { margin-top: 14px; text-align: center; }
        .papan-jam small { display: block; font-size: 11px; font-weight: 700; letter-spacing: .2em; color: var(--abu); text-transform: uppercase; }
        .papan-jam b { display: block; margin-top: 2px; font-size: 40px; font-weight: 700; line-height: 1; color: var(--volt); font-variant-numeric: tabular-nums; }
        .papan-jam.sedikit b { color: #ff5a5a; }
        .papan-jam.habis b { color: #ff5a5a; animation: kedip .8s steps(2, start) infinite; }
        @keyframes kedip { to { visibility: hidden; } }
        .papan-bawah { margin-top: 14px; text-align: center; font-size: 12px; letter-spacing: .12em; color: var(--abu); text-transform: uppercase; }

        .kosong { padding: 34px 20px; border: 1px dashed var(--garis); color: var(--abu); text-align: center; letter-spacing: .06em; }
        .kosong strong { display: block; margin-bottom: 6px; font-size: 18px; color: #ddd; letter-spacing: .12em; text-transform: uppercase; }
        .hitung { color: var(--volt); font-weight: 700; }

        /* Daftar (berikutnya & hasil) */
        .dua-kolom { display: grid; gap: 28px; grid-template-columns: repeat(auto-fit, minmax(min(100%, 520px), 1fr)); }
        .daftar { background: var(--panel); border: 1px solid var(--garis); }
        .baris { display: grid; grid-template-columns: 76px 1fr auto; align-items: center; gap: 14px; padding: 14px 16px; border-top: 1px solid var(--garis); }
        .baris:first-child { border-top: 0; }
        .jam { text-align: center; }
        .jam b { display: block; font-size: 22px; color: var(--volt); line-height: 1.1; }
        .jam span { font-size: 11px; letter-spacing: .1em; color: var(--abu); text-transform: uppercase; }
        .lawan { min-width: 0; font-size: 16px; font-weight: 600; line-height: 1.35; overflow-wrap: anywhere; }
        .lawan .vs { margin: 0 6px; color: var(--abu); font-weight: 400; font-size: 13px; }
        .lawan .menang { color: var(--volt); }
        .ket { margin-top: 3px; font-size: 12px; color: var(--abu); letter-spacing: .06em; }
        .ket .kat { color: #ddd; }
        .hasil-pen { display: block; margin-top: 4px; text-align: right; }
        .hasil-pen span { display: inline-block; padding: 2px 8px; background: var(--volt); color: #000; font-size: 12px; font-weight: 700; letter-spacing: .1em; }
        .hasil-skor { font-size: 24px; font-weight: 700; font-variant-numeric: tabular-nums; white-space: nowrap; }

        /* Klasemen */
        .kat-judul { margin: 22px 0 12px; font-size: 18px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; }
        .kat-judul:first-child { margin-top: 0; }
        .grup-grid { display: grid; gap: 18px; grid-template-columns: repeat(auto-fill, minmax(min(100%, 440px), 1fr)); }
        .grup { background: var(--panel); border: 1px solid var(--garis); }
        .grup header { display: flex; justify-content: space-between; align-items: center; padding: 10px 14px; background: #1b1b1b; border-bottom: 1px solid var(--garis); font-weight: 700; letter-spacing: .16em; }
        .grup header span { font-size: 11px; font-weight: 500; letter-spacing: .08em; color: var(--abu); }
        .grup header span.tuntas { color: var(--hijau); }
        .grup table { width: 100%; border-collapse: collapse; font-size: 14px; }
        .grup th { padding: 8px 6px; font-size: 11px; font-weight: 600; letter-spacing: .08em; color: var(--abu); text-transform: uppercase; text-align: center; }
        .grup td { padding: 10px 6px; text-align: center; border-top: 1px solid #202020; font-variant-numeric: tabular-nums; }
        .grup th:nth-child(2), .grup td:nth-child(2) { text-align: left; }
        .grup td:nth-child(2) { font-weight: 600; }
        .grup tr.lolos td { background: rgba(240,225,0,.07); }
        .grup tr.lolos td:first-child { box-shadow: inset 3px 0 0 var(--volt); }
        .grup td.poin { font-weight: 700; color: var(--volt); font-size: 16px; }
        .grup .no { color: var(--abu); }
        .catatan { margin-top: 14px; font-size: 12px; color: var(--abu); letter-spacing: .04em; }

        .kaki { margin-top: 44px; padding-top: 16px; border-top: 1px solid var(--garis); text-align: center; font-size: 12px; letter-spacing: .14em; color: #666; text-transform: uppercase; }


        /* Poster babak gugur */
        .pos-bungkus { overflow-x: auto; border: 1px solid var(--garis); background: var(--panel); }
        .pos { --w: 150px; --g: 34px; --gr: #4a4a4a; position: relative; width: max-content; min-width: 100%; padding: 22px 28px 30px;
               background: radial-gradient(800px 380px at 50% 40%, rgba(240,225,0,.10), transparent 70%); }
        .pos-judul { text-align: center; margin-bottom: 16px; }
        .pos-judul small { display: block; font-size: 12px; letter-spacing: .4em; text-transform: uppercase; color: var(--volt); }
        .pos-judul h3 { margin: 4px 0 0; font-size: 28px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .pos-isi { display: flex; justify-content: center; align-items: stretch; }
        .pos-sisi { display: grid; align-self: stretch; }
        .pos-sisi.kiri { grid-template-columns: repeat(var(--R), var(--w) var(--g)); }
        .pos-sisi.kanan { grid-template-columns: repeat(var(--R), var(--g) var(--w)); }
        .pos-sel { display: flex; align-items: center; justify-content: center; padding: 6px 0; }
        .pos-konek { position: relative; }
        .pos-konek i { position: absolute; top: 25%; bottom: 25%; width: 50%; border: 2px solid var(--gr); }
        .pos-konek i::after { content: ''; position: absolute; top: 50%; width: 100%; border-top: 2px solid var(--gr); margin-top: -1px; }
        .kiri .pos-konek i { left: 0; border-left: 0; } .kiri .pos-konek i::after { left: 100%; }
        .kanan .pos-konek i { right: 0; border-right: 0; } .kanan .pos-konek i::after { right: 100%; }
        .pos-konek.lurus::before { content: ''; position: absolute; top: 50%; left: 0; right: 0; border-top: 2px solid var(--gr); margin-top: -1px; }
        .pos-tengah { width: 210px; flex: none; display: grid; grid-template-rows: 1fr auto 1fr; justify-items: center; }
        .pos-piala { align-self: end; text-align: center; padding-bottom: 14px; }
        .pos-piala svg { display: block; margin: 0 auto; width: 118px; height: auto; filter: drop-shadow(0 8px 24px rgba(240,225,0,.35)); }
        .pos-piala .juara { margin-top: 8px; font-size: 11px; letter-spacing: .3em; text-transform: uppercase; color: var(--volt); }
        .pos-piala .juara-nama { margin-top: 2px; font-size: 18px; font-weight: 700; max-width: 200px; overflow-wrap: anywhere; text-transform: uppercase; }
        .pos-final { position: relative; display: flex; justify-content: center; width: 100%; }
        .pos-final::before, .pos-final::after { content: ''; position: absolute; top: 50%; width: 30px; border-top: 2px solid var(--gr); margin-top: -1px; }
        .pos-final::before { left: 0; } .pos-final::after { right: 0; }
        .pos-j3 { align-self: start; padding-top: 22px; text-align: center; }
        .pos-j3 h4 { margin: 0 0 8px; font-size: 11px; letter-spacing: .24em; text-transform: uppercase; color: var(--abu); font-weight: 600; }
        .pk { width: var(--w); text-align: center; }
        .pk-baris { display: flex; align-items: flex-start; justify-content: center; gap: 4px; }
        .pk-tim { width: 58px; display: flex; flex-direction: column; align-items: center; gap: 5px; }
        .pk-lencana { width: 46px; height: 46px; border-radius: 999px; display: grid; place-items: center; font-weight: 700; font-size: 15px; color: #fff;
                      background: hsl(var(--h, 0) 55% 42%); border: 2px solid rgba(255,255,255,.85); box-shadow: 0 2px 10px rgba(0,0,0,.5); }
        .pk-tim.pk-kosong .pk-lencana { background: rgba(255,255,255,.05); border: 2px dashed rgba(255,255,255,.35); color: rgba(255,255,255,.55); box-shadow: none; }
        .pk-nama { font-size: 10.5px; line-height: 1.15; font-weight: 600; max-width: 62px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; overflow-wrap: anywhere; }
        .pk-tim.pk-kosong .pk-nama { font-weight: 500; font-style: italic; opacity: .55; font-size: 9.5px; }
        .pk-tim.menang .pk-lencana { border-color: var(--volt); box-shadow: 0 0 0 3px rgba(240,225,0,.3), 0 2px 10px rgba(0,0,0,.5); }
        .pk-tim.menang .pk-nama { color: var(--volt); }
        .pk-tim.kalah { opacity: .4; }
        .pk-vs { flex: none; min-width: 24px; margin-top: 15px; font-size: 11px; font-weight: 700; letter-spacing: .08em; color: var(--abu); }
        .pk-pen { display: block; margin-top: 3px; padding: 1px 5px; background: var(--volt); color: #000; font-size: 10px; font-weight: 700; letter-spacing: .06em; white-space: nowrap; }
        .pk-vs.skor { font-size: 15px; color: var(--volt); letter-spacing: 0; margin-top: 13px; white-space: nowrap; }
        .pk-ket { margin-top: 7px; font-size: 10px; letter-spacing: .06em; color: var(--abu); }
        .pk-ket b { color: #ddd; }
        .pk-ket em { margin-left: 4px; padding: 1px 6px; background: var(--merah); color: #fff; font-style: normal; font-weight: 700; }
        .pk-live .pk-lencana { box-shadow: 0 0 0 3px rgba(255,59,59,.55), 0 2px 10px rgba(0,0,0,.5); }
        .pos-petunjuk { margin-top: 8px; font-size: 12px; color: var(--abu); letter-spacing: .04em; }

        @media (max-width: 560px) {
            .wrap { padding: 14px 12px 50px; }
            .baris { grid-template-columns: 62px 1fr; }
            .baris .hasil-skor, .baris .status-kecil { grid-column: 2; }
            .grup .opsional { display: none; }
        }
        /* Mode TV: ?tv=1 */
        body.tv .kontrol .tab, body.tv .kaki { display: none; }
        body.tv .wrap { max-width: none; padding: 26px 40px 40px; }
        body.tv .angka { font-size: clamp(80px, 11vw, 150px); }
        body.tv .tim .nama { font-size: clamp(20px, 2.6vw, 36px); }
        body.tv .lawan { font-size: 20px; }
        @media (prefers-reduced-motion: reduce) { .angka.naik, .badge-live i { animation: none; } }
    </style>
</head>
<body>
<div class="wrap">
    <header class="kepala">
        <div class="merek">
            <div class="logo">DN</div>
            <div>
                <h1>DN Roboco <span>2027</span></h1>
                <p>Layar skor</p>
            </div>
        </div>
        <div class="kontrol">
            <button class="tab" data-kat="semua">Semua</button>
            <button class="tab" data-kat="Robot Sumo">Sumo</button>
            <button class="tab" data-kat="Robot Soccer">Soccer</button>
            <button class="tab" id="btnLayar" type="button">Layar penuh</button>
            <span class="koneksi" id="koneksi"><i></i><span id="koneksiTeks">Menghubungkan…</span></span>
        </div>
    </header>

    <section class="seksi" id="sLive">
        <h2>Sedang berlangsung <span class="jml" id="jmlLive" hidden></span></h2>
        <div id="live"></div>
    </section>

    <div class="dua-kolom">
        <section class="seksi" id="sBerikut">
            <h2>Pertandingan berikutnya</h2>
            <div class="daftar" id="berikut"></div>
        </section>
        <section class="seksi" id="sHasil">
            <h2>Hasil terakhir</h2>
            <div class="daftar" id="hasil"></div>
        </section>
    </div>

    <section class="seksi" id="sBagan" hidden>
        <h2>Babak gugur</h2>
        <div id="bagan"></div>
        <p class="pos-petunjuk">Lingkaran "?" berarti lawan belum diketahui, terisi otomatis saat babak sebelumnya selesai.</p>
    </section>

    <section class="seksi" id="sKlasemen">
        <h2>Klasemen</h2>
        <div id="klasemen"></div>
        <div class="catatan" id="catKlas"></div>
    </section>

    <footer class="kaki">DN Roboco 2027 &middot; skor diperbarui otomatis</footer>
</div>

@if ($reverb['aktif'])
    <script src="https://cdn.jsdelivr.net/npm/pusher-js@8.4.0/dist/web/pusher.min.js"></script>
@endif
<script>
(function () {
    var REVERB = @json($reverb);
    var URL_DATA = @json(url('skor/data'));
    var SUMO_MENANG = @json($sumoMenang);
    var kategori = @json($kategori);
    var data = @json($awal);
    var selisihMs = (data.ms || Date.now()) - Date.now();   // koreksi selisih jam perangkat dengan server

    var $ = function (id) { return document.getElementById(id); };
    function el(tag, kelas, teks) {
        var e = document.createElement(tag);
        if (kelas) e.className = kelas;
        if (teks !== undefined && teks !== null) e.textContent = teks;
        return e;
    }
    function kosong(kepala, isi) {
        var d = el('div', 'kosong'); d.appendChild(el('strong', null, kepala));
        if (isi) { var s = el('span', null, isi); s.id = 'hitungMundur'; d.appendChild(s); }
        return d;
    }

    var skorLama = {};   // id laga -> "sa-sb", untuk animasi saat skor berubah

    /* ---------- LIVE ---------- */
    function renderLive(list) {
        var box = $('live'); box.textContent = '';
        var jml = $('jmlLive'); jml.hidden = !list.length; jml.textContent = list.length;

        if (!list.length) {
            var next = data.berikut[0];
            var d = kosong('Belum ada pertandingan berlangsung', next ? 'Berikutnya: ' + next.a + ' vs ' + next.b + ' pukul ' + next.jam + ' WIB' : 'Nantikan jadwal pertandingan.');
            if (next && next.iso) { var h = el('div', 'ket'); h.id = 'hitung'; h.dataset.iso = next.iso; d.appendChild(h); }
            box.appendChild(d); return;
        }

        var grid = el('div', 'live-grid');
        list.forEach(function (m) {
            var kunci = m.sa + '-' + m.sb, lama = skorLama[m.id];
            var berubah = lama !== undefined && lama !== kunci;
            var pecah = lama ? lama.split('-') : [m.sa, m.sb];
            skorLama[m.id] = kunci;

            var p = el('article', 'papan');
            var atas = el('div', 'papan-atas');
            var kiri = el('span', null, m.kategori + ' · ' + m.tahap);
            var badge = el('span', 'badge-live'); badge.appendChild(el('i')); badge.appendChild(document.createTextNode('LIVE'));
            atas.appendChild(kiri); atas.appendChild(badge); p.appendChild(atas);

            var baris = el('div', 'skor-baris');
            [['a', m.a, m.sa, pecah[0]], ['b', m.b, m.sb, pecah[1]]].forEach(function (t, i) {
                var tim = el('div', 'tim');
                tim.appendChild(el('div', 'nama', t[1]));
                var angka = el('div', 'angka', t[2]);
                if (berubah && String(t[2]) !== String(t[3])) angka.classList.add('naik');
                tim.appendChild(angka);
                if (m.tbd && m.tbd.pen) {
                    var kecil = el('div', 'tb-kecil');
                    if (m.tbd.pen) kecil.appendChild(el('span', 'pen', 'Pen ' + m.tbd.pen[i]));
                    tim.appendChild(kecil);
                }
                if (m.sumo) {
                    var titik = el('div', 'titik');
                    for (var k = 1; k <= SUMO_MENANG; k++) titik.appendChild(el('b', t[2] >= k ? 'isi' : ''));
                    tim.appendChild(titik);
                }
                if (i === 1) baris.appendChild(el('div', 'pemisah', ':'));
                baris.appendChild(tim);
            });
            // urutan: tim A, pemisah, tim B (pemisah disisipkan sebelum tim B di atas)
            p.appendChild(baris);
            if (m.tb) p.appendChild(el('div', 'papan-tb', m.tb));
            if (m.jm) {
                var pj = el('div', 'papan-jam'); pj.dataset.akhir = m.jm.akhir || ''; pj.dataset.sisa = m.jm.sisa; pj.dataset.fase = m.jm.fase; pj.dataset.jalan = m.jm.jalan ? '1' : '';
                pj.appendChild(el('small', null, m.jm.label + (m.jm.jalan || m.jm.fase === 'selesai' ? '' : ' · dijeda'))); pj.appendChild(el('b', null, '0:00'));
                p.appendChild(pj);
            }
            p.appendChild(el('div', 'papan-bawah', (m.sumo ? 'Pemenang: ' + SUMO_MENANG + ' ronde' : 'Sepak bola robot') + (m.wasit ? ' · Wasit ' + m.wasit : '')));
            grid.appendChild(p);
        });
        box.appendChild(grid);
    }

    /* ---------- BERIKUTNYA & HASIL ---------- */
    function renderBerikut(list) {
        var box = $('berikut'); box.textContent = '';
        if (!list.length) { box.appendChild(kosong('Tidak ada jadwal lagi')); return; }
        list.forEach(function (m) {
            var r = el('div', 'baris');
            var jam = el('div', 'jam'); jam.appendChild(el('b', null, m.jam)); jam.appendChild(el('span', null, m.tgl)); r.appendChild(jam);
            var isi = el('div', 'lawan');
            isi.appendChild(document.createTextNode(m.a)); isi.appendChild(el('span', 'vs', 'VS')); isi.appendChild(document.createTextNode(m.b));
            var ket = el('div', 'ket'); ket.appendChild(el('span', 'kat', m.kategori)); ket.appendChild(document.createTextNode(' · ' + m.tahap));
            isi.appendChild(ket); r.appendChild(isi);
            box.appendChild(r);
        });
    }
    function renderHasil(list) {
        var box = $('hasil'); box.textContent = '';
        if (!list.length) { box.appendChild(kosong('Belum ada hasil')); return; }
        list.forEach(function (m) {
            var r = el('div', 'baris');
            var jam = el('div', 'jam'); jam.appendChild(el('b', null, m.jam || '-')); jam.appendChild(el('span', null, m.tgl || '')); r.appendChild(jam);
            var isi = el('div', 'lawan');
            isi.appendChild(el('span', m.pemenang === 'a' ? 'menang' : '', m.a));
            isi.appendChild(el('span', 'vs', 'VS'));
            isi.appendChild(el('span', m.pemenang === 'b' ? 'menang' : '', m.b));
            var ket = el('div', 'ket'); ket.appendChild(el('span', 'kat', m.kategori)); ket.appendChild(document.createTextNode(' · ' + m.tahap + (m.pemenang ? '' : ' · Seri')));
            isi.appendChild(ket); r.appendChild(isi);
            var sk = el('div', 'hasil-skor', m.sa + ' - ' + m.sb);
            if (m.tbd && m.tbd.pen) { var kc = el('small', 'hasil-pen'); kc.appendChild(el('span', null, 'PEN ' + m.tbd.pen[0] + ' - ' + m.tbd.pen[1])); sk.appendChild(kc); }
            r.appendChild(sk);
            box.appendChild(r);
        });
    }

    /* ---------- KLASEMEN ---------- */
    function renderKlasemen(list) {
        var box = $('klasemen'); box.textContent = '';
        $('sKlasemen').hidden = !list.length;
        var cat = $('catKlas'); cat.textContent = '';
        list.forEach(function (k) {
            var p = el('p', null, (list.length > 1 ? k.kategori + ': ' : '') + 'Dua tim teratas tiap grup (garis kuning) lolos. ' + (k.aturan || []).join(' '));
            p.style.marginBottom = '6px'; cat.appendChild(p);
        });
        cat.appendChild(el('p', null, 'Babak gugur tidak boleh seri. Soccer: skor seri langsung adu penalti (3 tendangan, lalu sudden death).'));
        list.forEach(function (k) {
            if (list.length > 1) box.appendChild(el('h3', 'kat-judul', k.kategori));
            var grid = el('div', 'grup-grid');
            k.grups.forEach(function (g) {
                var kotak = el('section', 'grup');
                var kepala = el('header', null, 'GRUP ' + g.nama);
                kepala.appendChild(el('span', g.tuntas ? 'tuntas' : '', g.tuntas ? 'SELESAI' : g.selesai + '/' + g.total + ' LAGA'));
                kotak.appendChild(kepala);

                var tabel = el('table'), thead = el('thead'), tr = el('tr');
                [['#', ''], ['Tim', ''], ['M', ''], ['Mn', ''], ['S', 'opsional'], ['K', ''], [k.sumo ? 'SR' : 'SG', ''], ['Poin', '']].forEach(function (h) { tr.appendChild(el('th', h[1], h[0])); });
                thead.appendChild(tr); tabel.appendChild(thead);

                var tbody = el('tbody');
                g.baris.forEach(function (b) {
                    var row = el('tr', b.lolos ? 'lolos' : '');
                    row.appendChild(el('td', 'no', b.no));
                    var tdNama = el('td', null, b.nama);
                    if (b.cat === 'Head-to-head' || b.cat === 'Undian' || b.cat === 'Laga penentu') { var tg = el('small', null, b.cat === 'Undian' ? 'UNDIAN' : (b.cat === 'Laga penentu' ? 'PENENTU' : 'H2H')); tg.style.cssText = 'margin-left:6px;padding:1px 6px;border:1px solid var(--abu);color:var(--abu);font-size:10px;letter-spacing:.06em'; tdNama.appendChild(tg); }
                    row.appendChild(tdNama);
                    row.appendChild(el('td', null, b.main)); row.appendChild(el('td', null, b.mn));
                    row.appendChild(el('td', 'opsional', b.s)); row.appendChild(el('td', null, b.k));
                    row.appendChild(el('td', null, b.sel > 0 ? '+' + b.sel : b.sel)); row.appendChild(el('td', 'poin', b.poin));
                    tbody.appendChild(row);
                });
                tabel.appendChild(tbody); kotak.appendChild(tabel); grid.appendChild(kotak);
            });
            box.appendChild(grid);
        });
    }

    /* ---------- BABAK GUGUR (poster) ---------- */
    var PIALA = '<svg viewBox="0 0 120 160" role="img" aria-label="Piala"><defs>'
        + '<linearGradient id="emas" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fff6c2"/><stop offset=".45" stop-color="#f7c948"/><stop offset="1" stop-color="#b7791f"/></linearGradient>'
        + '<linearGradient id="emasGelap" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#b7791f"/><stop offset=".5" stop-color="#f7c948"/><stop offset="1" stop-color="#b7791f"/></linearGradient></defs>'
        + '<path d="M30 22 C8 22 8 58 34 64" fill="none" stroke="url(#emas)" stroke-width="7" stroke-linecap="round"/>'
        + '<path d="M90 22 C112 22 112 58 86 64" fill="none" stroke="url(#emas)" stroke-width="7" stroke-linecap="round"/>'
        + '<path d="M28 12 H92 V52 C92 82 76 98 60 102 C44 98 28 82 28 52 Z" fill="url(#emas)"/>'
        + '<path d="M40 18 H50 V56 C50 74 56 88 60 96 C48 90 40 76 40 56 Z" fill="#fff" opacity=".28"/>'
        + '<path d="M60 28 l5.2 10.6 11.7 1.7 -8.5 8.3 2 11.6 -10.4 -5.5 -10.4 5.5 2 -11.6 -8.5 -8.3 11.7 -1.7 Z" fill="#92400e" opacity=".55"/>'
        + '<rect x="54" y="100" width="12" height="26" fill="url(#emasGelap)"/><path d="M36 124 H84 L90 142 H30 Z" fill="url(#emas)"/>'
        + '<rect x="26" y="140" width="68" height="14" rx="4" fill="url(#emasGelap)"/></svg>';

    function inisial(n) { return n.trim().split(/\s+/).slice(0, 2).map(function (k) { return k.charAt(0).toUpperCase(); }).join(''); }
    function warna(n) { var h = 0; for (var i = 0; i < n.length; i++) h = (h * 31 + n.charCodeAt(i)) % 360; return h; }

    function kartuPoster(m) {
        var selesai = m.status === 'finished' && m.menang;
        var c = el('div', 'pk' + (m.status === 'live' ? ' pk-live' : ''));
        var baris = el('div', 'pk-baris');
        ['a', 'b'].forEach(function (s) {
            var nama = m[s];
            var t = el('div', 'pk-tim' + (selesai ? (m.menang === s ? ' menang' : ' kalah') : '') + (nama ? '' : ' pk-kosong'));
            var l = el('span', 'pk-lencana', nama ? inisial(nama) : '?');
            if (nama) l.style.setProperty('--h', warna(nama));
            t.appendChild(l);
            var n = el('span', 'pk-nama', nama || m['ket' + s.toUpperCase()]); if (nama) n.title = nama;
            t.appendChild(n); baris.appendChild(t);
            if (s === 'a') {
                var main = m.status !== 'scheduled';
                var tengah = el('span', 'pk-vs' + (main ? ' skor' : ''), main ? m.sa + ' - ' + m.sb : 'VS');
                if (m.pen) tengah.appendChild(el('small', 'pk-pen', 'PEN ' + m.pen[0] + '-' + m.pen[1]));
                baris.appendChild(tengah);
            }
        });
        c.appendChild(baris);
        var ket = el('div', 'pk-ket'); ket.appendChild(el('b', null, m.kode));
        ket.appendChild(document.createTextNode(' · ' + (m.jam || '--.--') + ' WIB'));
        if (m.status === 'live') ket.appendChild(el('em', null, 'LIVE'));
        c.appendChild(ket);
        return c;
    }

    function sisiPoster(arah, ronde, R, baris) {
        var g = el('div', 'pos-sisi ' + arah);
        g.style.gridTemplateRows = 'repeat(' + baris + ', 1fr)';
        if (arah === 'kanan') { var l0 = el('div', 'pos-konek lurus'); l0.style.gridColumn = '1'; l0.style.gridRow = '1 / span ' + baris; g.appendChild(l0); }
        ronde.forEach(function (laga, ri) {
            var span = Math.pow(2, ri);
            var kolom = arah === 'kiri' ? ri * 2 + 1 : (R - 1 - ri) * 2 + 2;
            laga.forEach(function (m, j) {
                var sel = el('div', 'pos-sel'); sel.style.gridColumn = String(kolom); sel.style.gridRow = (j * span + 1) + ' / span ' + span;
                sel.appendChild(kartuPoster(m)); g.appendChild(sel);
            });
            if (ri < R - 1) {
                for (var k = 0; k < Math.floor(laga.length / 2); k++) {
                    var kn = el('div', 'pos-konek'); kn.style.gridColumn = String(arah === 'kiri' ? kolom + 1 : kolom - 1);
                    kn.style.gridRow = (k * span * 2 + 1) + ' / span ' + (span * 2); kn.appendChild(el('i')); g.appendChild(kn);
                }
            } else if (arah === 'kiri') {
                var ln = el('div', 'pos-konek lurus'); ln.style.gridColumn = String(ri * 2 + 2); ln.style.gridRow = '1 / span ' + baris; g.appendChild(ln);
            }
        });
        return g;
    }

    function poster(b) {
        var R = b.ronde.length - 0; if (!b.final) return null;
        var kiri = [], kanan = [];
        b.ronde.forEach(function (laga) { var h = Math.floor(laga.length / 2); kiri.push(laga.slice(0, h)); kanan.push(laga.slice(h)); });
        R = kiri.length;
        var baris = Math.max(1, R ? kiri[0].length : 1);

        var bungkus = el('div', 'pos-bungkus');
        var p = el('div', 'pos'); p.style.setProperty('--R', R);
        var jd = el('div', 'pos-judul'); jd.appendChild(el('small', null, 'Knockout round')); jd.appendChild(el('h3', null, b.kategori)); p.appendChild(jd);

        var isi = el('div', 'pos-isi'); isi.style.minHeight = Math.max(380, baris * 150) + 'px';
        isi.appendChild(sisiPoster('kiri', kiri, R, baris));

        var t = el('div', 'pos-tengah');
        var pi = el('div', 'pos-piala'); pi.innerHTML = PIALA;
        if (b.juara) { pi.appendChild(el('div', 'juara', 'Juara')); pi.appendChild(el('div', 'juara-nama', b.juara)); }
        t.appendChild(pi);
        var fn = el('div', 'pos-final'); fn.appendChild(kartuPoster(b.final)); t.appendChild(fn);
        var j3 = el('div', 'pos-j3');
        if (b.juara3) { j3.appendChild(el('h4', null, 'Perebutan juara 3')); j3.appendChild(kartuPoster(b.juara3)); }
        t.appendChild(j3);
        isi.appendChild(t);

        isi.appendChild(sisiPoster('kanan', kanan, R, baris));
        p.appendChild(isi); bungkus.appendChild(p);
        return bungkus;
    }

    // Kecilkan poster bila wadahnya lebih sempit (di HP tetap bisa digeser agar tulisan terbaca)
    function pasPoster() {
        document.querySelectorAll('.pos-bungkus').forEach(function (w) {
            var p = w.firstChild; p.style.zoom = 1;
            var lebar = p.scrollWidth, ruang = w.clientWidth;
            p.style.zoom = lebar > ruang ? Math.max(0.65, ruang / lebar) : 1;
        });
    }
    window.addEventListener('resize', pasPoster); window.addEventListener('load', pasPoster);

    function renderBagan(list) {
        var box = $('bagan'); box.textContent = '';
        var ada = list.filter(function (b) { return b.final; });
        $('sBagan').hidden = !ada.length;
        ada.forEach(function (b) { var w = poster(b); if (w) { box.appendChild(w); var jarak = el('div'); jarak.style.height = '18px'; box.appendChild(jarak); } });
        pasPoster();
    }

    function render() {
        renderBerikut(data.berikut); renderLive(data.live); renderHasil(data.hasil); renderBagan(data.bagan || []); renderKlasemen(data.klasemen);
        document.querySelectorAll('.tab[data-kat]').forEach(function (t) { t.classList.toggle('aktif', t.dataset.kat === kategori); });
        hitungMundur(); tikJam();
    }

    /* ---------- Hitung mundur ke pertandingan berikutnya ---------- */
    function hitungMundur() {
        var h = $('hitung'); if (!h) return;
        var sisa = Math.round((new Date(h.dataset.iso) - new Date()) / 1000);
        if (isNaN(sisa)) { h.textContent = ''; return; }
        if (sisa <= 0) { h.textContent = 'Segera dimulai'; return; }
        var m = Math.floor(sisa / 60), j = Math.floor(m / 60), hr = Math.floor(j / 24);
        h.textContent = 'Mulai dalam ' + (hr ? hr + ' hari ' + (j % 24) + ' jam' : j ? j + ' jam ' + (m % 60) + ' menit' : m + ' menit ' + (sisa % 60) + ' detik');
        h.className = 'ket hitung';
    }
    setInterval(hitungMundur, 1000);

    /* ---------- Jam pertandingan Soccer (2 ronde x 3 menit + 1 menit pergantian sisi) ---------- */
    function tikJam() {
        document.querySelectorAll('.papan-jam').forEach(function (e) {
            var jalan = !!e.dataset.jalan;
            var s = jalan ? Math.max(0, Math.ceil((+e.dataset.akhir - (Date.now() + selisihMs)) / 1000)) : +e.dataset.sisa;
            e.querySelector('b').textContent = Math.floor(s / 60) + ':' + ('0' + (s % 60)).slice(-2);
            e.classList.toggle('sedikit', jalan && s > 0 && s <= 10);
            e.classList.toggle('habis', e.dataset.fase !== 'selesai' && s === 0);
        });
    }
    setInterval(tikJam, 250);

    /* ---------- Polling ---------- */
    var terakhir = JSON.stringify(data), gagal = 0;
    function status(ok, teks) { $('koneksi').classList.toggle('putus', !ok); $('koneksiTeks').textContent = teks; }
    var realtime = false;                 // true selama koneksi Reverb tersambung
    var INTERVAL_CEPAT = 4000, INTERVAL_LAMBAT = 20000;
    function labelOk(waktu) { return (realtime ? 'Real-time · ' : 'Terhubung · ') + waktu; }
    status(true, labelOk(data.waktu));

    function ambil() {
        if (document.hidden) return;
        fetch(URL_DATA + '?kategori=' + encodeURIComponent(kategori), { headers: { 'Accept': 'application/json' }, cache: 'no-store' })
            .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
            .then(function (d) {
                gagal = 0;
                var s = JSON.stringify(d.live) + JSON.stringify(d.berikut) + JSON.stringify(d.hasil) + JSON.stringify(d.bagan) + JSON.stringify(d.klasemen);
                data = d; if (d.ms) selisihMs = d.ms - Date.now();
                if (s !== terakhir) { terakhir = s; render(); }
                status(true, labelOk(d.waktu));
            })
            .catch(function () { gagal++; status(false, gagal > 1 ? 'Koneksi terputus, mencoba lagi…' : 'Menyambung ulang…'); });
    }
    // Polling tetap jalan sebagai cadangan: lambat saat real-time aktif, cepat bila tidak
    var timer = null;
    function jadwalkan() {
        clearTimeout(timer);
        timer = setTimeout(function () { ambil(); jadwalkan(); }, realtime ? INTERVAL_LAMBAT : INTERVAL_CEPAT);
    }
    jadwalkan();

    // Real-time lewat Laravel Reverb (protokol Pusher). Bila tidak aktif / gagal, polling tetap bekerja.
    if (REVERB.aktif && window.Pusher) {
        try {
            var pusher = new Pusher(REVERB.key, {
                cluster: 'mt1',                       // tidak dipakai Reverb, tapi dibutuhkan pusher-js
                wsHost: location.hostname,            // sama dengan alamat yang sedang dibuka penonton
                wsPort: REVERB.port, wssPort: REVERB.port,
                forceTLS: REVERB.scheme === 'https',
                enabledTransports: ['ws', 'wss'],
                disableStats: true
            });
            pusher.connection.bind('state_change', function (s) {
                var tersambung = s.current === 'connected';
                if (tersambung === realtime) return;
                realtime = tersambung;
                jadwalkan();
                if (tersambung) ambil();               // kejar ketinggalan selama terputus
                else status(false, 'Real-time terputus, memakai pembaruan berkala');
            });
            pusher.subscribe('skor').bind('berubah', function (e) {
                if (kategori !== 'semua' && e && e.kategori && e.kategori !== kategori) return;
                // jeda acak 0-0,6 detik agar ratusan penonton tidak menembak server di detik yang sama
                setTimeout(ambil, Math.random() * 600);
            });
        } catch (err) { /* abaikan: polling cadangan */ }
    }
    document.addEventListener('visibilitychange', function () { if (!document.hidden) ambil(); });

    /* ---------- Kontrol ---------- */
    document.querySelectorAll('.tab[data-kat]').forEach(function (t) {
        t.addEventListener('click', function () {
            kategori = t.dataset.kat;
            var u = new URL(location.href);
            if (kategori === 'semua') u.searchParams.delete('kategori'); else u.searchParams.set('kategori', kategori);
            history.replaceState(null, '', u);
            terakhir = ''; skorLama = {}; ambil();
        });
    });
    $('btnLayar').addEventListener('click', function () {
        if (document.fullscreenElement) document.exitFullscreen(); else document.documentElement.requestFullscreen && document.documentElement.requestFullscreen();
    });
    if (new URLSearchParams(location.search).get('tv') === '1') document.body.classList.add('tv');

    render();
})();
</script>
</body>
</html>
