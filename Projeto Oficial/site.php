<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$idUsuario = isset($_SESSION['usuario']['id'])
    ? $_SESSION['usuario']['id']
    : 'anonimo';

require_once("conexao.php");

/*
|--------------------------------------------------------------------------
| BUSCAR ANIMES (ORDENADO CORRETAMENTE)
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT
        id,
        nome,
        imagem
    FROM animes_geral
    ORDER BY ordem ASC, id DESC
";

$result = $conexao->query($sql);

$animes = [];

while ($row = $result->fetch_assoc()) {
    $animes[$row['id']] = $row;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>AnimaXone</title>

<link rel="stylesheet" href="estilo-site.css">
<link rel="stylesheet" href="estilo-menu.css">

<style>

/* ========================= */
/* ÁREA ASSISTINDO */
/* ========================= */

#area-assistindo {
    background: #1f1f1f;
    padding: 20px;
    border-radius: 12px;
    margin: 25px;
    box-shadow: 0 0 15px rgba(249, 168, 37, 0.3);
}

#area-assistindo h2 {
    color: #f9a825;
    margin-bottom: 20px;
}

.assistindo-container {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
}

.anime-assistindo-item {
    width: 130px;
    text-align: center;
}

.anime-assistindo-item img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(249,168,37,0.4);
    transition: 0.3s;
}

.anime-assistindo-item img:hover {
    transform: scale(1.05);
}

/* BOTÕES */

.btn-continuar,
.btn-completado {
    width: 100%;
    border: none;
    border-radius: 6px;
    padding: 8px;
    margin-top: 8px;
    cursor: pointer;
    font-weight: bold;
}

.btn-continuar {
    background: #4caf50;
    color: white;
}

.btn-completado {
    background: #d32f2f;
    color: white;
}

.btn-continuar:hover {
    background: #43a047;
}

.btn-completado:hover {
    background: #b71c1c;
}

/* ========================= */
/* LISTA DE ANIMES (CORRIGIDO) */
/* ========================= */

.animes_assistindo {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 20px;
    padding: 20px;
}

.anime-item {
    background: #1c1c24;
    border-radius: 12px;
    overflow: hidden;
    transition: 0.3s;
    text-align: center;
}

.anime-item:hover {
    transform: translateY(-5px);
}

.anime-item img {
    width: 100%;
    aspect-ratio: 2 / 3;
    object-fit: cover;
    display: block;
}

.anime-link {
    display: block;
    padding: 10px;
    color: white;
    font-weight: bold;
    text-decoration: none;
}

.anime-link:hover {
    color: #ff6600;
}

</style>

</head>

<body>

<div class="nome">
    <h1>AnimaXone</h1>
</div>

<?php include("./includes/menu.php"); ?>

<!-- ÁREA ASSISTINDO -->
<section id="area-assistindo">

<h2>Animes em andamento</h2>

<div class="assistindo-container" id="assistindo-container">
    <p>Nenhum anime em andamento.</p>
</div>

</section>

<!-- TODOS OS ANIMES -->
<section>

<h2 class="titulo-sessao">Todos os Animes</h2>

<div class="animes_assistindo">

<?php foreach ($animes as $anime): ?>

<div class="anime-item">

<a href="anime.php?id=<?= $anime['id']; ?>">

<?php
$img = !empty($anime['imagem'])
    ? $anime['imagem']
    : 'imagens/padrao.jpg';

$nome = htmlspecialchars($anime['nome']);
?>

<img src="<?= $img ?>" alt="<?= $nome ?>">

<span class="anime-link">
    <?= $nome ?>
</span>

</a>

</div>

<?php endforeach; ?>

</div>

</section>

<script>

const userId = <?= json_encode($idUsuario) ?>;
const localStorageKey = `animeAssistindo_${userId}`;

const imagensAnimes = {

<?php
foreach ($animes as $anime) {

    $id = (int)$anime['id'];

    $img = !empty($anime['imagem'])
        ? $anime['imagem']
        : 'imagens/padrao.jpg';

    echo "$id: '$img',";
}
?>

};

function carregarAssistindo() {
    const dados = localStorage.getItem(localStorageKey);
    return dados ? JSON.parse(dados) : [];
}

function salvarAssistindo(lista) {
    localStorage.setItem(localStorageKey, JSON.stringify(lista));
}

function removerAssistindo(idAnime) {
    let lista = carregarAssistindo();
    lista = lista.filter(anime => anime.idAnime != idAnime);
    salvarAssistindo(lista);
    atualizarAreaAssistindo();
}

function atualizarAreaAssistindo() {
    const container = document.getElementById('assistindo-container');
    const lista = carregarAssistindo();

    container.innerHTML = '';

    if (lista.length === 0) {
        container.innerHTML = '<p>Nenhum anime em andamento.</p>';
        return;
    }

    lista.forEach(item => {

        const capa = imagensAnimes[item.idAnime] || 'imagens/padrao.jpg';

        const div = document.createElement('div');
        div.className = 'anime-assistindo-item';

        div.innerHTML = `
            <img src="${capa}" alt="Anime">

            <button class="btn-continuar" data-id-ep="${item.idEp}">
                Continuar
            </button>

            <button class="btn-completado" data-id-anime="${item.idAnime}">
                Anime Completo
            </button>
        `;

        container.appendChild(div);
    });

    document.querySelectorAll('.btn-continuar').forEach(btn => {
        btn.onclick = () => {
            const idEp = btn.dataset.idEp;
            if (idEp) {
                window.location.href = `ep.php?id=${idEp}`;
            }
        };
    });

    document.querySelectorAll('.btn-completado').forEach(btn => {
        btn.onclick = () => {
            removerAssistindo(btn.dataset.idAnime);
        };
    });
}

document.addEventListener('DOMContentLoaded', atualizarAreaAssistindo);

</script>

</body>
</html>