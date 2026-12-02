<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Новый заказ — Чудо Обувь</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; margin: 0; color: #333; display: flex; flex-direction: column; min-height: 100vh; }
        .container { max-width: 500px; width: 100%; margin: 30px auto; padding: 0 20px; box-sizing: border-box; }
        .card { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .group { margin-bottom: 14px; }
        label { display: block; margin-bottom: 5px; font-size: 13px; font-weight: bold; }
        input, select { width: 100%; padding: 9px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 11px; background: #198754; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; }
        .error { background: #f8d7da; color: #842029; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 13px; }
    </style>
</head>
<body>

<x-header />

<div class="container">
    <div class="card">
        <h2 style="margin-top: 0;">Создать новый заказ</h2>

        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('manage.orders.store') }}">
            @csrf
            <div class="group">
                <label>Фамилия клиента *</label>
                <input type="text" name="customer_last_name" value="{{ old('customer_last_name') }}" required>
            </div>
            <div class="group">
                <label>Имя клиента *</label>
                <input type="text" name="customer_first_name" value="{{ old('customer_first_name') }}" required>
            </div>
            <div class="group">
                <label>Отчество клиента</label>
                <input type="text" name="customer_middle_name" value="{{ old('customer_middle_name') }}">
            </div>
            <div class="group">
                <label>Товар и размер *</label>
                <select name="variant_id" required>
                    @foreach($variants as $var)
                        <option value="{{ $var->id }}">
                            {{ $var->product->name }} — размер {{ $var->size }} (остаток: {{ $var->stock }} шт., {{ $var->product->price }} ₽)
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="group">
                <label>Количество *</label>
                <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" required>
            </div>

            <button type="submit">Оформить заказ</button>
        </form>
    </div>
</div>

<x-footer />

</body>
</html>