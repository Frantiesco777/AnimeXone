<?php
header('Content-Type: application/json; charset=utf-8');

if (!isset($_GET['q']) || strlen(trim($_GET['q'])) < 2) {
    echo json_encode([]);
    exit;
}

$q = trim($_GET['q']);

// Conexão com banco
$host = "localhost";
$db   = "animexone";
$user = "root";
$pass = "";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode([]);
    exit;
}

$q_like = '%' . $conn->real_escape_string($q) . '%';

// Busca em animes_geral e filmes
$sql = "
    SELECT id, nome, 'Anime' AS tipo FROM animes_geral WHERE nome LIKE ?
    UNION
    SELECT id, nome, 'Filme' AS tipo FROM filmes WHERE nome LIKE ?
    ORDER BY nome
    LIMIT 15
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $q_like, $q_like);
$stmt->execute();
$result = $stmt->get_result();

$saida = [];
while ($row = $result->fetch_assoc()) {
    $saida[] = $row;
}

$stmt->close();
$conn->close();

echo json_encode($saida);
