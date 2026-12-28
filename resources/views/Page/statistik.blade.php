<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Statistik · DN Roboco 2027</title>
    <link rel="icon" type="image/x-icon" href="{{ url('image/logo_dn-roboco.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --volt: #f0e100; --ink: #0a0a0a; --panel: #141414; --garis: #2a2a2a; --abu: #9a9a9a; --merah: #ff3b3b; --hijau: #2ee59d; }
        * { box-sizing: border-box; margin: 0; }
        body { min-height: 100vh; background: var(--ink); color: #f4f4f4; font-family: 'Chakra Petch', ui-sans-serif, system-ui, sans-serif;
               background-image: linear-gradient(rgba(255,255,255,.035) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.035) 1px, transparent 1px); background-size: 44px 44px; }
        .wrap { max-width: 1200px; margin: 0 auto; padding: 20px 20px 70px; }
        .kepala { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; padding-bottom: 18px; border-bottom: 1px solid var(--garis); }
        .merek { display: flex; align-items: center; gap: 14px; }
        .logo { width: 46px; height: 46px; display: grid; place-items: center; background: var(--volt); color: #000; font-weight: 700; font-size: 18px; clip-path: polygon(0 0, 100% 0, 100% 70%, 70% 100%, 0 100%); }
        .merek h1 { font-size: 22px; letter-spacing: .12em; text-transform: uppercase; line-height: 1.1; } .merek h1 span { color: var(--volt); }
        .merek p { font-size: 12px; letter-spacing: .2em; color: var(--abu); text-transform: uppercase; margin-top: 3px; }
        .kontrol { display: flex; flex-wrap: wrap; gap: 10px; }
        .tab { padding: 9px 16px; border: 1px solid var(--garis); background: var(--panel); color: #ddd; font: inherit; font-size: 13px; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; text-decoration: none; cursor: pointer; transition: .15s; }
        .tab:hover { border-color: var(--volt); color: var(--volt); } .tab.aktif { background: var(--volt); border-color: var(--volt); color: #000; }
        .seksi { margin-top: 34px; }
        .seksi > h2 { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; font-size: 14px; font-weight: 700; letter-spacing: .24em; text-transform: uppercase; color: var(--volt); }
        .seksi > h2::before { content: ''; width: 34px; height: 2px; background: var(--volt); }

        .ringkas { display: grid; gap: 12px; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); }
        .angka-kartu { padding: 18px 20px; background: var(--panel); border: 1px solid var(--garis); border-top: 3px solid var(--volt); }
        .angka-kartu b { display: block; font-size: 46px; line-height: 1; font-weight: 700; color: var(--volt); font-variant-numeric: tabular-nums; }
        .angka-kartu span { display: block; margin-top: 8px; font-size: 12px; letter-spacing: .16em; text-transform: uppercase; color: var(--abu); }

        .papan { display: grid; gap: 18px; grid-template-columns: repeat(auto-fit, minmax(min(100%, 340px), 1fr)); }
        .daftar-peringkat { background: var(--panel); border: 1px solid var(--garis); }
        .daftar-peringkat h3 { padding: 12px 16px; background: #1b1b1b; border-bottom: 1px solid var(--garis); font-size: 13px; letter-spacing: .1em; text-transform: uppercase; line-height: 1.35; }
        .pr { position: relative; display: grid; grid-template-columns: 34px minmax(0, 1fr) auto; align-items: center; gap: 10px; padding: 12px 16px; border-top: 1px solid #202020; overflow: hidden; }
        .pr:first-of-type { border-top: 0; }
        .pr .bar { position: absolute; inset: 0 auto 0 0; background: rgba(240,225,0,.09); z-index: 0; }
        .pr > * { position: relative; z-index: 1; }
        .medali { width: 28px; height: 28px; display: grid; place-items: center; border-radius: 99px; background: #262626; color: #ccc; font-size: 13px; font-weight: 700; }
        .pr:nth-of-type(1) .medali { background: var(--volt); color: #000; } .pr:nth-of-type(2) .medali { background: #d4d4d4; color: #000; } .pr:nth-of-type(3) .medali { background: #c98b4a; color: #000; }
        .pr .nama { font-weight: 600; overflow-wrap: anywhere; } .pr .nama small { display: block; font-size: 11px; font-weight: 400; color: var(--abu); letter-spacing: .05em; }
        .pr .nilai { font-size: 24px; font-weight: 700; color: var(--volt); font-variant-numeric: tabular-nums; } .pr .nilai small { margin-left: 4px; font-size: 11px; color: var(--abu); font-weight: 500; }
        .kosong { padding: 26px 16px; text-align: center; color: var(--abu); letter-spacing: .05em; font-size: 14px; }

        .rekor { display: grid; gap: 14px; grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr)); }
        .rek { padding: 18px; background: var(--panel); border: 1px solid var(--garis); }
        .rek .ikon { font-size: 26px; } .rek h3 { margin-top: 6px; font-size: 12px; letter-spacing: .18em; text-transform: uppercase; color: var(--abu); }
        .rek .besar { margin: 4px 0 10px; font-size: 34px; font-weight: 700; color: var(--volt); line-height: 1.1; }
        .rek .vs { font-weight: 600; line-height: 1.4; overflow-wrap: anywhere; } .rek .vs em { margin: 0 5px; font-style: normal; color: var(--abu); font-weight: 400; font-size: 13px; }
        .rek .skor { display: inline-block; margin-top: 6px; padding: 2px 10px; background: #222; font-weight: 700; font-variant-numeric: tabular-nums; }
        .rek .ket { margin-top: 6px; font-size: 12px; color: var(--abu); letter-spacing: .05em; }

        .h2h-pilih { display: grid; gap: 12px; grid-template-columns: 1fr auto 1fr; align-items: center; }
        .h2h-pilih select { width: 100%; padding: 13px 14px; background: var(--panel); color: #fff; border: 1px solid var(--garis); font: inherit; font-size: 15px; font-weight: 600; }
        .h2h-pilih select:focus { outline: 0; border-color: var(--volt); }
        .h2h-pilih .v { color: var(--abu); font-weight: 700; letter-spacing: .1em; }
        .h2h-hasil { margin-top: 16px; background: var(--panel); border: 1px solid var(--garis); }
        .h2h-skor { display: grid; grid-template-columns: 1fr auto 1fr; gap: 12px; align-items: center; padding: 22px 16px; text-align: center; }
        .h2h-skor .tm { font-size: 18px; font-weight: 700; overflow-wrap: anywhere; } .h2h-skor .tm.menang { color: var(--volt); }
        .h2h-skor .tm small { display: block; margin-top: 4px; font-size: 11px; color: var(--abu); letter-spacing: .14em; text-transform: uppercase; font-weight: 500; }
        .h2h-skor .tengah { font-size: 52px; font-weight: 700; line-height: 1; font-variant-numeric: tabular-nums; } .h2h-skor .tengah i { margin: 0 10px; color: var(--abu); font-style: normal; font-size: 34px; }
        .h2h-baris { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 12px; padding: 12px 16px; border-top: 1px solid #202020; align-items: center; }
        .h2h-baris .ket { font-size: 12px; color: var(--abu); letter-spacing: .05em; } .h2h-baris .sk { font-size: 20px; font-weight: 700; font-variant-numeric: tabular-nums; }
        .ulang { margin-top: 18px; } .ulang h3 { margin-bottom: 10px; font-size: 12px; letter-spacing: .18em; text-transform: uppercase; color: var(--abu); }
        .ulang button { margin: 0 8px 8px 0; padding: 8px 14px; background: var(--panel); border: 1px solid var(--garis); color: #ddd; font: inherit; font-size: 13px; font-weight: 600; cursor: pointer; }
        .ulang button:hover { border-color: var(--volt); color: var(--volt); }
        .kaki { margin-top: 40px; text-align: center; font-size: 12px; letter-spacing: .1em; color: var(--abu); }
        @media (max-width: 560px) { .h2h-pilih { grid-template-columns: 1fr; } .h2h-pilih .v { text-align: center; } .h2h-skor .tengah { font-size: 40px; } .angka-kartu b { font-size: 38px; } }
    </style>
</head>
<body>
<div class="wrap">
    <header class="kepala">
        <div class="merek">
            <div class="logo">DN</div>
            <div><h1>DN Roboco <span>2027</span></h1><p>Statistik</p></div>
        </div>
        <div class="kontrol">
            <a class="tab" href="{{ url('skor') }}">&larr; Layar skor</a>
            @foreach (['Robot Soccer' => 'Soccer', 'Robot Sumo' => 'Sumo'] as $k => $l)
                <a href="{{ url('statistik?kategori=' . urlencode($k)) }}" @class(['tab', 'aktif' => $k === $kategori])>{{ $l }}</a>
            @endforeach
        </div>
    </header>

    <section class="seksi">
        <h2>Ringkasan {{ $kategori }}</h2>
        <div class="ringkas">
            @foreach ($d['ringkas'] as $r)
                <div class="angka-kartu"><b>{{ $r['nilai'] }}</b><span>{{ $r['label'] }}</span></div>
            @endforeach
        </div>
    </section>

    <section class="seksi">
        <h2>Papan peringkat</h2>
        <div class="papan">
            @foreach ($d['papan'] as $p)
                @php
                    $naik = $p['naik'] ?? false;
                    $nilai = collect($p['baris'])->pluck('v');
                    $maks = max(1, (int) $nilai->max());
                    $min = (int) ($nilai->min() ?? 0);
                @endphp
                <div class="daftar-peringkat">
                    <h3>{{ $p['judul'] }}</h3>
                    @forelse ($p['baris'] as $b)
                        <div class="pr">
                            <div class="bar" style="width: {{ $naik ? round(100 * ($min + 1) / ($b['v'] + 1)) : round(100 * $b['v'] / $maks) }}%"></div>
                            <div class="medali">{{ $loop->iteration }}</div>
                            <div class="nama">{{ $b['nama'] }}<small>{{ $b['main'] }} laga</small></div>
                            <div class="nilai">{{ $b['v'] }}<small>{{ $p['satuan'] }}</small></div>
                        </div>
                    @empty
                        <div class="kosong">Belum ada laga selesai.</div>
                    @endforelse
                </div>
            @endforeach
        </div>
    </section>

    <section class="seksi">
        <h2>Rekor pertandingan</h2>
        @if (count($d['rekor']))
            <div class="rekor">
                @foreach ($d['rekor'] as $r)
                    <div class="rek">
                        <div class="ikon">{{ $r['ikon'] }}</div>
                        <h3>{{ $r['judul'] }}</h3>
                        <div class="besar">{{ $r['nilai'] }}</div>
                        <div class="vs">{{ $r['r']['a'] }}<em>vs</em>{{ $r['r']['b'] }}</div>
                        <span class="skor">{{ $r['r']['sa'] }} - {{ $r['r']['sb'] }}</span>
                        <div class="ket">{{ $r['r']['label'] ?? '' }}</div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="daftar-peringkat"><div class="kosong">Rekor muncul setelah ada pertandingan yang selesai.</div></div>
        @endif
    </section>

    <section class="seksi">
        <h2>Head-to-head</h2>
        @if (count($d['tim']) >= 2)
            <div class="h2h-pilih">
                <select id="timA" aria-label="Tim pertama"><option value="">Pilih tim pertama</option>@foreach ($d['tim'] as $t)<option value="{{ $t['id'] }}">{{ $t['nama'] }}</option>@endforeach</select>
                <span class="v">VS</span>
                <select id="timB" aria-label="Tim kedua"><option value="">Pilih tim kedua</option>@foreach ($d['tim'] as $t)<option value="{{ $t['id'] }}">{{ $t['nama'] }}</option>@endforeach</select>
            </div>
            <div class="h2h-hasil" id="h2hHasil" hidden></div>
            @if (count($d['ulang']))
                <div class="ulang">
                    <h3>Pernah bertemu lebih dari sekali</h3>
                    @foreach ($d['ulang'] as $g)
                        <button type="button" data-a="{{ $g[0]['ida'] }}" data-b="{{ $g[0]['idb'] }}">{{ $g[0]['a'] }} vs {{ $g[0]['b'] }} ({{ count($g) }}×)</button>
                    @endforeach
                </div>
            @endif
        @else
            <div class="daftar-peringkat"><div class="kosong">Pilih dua tim akan tersedia setelah ada dua tim yang sudah bertanding.</div></div>
        @endif
    </section>

    <div class="kaki">DN Roboco 2027 &middot; statistik dihitung dari pertandingan yang sudah selesai &middot; diperbarui otomatis</div>
</div>

<script>
(function () {
    var DATA = @json($d['h2h']);
    var NAMA = {}; @json($d['tim']).forEach(function (t) { NAMA[t.id] = t.nama; });
    var selA = document.getElementById('timA'), selB = document.getElementById('timB'), box = document.getElementById('h2hHasil');
    function el(tag, kelas, teks) { var e = document.createElement(tag); if (kelas) e.className = kelas; if (teks !== undefined) e.textContent = teks; return e; }

    function tampil() {
        if (!selA) return;
        var a = +selA.value, b = +selB.value;
        var u = new URL(location.href); a ? u.searchParams.set('a', a) : u.searchParams.delete('a'); b ? u.searchParams.set('b', b) : u.searchParams.delete('b'); history.replaceState(null, '', u);
        box.textContent = '';
        if (!a || !b) { box.hidden = true; return; }
        box.hidden = false;
        if (a === b) { box.appendChild(el('div', 'kosong', 'Pilih dua tim yang berbeda.')); return; }
        var laga = DATA.filter(function (r) { return (r.ida === a && r.idb === b) || (r.ida === b && r.idb === a); });
        if (!laga.length) { box.appendChild(el('div', 'kosong', 'Kedua tim belum pernah bertemu di turnamen ini.')); return; }

        var mA = 0, mB = 0, s = 0, gA = 0, gB = 0;
        laga.forEach(function (r) {
            var sa = r.ida === a ? r.sa : r.sb, sb = r.ida === a ? r.sb : r.sa; gA += sa; gB += sb;
            if (r.idmenang === a) mA++; else if (r.idmenang === b) mB++; else s++;
        });
        var kepala = el('div', 'h2h-skor');
        var ka = el('div', 'tm' + (mA > mB ? ' menang' : '')); ka.appendChild(document.createTextNode(NAMA[a])); ka.appendChild(el('small', null, gA + ' skor'));
        var kb = el('div', 'tm' + (mB > mA ? ' menang' : '')); kb.appendChild(document.createTextNode(NAMA[b])); kb.appendChild(el('small', null, gB + ' skor'));
        var t = el('div', 'tengah'); t.appendChild(document.createTextNode(mA)); t.appendChild(el('i', null, '–')); t.appendChild(document.createTextNode(mB));
        kepala.appendChild(ka); kepala.appendChild(t); kepala.appendChild(kb); box.appendChild(kepala);
        if (s) box.appendChild(el('div', 'kosong', s + ' pertemuan berakhir seri'));
        laga.forEach(function (r) {
            var row = el('div', 'h2h-baris');
            var kiri = el('div'); kiri.appendChild(el('div', null, r.a + ' vs ' + r.b));
            kiri.appendChild(el('div', 'ket', r.label + (r.tbp ? ' · ' + r.tbp : '') + (r.menang ? ' · menang: ' + r.menang : ' · seri')));
            row.appendChild(kiri); row.appendChild(el('div', 'sk', r.sa + ' - ' + r.sb)); box.appendChild(row);
        });
    }
    if (selA) {
        var q = new URLSearchParams(location.search);
        if (q.get('a')) selA.value = q.get('a'); if (q.get('b')) selB.value = q.get('b');
        selA.addEventListener('change', tampil); selB.addEventListener('change', tampil); tampil();
        document.querySelectorAll('.ulang button').forEach(function (b) { b.addEventListener('click', function () { selA.value = b.dataset.a; selB.value = b.dataset.b; tampil(); box.scrollIntoView({ behavior: 'smooth', block: 'center' }); }); });
    }
    setTimeout(function () { location.reload(); }, 60000);   // data diperbarui; pilihan head-to-head tetap lewat alamat
})();
</script>
</body>
</html>
