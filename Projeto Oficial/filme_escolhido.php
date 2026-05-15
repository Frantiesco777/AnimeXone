<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

require_once("conexao.php");

$idFilme = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($idFilme <= 0) {
    exit("Filme inválido.");
}

$userId = $_SESSION['usuario']['id'];

/* =========================================================
   BUSCA FILME
========================================================= */

$sql = $conexao->prepare("
SELECT *
FROM filmes
WHERE id = ?
");

$sql->bind_param("i", $idFilme);
$sql->execute();

$result = $sql->get_result();

if ($result->num_rows !== 1) {
    exit("Filme não encontrado.");
}

$filme = $result->fetch_assoc();

$nome = $filme['nome'];
$imagem = $filme['imagem'];

$genero = $filme['genero'] ?? 'Indefinido';
$subgeneros = $filme['subgeneros'] ?? 'N/A';
$estudio = $filme['estudio'] ?? 'Desconhecido';
$fonte = $filme['fonte'] ?? 'N/A';
$sinopse = $filme['sinopse'] ?? 'Sem sinopse.';
$diretor = $filme['diretor'] ?? 'Desconhecido';
$ano_lancamento = $filme['ano_lancamento'] ?? '---';

/* =========================================================
   REAÇÃO FILME
========================================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reacao_filme'])) {

    $tipo = $_POST['reacao_filme'];

    $check = $conexao->prepare("
        SELECT id
        FROM filme_reacoes
        WHERE filme_id=? AND usuario_id=?
    ");

    $check->bind_param("ii", $idFilme, $userId);
    $check->execute();

    $res = $check->get_result();

    if ($res->num_rows > 0) {

        $upd = $conexao->prepare("
            UPDATE filme_reacoes
            SET tipo=?
            WHERE filme_id=? AND usuario_id=?
        ");

        $upd->bind_param("sii", $tipo, $idFilme, $userId);
        $upd->execute();

    } else {

        $ins = $conexao->prepare("
            INSERT INTO filme_reacoes
            (filme_id, usuario_id, tipo)
            VALUES (?, ?, ?)
        ");

        $ins->bind_param("iis", $idFilme, $userId, $tipo);
        $ins->execute();
    }

    header("Location: filme_escolhido.php?id=$idFilme");
    exit;
}

/* =========================================================
   COMENTÁRIOS
========================================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comentario'])) {

    $comentario = trim($_POST['comentario']);
    $parent_id = $_POST['parent_id'] ?? null;

    if ($comentario !== '') {

        $ins = $conexao->prepare("
            INSERT INTO comentarios_filme
            (filme_id, usuario_id, comentario, parent_id)
            VALUES (?, ?, ?, ?)
        ");

        $ins->bind_param("iisi", $idFilme, $userId, $comentario, $parent_id);
        $ins->execute();

        header("Location: filme_escolhido.php?id=$idFilme");
        exit;
    }
}

/* =========================================================
   REAÇÃO COMENTÁRIO
========================================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reacao_comentario'])) {

    $comentario_id = $_POST['comentario_id'];
    $tipo = $_POST['reacao_comentario'];

    $check = $conexao->prepare("
        SELECT id
        FROM comentario_filme_reacoes
        WHERE comentario_id=? AND usuario_id=?
    ");

    $check->bind_param("ii", $comentario_id, $userId);
    $check->execute();

    $res = $check->get_result();

    if ($res->num_rows > 0) {

        $upd = $conexao->prepare("
            UPDATE comentario_filme_reacoes
            SET tipo=?
            WHERE comentario_id=? AND usuario_id=?
        ");

        $upd->bind_param("sii", $tipo, $comentario_id, $userId);
        $upd->execute();

    } else {

        $ins = $conexao->prepare("
            INSERT INTO comentario_filme_reacoes
            (comentario_id, usuario_id, tipo)
            VALUES (?, ?, ?)
        ");

        $ins->bind_param("iis", $comentario_id, $userId, $tipo);
        $ins->execute();
    }

    header("Location: filme_escolhido.php?id=$idFilme");
    exit;
}

/* =========================================================
   COMENTÁRIOS
========================================================= */

$comentarios = $conexao->prepare("
SELECT c.*, u.nome, u.imagem_perfil
FROM comentarios_filme c
JOIN usuarios u ON u.id = c.usuario_id
WHERE c.filme_id=? AND c.parent_id IS NULL
ORDER BY c.id DESC
");

$comentarios->bind_param("i", $idFilme);
$comentarios->execute();

$resultComentarios = $comentarios->get_result();

/* =========================================================
   LIKES
========================================================= */

$likes = $conexao->query("
SELECT COUNT(*) t
FROM filme_reacoes
WHERE filme_id=$idFilme
AND tipo='like'
")->fetch_assoc()['t'];

$dislikes = $conexao->query("
SELECT COUNT(*) t
FROM filme_reacoes
WHERE filme_id=$idFilme
AND tipo='dislike'
")->fetch_assoc()['t'];

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= htmlspecialchars($nome) ?> - AnimaXone</title>

<link rel="stylesheet" href="estilo-site.css">

<style>

/* =========================================================
   RESET
========================================================= */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#090909;
    color:white;
    font-family:Arial;
}

/* =========================================================
   LOGO TOPO
========================================================= */

.nome{
    width:100%;
    background:
    linear-gradient(
        to bottom,
        #111,
        #0b0b0b
    );

    text-align:center;

    padding:30px 20px 22px;

    border-bottom:1px solid rgba(255,102,0,0.2);

    position:relative;
    z-index:99999;
}

.nome::after{
    content:"";

    position:absolute;
    left:50%;
    bottom:0;

    transform:translateX(-50%);

    width:220px;
    height:3px;

    border-radius:50px;

    background:
    linear-gradient(
        90deg,
        transparent,
        #ff6600,
        transparent
    );
}

.nome h1{
    color:#ff6600;

    font-size:3.7rem;
    font-weight:900;

    letter-spacing:3px;

    text-transform:uppercase;

    text-shadow:
        0 0 20px rgba(255,102,0,0.5),
        0 0 45px rgba(255,102,0,0.2);

    margin:0;
}

/* =========================================================
   CORREÇÃO MENU CENTRALIZADO
========================================================= */

header{
    position:sticky !important;
    top:0;
    z-index:9999;
}

.menu-container{
    max-width:1400px !important;
    margin:0 auto !important;
}

.navegacao{
    width:100% !important;
    display:flex !important;
    justify-content:center !important;
    align-items:center !important;
}

.links-menu{
    width:100% !important;
    display:flex !important;
    justify-content:center !important;
    align-items:center !important;
    flex-wrap:wrap !important;
}

/* =========================================================
   HERO
========================================================= */

.hero{
    position:relative;
    min-height:850px;
    overflow:hidden;
}

.hero-bg{
    position:absolute;
    inset:0;
    width:100%;
    height:100%;
    object-fit:cover;
    filter:brightness(0.18) blur(3px);
}

.hero-overlay{
    position:absolute;
    inset:0;

    background:
    linear-gradient(
        to top,
        #090909 10%,
        rgba(9,9,9,0.6) 60%,
        rgba(9,9,9,0.7) 100%
    );
}

.hero-container{
    position:relative;
    z-index:10;

    max-width:1400px;
    margin:auto;

    padding:70px 40px;

    display:grid;
    grid-template-columns:380px 1fr;
    gap:45px;
    align-items:flex-start;
}

/* =========================================================
   POSTER
========================================================= */

.poster-filme{
    width:100%;
    border-radius:24px;

    box-shadow:
        0 0 40px rgba(255,102,0,0.3),
        0 0 80px rgba(0,0,0,0.6);

    border:2px solid rgba(255,255,255,0.08);
}

/* =========================================================
   INFO
========================================================= */

.hero-info h1{
    font-size:4rem;
    color:white;
    margin-bottom:30px;

    line-height:1.1;

    text-shadow:
        0 0 25px rgba(255,255,255,0.15);
}

.hero-meta{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:18px;
    margin-bottom:30px;
}

.meta-item{
    background:rgba(255,255,255,0.07);

    border:1px solid rgba(255,255,255,0.08);

    border-radius:18px;

    padding:18px;

    backdrop-filter:blur(10px);

    display:flex;
    flex-direction:column;
    gap:8px;
}

.meta-item strong{
    color:#ff6600;
    font-size:0.95rem;
}

.meta-item span{
    color:#ddd;
    line-height:1.5;
}

/* =========================================================
   SINOPSE
========================================================= */

.sinopse-box{
    background:rgba(255,255,255,0.05);

    border:1px solid rgba(255,255,255,0.08);

    border-radius:22px;

    padding:30px;

    backdrop-filter:blur(10px);
}

.sinopse-box h3{
    color:#ff6600;
    margin-bottom:20px;
    font-size:1.5rem;
}

.sinopse-box p{
    color:#ddd;
    line-height:1.9;
    font-size:1.05rem;
}

/* =========================================================
   PLAYER
========================================================= */

.player-wrapper{
    max-width:1200px;
    margin:-120px auto 40px;
    position:relative;
    z-index:20;
    padding:0 20px;
}

.player-section{
    background:#111;

    border-radius:24px;

    padding:30px;

    border:1px solid rgba(255,255,255,0.08);

    box-shadow:
        0 0 50px rgba(0,0,0,0.5);
}

.player-topo{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.player-topo h2{
    color:#ff6600;
    font-size:2rem;
}

.qualidade-player{
    background:#ff6600;
    color:black;
    font-weight:bold;
    padding:10px 18px;
    border-radius:12px;
}

.video-box{
    width:100%;
    aspect-ratio:16 / 9;
    background:black;
    border-radius:20px;
    overflow:hidden;
}

video{
    width:100%;
    height:100%;
    object-fit:cover;
}

/* =========================================================
   REAÇÕES
========================================================= */

.reacoes{
    margin-top:25px;
}

.reacoes form{
    display:flex;
    gap:15px;
}

.btn-reacao{
    background:#1f1f1f;

    border:none;

    color:white;

    padding:12px 24px;

    border-radius:14px;

    cursor:pointer;

    font-weight:bold;

    transition:0.3s;
}

.btn-reacao:hover{
    background:#ff6600;
    color:black;
    transform:translateY(-2px);
}

/* =========================================================
   COMENTÁRIOS
========================================================= */

.comentarios{
    max-width:1200px;
    margin:50px auto;
    padding:0 20px;
}

.comentarios-box{
    background:#111;

    border-radius:24px;

    padding:35px;

    border:1px solid rgba(255,255,255,0.08);
}

.comentarios h2{
    color:#ff6600;
    margin-bottom:25px;
    font-size:2rem;
}

.form-comentario textarea{
    width:100%;
    height:130px;

    background:#1a1a1a;

    border:1px solid #333;

    border-radius:18px;

    padding:20px;

    color:white;

    resize:none;

    outline:none;

    font-size:1rem;
}

.comentario{
    margin-top:30px;

    background:#181818;

    border-radius:18px;

    padding:25px;

    border:1px solid #2a2a2a;
}

.comentario-top{
    display:flex;
    align-items:center;
    gap:15px;
    margin-bottom:15px;
}

.comentario-top img{
    width:60px;
    height:60px;
    border-radius:50%;
    object-fit:cover;
    border:2px solid #ff6600;
}

.comentario-top strong{
    color:#ff6600;
    font-size:1.1rem;
}

.reply-box{
    display:none;
    margin-top:20px;
}

.reply-box textarea{
    width:100%;
    height:90px;

    background:#111;

    border:1px solid #333;

    border-radius:14px;

    padding:15px;

    color:white;

    resize:none;
}

.respostas{
    margin-top:20px;
    margin-left:30px;

    border-left:2px solid #333;

    padding-left:20px;
}

/* =========================================================
   RESPONSIVO
========================================================= */

@media(max-width:1000px){

    .hero-container{
        grid-template-columns:1fr;
    }

    .poster-area{
        max-width:350px;
        margin:auto;
    }

    .hero-info h1{
        font-size:2.8rem;
    }

    .player-wrapper{
        margin-top:-60px;
    }
}

@media(max-width:700px){

    .nome h1{
        font-size:2.5rem;
    }

    .hero{
        min-height:auto;
    }

    .hero-container{
        padding:40px 20px;
    }

    .hero-info h1{
        font-size:2.2rem;
    }

    .player-topo{
        flex-direction:column;
        align-items:flex-start;
        gap:15px;
    }

    .reacoes form{
        flex-wrap:wrap;
    }
}

</style>

<script>

function toggleReply(id){

    const box = document.getElementById("reply-" + id);

    box.style.display =
        box.style.display === "block"
        ? "none"
        : "block";
}

</script>

</head>

<body>

<div class="nome">
    <h1>AnimaXone</h1>
</div>

<?php include("includes/menu.php"); ?>

<!-- HERO -->

<section class="hero">

<img
    src="<?= htmlspecialchars($imagem) ?>"
    class="hero-bg">

<div class="hero-overlay"></div>

<div class="hero-container">

<div class="poster-area">

<img
    src="<?= htmlspecialchars($imagem) ?>"
    class="poster-filme">

</div>

<div class="hero-info">

<h1><?= htmlspecialchars($nome) ?></h1>

<div class="hero-meta">

<div class="meta-item">
<strong>🎬 Gênero</strong>
<span><?= htmlspecialchars($genero) ?></span>
</div>

<div class="meta-item">
<strong>✨ Subgêneros</strong>
<span><?= htmlspecialchars($subgeneros) ?></span>
</div>

<div class="meta-item">
<strong>📅 Ano</strong>
<span><?= htmlspecialchars($ano_lancamento) ?></span>
</div>

<div class="meta-item">
<strong>🎥 Diretor</strong>
<span><?= htmlspecialchars($diretor) ?></span>
</div>

<div class="meta-item">
<strong>🏢 Estúdio</strong>
<span><?= htmlspecialchars($estudio) ?></span>
</div>

<div class="meta-item">
<strong>📚 Fonte</strong>
<span><?= htmlspecialchars($fonte) ?></span>
</div>

</div>

<div class="sinopse-box">

<h3>📖 Sinopse</h3>

<p>
<?= nl2br(htmlspecialchars($sinopse)) ?>
</p>

</div>

</div>

</div>

</section>

<!-- PLAYER -->

<section class="player-wrapper">

<div class="player-section">

<div class="player-topo">

<h2>▶ Assistir Filme</h2>

<div class="qualidade-player">
FULL HD
</div>

</div>

<div class="video-box">

<video controls poster="<?= htmlspecialchars($imagem) ?>">

<source
    src="videos/filme<?= $idFilme ?>.mp4"
    type="video/mp4">

</video>

</div>

<div class="reacoes">

<form method="POST">

<button
    class="btn-reacao"
    name="reacao_filme"
    value="like">

👍 <?= $likes ?>

</button>

<button
    class="btn-reacao"
    name="reacao_filme"
    value="dislike">

👎 <?= $dislikes ?>

</button>

</form>

</div>

</div>

</section>

<!-- COMENTÁRIOS -->

<section class="comentarios">

<div class="comentarios-box">

<h2>💬 Comentários</h2>

<form method="POST" class="form-comentario">

<textarea
    name="comentario"
    placeholder="Escreva um comentário..."
    required></textarea>

<button class="btn-reacao" style="margin-top:20px;">
Enviar comentário
</button>

</form>

<?php while($c = $resultComentarios->fetch_assoc()): ?>

<?php

$idC = $c['id'];

$likeC = $conexao->query("
SELECT COUNT(*) t
FROM comentario_filme_reacoes
WHERE comentario_id=$idC
AND tipo='like'
")->fetch_assoc()['t'];

$dislikeC = $conexao->query("
SELECT COUNT(*) t
FROM comentario_filme_reacoes
WHERE comentario_id=$idC
AND tipo='dislike'
")->fetch_assoc()['t'];

?>

<div class="comentario">

<div class="comentario-top">

<img src="<?= $c['imagem_perfil'] ?: 'imagens/usuario_padrao.jpg' ?>">

<div>
<strong><?= $c['nome'] ?></strong>
</div>

</div>

<p><?= nl2br(htmlspecialchars($c['comentario'])) ?></p>

<div class="reacoes">

<form method="POST">

<input
    type="hidden"
    name="comentario_id"
    value="<?= $idC ?>">

<button
    class="btn-reacao"
    name="reacao_comentario"
    value="like">

👍 <?= $likeC ?>

</button>

<button
    class="btn-reacao"
    name="reacao_comentario"
    value="dislike">

👎 <?= $dislikeC ?>

</button>

</form>

<button
    class="btn-reacao"
    onclick="toggleReply(<?= $idC ?>)">

Responder

</button>

</div>

<div class="reply-box" id="reply-<?= $idC ?>">

<form method="POST">

<input
    type="hidden"
    name="parent_id"
    value="<?= $idC ?>">

<textarea
    name="comentario"
    required
    placeholder="Responder comentário..."></textarea>

<button class="btn-reacao" style="margin-top:15px;">
Responder
</button>

</form>

</div>

<div class="respostas">

<?php

$r = $conexao->prepare("
SELECT c.*, u.nome
FROM comentarios_filme c
JOIN usuarios u ON u.id = c.usuario_id
WHERE parent_id=?
");

$r->bind_param("i", $idC);
$r->execute();

$res = $r->get_result();

while($r2 = $res->fetch_assoc()):

?>

<p style="margin-bottom:15px;">

<b style="color:#ff6600;">
<?= $r2['nome'] ?>
</b>

<br><br>

<?= htmlspecialchars($r2['comentario']) ?>

</p>

<?php endwhile; ?>

</div>

</div>

<?php endwhile; ?>

</div>

</section>

</body>
</html>