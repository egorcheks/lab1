<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <x-header />
    <main>
        <h1>Вход</h1>
        @if($errors->any()) <div style="color:red;">{{ $errors->first() }}</div> @endif
        @if(session('success')) <div style="color:green;">{{ session('success') }}</div> @endif
        <form action="/login" method="POST" class="article-form">
            @csrf
            <label>Логин:</label>
            <input type="text" name="login" required>

            <label>Пароль:</label>
            <input type="password" name="password" required>

            <button type="submit" class="btn-submit">Войти</button>
        </form>
    </main>
    <x-footer />
</body>
</html>