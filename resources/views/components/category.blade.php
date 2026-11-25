<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Категория: Наука</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <x-header />
    <main>
        <h1>Новости категории «Наука»</h1>

        @if($texts->isEmpty())
            <p>В этой категории пока нет статей.</p>
        @endif

        @foreach($texts as $text)
            <div style="border: 1px solid #ccc; padding: 15px; margin-bottom: 15px; border-radius: 5px;">
                <h2>{{ $text->heading }}</h2>
                <p style="color: gray; font-size: 14px;">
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