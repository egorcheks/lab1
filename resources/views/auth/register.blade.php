<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <x-header />
    <main>
        <h1>Регистрация</h1>
        @if($errors->any()) <div style="color:red;">{{ $errors->first() }}</div> @endif
        <form action="/register" method="POST" class="article-form">
            @csrf
            <label>Логин:</label>
            <input type="text" name="login" required>

            <label>Пароль:</label>
            <input type="password" name="password" required>

            <label>Подтверждение пароля:</label>
            <input type="password" name="password_confirmation" required>

            <button type="submit" class="btn-submit">Зарегистрироваться</button>
        </form>
    </main>
    <x-footer />
</body>
</html>