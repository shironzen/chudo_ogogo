<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Каталог — Чудо Обувь</title>
    <style>
        body { font-family: Calibri, sans-serif; background: #FFFFFF; margin: 0; color: #222; display: flex; flex-direction: column; min-height: 100vh; }
        .container { max-width: 1100px; width: 100%; margin: 30px auto; padding: 0 20px; box-sizing: border-box; }
        .filters { background: #D2F6E7; padding: 15px; border-radius: 8px; margin-bottom: 25px; display: flex; gap: 10px; flex-wrap: wrap; }
        .filters input, .filters select { padding: 8px; border: 1px solid #70B2AF; border-radius: 4px; flex: 1; min-width: 150px; font-family: Calibri, sans-serif; }
        .filters button { padding: 8px 20px; background: #70B2AF; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; font-family: Calibri, sans-serif; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
        .card { background: #D2F6E7; border-radius: 8px; border: 1px solid #70B2AF; overflow: hidden; display: flex; flex-direction: column; }
        .card.low-stock { background: #FF8080; border-color: #cc0000; }
        .card-img { height: 180px; background: #FFFFFF; display: flex; align-items: center; justify-content: center; }
        .card-img img { max-width: 100%; max-height: 100%; object-fit: contain; }
        .card-body { padding: 15px; flex: 1; display: flex; flex-direction: column; }
        .cat { font-size: 13px; color: #444; margin-bottom: 5px; }
        .title { font-size: 19px; font-weight: bold; margin: 0 0 10px; }
        .info { font-size: 14px; margin: 3px 0; }
        .desc { font-size: 14px; margin: 10px 0; }
        .sizes { margin-top: auto; padding-top: 10px; }
        .badge { display: inline-block; padding: 3px 8px; font-size: 13px; border-radius: 4px; margin: 2px 2px 0 0; }
        .in-stock { background: #FFFFFF; color: #0f5132; font-weight: bold; border: 1px solid #70B2AF; }
        .out-stock { background: #f8f9fa; color: #888; text-decoration: line-through; }
        .footer { border-top: 1px solid rgba(0,0,0,0.1); margin-top: 15px; padding-top: 10px; }
        .price { font-size: 19px; font-weight: bold; display: block; margin-bottom: 10px; }
        .buy-form { display: flex; gap: 8px; }
        .buy-form select { padding: 6px; border: 1px solid #70B2AF; border-radius: 4px; flex: 1; font-family: Calibri, sans-serif; }
        .buy-form button { padding: 6px 14px; background: #70B2AF; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; font-family: Calibri, sans-serif; }
        .alert { padding: 10px 15px; border-radius: 6px; margin-bottom: 20px; font-size: 15px; }
        .success { background: #D2F6E7; border: 1px solid #70B2AF; }
        .error { background: #FF8080; color: #000; }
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
            @php $totalStock = $product->variants->sum('stock'); @endphp
            <div class="card {{ $totalStock <= 3 ? 'low-stock' : '' }}">
                <div class="card-img">
                    <img src="{{ asset('images/' . ($product->image ?: 'picture.png')) }}" alt="{{ $product->name }}">
                </div>

                <div class="card-body">
                    <div class="cat">{{ $product->category->parent->name ?? '' }} / {{ $product->category->name ?? '' }}</div>
                    <h3 class="title">{{ $product->name }}</h3>
                    <div class="info"><b>Производство:</b> {{ $product->manufacturer->name ?? '—' }}</div>
                    <div class="info"><b>Состав:</b> {{ $product->composition ?? '—' }}</div>
                    <div class="desc">{{ $product->description }}</div>

                    <div class="sizes">
                        <div style="font-size: 13px; font-weight: bold; margin-bottom: 4px;">Размеры:</div>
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
                                <span style="font-size: 14px; font-weight: bold;">Нет в наличии</span>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 20px;">В каталоге пока нет товаров.</div>
        @endforelse
    </div>
</div>

<x-footer />

</body>
</html>