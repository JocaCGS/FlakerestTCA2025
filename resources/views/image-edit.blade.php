<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Editar: {{ $image->title }}</title>
    <link rel="stylesheet" href="/css/image-edit.css">
</head>

<body>

<header class="header">
    <span class="logo">FLAKEREST</span>
</header>

<main class="container">

    <h1>Editar Imagem</h1>

    <form action="{{ route('upload.update', $image->id) }}" method="POST" enctype="multipart/form-data" class="edit-form">
        @csrf

        <!-- Title -->
        <div class="form-group">
            <label for="title">Título:</label>
            <input type="text" name="title" id="title" value="{{ $image->title }}" required>
        </div>

        <!-- Tag -->
        <div class="form-group">
            <label for="tag">Tag:</label>
            <input type="text" name="tag" id="tag" value="{{ $image->tag }}" required>
        </div>

        <!-- Buttons -->
        <div class="buttons">
            <a class="btn back" href="{{ route('home') }}">Voltar</a>
            <button class="btn submit" type="submit">Salvar</button>
        </div>
    </form>

</main>

</body>
</html>
