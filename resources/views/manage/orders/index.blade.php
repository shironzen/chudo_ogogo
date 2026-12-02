<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление заказами — Чудо Обувь</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; margin: 0; color: #333; display: flex; flex-direction: column; min-height: 100vh; }
        .container { max-width: 1000px; width: 100%; margin: 30px auto; padding: 0 20px; box-sizing: border-box; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn-add { background: #198754; color: #fff; padding: 10px 16px; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 14px; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; font-size: 14px; }
        th { background: #f8f9fa; color: #555; }
        .btn { padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 13px; border: none; cursor: pointer; display: inline-block; }
        .btn-view { background: #0d6efd; color: #fff; }
        .btn-edit { background: #ffc107; color: #000; }
        .btn-del { background: #dc3545; color: #fff; }
        .alert { background: #d1e7dd; color: #0f5132; padding: 10px 15px; border-radius: 6px; margin-bottom: 20px; }
    </style>
</head>
<body>

<x-header />

<div class="container">
    <div class="top-bar">
        <h2 style="margin: 0;">Все заказы</h2>
        <a href="{{ route('manage.orders.create') }}" class="btn-add">+ Добавить заказ</a>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>№</th>
                    <th>Дата заказа</th>
                    <th>ФИО клиента</th>
                    <th>Итоговая сумма</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><b>{{ $order->id }}</b></td>
                        <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                        <td>{{ $order->customer_last_name }} {{ $order->customer_first_name }} {{ $order->customer_middle_name }}</td>
                        <td><b>{{ number_format($order->total_amount, 2, ',', ' ') }} ₽</b></td>
                        <td style="display: flex; gap: 6px;">
                            <a href="{{ route('manage.orders.show', $order) }}" class="btn btn-view">Состав</a>

                            <!-- Кнопка редактирования видна ТОЛЬКО АДМИНУ (строго по ТЗ) -->
                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('manage.orders.edit', $order) }}" class="btn btn-edit">Изменить</a>
                            @endif

                            <form method="POST" action="{{ route('manage.orders.destroy', $order) }}" onsubmit="return confirm('Удалить заказ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-del">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #777;">Заказов пока нет.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<x-footer />

</body>
</html>