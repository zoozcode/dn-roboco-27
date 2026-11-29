// =========================
// ICONS
// =========================

lucide.createIcons();

// =========================
// SIDEBAR TOGGLE
// =========================

function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");

    if (window.innerWidth >= 1024) {
        // Desktop: mini sidebar
        document.body.classList.toggle("sidebar-collapsed");
    } else {
        // Mobile: drawer
        sidebar.classList.toggle("mobile-open");
        overlay.classList.toggle("hidden");
    }
}

// Close mobile sidebar

function closeMobileSidebar() {
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");

    sidebar.classList.remove("mobile-open");
    overlay.classList.add("hidden");
}

// Responsive resize

window.addEventListener("resize", () => {
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");

    if (window.innerWidth >= 1024) {
        sidebar.classList.remove("mobile-open");
        overlay.classList.add("hidden");
    } else {
        document.body.classList.remove("sidebar-collapsed");
    }
});

// =========================
// DASHBOARD SUBMENU
// =========================

function toggleDashboardMenu() {
    const submenu = document.getElementById("dashboardSubmenu");
    const arrow = document.getElementById("dashboardArrow");

    submenu.classList.toggle("hidden");
    arrow.classList.toggle("rotate-180");
}

// =========================
// DARK MODE
// =========================

function setTheme(isDark) {
    const html = document.documentElement;
    const icon = document.getElementById("themeIcon");

    if (isDark) {
        html.classList.add("dark");
        localStorage.setItem("theme", "dark");
    } else {
        html.classList.remove("dark");
        localStorage.setItem("theme", "light");
    }

    icon.setAttribute("data-lucide", isDark ? "sun" : "moon");

    lucide.createIcons();

    updateChartsTheme(isDark);
}

function toggleDarkMode() {
    const isDark = document.documentElement.classList.contains("dark");

    setTheme(!isDark);
}

// Load theme

(function loadTheme() {
    const isDark = localStorage.getItem("theme") === "dark";

    if (isDark) {
        document.documentElement.classList.add("dark");
    }

    const icon = document.getElementById("themeIcon");

    if (icon) {
        icon.setAttribute("data-lucide", isDark ? "sun" : "moon");
    }
})();

// =========================
// CHART THEME
// =========================

function updateChartsTheme(isDark) {
    const textColor = isDark ? "#98a2b3" : "#667085";
    const gridColor = isDark
        ? "rgba(255,255,255,0.08)"
        : "rgba(148,163,184,0.12)";

    Chart.defaults.color = textColor;

    Object.values(Chart.instances).forEach((chart) => {
        if (chart.options.scales) {
            Object.values(chart.options.scales).forEach((scale) => {
                if (scale.ticks) {
                    scale.ticks.color = textColor;
                }

                if (scale.grid) {
                    scale.grid.color = gridColor;
                }
            });
        }

        chart.update("none");
    });
}

// =========================
// CHART DEFAULT
// =========================

Chart.defaults.font.family = "Inter, system-ui, sans-serif";
Chart.defaults.color = "#98a2b3";

// =========================
// MONTHLY SALES CHART
// =========================

new Chart(document.getElementById("salesChart"), {
    type: "bar",

    data: {
        labels: [
            "Jan",
            "Feb",
            "Mar",
            "Apr",
            "May",
            "Jun",
            "Jul",
            "Aug",
            "Sep",
            "Oct",
            "Nov",
            "Dec",
        ],

        datasets: [
            {
                data: [
                    2.3, 3.1, 2.7, 3.9, 2.1, 1.7, 2.6, 2.7, 1.5, 0.8, 1.8, 1.2,
                ],

                backgroundColor: "#617cff",
                hoverBackgroundColor: "#465ff0",
                borderRadius: 8,
                barThickness: 16,
                maxBarThickness: 22,
            },
        ],
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        animation: {
            duration: 700,
            easing: "easeOutQuart",
        },

        plugins: {
            legend: {
                display: false,
            },

            tooltip: {
                callbacks: {
                    label: (context) => context.raw + "%",
                },
            },
        },

        scales: {
            y: {
                beginAtZero: true,
                max: 4.5,

                ticks: {
                    display: false,
                },

                grid: {
                    color: "rgba(148,163,184,0.12)",
                },

                border: {
                    display: false,
                },
            },

            x: {
                grid: {
                    display: false,
                },

                border: {
                    display: false,
                },

                ticks: {
                    maxRotation: 0,
                    minRotation: 0,
                },
            },
        },
    },
});

// =========================
// REVENUE CHART
// =========================

new Chart(document.getElementById("revenueChart"), {
    type: "line",

    data: {
        labels: ["1", "2", "3", "4", "5", "6", "7", "8"],

        datasets: [
            {
                data: [12, 18, 15, 25, 20, 32, 26, 38],

                borderColor: "#617cff",
                backgroundColor: "rgba(97,124,255,0.12)",
                fill: true,
                tension: 0.4,
                pointRadius: 0,
                borderWidth: 2,
            },
        ],
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: {
                display: false,
            },
            tooltip: {
                enabled: false,
            },
        },

        scales: {
            x: {
                display: false,
            },
            y: {
                display: false,
            },
        },
    },
});

// =========================
// ORDERS CHART
// =========================

new Chart(document.getElementById("ordersChart"), {
    type: "bar",

    data: {
        labels: ["1", "2", "3", "4", "5", "6", "7"],

        datasets: [
            {
                data: [12, 18, 14, 24, 16, 28, 20],

                backgroundColor: "#617cff",
                borderRadius: 4,
                barThickness: 8,
            },
        ],
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: {
                display: false,
            },
            tooltip: {
                enabled: false,
            },
        },

        scales: {
            x: {
                display: false,
            },
            y: {
                display: false,
            },
        },
    },
});

// =========================
// VISITORS CHART
// =========================

new Chart(document.getElementById("visitorsChart"), {
    type: "line",

    data: {
        labels: ["1", "2", "3", "4", "5", "6", "7"],

        datasets: [
            {
                data: [20, 15, 25, 18, 35, 26, 40],

                borderColor: "#617cff",
                fill: true,
                backgroundColor: "rgba(97,124,255,0.10)",
                tension: 0.4,
                pointRadius: 0,
                borderWidth: 2,
            },
        ],
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: {
                display: false,
            },
            tooltip: {
                enabled: false,
            },
        },

        scales: {
            x: {
                display: false,
            },
            y: {
                display: false,
            },
        },
    },
});

// Apply saved chart theme after charts initialize

updateChartsTheme(document.documentElement.classList.contains("dark"));

// Load dark mode before rendering
if (localStorage.getItem("theme") === "dark") {
    document.documentElement.classList.add("dark");
}

tailwind.config = {
    darkMode: "class",
};

const currentPath = window.location.pathname;
const menuItems = document.querySelectorAll(".menu-item");

menuItems.forEach((item) => {
    const href = item.getAttribute("href");

    // Aktifkan Dashboard jika URL masih '/' (halaman pertama dibuka)
    const isDashboardRoot = href === "/dashboard" && currentPath === "/";

    if (
        isDashboardRoot ||
        href === currentPath ||
        currentPath.startsWith(href + "/")
    ) {
        item.classList.add("bg-amber-500", "text-white");
    }
});
