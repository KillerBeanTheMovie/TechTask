<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Форма сообщений</title>
</head>
<body>
<form action="{{ route('messages.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Имя" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <textarea name="message" placeholder="Сообщение" required></textarea><br><br>
    <button type="submit">Отправить</button>
</form>
</body>
</html>