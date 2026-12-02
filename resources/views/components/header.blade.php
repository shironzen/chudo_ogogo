<style>
    header { background: #222; color: #fff; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
    header a { color: #fff; text-decoration: none; margin-left: 15px; font-size: 14px; }
    .brand { font-size: 20px; font-weight: bold; margin-left: 0 !important; }
    .nav-right { display: flex; align-items: center; gap: 15px; }
    .btn-logout { background: transparent; border: 1px solid #fff; color: #fff; padding: 5px 12px; border-radius: 4px; cursor: pointer; }
</style>

<header>
    <a href="{{ route('catalog') }}" class="brand">Чудо Обувь</a>
    <div class="nav-right">
        <a href="{{ route('catalog') }}">Каталог</a>
        @auth
            <a href="{{ route('cart.index') }}">Корзина ({{ count(session('cart', [])) }})</a>
            @if(in_array(Auth::user()->role, ['manager', 'admin']))
                <a href="{{ route('manage.orders.index') }}">Заказы (Панель)</a>
            @endif
            <a href="{{ route('profile') }}">Профиль ({{ Auth::user()->login }})</a>
            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-logout">Выйти</button>
            </form>
        @else
            <a href="{{ route('login') }}">Войти</a>
            <a href="{{ route('register') }}">Регистрация</a>
        @endauth
    </div>
</header>