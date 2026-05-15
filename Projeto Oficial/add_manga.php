<?php
session_start();

if (
    !isset($_SESSION['usuario']) ||
    !isset($_SESSION['admin']) ||
    $_SESSION['usuario']['email'] !== 'admin@admin.com'
) {
    header("Location: index.php");
    exit;
}

require_once("conexao.php");

$mensagem = "";

/* =========================
   PASTAS
========================= */

$pastaCapas = "uploads/mangas/capas/";
$pastaPDFs  = "uploads/mangas/pdfs/";

if(!is_dir($pastaCapas)){
    mkdir($pastaCapas, 0777, true);
}

if(!is_dir($pastaPDFs)){
    mkdir($pastaPDFs, 0777, true);
}

/* =========================
   CADASTRO
========================= */

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $titulo  = trim($_POST['titulo'] ?? '');
    $sinopse = trim($_POST['sinopse'] ?? '');
    $genero  = trim($_POST['genero'] ?? '');
    $autor   = trim($_POST['autor'] ?? '');
    $tipo    = trim($_POST['tipo'] ?? '');

    /* =========================
       CAPA
    ========================= */

    $capa = "";

    if(isset($_FILES['capa']) && $_FILES['capa']['error'] === 0){

        $tmpCapa = $_FILES['capa']['tmp_name'];

        $nomeCapa = uniqid() . "_" . basename($_FILES['capa']['name']);

        $extCapa = strtolower(pathinfo($nomeCapa, PATHINFO_EXTENSION));

        $permitidas = ['jpg','jpeg','png','webp'];

        if(in_array($extCapa, $permitidas)){

            $destinoCapa = $pastaCapas . $nomeCapa;

            if(move_uploaded_file($tmpCapa, $destinoCapa)){

                $capa = $destinoCapa;
            }
        }
    }

    /* =========================
       PDF
    ========================= */

    $arquivoPDF = "";

    if(isset($_FILES['arquivo_pdf']) && $_FILES['arquivo_pdf']['error'] === 0){

        $tmpPDF = $_FILES['arquivo_pdf']['tmp_name'];

        $nomePDF = uniqid() . "_" . basename($_FILES['arquivo_pdf']['name']);

        $extPDF = strtolower(pathinfo($nomePDF, PATHINFO_EXTENSION));

        if($extPDF === 'pdf'){

            $destinoPDF = $pastaPDFs . $nomePDF;

            if(move_uploaded_file($tmpPDF, $destinoPDF)){

                $arquivoPDF = $destinoPDF;
            }
        }
    }

    /* =========================
       VERIFICAÇÃO
    ========================= */

    if(
        !empty($titulo) &&
        !empty($sinopse) &&
        !empty($genero) &&
        !empty($autor) &&
        !empty($tipo) &&
        !empty($capa) &&
        !empty($arquivoPDF)
    ){

        $check = $conexao->prepare("
            SELECT id
            FROM mangas
            WHERE titulo = ?
        ");

        $check->bind_param("s", $titulo);
        $check->execute();

        $res = $check->get_result();

        if($res->num_rows > 0){

            $mensagem = "Já existe uma obra com esse título.";

        } else {

            /* =========================
               CADASTRA MANGÁ
            ========================= */

            $sql = $conexao->prepare("
                INSERT INTO mangas
                (
                    titulo,
                    capa,
                    genero,
                    autor,
                    tipo,
                    sinopse
                )
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $sql->bind_param(
                "ssssss",
                $titulo,
                $capa,
                $genero,
                $autor,
                $tipo,
                $sinopse
            );

            if($sql->execute()){

                $manga_id = $sql->insert_id;

                /* =========================
                   CRIA CAPÍTULO 1
                ========================= */

                $capitulo = $conexao->prepare("
                    INSERT INTO capitulos
                    (
                        manga_id,
                        numero,
                        titulo,
                        arquivo_pdf
                    )
                    VALUES (?, ?, ?, ?)
                ");

                $numeroCap = "1";
                $tituloCap = "Capítulo 1";

                $capitulo->bind_param(
                    "isss",
                    $manga_id,
                    $numeroCap,
                    $tituloCap,
                    $arquivoPDF
                );

                $capitulo->execute();

                $mensagem = "Obra cadastrada com sucesso!";

            } else {

                $mensagem = "Erro ao cadastrar.";
            }
        }

    } else {

        $mensagem = "Preencha todos os campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cadastrar Mangá - MangáXone</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:
    linear-gradient(
        135deg,
        #09090f,
        #11111b
    );
    font-family:Arial;
    color:white;
    min-height:100vh;
    padding:40px 20px;
}

.container{

    max-width:950px;
    margin:auto;

    background:
    rgba(18,18,28,0.95);

    border-radius:30px;

    padding:40px;

    border:1px solid rgba(255,180,0,0.15);

    box-shadow:
    0 0 40px rgba(255,140,0,0.12);
}

.topo{

    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:15px;

    margin-bottom:35px;
}

.btn-topo{

    background:
    linear-gradient(
        135deg,
        #ff7b00,
        #ffb400
    );

    color:black;
    text-decoration:none;

    padding:13px 22px;

    border-radius:14px;

    font-weight:bold;

    transition:0.3s;
}

.btn-topo:hover{

    transform:scale(1.05);

    box-shadow:
    0 0 20px rgba(255,180,0,0.35);
}

h1{

    text-align:center;

    margin-bottom:35px;

    font-size:2.5rem;

    color:#ffb400;

    text-shadow:
    0 0 20px rgba(255,180,0,0.4);
}

.grid{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(300px,1fr));

    gap:25px;
}

.input-group{

    display:flex;
    flex-direction:column;
}

label{

    margin-bottom:10px;

    color:#ffcc66;

    font-weight:bold;

    font-size:15px;
}

input,
textarea,
select{

    background:#1b1b29;

    border:none;

    outline:none;

    padding:15px;

    border-radius:16px;

    color:white;

    font-size:15px;

    transition:0.3s;
}

input:focus,
textarea:focus,
select:focus{

    box-shadow:
    0 0 15px rgba(255,180,0,0.2);
}

textarea{

    min-height:180px;

    resize:vertical;
}

.preview-area{

    margin-top:20px;

    display:flex;
    justify-content:center;
}

.preview{

    width:300px;
    height:450px;

    object-fit:cover;

    border-radius:20px;

    border:3px solid #ffb400;

    display:none;

    background:#111;
}

.info{

    margin-top:10px;

    color:#aaa;

    font-size:13px;
}

.pdf-box{

    background:#1b1b29;

    border-radius:18px;

    padding:18px;

    margin-top:10px;

    border:1px solid rgba(255,180,0,0.1);
}

.pdf-name{

    color:#ffcc66;

    margin-top:10px;
}

.btn-submit{

    width:100%;

    margin-top:40px;

    padding:18px;

    border:none;

    border-radius:18px;

    cursor:pointer;

    background:
    linear-gradient(
        135deg,
        #ff7b00,
        #ffb400
    );

    color:black;

    font-size:18px;

    font-weight:bold;

    transition:0.3s;
}

.btn-submit:hover{

    transform:scale(1.02);

    box-shadow:
    0 0 30px rgba(255,180,0,0.35);
}

.msg{

    margin-top:25px;

    background:#1d1d29;

    border-left:5px solid #ffb400;

    padding:18px;

    border-radius:14px;

    color:#ffcc66;

    text-align:center;
}

@media(max-width:700px){

    .container{
        padding:25px;
    }

    h1{
        font-size:2rem;
    }

    .preview{
        width:220px;
        height:330px;
    }
}

</style>

</head>

<body>

<div class="container">

<div class="topo">

<a href="cadastro.php" class="btn-topo">
    ← Voltar
</a>

<a href="mangaxone.php" class="btn-topo">
    📚 Catálogo - Mangás
</a>

</div>

<h1>Cadastro de Mangás</h1>

<form method="POST" enctype="multipart/form-data">

<div class="grid">

<div class="input-group">

<label>Título</label>

<input
    type="text"
    name="titulo"
    required>

</div>

<div class="input-group">

<label>Autor</label>

<input
    type="text"
    name="autor"
    required>

</div>

<div class="input-group">

<label>Gênero</label>

<input
    type="text"
    name="genero"
    required>

</div>

<div class="input-group">

<label>Tipo</label>

<select name="tipo" required>

<option value="">
    Selecione
</option>

<option value="Mangá">
    Mangá
</option>

<option value="Light Novel">
    Light Novel
</option>

<option value="Manhwa">
    Manhwa
</option>

</select>

</div>

</div>

<div class="input-group" style="margin-top:25px;">

<label>Sinopse</label>

<textarea
    name="sinopse"
    required></textarea>

</div>

<div class="input-group" style="margin-top:25px;">

<label>Capa (300 x 450)</label>

<input
    type="file"
    name="capa"
    id="capaInput"
    accept=".png,.jpg,.jpeg,.webp"
    required>

<div class="info">
    Aceita PNG, JPG, JPEG e WEBP
</div>

<div class="preview-area">

<img
    id="preview"
    class="preview">

</div>

</div>

<div class="input-group" style="margin-top:30px;">

<label>Arquivo PDF</label>

<div class="pdf-box">

<input
    type="file"
    name="arquivo_pdf"
    id="arquivoPDF"
    accept=".pdf"
    required>

<div class="info">
    Envie o mangá completo em PDF
</div>

<div class="pdf-name" id="pdfName"></div>

</div>

</div>

<button type="submit" class="btn-submit">

📚 Cadastrar Obra

</button>

</form>

<?php if($mensagem): ?>

<div class="msg">

<?= htmlspecialchars($mensagem) ?>

</div>

<?php endif; ?>

</div>

<script>

const capaInput = document.getElementById('capaInput');

const preview = document.getElementById('preview');

capaInput.addEventListener('change', function(){

    const file = this.files[0];

    if(file){

        const reader = new FileReader();

        reader.onload = function(e){

            preview.src = e.target.result;

            preview.style.display = 'block';
        }

        reader.readAsDataURL(file);
    }
});

const arquivoPDF = document.getElementById('arquivoPDF');

const pdfName = document.getElementById('pdfName');

arquivoPDF.addEventListener('change', function(){

    if(this.files[0]){

        pdfName.innerHTML =
        "📄 " + this.files[0].name;
    }
});

</script>

</body>
</html>