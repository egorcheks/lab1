<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель администратора</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .btn-delete { background-color: #ff4d4d; color: white; border: none; padding: 5px 10px; cursor: pointer; }
    </style>
</head>
<body>
    <x-header />
    <main>
        <h1>Панель администратора</h1>

        @if(session('success'))
            <div style="color: green; margin-bottom: 15px;">{{ session('success') }}</div>
        @endif

        <h2>Пользователи</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Логин</th>
                <th>Роль</th>
                <th>Действие</th>
            </tr>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->login }}</td>
                    <td>
                        <form action="/admin/role/{{ $user->id }}" method="POST" style="display:flex; gap: 10px;">
                            @csrf
                            <select name="role_id">
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" style="padding: 5px;">Сменить</button>
                        </form>
                    </td>
                    <td>
                        {{-- Здесь в будущем можно сделать блокировку --}}
                        <span style="color: gray;">Активен</span>
                    </td>
                </tr>
            @endforeach
        </table>

        <h2>Все статьи</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Заголовок</th>
                <th>Автор</th>
                <th>Категория</th>
                <th>Действие</th>
            </tr>
            @foreach($texts as $text)
                <tr>
                    <td>{{ $text->id }}</td>
                    <td>{{ $text->heading }}</td>
                    <td>{{ $text->user->login }}</td>
                    <td>{{ $text->category->name }}</td>
                    <td>
                        <form action="/admin/text/{{ $text->id }}" method="POST">
                            @csrf
                            @method('DELETE') {{-- Обязательно для удаления в Laravel --}}
                            <button type="submit" class="btn-delete">Удалить</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>

    </main>
    <x-footer />
</body>
</html>