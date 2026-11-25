<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Главная</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <x-header />
    <main>
        <h1>Все новости</h1>

        @if(session('success'))
            <div style="color: green; margin-bottom: 15px; font-weight: bold;">
                {{ session('success') }}
            </div>
        @endif

        {{-- Проверяем переменную $texts --}}
        @if($texts->isEmpty())
            <p>Пока нет ни одной статьи. <a href="/journalist">Напишите первую!</a></p>
        @endif

        {{-- Цикл по текстам --}}
        @foreach($texts as $text)
            <div style="border: 1px solid #ccc; padding: 15px; margin-bottom: 15px; border-radius: 5px;">
                <h2>{{ $text->heading }}</h2>
                <p style="color: gray; font-size: 14px;">
                    Категория: <b>{{ $text->category->name }}</b> | 
                    Автор: <b>{{ $text->user->login }}</b> | 
                    Дата: {{ $text->created_at->format('d.m.Y') }}
                </p>
                <p>{{ Str::limit($text->text, 150) }}</p>
            </div>
        @endforeach

        <div style="margin-top: 20px;">
            {{ $texts->links() }}
        </div>
    </main>
    <x-footer />
</body>
</html>