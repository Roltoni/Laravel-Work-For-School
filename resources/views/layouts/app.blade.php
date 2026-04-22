<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/style.css">
    <title>Contacts App</title>
</head>
<body>
    <main>
        <nav>
            <a href="{{ route('index') }}">All Posts</a>
            <a href="{{ route('contact.index') }}">All Contact</a>
            <a href="{{ route('about') }}">About</a>
        </nav>

        {{ $slot }}
    </main>
</body>
</html>