<?php
session_start();
include 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);

    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = $conexao->prepare($sql);

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {

        $usuario = $resultado->fetch_assoc();

        if (password_verify($senha, $usuario['senha'])) {

            /*
            |--------------------------------------------------------------------------
            | LOGIN ADMIN
            |--------------------------------------------------------------------------
            */

            if ($usuario['email'] === 'admin@admin.com') {

                $_SESSION['admin'] = true;

                $_SESSION['usuario'] = [
                    'id' => $usuario['id'],
                    'nome' => $usuario['nome'],
                    'email' => $usuario['email']
                ];

                header("Location: cadastro.php");
                exit;
            }

            /*
            |--------------------------------------------------------------------------
            | LOGIN NORMAL
            |--------------------------------------------------------------------------
            */

            $_SESSION['usuario'] = [
                'id' => $usuario['id'],
                'nome' => $usuario['nome'],
                'email' => $usuario['email'],
                'imagem_perfil' => !empty($usuario['imagem_perfil'])
                    ? $usuario['imagem_perfil']
                    : 'imagens/usuario_padrao.jpg'
            ];

            header("Location: site.php");
            exit;

        } else {

            $_SESSION['erro'] = "Senha incorreta";
            $_SESSION['showLogin'] = true;

            header("Location: index.php");
            exit;
        }

    } else {

        $_SESSION['erro'] = "Usuário não encontrado";
        $_SESSION['showLogin'] = true;

        header("Location: index.php");
        exit;
    }

} else {

    header("Location: index.php");
    exit;
}
?>