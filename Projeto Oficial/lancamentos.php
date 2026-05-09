<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

// Conexão com o banco
$host = "localhost";
$db   = "animexone";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// Buscar todos os animes lançamentos
$sql = "SELECT id, nome, imagem FROM animes_lancamentos ORDER BY nome ASC";
$result = $conn->query($sql);

$animesLancamentos = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $animesLancamentos[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Animes Lançamentos - AnimaXone</title>

  <link rel="stylesheet" href="estilo-site.css" />
  <link rel="stylesheet" href="estilo-menu.css" />
  <style>
    .animes-lista {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      justify-content: center;
      padding: 20px;
    }
    .anime-item {
      width: 200px;
      text-align: center;
      background: #222;
      border-radius: 10px;
      padding: 10px;
      box-shadow: 0 0 10px #f9a825;
      transition: transform 0.2s ease;
    }
    .anime-item:hover {
      transform: scale(1.05);
      box-shadow: 0 0 20px #f9a825;
    }
    .anime-item img {
      width: 100%;
      height: 280px;
      object-fit: cover;
      border-radius: 8px;
    }
    .anime-item span {
      display: block;
      margin-top: 10px;
      color: #f9a825;
      font-weight: bold;
      font-size: 1.1em;
    }
    a {
      text-decoration: none;
    }
  </style>
</head>
<body>

<div class="nome">
  <h1>AnimaXone</h1>
</div>

<?php include("./includes/menu.php"); ?>

<section>
  <h2 class="titulo-sessao">Animes Lançamentos</h2>

  <div class="animes-lista">
    <?php if (count($animesLancamentos) > 0): ?>
      <?php foreach ($animesLancamentos as $anime): ?>
        <div class="anime-item">
          <a href="anime_lancamento.php?id=<?= htmlspecialchars($anime['id']) ?>">
            <img src="<?= htmlspecialchars($anime['imagem']) ?>" alt="<?= htmlspecialchars($anime['nome']) ?>">
            <span><?= htmlspecialchars($anime['nome']) ?></span>
          </a>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p style="color:#ccc;">Nenhum anime lançamento encontrado.</p>
    <?php endif; ?>
  </div>
</section>

</body>
</html>
