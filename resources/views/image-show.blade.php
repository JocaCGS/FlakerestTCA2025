<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>{{ $image->title }}</title>
    <link rel="stylesheet" href="/css/image-show.css">
</head>

<body>

    <header class="header">
        <span class="logo">FLAKEREST</span>
    </header>

    <h1>{{ $image->title }}</h1>

    <img src="{{ $image->image }}" 
         alt="{{ $image->title }}">

    <p>Tag: {{ $image->tag }}</p>

    <a href="{{ route('home') }}">Voltar</a>

</body>

</html>
