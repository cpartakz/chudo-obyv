<header style="background: #333; color: white; padding: 15px;">
    <nav style="display: flex; align-items: center;">
        <!-- Логотип и название -->
        <a href="/catalog" style="display: flex; align-items: center; text-decoration: none; color: white; margin-right: 30px;">
            <img src="{{ asset('favicon.png') }}" alt="Логотип" style="height: 30px; width: auto; margin-right: 10px;">
            <span style="font-weight: bold; font-size: 18px;">Чудо Обувь</span>
        </a>

        <!-- Основные ссылки -->
        <a href="/catalog" style="color: white; margin-right: 20px; text-decoration: none;">Каталог обуви</a>
        <a href="/cart" style="color: white; margin-right: 20px; text-decoration: none;">Корзина</a>
        <a href="/my-orders" style="color: white; margin-right: 20px; text-decoration: none;">Мои заказы</a>
        
        @auth
            @if(auth()->user()->role->name == 'admin')
                <a href="/admin" style="color: white; margin-right: 20px; text-decoration: none;">Админка</a>
            @endif
            <span style="margin-left: auto;"><a href="{{ route('profile.show') }}" style="color: white; text-decoration: none;">Профиль ({{ auth()->user()->login }})</a></span>
            <form method="POST" action="/logout" style="display:inline; margin-left: 10px;">
                @csrf
                <button type="submit">Выйти</button>
            </form>
        @else
            <a href="/login" style="color: white; margin-left: auto; text-decoration: none;">Вход</a>
            <a href="/register" style="color: white; margin-left: 10px; text-decoration: none;">Регистрация</a>
        @endauth
    </nav>
</header>