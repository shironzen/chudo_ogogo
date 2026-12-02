<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Корзина — Чудо Обувь</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; margin: 0; color: #333; display: flex; flex-direction: column; min-height: 100vh; }
        .container { max-width: 900px; width: 100%; margin: 30px auto; padding: 0 20px; box-sizing: border-box; }
        .card { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f8f9fa; font-size: 13px; color: #555; }
        input[type="number"] { width: 65px; padding: 6px; border: 1px solid #ccc; border-radius: 4px; }
        button.btn-upd { padding: 6px 10px; background: #0d6efd; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        button.btn-del { padding: 6px 10px; background: #dc3545; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        button.btn-order { padding: 12px 24px; background: #198754; color: #fff; border: none; border-radius: 6px; font-size: 16px; font-weight: bold; cursor: pointer; }
        .total-row { display: flex; justify-content: space-between; align-items: center; border-top: 2px solid #eee; padding-top: 15px; }
        .alert { padding: 10px 15px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; }
        .error { background: #f8d7da; color: #842029; }
    </style>
</head>
<body>

<x-header />

<div class="container">
    <h2>Корзина</h2>

    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    <div class="card">
        @if($variants->isEmpty())
            <p style="color: #777; text-align: center;">Ваша корзина пуста. <a href="{{ route('catalog') }}">Перейти в каталог</a></p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Модель</th>
                        <th>Размер</th>
                        <th>Цена за шт.</th>
                        <th>Количество</th>
                        <th>Сумма</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach($variants as $variant)
                        @php
                            $qty = $cart[$variant->id];
                            $sum = $variant->product->price * $qty;
                            $total += $sum;
                        @endphp
                        <tr>
                            <td><b>{{ $variant->product->name }}</b></td>
                            <td>{{ $variant->size }}</td>
                            <td>{{ number_format($variant->product->price, 2, ',', ' ') }} ₽</td>
                            <td>
                                <form method="POST" action="{{ route('cart.update', $variant->id) }}" style="display: flex; gap: 6px;">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="quantity" value="{{ $qty }}" min="1" max="{{ $variant->stock }}">
                                    <button type="submit" class="btn-upd">Ок</button>
                                </form>
                            </td>
                            <td><b>{{ number_format($sum, 2, ',', ' ') }} ₽</b></td>
                            <td>
                                <form method="POST" action="{{ route('cart.remove', $variant->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-del">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="total-row">
                <div style="font-size: 20px;">Итого к оплате: <b>{{ number_format($total, 2, ',', ' ') }} ₽</b></div>
                <form method="POST" action="{{ route('cart.checkout') }}">
                    @csrf
                    <button type="submit" class="btn-order">Оформить заказ</button>
                </form>
            </div>
        @endif
    </div>
</div>

<x-footer />

</body>
</html>