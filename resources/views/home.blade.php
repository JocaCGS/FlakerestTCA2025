<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>FLAKEREST</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>

<body>

<header class="header">
    <span class="logo">FLAKEREST</span>

    <div class="header-actions">

        <a class="btn action-btn" href="{{ route('upload') }}">
            Carregar Imagem
        </a>

        <a class="btn action-btn" href="{{ route('userimages') }}">
            Minhas Imagens
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn logout-btn">
                Desconectar
            </button>
        </form>

    </div>
</header>

<main>
    
    
    <div class="gallery-box">
        <h1 class="main-title">Suas ideias começam aqui!</h1>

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

                </div>
            @endforeach
        </div>

    </div>
<!-- 
    <fieldset class="gallery-box">
        <legend>Galeria</legend>

        <div class="controls">
            <label for="cols">Colunas:</label>

            <select id="cols" class="select-input">
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>

            <button id="refresh" class="btn refresh-btn">
                Atualizar
            </button>
        </div>

        <table id="imagesTable" role="grid" cellspacing="14" cellpadding="14">
            <tbody>
            @foreach($images as $img)
                <tr>
                    <td>
                        <a href="{{ route('image.show', $img->id) }}">
                            <img src="{{ $img->image }}"
                                class="gallery-img"
                                data-title="{{ $img->title }}"
                                data-tag="{{ $img->tag }}">
                        </a>
                    </td>
                </tr>
            @endforeach

            </tbody>
        </table>

        <noscript>
            <p>Ative o JavaScript para visualizar as imagens corretamente.</p>
        </noscript>
    </fieldset> -->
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



(function () {

    const table = document.getElementById('imagesTable').querySelector('tbody');

    function buildGrid(cols) {
        cols = parseInt(cols) || 3;

        const imgs = table.querySelectorAll("img");
        table.innerHTML = "";

        let row;
        imgs.forEach((img, i) => {

            if (i % cols === 0) {
                row = document.createElement('tr');
                table.appendChild(row);
            }

            const td = document.createElement('td');
            const wrapper = document.createElement('div');
            wrapper.classList.add('card');

            wrapper.appendChild(img);

            const caption = document.createElement('div');
            caption.classList.add('caption');
            caption.textContent = img.dataset.title + " - " + img.dataset.tag;

            wrapper.appendChild(caption);
            td.appendChild(wrapper);
            row.appendChild(td);

        });
    }

    document.getElementById('refresh').addEventListener('click', () => {
        buildGrid(document.getElementById('cols').value);
    });

    document.getElementById('cols').addEventListener('change', function () {
        buildGrid(this.value);
    });

    buildGrid(document.getElementById('cols').value);

})();
</script>

</body>
</html>
