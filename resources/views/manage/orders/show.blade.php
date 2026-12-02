<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Заказ №{{ $order->id }} — Чудо Обувь</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; margin: 0; color: #333; display: flex; flex-direction: column; min-height: 100vh; }
        .container { max-width: 800px; width: 100%; margin: 30px auto; padding: 0 20px; box-sizing: border-box; }
        .card { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f8f9fa; font-size: 13px; }
        .btn { padding: 8px 14px; border-radius: 4px; text-decoration: none; font-size: 14px; display: inline-block; }
        .btn-back { background: #6c757d; color: #fff; }
        .btn-edit { background: #ffc107; color: #000; }
        .alert { background: #d1e7dd; color: #0f5132; padding: 10px; border-radius: 6px; margin-bottom: 15px; }
    </style>
</head>
<body>

<x-header />

<div class="container">
    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="card">
        <h2 style="margin-top: 0;">Заказ №{{ $order->id }}</h2>
        <p><b>Дата заказа:</b> {{ $order->created_at->format('d.m.Y H:i') }}</p>
        <p><b>ФИО клиента:</b> {{ $order->customer_last_name }} {{ $order->customer_first_name }} {{ $order->customer_middle_name }}</p>

        <table>
            <thead>
                <tr>
                    <th>Модель обуви</th>
                    <th>Размер</th>
                    <th>Цена за единицу</th>
                    <th>Количество</th>
                    <th>Сумма</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->variant->product->name ?? 'Товар' }}</td>
                        <td>{{ $item->variant->size ?? '—' }}</td>
                        <td>{{ number_format($item->unit_price, 2, ',', ' ') }} ₽</td>
                        <td>{{ $item->quantity }} шт.</td>
                        <td><b>{{ number_format($item->unit_price * $item->quantity, 2, ',', ' ') }} ₽</b></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="font-size: 18px; margin-bottom: 20px;">
            <b>Итоговая сумма заказа: {{ number_format($order->total_amount, 2, ',', ' ') }} ₽</b>
        </div>

        <a href="{{ route('manage.orders.index') }}" class="btn btn-back">← Назад к списку</a>
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('manage.orders.edit', $order) }}" class="btn btn-edit">Редактировать заказ</a>
        @endif
    </div>
</div>

<x-footer />

</body>
</html>