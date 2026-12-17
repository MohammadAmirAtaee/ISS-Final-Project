@php(config(['brand' => app(\App\Services\SiteSettings::class)->all()]))
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? config('brand.brand_name') }}</title>

    {{-- Fonts --}}
    <link rel="stylesheet" href="{{ asset('assets/fonts/fonts.css') }}" />

    {{-- Icons --}}
    <link rel="stylesheet" href="{{ asset('assets/fontawesome/css/all.min.css') }}" />

    {{-- Favicon --}}
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    {{-- CSS عمومی --}}
    <link rel="stylesheet" href="{{ asset("home/assets/styles/main.css") }}?v={{asset("home/assets/styles/main.css") }}" />

    {{-- Livewire 4 --}}
    @livewireStyles
    <style>
        .public-toast {
            position: fixed;
            z-index: 9999;
            top: 24px;
            left: 50%;
            display: flex;
            align-items: center;
            gap: 10px;
            max-width: calc(100% - 32px);
            padding: 14px 20px;
            color: #fff;
            background: #b42318;
            border-radius: 12px;
            box-shadow: 0 12px 32px rgb(0 0 0 / 22%);
            font-weight: 700;
            transform: translateX(-50%);
            animation: public-toast-dismiss 5s ease forwards;
        }

        @keyframes public-toast-dismiss {
            0%, 75% { opacity: 1; }
            100% { opacity: 0; visibility: hidden; }
        }
    </style>
</head>
<body>

    {{-- نوار پیشرفت اسکرول --}}
    <div class="scroll-progress" id="scrollProgress"></div>

    {{-- Header --}}
    <x-public.header />

    {{-- محتوا --}}
    <main>
        {{ $slot }}
    </main>

    @if (session('public_toast'))
        <div class="public-toast" role="status" aria-live="polite">
            <i class="fas fa-circle-exclamation" aria-hidden="true"></i>
            <span>{{ session('public_toast') }}</span>
        </div>
    @endif

    {{-- Footer --}}
    <x-public.footer />

    {{-- دکمه بازگشت به بالا --}}
    <button class="scroll-top" id="scrollTop" type="button" aria-label="بازگشت به بالا">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 19V5M5 12l7-7 7 7"/>
        </svg>
    </button>

    {{-- Livewire 4 --}}
    @livewireScripts

    {{-- JS عمومی --}}
    <script src="{{ asset('home/assets/scripts/main.js') }}"></script>

    @stack('scripts')
</body>
</html>
