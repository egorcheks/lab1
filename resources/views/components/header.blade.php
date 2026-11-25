<header>
    <nav class="nav-container">
        <div>
            <a href="/" class="logo">Новостной Сайт</a>
        </div>
        <ul class="nav-links">
            <li><a href="/">Главная</a></li>
            <li><a href="/category">Категория</a></li>

            @guest
                <li><a href="/login">Вход</a></li>
                <li><a href="/register">Регистрация</a></li>
            @endguest

            @auth
                {{-- Показываем "Журналиста" только Журналистам и Админам --}}
                @if(in_array(auth()->user()->role->name, ['Журналист', 'Администратор']))
                    <li><a href="/journalist">Журналист</a></li>
                @endif

                {{-- Показываем "Админа" только Админам --}}
                @if(auth()->user()->role->name == 'Администратор')
                    <li><a href="/admin">Админ</a></li>
                @endif

                <li><span style="color: #ffd700;">{{ auth()->user()->login }} ({{ auth()->user()->role->name }})</span></li>
                <li>
                    <form action="/logout" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" style="background:none; border:none; color:white; cursor:pointer; font-size: 16px; padding: 0;">Выход</button>
                    </form>
                </li>
            @endauth
        </ul>
    </nav>
</header>