<?php
require_once("conexao.php");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($id <= 0){
    die("Capítulo inválido.");
}

/* =========================
   BUSCA CAPÍTULO
========================= */

$sql = $conexao->prepare("
    SELECT c.*, m.titulo AS manga_titulo
    FROM capitulos c
    JOIN mangas m ON m.id = c.manga_id
    WHERE c.id = ?
");

$sql->bind_param("i", $id);
$sql->execute();

$result = $sql->get_result();

if($result->num_rows === 0){
    die("Capítulo não encontrado.");
}

$cap = $result->fetch_assoc();

$pdf = $cap['arquivo_pdf'];
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
<?= $cap['manga_titulo'] ?> - Cap <?= $cap['numero'] ?>
</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#050505;
    font-family:Arial;
    color:white;
}

/* TOPO */

.topbar{
    width:100%;
    background:#111;
    padding:18px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    position:sticky;
    top:0;
    z-index:999;
    border-bottom:1px solid #222;
}

.title{
    font-size:20px;
    color:#ffb400;
    font-weight:bold;
}

.btn{
    text-decoration:none;
    background:linear-gradient(
        135deg,
        #ff7b00,
        #ffb400
    );
    color:black;
    padding:12px 18px;
    border-radius:12px;
    font-weight:bold;
}

/* LEITOR */

.reader{
    width:100%;
    height:calc(100vh - 80px);
}

.reader iframe{
    width:100%;
    height:100%;
    border:none;
    background:#000;
}

</style>

</head>

<body>

<div class="topbar">

<div class="title">

<?= htmlspecialchars($cap['manga_titulo']) ?>
 —
 Capítulo <?= htmlspecialchars($cap['numero']) ?>

</div>

<a
href="manga.php?id=<?= $cap['manga_id'] ?>"
class="btn">

← Voltar

</a>

</div>

<div class="reader">

<iframe
src="<?= htmlspecialchars($pdf) ?>">
</iframe>

</div>

</body>
</html>