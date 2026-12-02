<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет — Чудо Обувь</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; margin: 0; color: #333; display: flex; flex-direction: column; min-height: 100vh; }
        .container { max-width: 900px; width: 100%; margin: 30px auto; padding: 0 20px; box-sizing: border-box; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px; }
        .card { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        h3 { margin-top: 0; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        .group { margin-bottom: 12px; }
        label { display: block; margin-bottom: 4px; font-size: 13px; font-weight: bold; color: #555; }
        input { width: 100%; padding: 8px 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button.save { padding: 10px 18px; background: #0d6efd; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .alert { padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px; }
        .success { background: #d1e7dd; color: #0f5132; }
        .error { background: #f8d7da; color: #842029; }
        .order { border: 1px solid #eee; padding: 15px; border-radius: 6px; margin-bottom: 10px; }
    </style>
</head>
<body>

<x-header />

<div class="container">
    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert error">{{ $errors->first() }}</div>
    @endif

    <div class="grid">
        <div class="card">
            <h3>Мои данные</h3>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')
                <div class="group">
                    <label>Логин</label>
                    <input type="text" name="login" value="{{ $user->login }}" required>
                </div>
                <div class="group">
                    <label>Фамилия</label>
                    <input type="text" name="last_name" value="{{ $user->last_name }}" required>
                </div>
                <div class="group">
                    <label>Имя</label>
                    <input type="text" name="first_name" value="{{ $user->first_name }}" required>
                </div>
                <div class="group">
                    <label>Отчество</label>
                    <input type="text" name="middle_name" value="{{ $user->middle_name }}">
                </div>
                <div class="group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ $user->email }}">
                </div>
                <div class="group">
                    <label>Телефон</label>
                    <input type="text" name="phone" value="{{ $user->phone }}">
                </div>
                <button type="submit" class="save">Сохранить данные</button>
            </form>
        </div>

        <div class="card">
            <h3>Смена пароля</h3>
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                @method('PUT')
                <div class="group">
                    <label>Текущий пароль</label>
                    <input type="password" name="current_password" required>
                </div>
                <div class="group">
                    <label>Новый пароль (от 6 символов)</label>
                    <input type="password" name="password" required>
                </div>
                <div class="group">
                    <label>Повторите новый пароль</label>
                    <input type="password" name="password_confirmation" required>
                </div>
                <button type="submit" class="save" style="background: #198754;">Обновить пароль</button>
            </form>
        </div>
    </div>

    <div class="card">
        <h3>История моих заказов</h3>
        @forelse($orders as $order)
            <div class="order">
                <b>Заказ №{{ $order->id }}</b> от {{ $order->created_at->format('d.m.Y H:i') }} —
                <b>Итого: {{ number_format($order->total_amount, 2, ',', ' ') }} ₽</b>
                <ul style="margin: 8px 0 0; padding-left: 20px; font-size: 14px;">
                    @foreach($order->items as $item)
                        <li>
                            {{ $item->variant->product->name ?? 'Товар' }} (размер {{ $item->variant->size }}) —
                            {{ $item->quantity }} шт. × {{ number_format($item->unit_price, 2, ',', ' ') }} ₽
                        </li>
                    @endforeach
                </ul>
            </div>
        @empty
            <p style="color: #777;">У вас пока нет оформленных заказов.</p>
        @endforelse
    </div>
</div>

<x-footer />

</body>
</html>