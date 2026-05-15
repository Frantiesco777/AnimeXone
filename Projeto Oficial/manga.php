<?php
session_start();

require_once("conexao.php");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($id <= 0){
    die("Mangá inválido.");
}

/* =========================
   BUSCA MANGÁ
========================= */

$sql = $conexao->prepare("
    SELECT *
    FROM mangas
    WHERE id = ?
");

$sql->bind_param("i", $id);
$sql->execute();

$result = $sql->get_result();

if($result->num_rows === 0){
    die("Mangá não encontrado.");
}

$manga = $result->fetch_assoc();

/* =========================
   CAPÍTULOS
========================= */

$capitulos = $conexao->prepare("
    SELECT *
    FROM capitulos
    WHERE manga_id = ?
    ORDER BY numero ASC
");

$capitulos->bind_param("i", $id);
$capitulos->execute();

$resultCap = $capitulos->get_result();

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0">

<title>
<?= htmlspecialchars($manga['titulo']) ?> - MangáXone
</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:
    linear-gradient(
        to bottom,
        #07070b,
        #0d0d14
    );
    color:white;
    font-family:Arial;
}

/* =========================
   HERO
========================= */

.hero{
    width:100%;
    height:500px;
    position:relative;
    overflow:hidden;
}

.hero img{
    width:100%;
    height:100%;
    object-fit:cover;
    filter:brightness(0.25) blur(2px);
    transform:scale(1.05);
}

.overlay{
    position:absolute;
    inset:0;
    background:
    linear-gradient(
        to top,
        #0b0b12 5%,
        rgba(0,0,0,0.2)
    );
}

/* =========================
   CONTAINER
========================= */

.container{
    max-width:1300px;
    margin:auto;
    padding:30px;
    margin-top:-220px;
    position:relative;
    z-index:10;
}

/* =========================
   TOPO
========================= */

.top-info{
    display:flex;
    gap:35px;
    flex-wrap:wrap;
    align-items:flex-end;
}

/* =========================
   CAPA
========================= */

.capa{
    width:320px;
    height:470px;
    object-fit:cover;
    border-radius:25px;
    box-shadow:
    0 0 40px rgba(255,180,0,0.25);
    border:3px solid rgba(255,180,0,0.25);
    background:#111;
}

/* =========================
   INFO
========================= */

.info{
    flex:1;
    min-width:300px;
}

.tipo{
    display:inline-block;
    background:
    linear-gradient(
        135deg,
        #ff7b00,
        #ffb400
    );
    color:black;
    padding:8px 18px;
    border-radius:999px;
    font-weight:bold;
    margin-bottom:18px;
    font-size:15px;
}

.info h1{
    font-size:4rem;
    margin-bottom:20px;
    color:#ffcc55;
    text-shadow:
    0 0 20px rgba(255,180,0,0.35);
}

.meta{
    display:flex;
    flex-wrap:wrap;
    gap:15px;
    margin-bottom:25px;
}

.meta-box{
    background:#151520;
    padding:14px 18px;
    border-radius:14px;
    border:1px solid rgba(255,255,255,0.05);
}

.meta-box strong{
    color:#ffb400;
    display:block;
    margin-bottom:5px;
}

/* =========================
   SINOPSE
========================= */

.sinopse{
    margin-top:20px;
    background:#12121b;
    padding:25px;
    border-radius:20px;
    line-height:1.8;
    color:#ddd;
    box-shadow:
    0 0 20px rgba(255,180,0,0.06);
}

/* =========================
   BOTÕES
========================= */

.actions{
    margin-top:30px;
    display:flex;
    gap:15px;
    flex-wrap:wrap;
}

.btn{
    text-decoration:none;
    padding:15px 24px;
    border-radius:14px;
    font-weight:bold;
    transition:0.3s;
}

.btn-read{
    background:
    linear-gradient(
        135deg,
        #ff7b00,
        #ffb400
    );
    color:black;
}

.btn-back{
    background:#1b1b29;
    color:white;
}

.btn:hover{
    transform:translateY(-3px);
}

/* =========================
   CAPÍTULOS
========================= */

.chapter-section{
    margin-top:50px;
}

.chapter-title{
    font-size:2rem;
    color:#ffb400;
    margin-bottom:25px;
}

.chapter-list{
    display:flex;
    flex-direction:column;
    gap:15px;
}

.chapter{
    background:#12121c;
    border-radius:18px;
    padding:22px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    text-decoration:none;
    color:white;
    transition:0.3s;
    border:1px solid rgba(255,255,255,0.04);
}

.chapter:hover{
    background:#1a1a28;
    transform:translateX(6px);
    border-color:rgba(255,180,0,0.25);
}

.chapter-num{
    font-size:1.2rem;
    font-weight:bold;
    color:#ffcc55;
}

.chapter-name{
    color:#aaa;
    margin-top:5px;
}

.read-icon{
    font-size:1.4rem;
    color:#ffb400;
}

/* =========================
   RESPONSIVO
========================= */

@media(max-width:900px){

    .hero{
        height:380px;
    }

    .container{
        margin-top:-120px;
        padding:20px;
    }

    .top-info{
        flex-direction:column;
        align-items:center;
    }

    .capa{
        width:260px;
        height:380px;
    }

    .info h1{
        font-size:2.5rem;
        text-align:center;
    }

    .meta{
        justify-content:center;
    }

    .actions{
        justify-content:center;
    }

    .info{
        text-align:center;
    }
}

</style>

</head>

<body>

<!-- HERO -->

<section class="hero">

<img
    src="<?= htmlspecialchars($manga['capa']) ?>">

<div class="overlay"></div>

</section>

<!-- CONTAINER -->

<div class="container">

<div class="top-info">

<img
    src="<?= htmlspecialchars($manga['capa']) ?>"
    class="capa">

<div class="info">

<div class="tipo">
<?= htmlspecialchars($manga['tipo']) ?>
</div>

<h1>
<?= htmlspecialchars($manga['titulo']) ?>
</h1>

<div class="meta">

<div class="meta-box">
<strong>Autor</strong>
<?= htmlspecialchars($manga['autor']) ?>
</div>

<div class="meta-box">
<strong>Gênero</strong>
<?= htmlspecialchars($manga['genero']) ?>
</div>

<div class="meta-box">
<strong>Status</strong>
<?= htmlspecialchars($manga['status']) ?>
</div>

</div>

<div class="sinopse">

<?= nl2br(htmlspecialchars($manga['sinopse'])) ?>

</div>

<div class="actions">

<a
    href="mangaxone.php"
    class="btn btn-back">

← Voltar

</a>

<?php
$primeiro = $conexao->query("
SELECT id
FROM capitulos
WHERE manga_id = $id
ORDER BY numero ASC
LIMIT 1
")->fetch_assoc();
?>

<?php if($primeiro): ?>

<a
    href="ler.php?id=<?= $primeiro['id'] ?>"
    class="btn btn-read">

📖 Começar Leitura

</a>

<?php endif; ?>

</div>

</div>

</div>

<!-- CAPÍTULOS -->

<div class="chapter-section">

<h2 class="chapter-title">
Capítulos
</h2>

<div class="chapter-list">

<?php if($resultCap->num_rows > 0): ?>

<?php while($c = $resultCap->fetch_assoc()): ?>

<a
    href="ler.php?id=<?= $c['id'] ?>"
    class="chapter">

<div>

<div class="chapter-num">

Capítulo <?= htmlspecialchars($c['numero']) ?>

</div>

<div class="chapter-name">

<?= htmlspecialchars($c['titulo']) ?>

</div>

</div>

<div class="read-icon">
→
</div>

</a>

<?php endwhile; ?>

<?php else: ?>

<div class="chapter">

<div>

<div class="chapter-num">
Nenhum capítulo disponível
</div>

<div class="chapter-name">
Adicione capítulos no painel admin
</div>

</div>

</div>

<?php endif; ?>

</div>

</div>

</div>

</body>
</html>