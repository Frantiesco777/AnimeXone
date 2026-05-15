<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

require_once("conexao.php");

$idEp = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($idEp <= 0) {
    exit("Episódio inválido.");
}

$userId = $_SESSION['usuario']['id'];

/* =========================
   EPISÓDIO
========================= */

$sql = $conexao->prepare("
SELECT e.id, e.numero,
       t.nome AS temporada_nome,
       a.nome AS anime_nome,
       t.anime_id
FROM episodios e
INNER JOIN temporadas_animes t
ON e.temporada_id = t.id
INNER JOIN animes_geral a
ON t.anime_id = a.id
WHERE e.id = ?
");

$sql->bind_param("i", $idEp);
$sql->execute();

$ep = $sql->get_result()->fetch_assoc();

if (!$ep) {
    exit("Episódio não encontrado.");
}

$anime = $ep['anime_nome'];
$temporada = $ep['temporada_nome'];
$numero = $ep['numero'];
$animeId = $ep['anime_id'];

/* =========================
   LIKE / DISLIKE EP
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['reacao_ep'])) {

    $tipo = $_POST['reacao_ep'];

    $check = $conexao->prepare("
        SELECT id
        FROM ep_reacoes
        WHERE ep_id=? AND usuario_id=?
    ");

    $check->bind_param("ii", $idEp, $userId);
    $check->execute();

    $res = $check->get_result();

    if ($res->num_rows > 0) {

        $upd = $conexao->prepare("
            UPDATE ep_reacoes
            SET tipo=?
            WHERE ep_id=? AND usuario_id=?
        ");

        $upd->bind_param(
            "sii",
            $tipo,
            $idEp,
            $userId
        );

        $upd->execute();

    } else {

        $ins = $conexao->prepare("
            INSERT INTO ep_reacoes
            (ep_id, usuario_id, tipo)
            VALUES (?, ?, ?)
        ");

        $ins->bind_param(
            "iis",
            $idEp,
            $userId,
            $tipo
        );

        $ins->execute();
    }

    header("Location: ep.php?id=$idEp");
    exit;
}

/* =========================
   LIKE / DISLIKE COMENTÁRIO
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['reacao_comentario'])) {

    $comentario_id =
    intval($_POST['comentario_id']);

    $tipo =
    $_POST['reacao_comentario'];

    $check = $conexao->prepare("
        SELECT id
        FROM comentario_reacoes
        WHERE comentario_id=? AND usuario_id=?
    ");

    $check->bind_param(
        "ii",
        $comentario_id,
        $userId
    );

    $check->execute();

    $res = $check->get_result();

    if ($res->num_rows > 0) {

        $upd = $conexao->prepare("
            UPDATE comentario_reacoes
            SET tipo=?
            WHERE comentario_id=? AND usuario_id=?
        ");

        $upd->bind_param(
            "sii",
            $tipo,
            $comentario_id,
            $userId
        );

        $upd->execute();

    } else {

        $ins = $conexao->prepare("
            INSERT INTO comentario_reacoes
            (comentario_id, usuario_id, tipo)
            VALUES (?, ?, ?)
        ");

        $ins->bind_param(
            "iis",
            $comentario_id,
            $userId,
            $tipo
        );

        $ins->execute();
    }

    header("Location: ep.php?id=$idEp");
    exit;
}

/* =========================
   COMENTÁRIOS
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['comentario'])) {

    $comentario =
    trim($_POST['comentario']);

    $parent_id =
    !empty($_POST['parent_id'])
        ? intval($_POST['parent_id'])
        : null;

    if ($comentario !== '') {

        $ins = $conexao->prepare("
            INSERT INTO comentarios_ep
            (ep_id, usuario_id, comentario, parent_id)
            VALUES (?, ?, ?, ?)
        ");

        $ins->bind_param(
            "iisi",
            $idEp,
            $userId,
            $comentario,
            $parent_id
        );

        $ins->execute();

        header("Location: ep.php?id=$idEp");
        exit;
    }
}

/* =========================
   LISTA COMENTÁRIOS
========================= */

$comentarios = $conexao->prepare("
SELECT c.*, u.nome, u.imagem_perfil
FROM comentarios_ep c
JOIN usuarios u
ON u.id = c.usuario_id
WHERE c.ep_id = ?
AND c.parent_id IS NULL
ORDER BY c.id DESC
");

$comentarios->bind_param("i", $idEp);
$comentarios->execute();

$resultComentarios =
$comentarios->get_result();

/* =========================
   CONTAGEM REAÇÕES EP
========================= */

$likes = $conexao->query("
SELECT COUNT(*) AS t
FROM ep_reacoes
WHERE ep_id=$idEp
AND tipo='like'
")->fetch_assoc()['t'];

$dislikes = $conexao->query("
SELECT COUNT(*) AS t
FROM ep_reacoes
WHERE ep_id=$idEp
AND tipo='dislike'
")->fetch_assoc()['t'];

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
<?= htmlspecialchars($anime) ?>
- Episódio <?= $numero ?>
</title>

<link rel="stylesheet" href="estilo-site.css">
<link rel="stylesheet" href="estilo-menu.css">

<style>

body{
    margin:0;
    background:#0f0f14;
    color:#fff;
    font-family:Arial;
}

/* TOPO */

.nome{
    text-align:center;
    padding:20px;
    background:#1c1c24;
    border-bottom:2px solid #ff6600;
}

.nome h1{
    color:#ff6600;
    margin:0;
    font-size:42px;
}

/* EP */

.header-ep{
    text-align:center;
    margin-top:25px;
}

.header-ep h2{
    color:#ff6600;
}

/* PLAYER */

.player{
    max-width:1000px;
    margin:25px auto;
    background:#1c1c24;
    padding:15px;
    border-radius:14px;
    box-shadow:0 0 20px rgba(255,102,0,0.15);
}

video{
    width:100%;
    border-radius:12px;
}

/* BOTÕES */

.likebtn{
    background:#222;
    border:1px solid #333;
    color:#fff;
    padding:10px 15px;
    border-radius:10px;
    cursor:pointer;
    margin:4px;
    transition:0.3s;
    font-weight:bold;
}

.likebtn:hover{
    background:#ff6600;
    color:#000;
}

/* COMENTÁRIOS */

.comentarios{
    max-width:1000px;
    margin:40px auto;
    background:#1c1c24;
    padding:25px;
    border-radius:14px;
    box-shadow:0 0 20px rgba(255,102,0,0.1);
}

.comentarios h3{
    color:#ff6600;
}

.comentario-form textarea{
    width:100%;
    height:90px;
    background:#111;
    border:none;
    color:#fff;
    border-radius:10px;
    padding:12px;
    resize:none;
    margin-bottom:10px;
}

.comentario{
    margin-top:25px;
    padding-bottom:20px;
    border-bottom:1px solid #333;
}

.comentario-topo{
    display:flex;
    align-items:center;
    gap:12px;
}

.comentario-topo img{
    width:52px;
    height:52px;
    border-radius:50%;
    object-fit:cover;
}

.comentario strong{
    color:#ff6600;
}

.reply-box{
    display:none;
    margin-left:60px;
    margin-top:15px;
}

.reply-box textarea{
    width:100%;
    height:70px;
    background:#111;
    border:none;
    color:#fff;
    border-radius:10px;
    padding:10px;
    resize:none;
}

.respostas{
    margin-left:60px;
    margin-top:15px;
    border-left:2px solid #333;
    padding-left:15px;
}

.resposta{
    margin-bottom:12px;
}

.resposta strong{
    color:#ff6600;
}

</style>

<script>

function toggleReply(id){

    const box =
    document.getElementById(
        "reply-" + id
    );

    if(box.style.display === "block"){

        box.style.display = "none";

    }else{

        box.style.display = "block";
    }
}

</script>

</head>

<body>

<!-- NOME SITE -->

<div class="nome">

<h1>AnimeXone</h1>

</div>

<!-- MENU -->

<?php include("./includes/menu.php"); ?>

<!-- TÍTULO EP -->

<div class="header-ep">

<h2>
<?= htmlspecialchars($anime) ?>
</h2>

<p>
<?= htmlspecialchars($temporada) ?>
- Episódio <?= $numero ?>
</p>

</div>

<!-- PLAYER -->

<div class="player">

<video controls>

<source
src="episodio_video.php?id=<?= $idEp ?>">

</video>

</div>

<!-- REAÇÕES EP -->

<div style="text-align:center;">

<form method="POST">

<button
class="likebtn"
name="reacao_ep"
value="like">

👍 <?= $likes ?>

</button>

<button
class="likebtn"
name="reacao_ep"
value="dislike">

👎 <?= $dislikes ?>

</button>

</form>

</div>

<!-- BOTÕES ASSISTIR -->

<div style="text-align:center; margin-top:20px;">

<button
class="likebtn"
id="btnAssistir">

📌 Assistir Mais Tarde

</button>

<button
class="likebtn"
id="btnCompletar">

✅ Anime Completo

</button>

</div>

<!-- COMENTÁRIOS -->

<div class="comentarios">

<h3>Comentários</h3>

<form method="POST" class="comentario-form">

<textarea
name="comentario"
placeholder="Escreva um comentário..."
required></textarea>

<button class="likebtn">
Enviar Comentário
</button>

</form>

<?php while($c = $resultComentarios->fetch_assoc()): ?>

<?php

$idC = $c['id'];

$likeC = $conexao->query("
SELECT COUNT(*) t
FROM comentario_reacoes
WHERE comentario_id=$idC
AND tipo='like'
")->fetch_assoc()['t'];

$dislikeC = $conexao->query("
SELECT COUNT(*) t
FROM comentario_reacoes
WHERE comentario_id=$idC
AND tipo='dislike'
")->fetch_assoc()['t'];

?>

<div class="comentario">

<div class="comentario-topo">

<img
src="<?= $c['imagem_perfil']
?: 'imagens/usuario_padrao.jpg' ?>">

<div>

<strong>
<?= htmlspecialchars($c['nome']) ?>
</strong>

</div>

</div>

<p>

<?= nl2br(
htmlspecialchars($c['comentario'])
) ?>

</p>

<!-- REAÇÕES COMENTÁRIO -->

<form method="POST">

<input
type="hidden"
name="comentario_id"
value="<?= $idC ?>">

<button
class="likebtn"
name="reacao_comentario"
value="like">

👍 <?= $likeC ?>

</button>

<button
class="likebtn"
name="reacao_comentario"
value="dislike">

👎 <?= $dislikeC ?>

</button>

</form>

<!-- RESPONDER -->

<button
class="likebtn"
onclick="toggleReply(<?= $idC ?>)">

Responder

</button>

<!-- CAIXA RESPOSTA -->

<div
class="reply-box"
id="reply-<?= $idC ?>">

<form method="POST">

<input
type="hidden"
name="parent_id"
value="<?= $idC ?>">

<textarea
name="comentario"
placeholder="Responder comentário..."
required></textarea>

<button class="likebtn">
Enviar Resposta
</button>

</form>

</div>

<!-- RESPOSTAS -->

<div class="respostas">

<?php

$r = $conexao->prepare("
SELECT c.*, u.nome
FROM comentarios_ep c
JOIN usuarios u
ON u.id = c.usuario_id
WHERE parent_id=?
ORDER BY c.id ASC
");

$r->bind_param("i", $idC);
$r->execute();

$res = $r->get_result();

while($r2 = $res->fetch_assoc()):

?>

<div class="resposta">

<p>

<strong>
<?= htmlspecialchars($r2['nome']) ?>
</strong>

<?= nl2br(
htmlspecialchars($r2['comentario'])
) ?>

</p>

</div>

<?php endwhile; ?>

</div>

</div>

<?php endwhile; ?>

</div>

<script>

/* =========================
   ASSISTIR MAIS TARDE
========================= */

const userId =
<?= json_encode($_SESSION['usuario']['id']) ?>;

const localStorageKey =
`animeAssistindo_${userId}`;

const animeId =
<?= json_encode($animeId) ?>;

const epId =
<?= json_encode($idEp) ?>;

const epNumero =
<?= json_encode($numero) ?>;

function carregarAssistindo(){

    const dados =
    localStorage.getItem(localStorageKey);

    return dados
        ? JSON.parse(dados)
        : [];
}

function salvarAssistindo(lista){

    localStorage.setItem(
        localStorageKey,
        JSON.stringify(lista)
    );
}

/* BOTÃO ASSISTIR */

document
.getElementById('btnAssistir')
.addEventListener('click', () => {

    let lista =
    carregarAssistindo();

    const index =
    lista.findIndex(
        anime => anime.idAnime == animeId
    );

    const animeObj = {

        idAnime: animeId,
        idEp: epId,
        episodio: epNumero
    };

    if(index !== -1){

        lista[index] = animeObj;

    }else{

        lista.push(animeObj);
    }

    salvarAssistindo(lista);

    alert(
        'Anime salvo em Assistir Mais Tarde!'
    );
});

/* BOTÃO COMPLETO */

document
.getElementById('btnCompletar')
.addEventListener('click', () => {

    let lista =
    carregarAssistindo();

    lista = lista.filter(
        anime => anime.idAnime != animeId
    );

    salvarAssistindo(lista);

    alert(
        'Anime removido da lista!'
    );
});

</script>

</body>
</html>