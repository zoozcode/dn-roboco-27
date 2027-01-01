<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DN ROBOCO 2027</title>
    <link rel="icon" type="image/x-icon" href="image/logo_dn-roboco.png">
    <link rel="stylesheet" href="../css/template.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


</head>

<body class="bg-[#f5f7fa] text-[#101828]">

    <div class="flex min-h-screen overflow-x-hidden">

        <!-- MOBILE OVERLAY -->
        <div id="overlay" onclick="closeMobileSidebar()" class="fixed inset-0 z-40 bg-black/40 hidden lg:hidden">
        </div>

        <!-- =========================
         SIDEBAR
    ========================= -->

        <aside id="sidebar"
            class="surface bg-white border-r border-gray-200 h-screen flex flex-col overflow-y-auto sticky">

            <!-- LOGO -->
            <div class="logo-container h-[88px] px-6 flex items-center gap-3 shrink-0 smooth">

                <div>
                    <img src="../image/logo_dn-roboco.png" alt="Profile"
                        class="w-16 h-16 sm:w-16 sm:h-16 rounded-full object-contain">
                </div>

                <span class="sidebar-text text-[22px] font-semibold tracking-tight text-main whitespace-nowrap">
                    Admin
                </span>

            </div>

            <!-- NAVIGATION -->
            {{-- <nav class="sidebar-nav px-5 pb-5 flex-1 mt-6"> --}}
            <nav class="sidebar-nav px-5 pb-5 flex-1 mt-2 flex flex-col">


                {{-- <!-- Dashboard -->
                <button onclick="toggleDashboardMenu()" data-tooltip="Dashboard"
                    class="menu-active menu-item w-full flex items-center gap-3 px-4 py-3 rounded-xl smooth">

                    <i data-lucide="layout-dashboard" class="w-5 h-5 shrink-0"></i>

                    <span class="sidebar-text text-sm font-medium whitespace-nowrap">
                        <a href="/dashboard"> Dashboard</a>
                    </span>


                </button>
 --}}


                <!-- Others -->

                <p class="sidebar-label text-[11px] font-medium text-gray-400 tracking-wider uppercase mb-4">
                    Menu
                </p>
                <div class="space-y-6">

                    <a href="/dashboard"
                        class="menu-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm sm:text-lg font-semibold smooth hover:bg-amber-500 hover:text-white {{ request()->is('dashboard*') ? 'bg-amber-500 text-white' : '' }}">
                        <i data-lucide="layout-dashboard" class="w-5 h-5 shrink-0"></i>
                        <span class="sidebar-text whitespace-nowrap"> Dashboard</span>
                    </a>

                    <a href="/pendaftar"
                        class="menu-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm sm:text-lg font-semibold smooth hover:bg-amber-500 hover:text-white {{ request()->is('pendaftar*') ? 'bg-amber-500 text-white' : '' }}">
                        <i data-lucide="users" class="w-5 h-5 shrink-0"></i>
                        <span class="sidebar-text whitespace-nowrap"> Pendaftar</span>
                    </a>
                    <a href="/peserta"
                        class="menu-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm sm:text-lg font-semibold smooth hover:bg-amber-500 hover:text-white {{ request()->is('peserta*') ? 'bg-amber-500 text-white' : '' }}">
                        <i data-lucide="user-pen" class="w-5 h-5 shrink-0"></i>
                        <span class="sidebar-text whitespace-nowrap"> Peserta</span>
                    </a>
                    <a href="/status"
                        class="menu-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm sm:text-lg font-semibold smooth hover:bg-amber-500 hover:text-white {{ request()->is('status*') ? 'bg-amber-500 text-white' : '' }}">
                        <i data-lucide="clipboard-pen-line" class="w-5 h-5 shrink-0"></i>
                        <span class="sidebar-text whitespace-nowrap"> Status</span>
                    </a>

                    <p class="sidebar-label text-[11px] font-medium text-gray-400 tracking-wider uppercase mb-4">
                        Pertandingan
                    </p>

                    <a href="/akun-wasit"
                        class="menu-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm sm:text-lg font-semibold smooth hover:bg-amber-500 hover:text-white {{ request()->is('akun-wasit*') ? 'bg-amber-500 text-white' : '' }}">
                        <i data-lucide="user-round-plus" class="w-5 h-5 shrink-0"></i>
                        <span class="sidebar-text whitespace-nowrap"> Akun wasit</span>
                    </a>
                    <a href="/grup"
                        class="menu-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm sm:text-lg font-semibold smooth hover:bg-amber-500 hover:text-white {{ request()->is('grup*') ? 'bg-amber-500 text-white' : '' }}">
                        <i data-lucide="proportions" class="w-5 h-5 shrink-0"></i>
                        <span class="sidebar-text whitespace-nowrap"> Grup</span>
                    </a>
                    <a href="/penugasan"
                        class="menu-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm sm:text-lg font-semibold smooth hover:bg-amber-500 hover:text-white {{ request()->is('penugasan*') ? 'bg-amber-500 text-white' : '' }}">
                        <i data-lucide="megaphone" class="w-5 h-5 shrink-0"></i>
                        <span class="sidebar-text whitespace-nowrap"> Penugasan</span>
                    </a>
                    <a href="/klasemen"
                        class="menu-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm sm:text-lg font-semibold smooth hover:bg-amber-500 hover:text-white {{ request()->is('klasemen*') ? 'bg-amber-500 text-white' : '' }}">
                        <i data-lucide="medal" class="w-5 h-5 shrink-0"></i>
                        <span class="sidebar-text whitespace-nowrap"> Klasemen</span>
                    </a>
                    <a href="/babak-gugur"
                        class="menu-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm sm:text-lg font-semibold smooth hover:bg-amber-500 hover:text-white {{ request()->is('babak-gugur*') ? 'bg-amber-500 text-white' : '' }}">
                        <i data-lucide="trophy" class="w-5 h-5 shrink-0"></i>
                        <span class="sidebar-text whitespace-nowrap"> Babak gugur</span>
                    </a>
                    <a href="/koreksi"
                        class="menu-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm sm:text-lg font-semibold smooth hover:bg-amber-500 hover:text-white {{ request()->is('koreksi*') ? 'bg-amber-500 text-white' : '' }}">
                        <i data-lucide="arrow-left-right" class="w-5 h-5 shrink-0"></i>
                        <span class="sidebar-text whitespace-nowrap"> Koreksi</span>
                    </a>
                    <a href="/penentu"
                        class="menu-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm sm:text-lg font-semibold smooth hover:bg-amber-500 hover:text-white {{ request()->is('penentu*') ? 'bg-amber-500 text-white' : '' }}">
                        <i data-lucide="arrow-left-right" class="w-5 h-5 shrink-0"></i>
                        <span class="sidebar-text whitespace-nowrap"> Penentu</span>
                    </a>



                </div>

                <!-- LOGOUT DI BAWAH -->
                <div class="mt-auto pt-4 border-t border-gray-200">

                    <a href="/logout" id="btnLogout"
                        class="menu-item flex items-center gap-3 px-4 py-3 rounded-xl text-sm sm:text-lg font-semibold smooth hover:bg-red-50 hover:text-red-500">

                        <i data-lucide="log-out" class="w-5 h-5 shrink-0 text-red-600"></i>

                        <span class="sidebar-text whitespace-nowrap text-red-600">
                            Logout
                        </span>

                    </a>

                </div>

            </nav>


        </aside>

        <!-- =========================
         MAIN CONTENT
    ========================= -->

        <main class="min-w-0 flex-1 ml-[290px] transition-all duration-300">

            <!-- TOPBAR -->
            <header
                class="surface sticky top-0 z-30 bg-white border-b border-gray-200 h-[88px] px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">

                <!-- LEFT -->
                <div class="flex items-center gap-4 min-w-0">

                    <!-- HAMBURGER -->
                    <button onclick="toggleSidebar()"
                        class="surface smooth border border-gray-200 w-11 h-11 rounded-xl flex items-center justify-center hover:bg-gray-50 shrink-0">

                        <i data-lucide="sliders-horizontal" class="w-5 h-5 text-gray-500"></i>
                    </button>



                </div>

                <!-- RIGHT -->
                <div class="flex items-center gap-2 sm:gap-4 shrink-0">

                    <!-- DARK MODE -->
                    <button onclick="toggleDarkMode()"
                        class="surface smooth border border-gray-200 w-11 h-11 rounded-xl flex items-center justify-center hover:bg-gray-50">

                        <i id="themeIcon" data-lucide="moon" class="w-5 h-5 text-gray-500"></i>
                    </button>





                </div>

            </header>

            <!-- =========================
             DASHBOARD
        ========================= -->

            <div class="p-4 sm:p-6 lg:p-8 space-y-6">

                <!-- MOBILE SEARCH -->
                {{-- <div class="relative sm:hidden">

                    <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>

                    <input type="text" placeholder="Search..."
                        class="w-full h-11 bg-white border border-gray-200 rounded-xl pl-12 pr-4 text-sm outline-none focus:ring-2 focus:ring-indigo-100">

                </div> --}}





                @yield('content')
            </div>

        </main>

    </div>



</body>
<script src="../js/template.js"></script>


<script>
    document.getElementById('btnLogout').addEventListener('click', function(e) {
        e.preventDefault(); // tahan dulu, jangan langsung logout
        const url = this.href;

        Swal.fire({
            title: 'Yakin ingin logout?',
            text: 'Sesi Anda akan diakhiri.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, logout',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            reverseButtons: true,
            heightAuto: false // mencegah layout bergeser saat alert muncul
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    });
</script>

</html>
