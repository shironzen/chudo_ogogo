<link rel="icon" href="{{ asset('images/Чудо Обувь.ico') }}">
<style>
    header { background: #D2F6E7; color: #222; padding: 12px 30px; display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #70B2AF; }
    header a { color: #222; text-decoration: none; margin-left: 15px; font-size: 15px; font-weight: bold; }
    .brand { display: flex; align-items: center; gap: 10px; font-size: 20px; margin-left: 0 !important; }
    .brand img { height: 40px; width: auto; }
    .nav-right { display: flex; align-items: center; gap: 15px; }
    .btn-logout { background: #70B2AF; border: none; color: #fff; padding: 6px 14px; border-radius: 4px; cursor: pointer; font-family: Calibri, sans-serif; font-weight: bold; }
</style>

<header>
    <a href="{{ route('catalog') }}" class="brand">
        <img src="{{ asset('images/Чудо Обувь.png') }}" alt="Логотип">
        <span>Чудо Обувь</span>
    </a>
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