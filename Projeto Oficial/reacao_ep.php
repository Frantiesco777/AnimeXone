<?php
session_start();
require_once("conexao.php");

if (!isset($_SESSION['usuario'])) {
    exit;
}

$userId = $_SESSION['usuario']['id'];

$epId = intval($_POST['ep_id']);
$tipo = $_POST['tipo'];

$check = $conexao->prepare("
    SELECT id, tipo
    FROM ep_reacoes
    WHERE ep_id=? AND usuario_id=?
");

$check->bind_param("ii", $epId, $userId);
$check->execute();

$res = $check->get_result();

if ($res->num_rows > 0) {

    $dados = $res->fetch_assoc();

    if ($dados['tipo'] === $tipo) {

        $del = $conexao->prepare("
            DELETE FROM ep_reacoes
            WHERE ep_id=? AND usuario_id=?
        ");

        $del->bind_param("ii", $epId, $userId);
        $del->execute();

    } else {

        $up = $conexao->prepare("
            UPDATE ep_reacoes
            SET tipo=?
            WHERE ep_id=? AND usuario_id=?
        ");

        $up->bind_param("sii", $tipo, $epId, $userId);
        $up->execute();
    }

} else {

    $ins = $conexao->prepare("
        INSERT INTO ep_reacoes
        (ep_id, usuario_id, tipo)
        VALUES (?, ?, ?)
    ");

    $ins->bind_param("iis", $epId, $userId, $tipo);
    $ins->execute();
}
?>