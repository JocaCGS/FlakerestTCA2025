<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>FLAKEREST</title>
    <link rel="stylesheet" href="{{ asset('css/upload.css') }}">
</head>
<body>

<header>
    <span class="logo">FLAKEREST</span>

    <div class="header-actions">
        <a href="{{ route('home') }}">Voltar</a>
    </div>
</header>

<main>
    <div class="upload-box">

        <h1>Enviar Nova Imagem</h1>

        <form action="{{ route('upload.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Image input -->
            <div class="field">
                <label for="image">Imagem</label>
                <input type="file" name="image" id="image" required>
            </div>

            <!-- Title input -->
            <div class="field">
                <label for="title">Título</label>
                <input type="text" name="title" id="title" required>
            </div>

            <!-- Tag input -->
            <div class="field">
                <label for="tag">Tag</label>
                <input type="text" name="tag" id="tag">
            </div>

            <!-- Buttons -->
            <div class="actions">
                <button type="submit">Enviar Imagem</button>
            </div>
        </form>

    </div>
</main>

</body>
</html>
