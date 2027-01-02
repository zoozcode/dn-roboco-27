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
        .live-grid.empat { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        @media (max-width: 760px) { .live-grid.empat { grid-template-columns: minmax(0, 1fr); } }
        .papan.kosongan { border: 1px dashed var(--garis); background: transparent; display: flex; flex-direction: column; }
        .papan.kosongan::before { display: none; }
        .papan.kosongan .isi-kosong { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 18px 0; color: var(--abu); letter-spacing: .08em; }
        .papan.kosongan .isi-kosong strong { display: block; font-size: 16px; letter-spacing: .14em; text-transform: uppercase; color: #ddd; margin-bottom: 6px; }
        .papan.kosongan .isi-kosong span { font-size: 13px; }
        .papan-atas .meja-tag { color: var(--volt); font-weight: 700; }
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


        /* Antrean "Bersiap" */
        .bersiap { display: grid; gap: 12px; grid-template-columns: repeat(auto-fit, minmax(min(100%, 420px), 1fr)); }
        .siap-kartu { display: grid; grid-template-columns: 84px minmax(0, 1fr) 150px; align-items: center; gap: 16px; padding: 16px 18px; min-height: 104px; background: #dc2626; color: #fff; border: 1px solid #ef4444; }
        .siap-kartu.tanpa { grid-template-columns: minmax(0, 1fr) 150px; }
        .siap-kartu.panggil { background: #fff; color: #000; border-color: #fff; box-shadow: 0 0 0 3px var(--volt); animation: denyutPanggil 1.2s ease-in-out infinite; }
        @keyframes denyutPanggil { 50% { box-shadow: 0 0 0 7px rgba(240,225,0,.35); } }
        .siap-kartu.lewat { animation: kedip 1.1s ease-in-out infinite; }
        @keyframes kedip { 50% { background: #991b1b; } }
        .siap-arena { width: 84px; box-sizing: border-box; padding: 6px 10px; background: #fff; color: #dc2626; text-align: center; }
        .siap-kartu.panggil .siap-arena { background: #000; color: var(--volt); }
        .siap-arena small { display: block; font-size: 10px; letter-spacing: .16em; text-transform: uppercase; opacity: .8; }
        .siap-arena b { display: block; font-size: 26px; line-height: 1.1; font-weight: 800; }
        .siap-isi { text-align: left; min-width: 0; }
        .siap-isi small { display: block; font-size: 11px; font-weight: 800; letter-spacing: .18em; text-transform: uppercase; }
        .siap-isi .tim { margin-top: 2px; font-size: 18px; font-weight: 800; line-height: 1.25; overflow-wrap: anywhere; }
        .siap-isi .tim em { margin: 0 6px; font-style: normal; font-weight: 500; font-size: 13px; opacity: .7; }
        .siap-isi .ket2 { margin-top: 2px; font-size: 12px; opacity: .75; letter-spacing: .04em; }
        .siap-waktu { width: 150px; text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
        .siap-waktu b { display: block; font-size: 28px; letter-spacing: -.02em; font-weight: 800; line-height: 1; }
        .siap-waktu small { font-size: 10px; letter-spacing: .14em; text-transform: uppercase; font-weight: 700; }
        .ket .arena-tag { color: var(--volt); font-weight: 700; }
        @media (max-width: 520px) { .siap-kartu, .siap-kartu.tanpa { grid-template-columns: minmax(0, 1fr) 130px; } .siap-waktu { width: 130px; } .siap-arena { width: auto; } .siap-arena { grid-column: 1 / -1; display: flex; gap: 8px; align-items: baseline; justify-content: center; } }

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
        /* Mode TV bergantian: Bersiap & Live selalu tampil; Jadwal/Hasil, Babak gugur, Klasemen bergantian */
        body.rotasi .slide:not(.aktif) { display: none !important; }
        body.rotasi .wrap { padding-bottom: 90px; }
        body.rotasi .kontrol .tab[data-kat] { display: none; }
        .tv-bar { position: fixed; left: 0; right: 0; bottom: 0; z-index: 50; display: none; background: rgba(10,10,10,.94); border-top: 1px solid var(--garis); }
        body.rotasi .tv-bar { display: block; }
        .tv-bar .isi { max-width: 1400px; margin: 0 auto; display: flex; align-items: center; gap: 10px; padding: 10px 20px; }
        .tv-bar .nama { padding: 6px 14px; border: 1px solid var(--garis); color: var(--abu); font-size: 13px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; }
        .tv-bar .nama.aktif { background: var(--volt); border-color: var(--volt); color: #000; }
        .tv-bar .info { margin-left: auto; font-size: 12px; color: var(--abu); letter-spacing: .06em; }
        .tv-bar .garis-waktu { position: absolute; left: 0; top: -1px; height: 3px; background: var(--volt); width: 0; }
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
            <a class="tab" href="{{ url('statistik') }}" style="text-decoration:none">Statistik</a>
            <button class="tab" id="btnTV" type="button">Mode TV</button>
            <button class="tab" id="btnLayar" type="button">Layar penuh</button>
            <span class="koneksi" id="koneksi"><i></i><span id="koneksiTeks">Menghubungkan…</span></span>
        </div>
    </header>

    <section class="seksi" id="sBersiap" hidden>
        <h2>Panggilan &amp; bersiap naik arena</h2>
        <div class="bersiap" id="bersiap"></div>
    </section>

    <section class="seksi" id="sLive">
        <h2>Sedang berlangsung <span class="jml" id="jmlLive" hidden></span></h2>
        <div id="live"></div>
    </section>

    <div class="dua-kolom slide" id="sJadwal" data-judul="Jadwal &amp; hasil">
        <section class="seksi" id="sBerikut">
            <h2>Pertandingan berikutnya</h2>
            <div class="daftar" id="berikut"></div>
        </section>
        <section class="seksi" id="sHasil">
            <h2>Hasil terakhir</h2>
            <div class="daftar" id="hasil"></div>
        </section>
    </div>

    <section class="seksi slide" id="sBagan" data-judul="Babak gugur" hidden>
        <h2>Babak gugur</h2>
        <div id="bagan"></div>
        <p class="pos-petunjuk">Lingkaran "?" berarti lawan belum diketahui, terisi otomatis saat babak sebelumnya selesai.</p>
    </section>

    <section class="seksi slide" id="sKlasemen" data-judul="Klasemen">
        <h2>Klasemen</h2>
        <div id="klasemen"></div>
        <div class="catatan" id="catKlas"></div>
    </section>

    <div class="tv-bar" id="tvBar"><div class="garis-waktu" id="tvGaris"></div><div class="isi" id="tvIsi"></div></div>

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
    var MEJA = { 'Robot Sumo': ['A1', 'A2'], 'Robot Soccer': ['B1', 'B2'] };

    function kartuLive(m) {
            var kunci = m.sa + '-' + m.sb, lama = skorLama[m.id];
            var berubah = lama !== undefined && lama !== kunci;
            var pecah = lama ? lama.split('-') : [m.sa, m.sb];
            skorLama[m.id] = kunci;

            var p = el('article', 'papan');
            var atas = el('div', 'papan-atas');
            var kiri = el('span', null, m.kategori + ' · '); kiri.appendChild(el('span', 'meja-tag', 'Meja ' + (m.arena || '–'))); kiri.appendChild(document.createTextNode(' · ' + m.tahap));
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
                    for (var k = 1; k <= (m.target || SUMO_MENANG); k++) titik.appendChild(el('b', t[2] >= k ? 'isi' : ''));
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
            p.appendChild(el('div', 'papan-bawah', (m.sumo ? (m.target > 2 ? 'Final BO5 · menang ' : 'BO3 · menang ') + (m.target || SUMO_MENANG) + ' ronde' : 'Sepak bola robot') + (m.wasit ? ' · Wasit ' + m.wasit : '')));
        return p;
    }

    /* Meja tanpa pertandingan berlangsung: kotak tetap tampil supaya penonton melihat semua meja */
    function kartuKosong(kat, meja) {
        var p = el('article', 'papan kosongan');
        var atas = el('div', 'papan-atas');
        var kiri = el('span', null, kat + ' · '); kiri.appendChild(el('span', 'meja-tag', 'Meja ' + meja));
        atas.appendChild(kiri); p.appendChild(atas);
        var isi = el('div', 'isi-kosong'); isi.appendChild(el('strong', null, 'Meja kosong'));
        var nx = (data.bersiap || []).filter(function (x) { return x.kategori === kat && x.arena === meja; })[0];
        isi.appendChild(el('span', null, nx ? 'Berikutnya: ' + nx.a + ' vs ' + nx.b : 'Belum ada pertandingan di meja ini'));
        p.appendChild(isi);
        return p;
    }

    function renderLive(list) {
        var box = $('live'); box.textContent = '';
        var jml = $('jmlLive'); jml.hidden = !list.length; jml.textContent = list.length;

        var kats = kategori === 'semua' ? ['Robot Sumo', 'Robot Soccer'] : [kategori];
        var grid = el('div', 'live-grid empat');
        var terpakai = {};
        kats.forEach(function (kat) {
            (MEJA[kat] || []).forEach(function (meja) {
                var m = list.filter(function (x) { return x.kategori === kat && x.arena === meja; })[0];
                if (m) { terpakai[m.id] = 1; grid.appendChild(kartuLive(m)); } else grid.appendChild(kartuKosong(kat, meja));
            });
        });
        // Laga live di luar meja baku (mis. belum diberi meja) tetap ditampilkan
        list.forEach(function (m) { if (!terpakai[m.id]) grid.appendChild(kartuLive(m)); });
        box.appendChild(grid);
    }

    /* ---------- BERIKUTNYA & HASIL ---------- */
    function renderBerikut(list) {
        var box = $('berikut'); box.textContent = '';
        if (!list.length) { box.appendChild(kosong('Tidak ada pertandingan menunggu')); return; }
        list.forEach(function (m) {
            var r = el('div', 'baris');
            var jam = el('div', 'jam'); jam.appendChild(el('b', null, m.arena || '–')); jam.appendChild(el('span', null, m.urutan ? 'Urutan ' + m.urutan : 'Meja')); r.appendChild(jam);
            var isi = el('div', 'lawan');
            isi.appendChild(document.createTextNode(m.a)); isi.appendChild(el('span', 'vs', 'VS')); isi.appendChild(document.createTextNode(m.b));
            var ket = el('div', 'ket'); ket.appendChild(el('span', 'kat', m.kategori)); ket.appendChild(document.createTextNode(' · ' + m.tahap));
            if (m.arena) { ket.appendChild(document.createTextNode(' · ')); ket.appendChild(el('span', 'arena-tag', m.arena)); }
            isi.appendChild(ket); r.appendChild(isi);
            box.appendChild(r);
        });
    }
    function renderHasil(list) {
        var box = $('hasil'); box.textContent = '';
        if (!list.length) { box.appendChild(kosong('Belum ada hasil')); return; }
        list.forEach(function (m) {
            var r = el('div', 'baris');
            var jam = el('div', 'jam'); jam.appendChild(el('b', null, m.arena || '-')); jam.appendChild(el('span', null, 'Meja')); r.appendChild(jam);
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
        ket.appendChild(document.createTextNode(' · Meja ' + (m.meja || '–')));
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
        renderBersiap(true); tikJam();
        if (typeof tv !== 'undefined' && tv.aktif) { var sl = daftarSlide(); document.querySelectorAll('.slide').forEach(function (e) { e.classList.toggle('aktif', e === sl[tv.i]); }); pasPoster(); }
    }


    /* ---------- Antrean "Bersiap": laga berikutnya di tiap meja + laga yang sedang dipanggil operator ---------- */
    var kunciBersiap = '';
    function renderBersiap(paksa) {
        var dip = (data.panggil || []).filter(function (m) { return m.siap; });
        var idDip = {}; dip.forEach(function (m) { idDip[m.id] = 1; });
        var otomatis = (data.bersiap || []).filter(function (m) { return m.siap && !idDip[m.id]; });
        var daftar = dip.map(function (m) { m.dp = 1; return m; }).concat(otomatis);
        var kunci = daftar.map(function (m) { return m.id + ':' + (m.arena || '') + ':' + (m.urutan || '') + ':' + m.a + ':' + m.b + ':' + (m.dp ? 'p' : 0); }).join('|');
        var sek = $('sBersiap'), box = $('bersiap');
        sek.hidden = !daftar.length;
        if (kunci !== kunciBersiap || paksa) {
            kunciBersiap = kunci; box.textContent = '';
            daftar.forEach(function (m) {
                var k = el('div', 'siap-kartu' + (m.dp ? ' panggil' : ''));
                var ar = el('div', 'siap-arena');
                ar.appendChild(el('small', null, 'Meja')); ar.appendChild(el('b', null, m.arena || '–'));
                if (m.arena) k.appendChild(ar); else k.classList.add('tanpa');
                var isi = el('div', 'siap-isi');
                isi.appendChild(el('small', null, m.dp ? 'Dipanggil · segera ke meja ' + (m.arena || '') : 'Bersiap'));
                var t = el('div', 'tim'); t.appendChild(document.createTextNode(m.a)); t.appendChild(el('em', null, 'vs')); t.appendChild(document.createTextNode(m.b)); isi.appendChild(t);
                isi.appendChild(el('div', 'ket2', m.kategori + ' · ' + m.tahap));
                k.appendChild(isi);
                var w = el('div', 'siap-waktu'); w.appendChild(el('small', null, 'Urutan')); w.appendChild(el('b', null, m.urutan ? String(m.urutan) : '–'));
                k.appendChild(w);
                box.appendChild(k);
            });
        }
    }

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
                var s = JSON.stringify(d.live) + JSON.stringify(d.berikut) + JSON.stringify(d.bersiap) + JSON.stringify(d.panggil) + JSON.stringify(d.hasil) + JSON.stringify(d.bagan) + JSON.stringify(d.klasemen);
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

    /* ---------- Mode TV bergantian ---------- */
    var DETIK_SLIDE = Math.max(5, parseInt(new URLSearchParams(location.search).get('detik'), 10) || 15);
    var tv = { aktif: false, i: 0, jeda: false, mulai: 0, timer: null, gulir: null };
    function daftarSlide() { return Array.prototype.filter.call(document.querySelectorAll('.slide'), function (e) { return !e.hidden; }); }
    function tampilSlide(idx) {
        var sl = daftarSlide(); if (!sl.length) return;
        tv.i = ((idx % sl.length) + sl.length) % sl.length; tv.mulai = Date.now();
        document.querySelectorAll('.slide').forEach(function (e) { e.classList.toggle('aktif', e === sl[tv.i]); });
        pasPoster();
        var bar = $('tvIsi'); bar.textContent = '';
        sl.forEach(function (e, n) { bar.appendChild(el('span', 'nama' + (n === tv.i ? ' aktif' : ''), e.dataset.judul)); });
        bar.appendChild(el('span', 'info', tv.jeda ? 'Dijeda · spasi untuk lanjut' : 'Ganti tiap ' + DETIK_SLIDE + ' dtk · ← → pindah · spasi jeda'));
        var g = $('tvGaris'); g.style.transition = 'none'; g.style.width = '0';
        if (!tv.jeda) { void g.offsetWidth; g.style.transition = 'width ' + DETIK_SLIDE + 's linear'; g.style.width = '100%'; }
        guliran();
    }
    // Bila isi lebih tinggi dari layar, gulir pelan sampai bawah selama slide tampil
    function guliran() {
        cancelAnimationFrame(tv.gulir); window.scrollTo(0, 0);
        if (tv.jeda) return;
        var awal = Date.now(), lama = Math.max(3000, DETIK_SLIDE * 1000 - 3500);
        (function langkah() {
            var maks = document.documentElement.scrollHeight - window.innerHeight;
            if (maks > 4) { var t = Math.min(1, Math.max(0, (Date.now() - awal - 1500) / lama)); window.scrollTo(0, maks * t); }
            if (tv.aktif && !tv.jeda && Date.now() - awal < DETIK_SLIDE * 1000) tv.gulir = requestAnimationFrame(langkah);
        })();
    }
    function tikTV() {
        if (!tv.aktif || tv.jeda) return;
        var sl = daftarSlide();
        if (sl.length && !sl[tv.i]) tampilSlide(0);
        else if (Date.now() - tv.mulai >= DETIK_SLIDE * 1000) tampilSlide(tv.i + 1);
    }
    function modeTV(hidup) {
        tv.aktif = hidup; tv.jeda = false;
        document.body.classList.toggle('rotasi', hidup); document.body.classList.toggle('tv', hidup);
        $('btnTV').textContent = hidup ? 'Keluar mode TV' : 'Mode TV';
        clearInterval(tv.timer); cancelAnimationFrame(tv.gulir);
        if (hidup) { tampilSlide(0); tv.timer = setInterval(tikTV, 500); }
        else { document.querySelectorAll('.slide').forEach(function (e) { e.classList.remove('aktif'); }); window.scrollTo(0, 0); }
        var u = new URL(location.href); if (hidup) u.searchParams.set('tv', '1'); else u.searchParams.delete('tv'); history.replaceState(null, '', u);
    }
    $('btnTV').addEventListener('click', function () {
        modeTV(!tv.aktif);
        if (tv.aktif && !document.fullscreenElement && document.documentElement.requestFullscreen) document.documentElement.requestFullscreen().catch(function () {});
    });
    document.addEventListener('keydown', function (e) {
        if (!tv.aktif) return;
        if (e.key === 'ArrowRight') { e.preventDefault(); tampilSlide(tv.i + 1); }
        else if (e.key === 'ArrowLeft') { e.preventDefault(); tampilSlide(tv.i - 1); }
        else if (e.key === ' ') { e.preventDefault(); tv.jeda = !tv.jeda; tampilSlide(tv.i); }
        else if (e.key === 'Escape') modeTV(false);
    });
    render();
    if (new URLSearchParams(location.search).get('tv') === '1') modeTV(true);
})();
</script>
</body>
</html>
