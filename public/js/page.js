// Khusus beranda: hitung mundur dan timeline
(() => {
// ===== PENGATURAN PANITIA =====
const EVENT_START = '2027-01-24T08:00:00+07:00';    // Waktu mulai main event (WIB)
// Jika tanggal diubah, ubah juga teks tanggal di index.html, register.html, dan js/register.js.

// Hitung mundur
const target = new Date(EVENT_START).getTime();
function tick() {
  const left = Math.max(0, Math.floor((target - Date.now()) / 1000));
  const values = { d: Math.floor(left / 86400), h: Math.floor(left / 3600) % 24, m: Math.floor(left / 60) % 60, s: left % 60 };
  for (const [unit, v] of Object.entries(values)) document.querySelector(`[data-unit="${unit}"]`).textContent = String(v).padStart(2, '0');
  if (!left) { document.getElementById('countLabel').textContent = 'Main event sudah dimulai'; clearInterval(timer); }
}
const timer = setInterval(tick, 1000);
tick();

// Status timeline berdasarkan tanggal hari ini (WIB)
const today = new Date().toLocaleDateString('en-CA', { timeZone: 'Asia/Jakarta' });
let nextMarked = false;
document.querySelectorAll('.tl').forEach(item => {
  const date = item.dataset.date;
  let text = '';
  if (date < today) text = 'Sudah lewat';
  else if (date === today) { text = 'Hari ini'; nextMarked = true; }
  else if (!nextMarked) { text = 'Agenda berikutnya'; nextMarked = true; }
  if (text) {
    const badge = document.createElement('span');
    badge.className = 'inline-block border-2 border-ink bg-white px-3 py-1 text-xs font-bold uppercase tracking-wider';
    badge.textContent = text;
    item.querySelector('.tl-status').append(badge);
  }
});

// Garis timeline terisi saat digulir
const list = document.getElementById('timelineList');
const progress = document.getElementById('progress');
function fillLine() {
  const r = list.getBoundingClientRect();
  const ratio = Math.min(1, Math.max(0, (window.innerHeight * 0.65 - r.top) / r.height));
  progress.style.height = (ratio * 100) + '%';
}
window.addEventListener('scroll', fillLine, { passive: true });
window.addEventListener('resize', fillLine);
fillLine();
})();


(() => {
        const widget = document.getElementById('contactWidget');
        const popup = document.getElementById('contactPopup');
        const toggle = document.getElementById('contactToggle');

        const setOpen = (open) => {
            popup.classList.toggle('hidden', !open);
            toggle.setAttribute('aria-expanded', open);
        };

        toggle.addEventListener('click', () => setOpen(popup.classList.contains('hidden')));
        document.getElementById('contactClose').addEventListener('click', () => setOpen(false));

        // Tutup saat klik di luar pop-up
        document.addEventListener('click', (e) => {
            if (!widget.contains(e.target)) setOpen(false);
        });

        // Tutup dengan tombol Esc
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') setOpen(false);
        });
    })();


    (() => {
        const tombol = document.getElementById('salinRekening');
        const status = document.getElementById('statusSalin');
        let timer;

        tombol.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(tombol.dataset.rekening);
                tombol.textContent = 'Tersalin';
                status.textContent = 'Nomor rekening ' + tombol.dataset.rekening + ' sudah disalin.';
            } catch (error) {
                window.getSelection().selectAllChildren(document.getElementById('noRekening'));
                status.textContent = 'Nomor sudah disorot. Salin secara manual.';
            }

            clearTimeout(timer);
            timer = setTimeout(() => {
                tombol.textContent = 'Salin nomor';
                status.textContent = '';
            }, 4000);
        });
    })();
