<?php
session_start();
require_once("conexao.php");

if (!isset($_SESSION['usuario'])) {
    exit;
}

$userId = $_SESSION['usuario']['id'];

$comentarioId = intval($_POST['comentario_id']);
$tipo = $_POST['tipo'];

$check = $conexao->prepare("
    SELECT id, tipo
    FROM comentario_reacoes
    WHERE comentario_id=? AND usuario_id=?
");

$check->bind_param("ii", $comentarioId, $userId);
$check->execute();

$res = $check->get_result();

if ($res->num_rows > 0) {

    $dados = $res->fetch_assoc();

    if ($dados['tipo'] === $tipo) {

        $del = $conexao->prepare("
            DELETE FROM comentario_reacoes
            WHERE comentario_id=? AND usuario_id=?
        ");

        $del->bind_param("ii", $comentarioId, $userId);
        $del->execute();

    } else {

        $up = $conexao->prepare("
            UPDATE comentario_reacoes
            SET tipo=?
            WHERE comentario_id=? AND usuario_id=?
        ");

        $up->bind_param("sii", $tipo, $comentarioId, $userId);
        $up->execute();
    }

} else {

    $ins = $conexao->prepare("
        INSERT INTO comentario_reacoes
        (comentario_id, usuario_id, tipo)
        VALUES (?, ?, ?)
    ");

    $ins->bind_param("iis", $comentarioId, $userId, $tipo);
    $ins->execute();
}
?>