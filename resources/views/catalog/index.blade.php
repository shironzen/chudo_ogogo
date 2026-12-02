<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Каталог — Чудо Обувь</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; margin: 0; color: #333; display: flex; flex-direction: column; min-height: 100vh; }
        .container { max-width: 1100px; width: 100%; margin: 30px auto; padding: 0 20px; box-sizing: border-box; }
        .filters { background: #fff; padding: 15px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); margin-bottom: 25px; display: flex; gap: 10px; flex-wrap: wrap; }
        .filters input, .filters select { padding: 8px; border: 1px solid #ccc; border-radius: 4px; flex: 1; min-width: 150px; }
        .filters button { padding: 8px 20px; background: #0d6efd; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
        .card { background: #fff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); overflow: hidden; display: flex; flex-direction: column; }
        .card-img { height: 180px; background: #e9ecef; display: flex; align-items: center; justify-content: center; color: #666; font-size: 14px; }
        .card-img img { width: 100%; height: 100%; object-fit: cover; }
        .card-body { padding: 15px; flex: 1; display: flex; flex-direction: column; }
        .cat { font-size: 12px; color: #777; margin-bottom: 5px; }
        .title { font-size: 18px; font-weight: bold; margin: 0 0 10px; }
        .info { font-size: 13px; margin: 3px 0; color: #444; }
        .desc { font-size: 13px; color: #666; margin: 10px 0; }
        .sizes { margin-top: auto; padding-top: 10px; }
        .badge { display: inline-block; padding: 3px 8px; font-size: 12px; border-radius: 4px; margin: 2px 2px 0 0; }
        .in-stock { background: #d1e7dd; color: #0f5132; font-weight: bold; }
        .out-stock { background: #f8f9fa; color: #adb5bd; text-decoration: line-through; border: 1px solid #dee2e6; }
        .footer { border-top: 1px solid #eee; margin-top: 15px; padding-top: 10px; }
        .price { font-size: 18px; font-weight: bold; color: #000; display: block; margin-bottom: 10px; }
        .buy-form { display: flex; gap: 8px; }
        .buy-form select { padding: 6px; border: 1px solid #ccc; border-radius: 4px; flex: 1; }
        .buy-form button { padding: 6px 14px; background: #198754; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .alert { padding: 10px 15px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; }
        .success { background: #d1e7dd; color: #0f5132; }
        .error { background: #f8d7da; color: #842029; }
        .empty { background: #fff; padding: 20px; border-radius: 8px; text-align: center; color: #666; }
    </style>
</head>
<body>

<x-header />

<div class="container">
    <h2>Каталог обуви</h2>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    @auth
        <form method="GET" action="{{ route('catalog') }}" class="filters">
            <input type="text" name="search" placeholder="Поиск по названию..." value="{{ request('search') }}">
            <select name="category_id">
                <option value="">Все подкатегории</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="manufacturer_id">
                <option value="">Все производители</option>
                @foreach($manufacturers as $man)
                    <option value="{{ $man->id }}" @selected(request('manufacturer_id') == $man->id)>{{ $man->name }}</option>
                @endforeach
            </select>
            <input type="text" name="size" placeholder="Размер (напр. 42)" value="{{ request('size') }}">
            <select name="sort">
                <option value="">Без сортировки</option>
                <option value="price_asc" @selected(request('sort') == 'price_asc')>Сначала дешевле</option>
                <option value="price_desc" @selected(request('sort') == 'price_desc')>Сначала дороже</option>
            </select>
            <button type="submit">Найти</button>
        </form>
    @endauth

    <div class="grid">
        @forelse($products as $product)
            <div class="card">
                <div class="card-img">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @else
                        Фото: {{ $product->name }}
                    @endif
                </div>

                <div class="card-body">
                    <div class="cat">{{ $product->category->parent->name ?? '' }} / {{ $product->category->name ?? '' }}</div>
                    <h3 class="title">{{ $product->name }}</h3>
                    <div class="info"><b>Производство:</b> {{ $product->manufacturer->name ?? '—' }}</div>
                    <div class="info"><b>Состав:</b> {{ $product->composition ?? '—' }}</div>
                    <div class="desc">{{ $product->description }}</div>

                    <div class="sizes">
                        <div style="font-size: 12px; font-weight: bold; margin-bottom: 4px;">Размеры:</div>
                        @foreach($product->variants as $variant)
                            @if($variant->stock > 0)
                                <span class="badge in-stock">{{ $variant->size }} ({{ $variant->stock }} шт.)</span>
                            @else
                                <span class="badge out-stock">{{ $variant->size }}</span>
                            @endif
                        @endforeach
                    </div>

                    <div class="footer">
                        <span class="price">{{ number_format($product->price, 2, ',', ' ') }} ₽</span>

                        @auth
                            @php $available = $product->variants->where('stock', '>', 0); @endphp
                            @if($available->isNotEmpty())
                                <form method="POST" action="{{ route('cart.add') }}" class="buy-form">
                                    @csrf
                                    <select name="variant_id" required>
                                        @foreach($available as $var)
                                            <option value="{{ $var->id }}">Размер {{ $var->size }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit">В корзину</button>
                                </form>
                            @else
                                <span style="font-size: 13px; color: #999;">Нет в наличии</span>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <div class="empty" style="grid-column: 1 / -1;">В каталоге пока нет товаров.</div>
        @endforelse
    </div>
</div>

<x-footer />

</body>
</html>