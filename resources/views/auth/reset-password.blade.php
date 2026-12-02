<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Восстановление пароля — Чудо Обувь</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; margin: 0; color: #333; display: flex; flex-direction: column; min-height: 100vh; }
        .main { flex: 1; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .card { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); width: 100%; max-width: 360px; }
        .group { margin-bottom: 14px; }
        label { display: block; margin-bottom: 5px; font-size: 13px; font-weight: bold; }
        input { width: 100%; padding: 9px 12px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        button.submit { width: 100%; padding: 11px; background: #0d6efd; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; }
        .error { background: #f8d7da; color: #842029; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 13px; }
    </style>
</head>
<body>

<x-header />

<div class="main">
    <div class="card">
        <h2 style="text-align: center; margin-top: 0;">Восстановление пароля</h2>

        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.reset') }}">
            @csrf
            <div class="group">
                <label>Ваш логин</label>
                <input type="text" name="login" value="{{ old('login') }}" required>
            </div>
            <div class="group">
                <label>Ваша фамилия</label>
                <input type="text" name="last_name" value="{{ old('last_name') }}" required>
            </div>
            <div class="group">
                <label>Новый пароль (от 6 символов)</label>
                <input type="password" name="password" required>
            </div>
            <div class="group">
                <label>Повторите новый пароль</label>
                <input type="password" name="password_confirmation" required>
            </div>
            <button type="submit" class="submit">Сбросить пароль</button>
        </form>
    </div>
</div>

<x-footer />

</body>
</html>