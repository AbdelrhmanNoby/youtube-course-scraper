<!DOCTYPE html>
<html class="light" dir="rtl" lang="ar">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>YouTube Course Scraper | أداة جمع الدورات التعليمية</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet"/>
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-secondary-fixed": "#121b31",
                        "surface-tint": "#af2e20",
                        "on-error": "#ffffff",
                        "secondary-fixed-dim": "#bdc6e4",
                        "inverse-surface": "#2f3131",
                        "on-tertiary-fixed": "#0b1c33",
                        "secondary-fixed": "#dae2ff",
                        "secondary-container": "#d6dffe",
                        "on-secondary": "#ffffff",
                        "on-tertiary-container": "#fefcff",
                        "surface": "#f9f9f9",
                        "tertiary-fixed": "#d6e3ff",
                        "on-tertiary": "#ffffff",
                        "on-primary-fixed-variant": "#8d150a",
                        "outline": "#8d706c",
                        "primary-fixed": "#ffdad4",
                        "on-secondary-container": "#59627c",
                        "on-primary-fixed": "#410100",
                        "on-surface": "#1a1c1c",
                        "outline-variant": "#e1bfb9",
                        "error-container": "#ffdad6",
                        "background": "#f9f9f9",
                        "surface-container-highest": "#e2e2e2",
                        "primary": "#ac2c1e",
                        "on-primary-container": "#fffbff",
                        "on-background": "#1a1c1c",
                        "primary-fixed-dim": "#ffb4a8",
                        "on-primary": "#ffffff",
                        "on-surface-variant": "#59413d",
                        "surface-container-low": "#f3f3f3",
                        "inverse-primary": "#ffb4a8",
                        "on-error-container": "#93000a",
                        "tertiary-container": "#667591",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-high": "#e8e8e8",
                        "inverse-on-surface": "#f1f1f1",
                        "surface-container": "#eeeeee",
                        "on-secondary-fixed-variant": "#3d465f",
                        "on-tertiary-fixed-variant": "#384761",
                        "primary-container": "#ce4533",
                        "error": "#ba1a1a",
                        "tertiary": "#4d5c77",
                        "surface-variant": "#e2e2e2",
                        "surface-dim": "#dadada",
                        "secondary": "#555e78",
                        "surface-bright": "#f9f9f9",
                        "tertiary-fixed-dim": "#b8c7e6"
                    },
                    fontFamily: {
                        "headline": ["Cairo", "sans-serif"],
                        "body": ["Tajawal", "sans-serif"],
                        "label": ["Tajawal", "sans-serif"]
                    },
                    borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
                },
            },
        }
    </script>
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body class="bg-surface text-on-surface min-h-screen">
    <!-- TopNavBar -->
    <header class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-md docked full-width top-0 sticky z-50 shadow-sm dark:shadow-none">
        <nav class="flex items-center justify-start w-full px-6 py-4 max-w-7xl mx-auto">
            <!-- Brand Logo -->
            <div class="text-xl font-black text-[#ac2c1e] flex items-center gap-2 dir-ltr" style="direction: ltr;">
                <span class="material-symbols-outlined" data-icon="smart_display">smart_display</span>
                YouTube Course Scraper
            </div>
        </nav>
    </header>

    @yield('content')

    <!-- Footer -->
    <footer class="bg-[#f9f9f9] dark:bg-slate-950 full-width py-12 border-t border-slate-200 dark:border-slate-800 mt-10">
        <div class="max-w-7xl mx-auto px-8 flex flex-col md:flex-row-reverse justify-between items-center gap-6">
            <div class="text-lg font-bold text-slate-800 dark:text-slate-200">YouTube Course Scraper</div>
            <p class="text-slate-500 dark:text-slate-400 text-sm font-body">
                © 2026 YouTube Course Scraper. جميع الحقوق محفوظة
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/scraper.js') }}"></script>
</body>
</html>
