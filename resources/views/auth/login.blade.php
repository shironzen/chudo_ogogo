<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход — Чудо Обувь</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; margin: 0; color: #333; display: flex; flex-direction: column; min-height: 100vh; }
        .main { flex: 1; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .card { background: #fff; padding: 35px 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); width: 100%; max-width: 360px; }
        .card h2 { text-align: center; margin: 0 0 8px; color: #222; }
        .subtitle { text-align: center; font-size: 13px; color: #777; margin-bottom: 25px; }
        .group { margin-bottom: 16px; }
        label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: bold; color: #444; }
        input { width: 100%; padding: 10px 12px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
        button.submit { width: 100%; padding: 11px; background: #0d6efd; color: #fff; border: none; border-radius: 6px; font-size: 15px; font-weight: bold; cursor: pointer; margin-top: 5px; }
        .error { background: #f8d7da; color: #842029; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 13px; }
        .success { background: #d1e7dd; color: #0f5132; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 13px; }
        .links { text-align: center; margin-top: 20px; font-size: 14px; border-top: 1px solid #eee; padding-top: 15px; }
        .links a { color: #0d6efd; text-decoration: none; }
    </style>
</head>
<body>

<x-header />

<div class="main">
    <div class="card">
        <h2>Вход в систему</h2>
        <div class="subtitle">Магазин «Чудо Обувь»</div>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="group">
                <label>Логин, телефон или Email</label>
                <input type="text" name="identity" value="{{ old('identity') }}" placeholder="Введите логин, телефон или почту" required>
            </div>

            <div class="group">
                <label>Пароль</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="submit">Войти</button>
        </form>

        <div class="links">
            <div><a href="{{ route('password.reset') }}">Забыли пароль?</a></div>
            <div style="margin-top: 8px;">Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></div>
        </div>
    </div>
</div>

<x-footer />

</body>
</html>