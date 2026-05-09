<?php
session_start();

if (!isset($_SESSION['usuario']['id'])) {
    die("Usuário não autenticado.");
}

require_once("conexao.php");

$usuarioId = $_SESSION['usuario']['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $novoNome  = trim($_POST['editName'] ?? '');
    $novoEmail = trim($_POST['editEmail'] ?? '');

    if (empty($novoNome) || empty($novoEmail)) {
        die("Preencha todos os campos.");
    }

    /*
    |--------------------------------------------------------------------------
    | IMAGEM PADRÃO
    |--------------------------------------------------------------------------
    */

    $imagemPerfil = $_SESSION['usuario']['imagem_perfil'] ?? 'imagens/usuario_padrao.jpg';

    /*
    |--------------------------------------------------------------------------
    | UPLOAD DA NOVA IMAGEM
    |--------------------------------------------------------------------------
    */

    if (
        isset($_FILES['editImage']) &&
        $_FILES['editImage']['error'] === UPLOAD_ERR_OK
    ) {

        $arquivoTmp   = $_FILES['editImage']['tmp_name'];
        $nomeOriginal = $_FILES['editImage']['name'];

        $extensao = strtolower(
            pathinfo($nomeOriginal, PATHINFO_EXTENSION)
        );

        $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($extensao, $extensoesPermitidas)) {
            die("Tipo de imagem não permitido.");
        }

        /*
        |--------------------------------------------------------------------------
        | CRIA PASTA
        |--------------------------------------------------------------------------
        */

        $pastaUploads = 'uploads/perfis/';

        if (!is_dir($pastaUploads)) {
            mkdir($pastaUploads, 0755, true);
        }

        /*
        |--------------------------------------------------------------------------
        | NOVO NOME DA IMAGEM
        |--------------------------------------------------------------------------
        */

        $novoNomeArquivo =
            'perfil_' .
            uniqid() .
            '.' .
            $extensao;

        $destino = $pastaUploads . $novoNomeArquivo;

        /*
        |--------------------------------------------------------------------------
        | MOVE IMAGEM
        |--------------------------------------------------------------------------
        */

        if (move_uploaded_file($arquivoTmp, $destino)) {

            $imagemPerfil = $destino;

        } else {

            die("Erro ao salvar imagem.");
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ATUALIZA USUÁRIO
    |--------------------------------------------------------------------------
    */

    $sql = $conexao->prepare("
        UPDATE usuarios
        SET
            nome = ?,
            email = ?,
            imagem_perfil = ?
        WHERE id = ?
    ");

    if (!$sql) {
        die("Erro SQL: " . $conexao->error);
    }

    $sql->bind_param(
        "sssi",
        $novoNome,
        $novoEmail,
        $imagemPerfil,
        $usuarioId
    );

    if ($sql->execute()) {

        /*
        |--------------------------------------------------------------------------
        | ATUALIZA SESSÃO
        |--------------------------------------------------------------------------
        */

        $_SESSION['usuario']['nome'] = $novoNome;

        $_SESSION['usuario']['email'] = $novoEmail;

        $_SESSION['usuario']['imagem_perfil'] = $imagemPerfil;

        header("Location: site.php?perfil=atualizado");

        exit;

    } else {

        die("Erro ao atualizar perfil.");
    }

} else {

    header("Location: site.php");
    exit;
}
?>