<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود | پنل مدیریت عروج</title>
    <link rel="stylesheet" href="{{ asset('assets/fonts/fonts.css') }}" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Vazirmatn', Tahoma, sans-serif;
            background: #0d1f33;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .login-card {
            background: #fff;
            border-radius: 20px;
            padding: 48px 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 32px 80px rgba(0,0,0,0.4);
        }
        .login-card h1 {
            font-size: 24px;
            color: #0d1f33;
            font-weight: 900;
            margin-bottom: 8px;
            text-align: center;
        }
        .login-card .subtitle {
            color: #667789;
            font-size: 13.5px;
            text-align: center;
            margin-bottom: 32px;
        }
        .field { margin-bottom: 20px; }
        .field label {
            display: block;
            font-size: 13px;
            font-weight: 800;
            color: #0d1f33;
            margin-bottom: 8px;
        }
        .field input {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid #e2e9ef;
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            background: #fbfcfd;
            outline: none;
            transition: border-color 0.2s;
        }
        .field input:focus {
            border-color: #d7a84f;
            box-shadow: 0 0 0 3px rgba(215,168,79,0.14);
        }
        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #0d1f33, #16324a);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 900;
            font-family: inherit;
            cursor: pointer;
            transition: opacity 0.2s;
            margin-top: 8px;
        }
        .btn-login:hover { opacity: 0.9; }
        .error-msg {
            background: #fdecea;
            color: #c0392b;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h1>ورود به پنل مدیریت</h1>
        <p class="subtitle">راهنمای معاملات عروج</p>

        @if ($errors->any())
            <div class="error-msg">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div class="field">
                <label for="email">ایمیل</label>
                <input type="email" id="email" name="email" 
                       value="{{ old('email') }}" required autofocus dir="ltr" />
            </div>

            <div class="field">
                <label for="password">رمز عبور</label>
                <input type="password" id="password" name="password" 
                       required dir="ltr" />
            </div>

            <button type="submit" class="btn-login">ورود</button>
        </form>
    </div>
</body>
</html>
