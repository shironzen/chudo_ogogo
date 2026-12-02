<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактирование заказа №{{ $order->id }} — Чудо Обувь</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; margin: 0; color: #333; display: flex; flex-direction: column; min-height: 100vh; }
        .container { max-width: 600px; width: 100%; margin: 30px auto; padding: 0 20px; box-sizing: border-box; }
        .card { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .group { margin-bottom: 14px; }
        label { display: block; margin-bottom: 5px; font-size: 13px; font-weight: bold; }
        input { width: 100%; padding: 9px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .item-row { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #eee; }
        button { width: 100%; padding: 11px; background: #0d6efd; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; margin-top: 15px; }
    </style>
</head>
<body>

<x-header />

<div class="container">
    <div class="card">
        <h2 style="margin-top: 0;">Редактирование заказа №{{ $order->id }}</h2>

        <form method="POST" action="{{ route('manage.orders.update', $order) }}">
            @csrf
            @method('PUT')

            <div class="group">
                <label>Фамилия клиента *</label>
                <input type="text" name="customer_last_name" value="{{ $order->customer_last_name }}" required>
            </div>
            <div class="group">
                <label>Имя клиента *</label>
                <input type="text" name="customer_first_name" value="{{ $order->customer_first_name }}" required>
            </div>
            <div class="group">
                <label>Отчество клиента</label>
                <input type="text" name="customer_middle_name" value="{{ $order->customer_middle_name }}">
            </div>

            <h4>Позиции в заказе:</h4>
            @foreach($order->items as $item)
                <div class="item-row">
                    <div>
                        <b>{{ $item->variant->product->name }}</b> (размер {{ $item->variant->size }})<br>
                        <small style="color: #777;">Цена: {{ $item->unit_price }} ₽</small>
                    </div>
                    <div style="width: 90px;">
                        <input type="number" name="quantities[{{ $item->id }}]" value="{{ $item->quantity }}" min="1" required>
                    </div>
                </div>
            @endforeach

            <button type="submit">Сохранить изменения</button>
        </form>
    </div>
</div>

<x-footer />

</body>
</html>