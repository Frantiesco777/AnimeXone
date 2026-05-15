<?php
session_start();
require_once("conexao.php");

/* BUSCA MANGÁS */

$result = $conexao->query("SELECT id, titulo, capa FROM mangas ORDER BY id DESC");

if (!$result) {
    die("Erro SQL: " . $conexao->error);
}

if ($result->num_rows == 0) {
    die("Nenhum mangá cadastrado na tabela mangas.");
}

?>



<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>MangáXone</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#0b0b10;
    color:white;
}

header{
    padding:25px;
    text-align:center;
    font-size:28px;
    font-weight:bold;
    color:#ffb400;
    letter-spacing:2px;
}

.container{
    max-width:1200px;
    margin:auto;
    padding:20px;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:20px;
}

.card{
    background:#141420;
    border-radius:15px;
    overflow:hidden;
    transition:0.3s;
    text-decoration:none;
    color:white;
    box-shadow:0 0 15px rgba(255,180,0,0.1);
}

.card:hover{
    transform:scale(1.05);
    box-shadow:0 0 25px rgba(255,180,0,0.3);
}

.card img{
    width:100%;
    height:260px;
    object-fit:cover;
}

.card h3{
    padding:10px;
    font-size:16px;
    text-align:center;
    color:#ffcc55;
}
</style>
</head>

<body>

<header>MangáXone 📚</header>

<div class="container">

<?php while($m = $result->fetch_assoc()): ?>

<a href="manga.php?id=<?= $m['id'] ?>" class="card">
    <img src="<?= htmlspecialchars($m['capa']) ?>">
    <h3><?= htmlspecialchars($m['titulo']) ?></h3>
</a>

<?php endwhile; ?>

</div>

</body>
</html>