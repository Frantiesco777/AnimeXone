<?php
include("conexao.php");

$pesquisa = $_GET['busca'] ?? '';

if (empty($pesquisa)) {
    header("Location: site.php");
    exit;
}

$pesquisa = $conexao->real_escape_string($pesquisa);

/*
|----------------------------
| BUSCA ANIMES
|----------------------------
*/
$sqlAnimes = "
    SELECT id, nome, imagem, 'anime' AS tipo
    FROM animes_geral
    WHERE nome LIKE '%$pesquisa%'
";

/*
|----------------------------
| BUSCA FILMES
|----------------------------
*/
$sqlFilmes = "
    SELECT id, nome, imagem, 'filme' AS tipo
    FROM filmes
    WHERE nome LIKE '%$pesquisa%'
";

$resultAnimes = $conexao->query($sqlAnimes);
$resultFilmes = $conexao->query($sqlFilmes);

$results = [];

while ($row = $resultAnimes->fetch_assoc()) {
    $results[] = $row;
}

while ($row = $resultFilmes->fetch_assoc()) {
    $results[] = $row;
}

/*
|----------------------------
| SE SÓ TEM 1 RESULTADO
|----------------------------
*/
if (count($results) === 1) {

    $item = $results[0];

    if ($item['tipo'] === 'anime') {
        header("Location: anime.php?id=" . $item['id']);
        exit;
    } else {
        header("Location: filme_escolhido.php?id=" . $item['id']);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Resultados da busca - AnimaXone</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="estilo-site.css">
<link rel="stylesheet" href="estilo-menu.css">

<style>

body{
    background:#111;
    color:#fff;
    font-family:Arial;
}

/* TÍTULO SITE */
.nome {
    text-align:center;
    padding:30px;
    background:#1b1b1b;
    border-bottom:2px solid #ff6600;
}

.nome h1{
    color:#ff6600;
}

/* RESULTADOS */
h1{
    color:#ff6600;
    margin:20px;
}

.lista-resultados{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(180px,1fr));
    gap:20px;
    padding:20px;
}

.card-resultado{
    background:#1c1c24;
    padding:10px;
    border-radius:12px;
    text-decoration:none;
    color:#fff;
    transition:0.3s;
    border:1px solid #333;
}

.card-resultado:hover{
    transform:scale(1.05);
    border-color:#ff6600;
}

.card-resultado img{
    width:100%;
    height:250px;
    object-fit:cover;
    border-radius:10px;
}

.card-resultado p{
    margin-top:10px;
    font-weight:bold;
    text-align:center;
}

small{
    display:block;
    text-align:center;
    color:#ff6600;
}

/* NÃO ENCONTRADO */
.nenhum-resultado{
    text-align:center;
    margin-top:80px;
}

.nenhum-resultado h2{
    color:#ff6600;
    margin-bottom:15px;
}

.nenhum-resultado a{
    display:inline-block;
    margin-top:20px;
    padding:10px 15px;
    background:#ff6600;
    color:#000;
    text-decoration:none;
    border-radius:8px;
    font-weight:bold;
}

.nenhum-resultado a:hover{
    background:#ff8533;
}

</style>

</head>

<body>

<!-- TÍTULO DO SITE -->
<div class="nome">
    <h1>AnimaXone</h1>
</div>

<!-- MENU -->
<?php include("includes/menu.php"); ?>

<h1>Resultados para: <?= htmlspecialchars($pesquisa) ?></h1>

<?php if (count($results) > 0): ?>

<div class="lista-resultados">

    <?php foreach ($results as $item): ?>

        <a class="card-resultado"
           href="<?= $item['tipo'] === 'anime'
                ? 'anime.php?id=' . $item['id']
                : 'filme_escolhido.php?id=' . $item['id']; ?>">

            <img src="<?= htmlspecialchars($item['imagem'] ?? 'imagens/padrao.jpg') ?>">

            <p><?= htmlspecialchars($item['nome']) ?></p>

            <small><?= strtoupper($item['tipo']) ?></small>

        </a>

    <?php endforeach; ?>

</div>

<?php else: ?>

<div class="nenhum-resultado">

    <h2>Nenhum resultado encontrado 😢</h2>

    <p>Não encontramos nada para: <strong><?= htmlspecialchars($pesquisa) ?></strong></p>

    <a href="site.php">Voltar para Home</a>

</div>

<?php endif; ?>

</body>
</html>