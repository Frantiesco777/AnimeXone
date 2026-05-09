<?php
session_start();

/*
|--------------------------------------------------------------------------
| PROTEÇÃO ADMIN
|--------------------------------------------------------------------------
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
|--------------------------------------------------------------------------
| CRIAR PASTA DE UPLOAD
|--------------------------------------------------------------------------
*/

$pastaUploads = "uploads/";

if (!is_dir($pastaUploads)) {
    mkdir($pastaUploads, 0777, true);
}

/*
|--------------------------------------------------------------------------
| CADASTRO
|--------------------------------------------------------------------------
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
    |--------------------------------------------------------------------------
    | UPLOAD DA IMAGEM
    |--------------------------------------------------------------------------
    */

    $imagem = '';

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {

        $arquivoTmp = $_FILES['imagem']['tmp_name'];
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
        |--------------------------------------------------------------------------
        | VERIFICAÇÃO DUPLICADA
        |--------------------------------------------------------------------------
        */

        if ($tipo === "Anime") {

            $sqlCheck = "SELECT id FROM animes_geral WHERE nome = ?";

        } else {

            $sqlCheck = "SELECT id FROM filmes WHERE nome = ?";
        }

        $stmtCheck = $conexao->prepare($sqlCheck);

        if (!$stmtCheck) {
            die("Erro no prepare da verificação: " . $conexao->error);
        }

        $stmtCheck->bind_param("s", $nome);

        $stmtCheck->execute();

        $stmtCheck->store_result();

        if ($stmtCheck->num_rows > 0) {

            $mensagem = ucfirst($tipo) . " com esse nome já está cadastrado.";

            $stmtCheck->close();

        } else {

            $stmtCheck->close();

            /*
            |--------------------------------------------------------------------------
            | CADASTRO ANIME
            |--------------------------------------------------------------------------
            */

            if ($tipo === "Anime") {

                $sql1 = "
                    INSERT INTO animes_geral
                    (nome, imagem, genero)
                    VALUES (?, ?, ?)
                ";

                $stmt1 = $conexao->prepare($sql1);

                $stmt1->bind_param("sss", $nome, $imagem, $genero);

                if (!$stmt1->execute()) {
                    die("Erro ao inserir anime: " . $stmt1->error);
                }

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

                $_POST = [];
            }

            /*
            |--------------------------------------------------------------------------
            | CADASTRO FILME
            |--------------------------------------------------------------------------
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

                    $_POST = [];

                } else {

                    $mensagem = "Erro ao cadastrar filme.";
                }

                $stmt->close();
            }
        }

    } else {

        if (empty($mensagem)) {
            $mensagem = "Preencha todos os campos obrigatórios.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<title>Cadastrar Anime ou Filme</title>

<style>

body{
    font-family: Arial, sans-serif;
    background: #121212;
    color: #eee;
    padding: 20px;
}

.box{
    max-width: 700px;
    margin: auto;
    background: #222;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(255, 204, 0, 0.2);
}

h1{
    text-align: center;
    color: #ffcc00;
    margin-bottom: 20px;
}

label{
    display: block;
    margin-top: 14px;
    font-weight: bold;
}

input,
select,
button,
textarea{
    width: 100%;
    padding: 10px;
    margin-top: 6px;
    border-radius: 6px;
    border: none;
    outline: none;
    background: #333;
    color: #fff;
}

textarea{
    resize: vertical;
}

button{
    background: #ffcc00;
    color: #000;
    cursor: pointer;
    font-weight: bold;
    margin-top: 25px;
    transition: 0.3s;
}

button:hover{
    background: #e6b800;
}

.mensagem{
    margin-top: 15px;
    background: #333;
    padding: 12px;
    border-radius: 6px;
    text-align: center;
    color: #fff;
}

.topo{
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
}

.btn-topo{
    background: #ffcc00;
    color: #000;
    padding: 10px 14px;
    border-radius: 6px;
    font-weight: bold;
    text-decoration: none;
    transition: 0.3s;
}

.btn-topo:hover{
    background: #e6b800;
}

.preview-container{
    margin-top: 15px;
    display: flex;
    justify-content: center;
}

.preview{
    width: 320px;
    height: 452px;
    object-fit: cover;
    border-radius: 10px;
    border: 3px solid #ffcc00;
    display: none;
    background: #111;
}

.info-imagem{
    margin-top: 8px;
    color: #aaa;
    font-size: 14px;
}

</style>

</head>

<body>

<div class="box">

    <div class="topo">

        <a href="catalago.php" class="btn-topo">
            Catálogo
        </a>

        <a href="logout.php" class="btn-topo">
            Sair
        </a>

    </div>

    <h1>Cadastro de Animes e Filmes</h1>

    <?php if (!empty($mensagem)): ?>

        <p class="mensagem">
            <?= htmlspecialchars($mensagem) ?>
        </p>

    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Nome*</label>

        <input
            type="text"
            name="nome"
            required>

        <label>Imagem 640 x 904*</label>

        <input
            type="file"
            name="imagem"
            accept=".jpg,.jpeg,.png,.webp"
            id="imagemInput"
            required>

        <div class="info-imagem">
            Proporção recomendada: 640 x 904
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

            <option value="">Selecione</option>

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
            Cadastrar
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