<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>FLAKEREST</title>
    <link rel="stylesheet" href="/css/user-images.css">
</head>
<body>

<header>
    <span class="logo">FLAKEREST</span>

    <div class="header-actions">
        <a href="{{ route('upload') }}">Carregar Imagem</a>
        <a href="{{ route('home') }}">Início</a>

        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button class="logout-btn" type="submit">Desconectar</button>
        </form>
    </div>
</header>

<main>
    <div class="gallery-box">
        <h1>Suas Imagens</h1>

        <!-- Controles -->
        <div class="controls">
            <label>Colunas:</label>
            <select id="cols">
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
            <button id="refresh">Atualizar</button>
        </div>

        <!-- Galeria -->
        <div id="gallery" class="gallery">
            @foreach($images as $img)
                <div class="card">
                    <a href="{{ route('image.show', $img->id) }}">
                        <img src="{{ $img->image }}" alt="" class="card-img">
                    </a>

                    <p class="meta"><strong>Título:</strong> {{ $img->title }}</p>
                    <p class="meta"><strong>Tag:</strong> {{ $img->tag }}</p>

                    <div class="card-actions">
                        @can('update', $img)
                            <a href="{{ route('imageedit', $img->id) }}" class="btn edit">Editar</a>
                        @endcan

                        @can('delete', $img)
                            <a onclick="removeImage({{ $img->id }})" class="btn delete">Excluir</a>
                            <form id="remove-form-{{ $img->id }}" method="POST" action="{{ route('upload.destroy', $img->id) }}" style="display:none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        @endcan

                        <a href="{{ route('upload.makepdf', $img->id) }}" class="btn pdf">PDF</a>
                        
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</main>

<script>
function removeImage(id) {
    document.getElementById('remove-form-' + id).submit();
}

const gallery = document.getElementById('gallery');
const colsSelect = document.getElementById('cols');

function updateCols() {
    gallery.style.gridTemplateColumns = `repeat(${colsSelect.value}, 1fr)`;
}

document.getElementById('refresh').addEventListener('click', updateCols);
colsSelect.addEventListener('change', updateCols);

updateCols();
</script>

</body>
</html>
