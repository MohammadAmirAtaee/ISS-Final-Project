<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $title ?? 'پنل مدیریت | راهنمای معاملات عروج' }}</title>

    {{-- Fonts --}}
    <link rel="stylesheet" href="{{ asset('assets/fonts/fonts.css') }}" />

    {{-- Icons --}}
    <link rel="stylesheet" href="{{ asset('assets/fontawesome/css/all.min.css') }}" />

    {{-- Favicon --}}
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon" />

    {{-- Dashboard CSS --}}
    <link rel="stylesheet"
        href="{{ asset('admin-dashboard/assets/styles/register-documents.css') }}?v={{ filemtime(public_path('admin-dashboard/assets/styles/register-documents.css')) }}">
    <link rel="stylesheet" href="{{ asset('admin-dashboard/assets/styles/dashboard.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin-dashboard/assets/styles/admin-settings.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin-dashboard/assets/styles/register.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin-dashboard/assets/styles/responsive.css') }}" />

    @vite(['resources/js/app.js'])

    @stack('styles')
</head>

<body>
    <div class="app">

        @php
            $active = match (true) {
                // نمای کلی
                request()->routeIs('admin.dashboard') => 'overview',

                // املاک
                request()->routeIs('admin.properties.*') => 'properties',

                // معاملات
                request()->routeIs('admin.transactions.purchase') => 'purchase',
                request()->routeIs('admin.transactions.sales') => 'sales',
                request()->routeIs('admin.transactions.rent') => 'rent',
                request()->routeIs('admin.transactions.bail') => 'bail',

                // مالی
                request()->routeIs('admin.expenses') => 'expenses',
                request()->routeIs('admin.income') => 'income',

                // اسناد
                request()->routeIs('admin.documents.*') => 'documents',

                // آمار
                request()->routeIs('admin.statistics') => 'statistics',

                // تنظیمات
                request()->routeIs('admin.settings') => 'settings',

                // بکاپ
                request()->routeIs('admin.backup') => 'backup',

                default => '',
            };
        @endphp

        {{-- Sidebar — فقط یک بار --}}
        <x-admin.sidebar :active="$active" />

        {{-- Main Content --}}
        <main class="main-content" id="mainContent">
            {{-- Header --}}
            <x-admin.header />

            {{-- Page Content --}}
            {{ $slot }}
        </main>
    </div>

    <script>
        // دارک‌مود — ذخیره در LocalStorage
        (function() {
            const themeToggle = document.getElementById('themeToggle');
            const savedTheme = localStorage.getItem('theme');

            if (savedTheme === 'dark') {
                document.body.classList.add('dark-mode');
            }

            if (themeToggle) {
                themeToggle.addEventListener('click', function() {
                    document.body.classList.toggle('dark-mode');
                    const isDark = document.body.classList.contains('dark-mode');
                    localStorage.setItem('theme', isDark ? 'dark' : 'light');

                    const icon = this.querySelector('i');
                    if (icon) {
                        icon.className = isDark ? 'fas fa-sun' : 'fas fa-moon';
                    }
                });
            }
        })();

        // تاریخ شمسی
        (function() {
            const dateEl = document.getElementById('currentDate');
            if (dateEl) {
                const now = new Date();
                const options = { year: 'numeric', month: '2-digit', day: '2-digit' };
                dateEl.textContent = new Intl.DateTimeFormat('fa-IR', options).format(now);
            }
        })();
    </script>
</body>

</html>
