<?php
session_start();

/*
|------------------------------------------------------------------
| PROTEÇÃO ADMIN
|------------------------------------------------------------------
*/

if (
    !isset($_SESSION['usuario']) ||
    !isset($_SESSION['admin']) ||
    $_SESSION['usuario']['email'] !== 'admin@admin.com'
) {
    header("Location: index.php");
    exit;
}

require_once("conexao.php");

$mensagem = '';

/*
|------------------------------------------------------------------
| CRIAR PASTA DE UPLOAD
|------------------------------------------------------------------
*/

$pastaUploads = "uploads/";

if (!is_dir($pastaUploads)) {
    mkdir($pastaUploads, 0777, true);
}

/*
|------------------------------------------------------------------
| CADASTRO
|------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nome'])) {

    $tipo           = trim($_POST['tipo'] ?? '');
    $nome           = trim($_POST['nome'] ?? '');
    $genero         = trim($_POST['genero'] ?? '');
    $estudio        = trim($_POST['estudio'] ?? '');
    $subgeneros     = trim($_POST['subgeneros'] ?? '');
    $fonte          = trim($_POST['fonte'] ?? '');
    $sinopse        = trim($_POST['sinopse'] ?? '');
    $temporada      = trim($_POST['temporada'] ?? '');
    $ano_lancamento = intval($_POST['ano_lancamento'] ?? 0);
    $diretor        = trim($_POST['diretor'] ?? '');

    /*
    |------------------------------------------------------------------
    | UPLOAD DA IMAGEM
    |------------------------------------------------------------------
    */

    $imagem = '';

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {

        $arquivoTmp  = $_FILES['imagem']['tmp_name'];
        $nomeArquivo = $_FILES['imagem']['name'];

        $extensao = strtolower(pathinfo($nomeArquivo, PATHINFO_EXTENSION));

        $extPermitidas = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($extensao, $extPermitidas)) {

            $mensagem = "Formato de imagem inválido.";

        } else {

            $novoNome = uniqid() . "." . $extensao;

            $caminhoFinal = $pastaUploads . $novoNome;

            if (move_uploaded_file($arquivoTmp, $caminhoFinal)) {

                $imagem = $caminhoFinal;

            } else {

                $mensagem = "Erro ao enviar imagem.";
            }
        }
    }

    if (!empty($nome) && !empty($tipo) && !empty($imagem)) {

        /*
        |------------------------------------------------------------------
        | VERIFICAÇÃO DUPLICADA
        |------------------------------------------------------------------
        */

        if ($tipo === "Anime") {

            $sqlCheck = "SELECT id FROM animes_geral WHERE nome = ?";

        } else {

            $sqlCheck = "SELECT id FROM filmes WHERE nome = ?";
        }

        $stmtCheck = $conexao->prepare($sqlCheck);

        $stmtCheck->bind_param("s", $nome);

        $stmtCheck->execute();

        $stmtCheck->store_result();

        if ($stmtCheck->num_rows > 0) {

            $mensagem = ucfirst($tipo) . " já cadastrado.";

            $stmtCheck->close();

        } else {

            $stmtCheck->close();

            /*
            |------------------------------------------------------------------
            | CADASTRO ANIME
            |------------------------------------------------------------------
            */

            if ($tipo === "Anime") {

                $sql1 = "
                    INSERT INTO animes_geral
                    (nome, imagem, genero)
                    VALUES (?, ?, ?)
                ";

                $stmt1 = $conexao->prepare($sql1);

                $stmt1->bind_param("sss", $nome, $imagem, $genero);

                $stmt1->execute();

                $anime_id = $stmt1->insert_id;

                $stmt1->close();

                $sql2 = "
                    INSERT INTO informacoes
                    (
                        anime_id,
                        estudio,
                        diretor,
                        temporada,
                        subgeneros,
                        fonte,
                        sinopse,
                        ano_lancamento
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ";

                $stmt2 = $conexao->prepare($sql2);

                $stmt2->bind_param(
                    "issssssi",
                    $anime_id,
                    $estudio,
                    $diretor,
                    $temporada,
                    $subgeneros,
                    $fonte,
                    $sinopse,
                    $ano_lancamento
                );

                $stmt2->execute();

                $stmt2->close();

                $mensagem = "Anime cadastrado com sucesso!";
            }

            /*
            |------------------------------------------------------------------
            | CADASTRO FILME
            |------------------------------------------------------------------
            */

            elseif ($tipo === "Filme") {

                $sql = "
                    INSERT INTO filmes
                    (
                        nome,
                        imagem,
                        genero,
                        estudio,
                        diretor,
                        temporada,
                        subgeneros,
                        fonte,
                        sinopse,
                        ano_lancamento
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ";

                $stmt = $conexao->prepare($sql);

                $stmt->bind_param(
                    "sssssssssi",
                    $nome,
                    $imagem,
                    $genero,
                    $estudio,
                    $diretor,
                    $temporada,
                    $subgeneros,
                    $fonte,
                    $sinopse,
                    $ano_lancamento
                );

                if ($stmt->execute()) {

                    $mensagem = "Filme cadastrado com sucesso!";

                } else {

                    $mensagem = "Erro ao cadastrar filme.";
                }

                $stmt->close();
            }

            $_POST = [];
        }

    } else {

        if (empty($mensagem)) {
            $mensagem = "Preencha os campos obrigatórios.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<title>Painel de Cadastro</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial;
    background:
    radial-gradient(circle at top,#2b1800,#0d0d12 50%);
    color:white;
    min-height:100vh;
    padding:30px;
}

/* =========================
   BOX
========================= */

.box{
    max-width:850px;
    margin:auto;
    background:rgba(20,20,30,0.95);
    border:1px solid rgba(255,180,0,0.15);
    border-radius:25px;
    padding:35px;
    box-shadow:
    0 0 40px rgba(255,180,0,0.08),
    0 0 100px rgba(0,0,0,0.5);
    backdrop-filter:blur(10px);
}

/* =========================
   TOPO
========================= */

.topo{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
    margin-bottom:35px;
    flex-wrap:wrap;
}

.grupo-topo{
    display:flex;
    gap:14px;
    flex-wrap:wrap;
}

/* =========================
   BOTÃO BASE
========================= */

.btn-topo{
    position:relative;
    padding:13px 22px;
    border-radius:14px;
    text-decoration:none;
    font-weight:bold;
    font-size:15px;
    overflow:hidden;
    transition:0.35s;
    border:1px solid rgba(255,255,255,0.08);
    backdrop-filter:blur(10px);
}

.btn-topo::before{
    content:'';
    position:absolute;
    inset:0;
    background:rgba(255,255,255,0.08);
    opacity:0;
    transition:0.3s;
}

.btn-topo:hover::before{
    opacity:1;
}

.btn-topo:hover{
    transform:translateY(-3px) scale(1.04);
}

/* =========================
   CATÁLOGO
========================= */

.btn-catalogo{
    background:
    linear-gradient(
        135deg,
        #00bfff,
        #0066ff
    );

    color:white;

    box-shadow:
    0 0 20px rgba(0,102,255,0.25);
}

.btn-catalogo:hover{
    box-shadow:
    0 0 30px rgba(0,102,255,0.5);
}

/* =========================
   CATÁLOGO MANGÁS
========================= */

.btn-mangas{
    background:
    linear-gradient(
        135deg,
        #ff00c8,
        #7b00ff
    );

    color:white;

    box-shadow:
    0 0 20px rgba(140,0,255,0.25);
}

.btn-mangas:hover{
    box-shadow:
    0 0 30px rgba(140,0,255,0.5);
}

/* =========================
   CADASTRAR MANGÁ
========================= */

.btn-cadastrar{
    background:
    linear-gradient(
        135deg,
        #ffcc00,
        #ff7b00
    );

    color:#000;

    box-shadow:
    0 0 20px rgba(255,170,0,0.25);
}

.btn-cadastrar:hover{
    box-shadow:
    0 0 30px rgba(255,170,0,0.45);
}

/* =========================
   SAIR
========================= */

.btn-sair{
    background:
    linear-gradient(
        135deg,
        #ff3d3d,
        #a80000
    );

    color:white;

    box-shadow:
    0 0 20px rgba(255,0,0,0.2);
}

.btn-sair:hover{
    box-shadow:
    0 0 30px rgba(255,0,0,0.45);
}

/* =========================
   TITULO
========================= */

h1{
    text-align:center;
    margin-bottom:35px;
    font-size:2.5rem;
    background:linear-gradient(to right,#ffcc00,#ff7b00);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

/* =========================
   FORM
========================= */

label{
    display:block;
    margin-top:18px;
    margin-bottom:8px;
    color:#ffcc66;
    font-weight:bold;
}

input,
select,
textarea{
    width:100%;
    padding:14px;
    border:none;
    outline:none;
    border-radius:14px;
    background:#1b1b29;
    color:white;
    font-size:15px;
    transition:0.3s;
}

input:focus,
select:focus,
textarea:focus{
    box-shadow:0 0 15px rgba(255,180,0,0.3);
    background:#202033;
}

textarea{
    resize:vertical;
}

button{
    width:100%;
    margin-top:35px;
    padding:16px;
    border:none;
    border-radius:16px;
    background:
    linear-gradient(135deg,#ffcc00,#ff7b00);
    color:#000;
    font-size:17px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:scale(1.02);
    box-shadow:0 0 25px rgba(255,180,0,0.35);
}

/* =========================
   PREVIEW
========================= */

.preview-container{
    margin-top:20px;
    display:flex;
    justify-content:center;
}

.preview{
    width:260px;
    height:370px;
    object-fit:cover;
    border-radius:18px;
    border:3px solid #ffb400;
    display:none;
    background:#111;
    box-shadow:0 0 25px rgba(255,180,0,0.25);
}

.info-imagem{
    margin-top:8px;
    color:#999;
    font-size:14px;
}

/* =========================
   MENSAGEM
========================= */

.mensagem{
    margin-bottom:25px;
    padding:16px;
    border-radius:12px;
    background:#1f1f2b;
    color:#ffcc66;
    text-align:center;
    border:1px solid rgba(255,180,0,0.2);
}

/* =========================
   RESPONSIVO
========================= */

@media(max-width:700px){

    body{
        padding:15px;
    }

    .box{
        padding:20px;
    }

    h1{
        font-size:2rem;
    }

    .topo{
        flex-direction:column;
        align-items:stretch;
    }

    .grupo-topo{
        width:100%;
    }

    .btn-topo{
        text-align:center;
        width:100%;
    }
}

</style>

</head>

<body>

<div class="box">

    <div class="topo">

        <div class="grupo-topo">

            <a href="catalago.php" class="btn-topo btn-catalogo">
                🎬 Catálogo
            </a>

            <a href="mangaxone.php" class="btn-topo btn-mangas">
                📚 Catálogo - Mangás
            </a>

            <a href="add_manga.php" class="btn-topo btn-cadastrar">
                ✨ Cadastrar Mangá
            </a>

        </div>

        <a href="logout.php" class="btn-topo btn-sair">
            🚪 Sair
        </a>

    </div>

    <h1>Painel de Cadastro</h1>

    <?php if (!empty($mensagem)): ?>

        <div class="mensagem">
            <?= htmlspecialchars($mensagem) ?>
        </div>

    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Nome*</label>

        <input
            type="text"
            name="nome"
            required>

        <label>Imagem*</label>

        <input
            type="file"
            name="imagem"
            accept=".jpg,.jpeg,.png,.webp"
            id="imagemInput"
            required>

        <div class="info-imagem">
            Recomendado: 640 x 904
        </div>

        <div class="preview-container">

            <img
                id="preview"
                class="preview">

        </div>

        <label>Estúdio</label>

        <input
            type="text"
            name="estudio">

        <label>Diretor</label>

        <input
            type="text"
            name="diretor">

        <label>Temporada</label>

        <input
            type="text"
            name="temporada">

        <label>Gênero</label>

        <input
            type="text"
            name="genero">

        <label>Tipo*</label>

        <select name="tipo" required>

            <option value="">
                Selecione
            </option>

            <option value="Anime">
                Anime
            </option>

            <option value="Filme">
                Filme
            </option>

        </select>

        <label>Subgêneros</label>

        <input
            type="text"
            name="subgeneros">

        <label>Fonte</label>

        <input
            type="text"
            name="fonte">

        <label>Sinopse</label>

        <textarea
            name="sinopse"
            rows="5"></textarea>

        <label>Ano de Lançamento</label>

        <input
            type="number"
            name="ano_lancamento"
            min="1900"
            max="2100">

        <button type="submit">
            ✨ Cadastrar
        </button>

    </form>

</div>

<script>

const imagemInput = document.getElementById('imagemInput');

const preview = document.getElementById('preview');

imagemInput.addEventListener('change', function(){

    const arquivo = this.files[0];

    if(arquivo){

        const reader = new FileReader();

        reader.onload = function(e){

            preview.src = e.target.result;

            preview.style.display = 'block';
        }

        reader.readAsDataURL(arquivo);
    }

});

</script>

</body>
</html>