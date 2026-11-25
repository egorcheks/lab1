<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель журналиста</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <x-header />
    <main>
        <h1>Написать статью</h1>
        @if($errors->any()) <div style="color:red;">{{ $errors->first() }}</div> @endif

        <form action="/journalist" method="POST" class="article-form">
            @csrf
            <label>Заголовок:</label>
            <input type="text" name="heading" required>

            <label>Категория:</label>
            <select name="category_id" required style="padding: 8px;">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>

            <label>Текст статьи:</label>
            <textarea name="text" rows="8" required></textarea>

            <button type="submit" class="btn-submit">Опубликовать</button>
        </form>
    </main>
    <x-footer />
</body>
</html>