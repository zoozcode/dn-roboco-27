@extends('Template.template')

@section('content')
   <div
    class="relative isolate overflow-hidden flex items-center min-h-[180px] sm:min-h-[240px] rounded-3xl bg-amber-600 bg-gradient-to-br from-amber-500 via-amber-600 to-orange-700 p-6 sm:p-10 text-white shadow-xl shadow-amber-600/30 hover:-translate-y-1 transition-all duration-300">

    <!-- Dekorasi -->
    <div class="absolute -z-10 -right-16 -top-16 w-72 h-72 rounded-full bg-white/10"></div>
    <div class="absolute -z-10 -right-4 top-16 w-52 h-52 rounded-full border-[28px] border-white/10"></div>

    <div class="min-w-0">
        <h2 class="font-extrabold tracking-tight text-3xl sm:text-5xl leading-tight">
            Selamat Datang <span class="text-amber-200">{{ $pengguna->name }}!</span>
        </h2>
        <p class="text-sm sm:text-lg text-white/80 mt-3 max-w-2xl">
            Pusat kendali DN ROBOCO 2027. Kelola pendaftar, peserta, dan pertandingan dengan mudah.
        </p>
    </div>
</div>

    <!-- STATISTICS & TARGET -->
    <section id="overview" class="grid grid-cols-1 xl:grid-cols-12 gap-6">

        <!-- LEFT -->
        <div class="xl:col-span-12 space-y-6">

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

                <!-- CUSTOMERS -->
                <a href="/pendaftar">
                    <div class="surface bg-rose-500 border border-gray-200 rounded-2xl p-6 hover:shadow-md smooth">

                        <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center mb-6">
                            <i data-lucide="users" class="w-5 h-5 text-gray-700"></i>
                        </div>

                        <p class="text-sm text-white mb-3">Total Pendaftar</p>

                        <div class="flex items-center justify-between gap-2">

                            <h2 class="text-5xl text-white font-semibold tracking-tight text-main">
                                {{ $registrasi }}
                            </h2>

                            @if ($persenPendaftar >= 0)
                                <span class="bg-green-50 text-green-600 text-xs font-medium px-2.5 py-1 rounded-lg">
                                    ↑ {{ $persenPendaftar }}%
                                </span>
                            @else
                                <span class="bg-red-50 text-red-600 text-xs font-medium px-2.5 py-1 rounded-lg">
                                    ↓ {{ abs($persenPendaftar) }}%
                                </span>
                            @endif

                        </div>
                    </div>
                </a>

                <!-- ORDERS -->
                <a href="/peserta">

                    <div class="surface bg-teal-500 border border-gray-200 rounded-2xl p-6 hover:shadow-md smooth">

                        <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center mb-6">
                            <i data-lucide="user-pen" class="w-5 h-5 text-gray-700"></i>
                        </div>

                        <p class="text-sm text-white mb-3">Total Peserta</p>

                        <div class="flex items-center justify-between gap-2">

                            <h2 class="text-5xl text-white font-semibold tracking-tight text-main">
                                {{ $peserta }}
                            </h2>

                            @if ($persenPeserta >= 0)
                                <span class="bg-green-50 text-green-600 text-xs font-medium px-2.5 py-1 rounded-lg">
                                    ↑ {{ $persenPeserta }}%
                                </span>
                            @else
                                <span class="bg-red-50 text-red-600 text-xs font-medium px-2.5 py-1 rounded-lg">
                                    ↓ {{ abs($persenPeserta) }}%
                                </span>
                            @endif

                        </div>
                    </div>
                </a>

                {{-- status --}}
                <a href="/status">

                    <div class="surface bg-green-500 border border-gray-200 rounded-2xl p-6 hover:shadow-md smooth">

                        <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center mb-6">
                            <i data-lucide="clipboard-pen-line" class="w-5 h-5 text-gray-700"></i>
                        </div>

                        <p class="text-sm text-white mb-3">Total Status Aproved</p>

                        <div class="flex items-center justify-between gap-2">

                            <h2 class="text-5xl text-white font-semibold tracking-tight text-main">
                                {{ $status }}
                            </h2>

                            @if ($persenStatus >= 0)
                                <span class="bg-green-50 text-green-600 text-xs font-medium px-2.5 py-1 rounded-lg">
                                    ↑ {{ $persenStatus }}%
                                </span>
                            @else
                                <span class="bg-red-50 text-red-600 text-xs font-medium px-2.5 py-1 rounded-lg">
                                    ↓ {{ abs($persenStatus) }}%
                                </span>
                            @endif

                        </div>
                    </div>
                </a>

                {{-- keuangan --}}



            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="surface bg-white border border-gray-200 rounded-2xl p-5 sm:p-7">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">Trafik Keuangan</h3>
                            <p class="text-sm text-gray-400">30 hari terakhir, per 5 hari</p>
                        </div>
                        <div class="flex gap-4 text-sm text-gray-500">
                            <span class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-orange-400"></span> 30 hari ini
                            </span>
                            <span class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-cyan-400"></span> 30 hari sebelumnya
                            </span>
                        </div>
                    </div>

                    <div class="relative h-[280px] sm:h-[340px]">
                        <canvas id="keuanganChart"></canvas>
                    </div>
                </div>


                <div
                    class="[container-type:inline-size] relative isolate overflow-hidden grid grid-rows-[auto_1fr_auto] gap-5 min-h-[300px] xl:min-h-[340px] rounded-3xl bg-amber-600 bg-gradient-to-br from-amber-500 via-amber-600 to-orange-700 p-5 sm:p-7 xl:p-9 text-white shadow-xl shadow-amber-600/30 hover:-translate-y-1 transition-all duration-300">

                    <!-- Dekorasi -->
                    <div class="absolute -z-10 -right-16 -top-16 w-64 h-64 rounded-full bg-white/10"></div>
                    <div class="absolute -z-10 -right-4 top-24 w-44 h-44 rounded-full border-[24px] border-white/10"></div>

                    <!-- Atas -->
                    <div class="grid grid-cols-[auto_1fr_auto] items-center gap-3">
                        <img src="../image/logo_dn-roboco.png" alt="DN ROBOCO"
                            class="w-[clamp(2.75rem,15cqw,5rem)] aspect-square rounded-full object-contain bg-white p-1.5 shadow-lg">
                        <div class="min-w-0">
                            <h3 class="text-[clamp(1rem,6cqw,1.875rem)] leading-tight font-extrabold tracking-tight">DN
                                ROBOCO 2027</h3>
                            <p class="text-[clamp(0.75rem,3.5cqw,1rem)] text-white/75">Ringkasan Pendapatan</p>
                        </div>
                        <i data-lucide="wallet" class="w-[clamp(1.5rem,8cqw,2.5rem)] h-auto text-white/80"></i>
                    </div>

                    <!-- Nominal -->
                    <div class="grid content-center">
                        <p class="text-[clamp(0.875rem,4.5cqw,1.25rem)] text-white/80 mb-1">Total Dana Terkumpul</p>
                        <h2
                            class="text-[clamp(1.75rem,11cqw,3.75rem)] leading-tight font-black tracking-tight drop-shadow-md">
                            Rp {{ number_format($keuangan, 0, ',', '.') }}
                        </h2>
                    </div>

                    <!-- Bawah -->
                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-2xl bg-white/15 px-3 sm:px-5 py-3">
                            <p class="text-[clamp(0.7rem,3.2cqw,0.875rem)] text-white/75">Tim Approved</p>
                            <p class="text-[clamp(0.875rem,6cqw,1.875rem)] font-bold whitespace-nowrap">{{ $status }}
                            </p>
                        </div>
                        <div class="rounded-2xl bg-white/15 px-3 sm:px-5 py-3">
                            <p class="text-[clamp(0.7rem,3.2cqw,0.875rem)] text-white/75">Biaya per Tim</p>
                            <p class="text-[clamp(0.875rem,6cqw,1.875rem)] font-bold whitespace-nowrap">Rp 100.008</p>
                        </div>
                    </div>
                </div>
                <!-- MONTHLY SALES -->
                {{-- <div id="analytics" class="surface bg-white border border-gray-200 rounded-2xl p-5 sm:p-6">

                <div class="flex items-center justify-between mb-7">

                    <div>
                        <h2 class="font-semibold text-lg text-main">Monthly Sales</h2>
                        <p class="text-sm text-gray-400 mt-1">Sales overview for this year</p>
                    </div>

                    <button class="text-gray-400 hover:text-gray-700 smooth">
                        <i data-lucide="more-horizontal" class="w-5 h-5"></i>
                    </button>

                </div>

                <div class="relative h-[260px] sm:h-[300px]">
                    <canvas id="salesChart"></canvas>
                </div>

            </div> --}}
            </div>
        </div>

        <!-- RIGHT -->
        {{-- <div class="xl:col-span-5">

            <!-- MONTHLY TARGET -->
            <div class="surface bg-white border border-gray-200 rounded-2xl p-5 sm:p-6 h-full flex flex-col">

                <div class="flex items-start justify-between">

                    <div>
                        <h2 class="text-lg font-semibold text-main">Monthly Target</h2>
                        <p class="text-sm text-white mt-1">
                            Target you've set for each month
                        </p>
                    </div>

                    <button class="text-gray-400 hover:text-gray-700 smooth">
                        <i data-lucide="more-horizontal" class="w-5 h-5"></i>
                    </button>

                </div>

                <!-- GAUGE -->
                <div class="flex-1 flex flex-col items-center justify-center min-h-[280px]">

                    <div class="relative w-full max-w-[330px] aspect-[2/1] mt-5">

                        <svg viewBox="0 0 300 160" class="w-full h-full overflow-visible">

                            <path d="M 20 145 A 130 130 0 0 1 280 145" fill="none" stroke="#eaecf0" stroke-width="13"
                                stroke-linecap="round" />

                            <path d="M 20 145 A 130 130 0 0 1 280 145" fill="none" stroke="#617cff" stroke-width="13"
                                stroke-linecap="round" stroke-dasharray="408" stroke-dashoffset="100" />

                        </svg>

                        <div class="absolute inset-0 flex flex-col items-center justify-end pb-2">

                            <h2 class="text-4xl sm:text-5xl font-semibold tracking-tight text-main">
                                75.55%
                            </h2>

                            <span class="mt-3 px-3 py-1 rounded-full bg-green-50 text-green-600 text-xs font-medium">
                                +10%
                            </span>

                        </div>

                    </div>

                    <p class="text-sm text-white text-center mt-8 leading-6 max-w-sm">
                        You earn <span class="font-medium text-main">$3287</span> today,
                        it's higher than last month. Keep up your good work!
                    </p>

                </div>

                <!-- TARGET STATS -->
                <div class="grid grid-cols-3 border-t border-gray-100 pt-5 mt-5">

                    <div class="text-center border-r border-gray-100 px-2">
                        <p class="text-sm text-white mb-2">Target</p>
                        <p class="font-semibold text-lg text-main">$20K
                            <span class="text-red-500 text-xs">↓</span>
                        </p>
                    </div>

                    <div class="text-center border-r border-gray-100 px-2">
                        <p class="text-sm text-white mb-2">Revenue</p>
                        <p class="font-semibold text-lg text-main">$70K
                            <span class="text-green-500 text-xs">↑</span>
                        </p>
                    </div>

                    <div class="text-center px-2">
                        <p class="text-sm text-white mb-2">Today</p>
                        <p class="font-semibold text-lg text-main">$30K
                            <span class="text-green-500 text-xs">↑</span>
                        </p>
                    </div>

                </div>

            </div>

        </div> --}}




    </section>

    <!-- EXTRA STATISTICS -->
    {{-- <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">

        <!-- REVENUE -->
        <div class="surface bg-white border border-gray-200 rounded-2xl p-6">

            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-main">Total Revenue</h3>
                <i data-lucide="wallet" class="w-5 h-5 text-indigo-500"></i>
            </div>

            <h2 class="text-3xl font-semibold text-main">$70,245</h2>
            <p class="text-sm text-green-500 mt-2">↑ 12.8% from last month</p>

            <div class="h-24 mt-4">
                <canvas id="revenueChart"></canvas>
            </div>

        </div>

        <!-- ORDERS -->
        <div class="surface bg-white border border-gray-200 rounded-2xl p-6">

            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-main">Orders Overview</h3>
                <i data-lucide="shopping-cart" class="w-5 h-5 text-indigo-500"></i>
            </div>

            <h2 class="text-3xl font-semibold text-main">1,254</h2>
            <p class="text-sm text-green-500 mt-2">↑ 8.2% from last month</p>

            <div class="h-24 mt-4">
                <canvas id="ordersChart"></canvas>
            </div>

        </div>

        <!-- VISITORS -->
        <div class="surface bg-white border border-gray-200 rounded-2xl p-6">

            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-main">Visitors</h3>
                <i data-lucide="eye" class="w-5 h-5 text-indigo-500"></i>
            </div>

            <h2 class="text-3xl font-semibold text-main">24,892</h2>
            <p class="text-sm text-green-500 mt-2">↑ 15.4% from last month</p>

            <div class="h-24 mt-4">
                <canvas id="visitorsChart"></canvas>
            </div>

        </div>

    </section> --}}

    <script>
        (() => {
            const labels = @json($trafikLabels);
            const sekarang = @json($trafikSekarang);
            const sebelumnya = @json($trafikSebelumnya);

            const rupiah = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                notation: 'compact',
                maximumFractionDigits: 1
            });

            // gradasi vertikal
            const gradasi = (atas, bawah) => ({
                chart
            }) => {
                const {
                    ctx,
                    chartArea
                } = chart;
                if (!chartArea) return atas;
                const g = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                g.addColorStop(0, atas);
                g.addColorStop(1, bawah);
                return g;
            };

            // garis putus-putus, titik, dan label nominal
            const hiasan = {
                id: 'hiasan',
                afterDatasetsDraw(chart) {
                    const {
                        ctx,
                        chartArea
                    } = chart;

                    chart.getDatasetMeta(0).data.forEach((titik, i) => {
                        ctx.save();

                        ctx.beginPath();
                        ctx.setLineDash([6, 5]);
                        ctx.strokeStyle = 'rgba(255,255,255,.7)';
                        ctx.moveTo(titik.x, titik.y + 6);
                        ctx.lineTo(titik.x, chartArea.bottom);
                        ctx.stroke();
                        ctx.setLineDash([]);

                        ctx.beginPath();
                        ctx.arc(titik.x, titik.y, 5, 0, Math.PI * 2);
                        ctx.fillStyle = '#4b5575';
                        ctx.strokeStyle = '#fff';
                        ctx.lineWidth = 3;
                        ctx.fill();
                        ctx.stroke();

                        const teks = rupiah.format(sekarang[i]);
                        ctx.font = '600 11px sans-serif';
                        const w = ctx.measureText(teks).width + 16;
                        const x = Math.min(Math.max(titik.x - w / 2, 0), chart.width - w);
                        const y = titik.y - 34;

                        ctx.fillStyle = '#4b5575';
                        ctx.beginPath();
                        ctx.roundRect(x, y, w, 22, 11);
                        ctx.fill();

                        ctx.beginPath();
                        ctx.moveTo(titik.x - 5, y + 21);
                        ctx.lineTo(titik.x + 5, y + 21);
                        ctx.lineTo(titik.x, y + 27);
                        ctx.fill();

                        ctx.fillStyle = '#fff';
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';
                        ctx.fillText(teks, x + w / 2, y + 11);

                        ctx.restore();
                    });
                }
            };

            new Chart(document.getElementById('keuanganChart'), {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                            label: '30 hari ini',
                            data: sekarang,
                            order: 1, // digambar paling depan
                            backgroundColor: gradasi('rgba(251,180,40,.95)', 'rgba(195,30,190,.9)')
                        },
                        {
                            label: '30 hari sebelumnya',
                            data: sebelumnya,
                            order: 2,
                            backgroundColor: gradasi('rgba(0,220,255,.95)', 'rgba(40,100,190,.9)')
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: {
                            top: 30,
                            right: 8
                        }
                    },
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    elements: {
                        line: {
                            fill: true,
                            cubicInterpolationMode: 'monotone',
                            borderColor: 'rgba(255,255,255,.85)',
                            borderWidth: 3
                        },
                        point: {
                            radius: 0,
                            hoverRadius: 6
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: c => `${c.dataset.label}: Rp ${c.raw.toLocaleString('id-ID')}`
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            border: {
                                display: false
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grace: '10%',
                            border: {
                                display: false
                            },
                            ticks: {
                                maxTicksLimit: 4,
                                callback: v => rupiah.format(v)
                            }
                        }
                    }
                },
                plugins: [hiasan]
            });
        })();
    </script>
@endsection
