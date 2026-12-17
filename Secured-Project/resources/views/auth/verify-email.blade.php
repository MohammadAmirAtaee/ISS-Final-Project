<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تأیید ایمیل</title>
    <link rel="stylesheet" href="{{ asset('assets/fonts/fonts.css') }}">
    <style>
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; display: grid; place-items: center; padding: 24px; color: #102c47; background: linear-gradient(135deg, #f7fafc, #eaf2f8); font-family: Vazirmatn, sans-serif; }
        main { width: min(480px, 100%); padding: 38px; text-align: center; background: #fff; border: 1px solid #e2eaf0; border-radius: 22px; box-shadow: 0 24px 55px -32px rgba(13, 31, 51, .45); }
        .icon { width: 62px; height: 62px; display: grid; place-items: center; margin: 0 auto 18px; border-radius: 18px; color: #9b6b16; background: #fff4da; font-size: 28px; }
        h1 { margin: 0 0 12px; font-size: 23px; }
        p { margin: 0; color: #64748b; font-size: 14px; line-height: 2; }
        button { width: 100%; margin-top: 24px; padding: 13px 16px; border: 0; border-radius: 10px; color: #fff; background: #102c47; cursor: pointer; font: inherit; font-weight: 800; }
        .success { margin-top: 18px; padding: 11px; border-radius: 9px; color: #17653d; background: #e7f8ee; font-size: 13px; }
    </style>
</head>
<body>
    <main>
        <div class="icon">✉</div>
        <h1>ایمیل خود را تأیید کنید</h1>
        <p>یک لینک تأیید به ایمیل شما فرستاده شده است. برای ورود به پنل مدیریت، لینک داخل ایمیل را باز کنید.</p>

        @if (session('status') === 'verification-link-sent')
            <div class="success">لینک تأیید دوباره ارسال شد.</div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit">ارسال دوبارهٔ لینک تأیید</button>
        </form>
    </main>
</body>
</html>
