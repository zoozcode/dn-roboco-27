@extends('Template.template')

@section('content')
    <div class="surface bg-white border border-gray-200 rounded-2xl p-6 hover:shadow-md smooth">

        <h2 class="font-bold text-2xl  sm:text-4xl">Selamat Datang <span class="text-amber-500">{{ $pengguna->name }}</span>
        </h2>
    </div>

    <!-- STATISTICS & TARGET -->
    <section id="overview" class="grid grid-cols-1 xl:grid-cols-12 gap-6">

        <!-- LEFT -->
        <div class="xl:col-span-12 space-y-6">

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

                <!-- CUSTOMERS -->
                <a href="/pendaftar">
                    <div class="surface bg-white border border-gray-200 rounded-2xl p-6 hover:shadow-md smooth">

                        <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center mb-6">
                            <i data-lucide="users" class="w-5 h-5 text-gray-700"></i>
                        </div>

                        <p class="text-sm text-gray-500 mb-3">Total Pendaftar</p>

                        <div class="flex items-center justify-between gap-2">

                            <h2 class="text-2xl font-semibold tracking-tight text-main">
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

                    <div class="surface bg-white border border-gray-200 rounded-2xl p-6 hover:shadow-md smooth">

                        <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center mb-6">
                            <i data-lucide="user-pen" class="w-5 h-5 text-gray-700"></i>
                        </div>

                        <p class="text-sm text-gray-500 mb-3">Total Peserta</p>

                        <div class="flex items-center justify-between gap-2">

                            <h2 class="text-2xl font-semibold tracking-tight text-main">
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

                    <div class="surface bg-white border border-gray-200 rounded-2xl p-6 hover:shadow-md smooth">

                        <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center mb-6">
                            <i data-lucide="clipboard-pen-line" class="w-5 h-5 text-gray-700"></i>
                        </div>

                        <p class="text-sm text-gray-500 mb-3">Total Status Aproved</p>

                        <div class="flex items-center justify-between gap-2">

                            <h2 class="text-2xl font-semibold tracking-tight text-main">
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


<div class="surface relative overflow-hidden bg-white border border-gray-200 rounded-2xl p-7 hover:shadow-lg transition-all duration-300">

    <!-- Background Decoration -->
    <div class="absolute -right-10 -top-10 w-40 h-40 bg-orange-100 rounded-full opacity-50"></div>

    <div class="relative z-10">

        <!-- Header -->
        <div class="flex items-center justify-between mb-8">

            <div>
                <p class="text-base font-medium text-gray-500 mb-1">
                    Total Keuangan
                </p>

                <h3 class="text-lg font-semibold text-gray-800">
                    Ringkasan Pendapatan
                </h3>
            </div>

            <!-- Icon -->
            <div class="w-14 h-14 bg-orange-100 rounded-2xl flex items-center justify-center">
                <i data-lucide="wallet" class="w-7 h-7 text-orange-500"></i>
            </div>

        </div>

        <!-- Amount -->
        <div class="flex flex-wrap items-end justify-between gap-4">

            <div>
                <p class="text-sm text-gray-400 font-medium mb-2">
                    Total Dana Terkumpul
                </p>

                <h2 class="text-4xl md:text-5xl font-bold tracking-tight text-gray-900">
                    Rp {{ number_format($keuangan, 0, ',', '.') }}
                </h2>
            </div>

            <div class="flex items-center gap-2 bg-green-50 text-green-600 px-4 py-2 rounded-xl">
                <i data-lucide="trending-up" class="w-4 h-4"></i>
                <span class="text-sm font-semibold">Keuangan</span>
            </div>

        </div>

        <!-- Bottom Accent -->
        <div class="mt-7 h-1.5 w-full bg-gray-100 rounded-full overflow-hidden">
            <div class="h-full w-full bg-orange-400 rounded-full"></div>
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

        <!-- RIGHT -->
        {{-- <div class="xl:col-span-5">

            <!-- MONTHLY TARGET -->
            <div class="surface bg-white border border-gray-200 rounded-2xl p-5 sm:p-6 h-full flex flex-col">

                <div class="flex items-start justify-between">

                    <div>
                        <h2 class="text-lg font-semibold text-main">Monthly Target</h2>
                        <p class="text-sm text-gray-500 mt-1">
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

                    <p class="text-sm text-gray-500 text-center mt-8 leading-6 max-w-sm">
                        You earn <span class="font-medium text-main">$3287</span> today,
                        it's higher than last month. Keep up your good work!
                    </p>

                </div>

                <!-- TARGET STATS -->
                <div class="grid grid-cols-3 border-t border-gray-100 pt-5 mt-5">

                    <div class="text-center border-r border-gray-100 px-2">
                        <p class="text-sm text-gray-500 mb-2">Target</p>
                        <p class="font-semibold text-lg text-main">$20K
                            <span class="text-red-500 text-xs">↓</span>
                        </p>
                    </div>

                    <div class="text-center border-r border-gray-100 px-2">
                        <p class="text-sm text-gray-500 mb-2">Revenue</p>
                        <p class="font-semibold text-lg text-main">$70K
                            <span class="text-green-500 text-xs">↑</span>
                        </p>
                    </div>

                    <div class="text-center px-2">
                        <p class="text-sm text-gray-500 mb-2">Today</p>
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
@endsection
