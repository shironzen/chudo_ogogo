<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация — Чудо Обувь</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; margin: 0; color: #333; display: flex; flex-direction: column; min-height: 100vh; }
        .main { flex: 1; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .card { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); width: 100%; max-width: 360px; }
        .card h2 { text-align: center; margin: 0 0 8px; color: #222; }
        .subtitle { text-align: center; font-size: 13px; color: #777; margin-bottom: 20px; }
        .group { margin-bottom: 13px; }
        label { display: block; margin-bottom: 5px; font-size: 13px; font-weight: bold; color: #444; }
        input { width: 100%; padding: 9px 12px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
        button.submit { width: 100%; padding: 11px; background: #198754; color: #fff; border: none; border-radius: 6px; font-size: 15px; font-weight: bold; cursor: pointer; margin-top: 5px; }
        .error { background: #f8d7da; color: #842029; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 13px; }
        .links { text-align: center; margin-top: 18px; font-size: 14px; border-top: 1px solid #eee; padding-top: 15px; }
        .links a { color: #0d6efd; text-decoration: none; }
    </style>
</head>
<body>

<x-header />

<div class="main">
    <div class="card">
        <h2>Регистрация</h2>
        <div class="subtitle">Магазин «Чудо Обувь»</div>

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="group">
                <label>Логин *</label>
                <input type="text" name="login" value="{{ old('login') }}" required>
            </div>
            <div class="group">
                <label>Фамилия *</label>
                <input type="text" name="last_name" value="{{ old('last_name') }}" required>
            </div>
            <div class="group">
                <label>Имя *</label>
                <input type="text" name="first_name" value="{{ old('first_name') }}" required>
            </div>
            <div class="group">
                <label>Отчество</label>
                <input type="text" name="middle_name" value="{{ old('middle_name') }}">
            </div>
            <div class="group">
                <label>Пароль (от 6 символов) *</label>
                <input type="password" name="password" required>
            </div>
            <div class="group">
                <label>Повторите пароль *</label>
                <input type="password" name="password_confirmation" required>
            </div>

            <button type="submit" class="submit">Зарегистрироваться</button>
        </form>

        <div class="links">
            Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a>
        </div>
    </div>
</div>

<x-footer />

</body>
</html>