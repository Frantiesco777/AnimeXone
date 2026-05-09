<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

require_once("conexao.php");

$idFilme = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($idFilme <= 0) {
    echo "Filme inválido.";
    exit;
}

$sql = $conexao->prepare("SELECT * FROM filmes WHERE id = ?");
$sql->bind_param("i", $idFilme);
$sql->execute();
$result = $sql->get_result();

if ($result->num_rows !== 1) {
    echo "Filme não encontrado.";
    exit;
}

$filme = $result->fetch_assoc();

$nome = $filme['nome'];
$imagem = $filme['imagem'];
$genero = $filme['genero'] ?? 'Indefinido';
$temporada = $filme['temporada'] ?? 'Indefinida';
$subgeneros = $filme['subgeneros'] ?? 'N/A';
$estudio = $filme['estudio'] ?? 'Desconhecido';
$fonte = $filme['fonte'] ?? 'N/A';
$sinopse = $filme['sinopse'] ?? 'Sinopse não disponível.';
$diretor = $filme['diretor'] ?? 'Desconhecido';
$ano_lancamento = $filme['ano_lancamento'] ?? 'Indefinido';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <title><?= htmlspecialchars($nome) ?> - AnimaXone</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="estilo-site.css" />
    <link rel="stylesheet" href="estilo-menu.css" />
    <style>
        /* Mesmo estilo usado no anime para as seções */
        .sinopse-content {
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
            align-items: flex-start;
            max-width: 1200px;
            margin: 0 auto;
            background: #222;
            border-radius: 15px;
            box-shadow: 0 0 30px #f9d71c88;
            padding: 30px;
            color: #f9d71c;
        }
        .lado-esquerdo {
            flex: 0 0 320px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 0 20px #f9d71c;
            transition: transform 0.3s ease;
            cursor: pointer;
        }
        .lado-esquerdo:hover {
            transform: scale(1.05);
            box-shadow: 0 0 40px #f9d71c;
        }
        .lado-esquerdo img {
            width: 100%;
            height: auto;
            display: block;
            border-radius: 15px;
        }
        .lado-direito {
            flex: 1;
            color: #f9d71c;
            text-shadow: 0 0 4px #f9d71caa;
        }
        .titulo h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            font-weight: 900;
        }
        .info-anime h3 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            text-decoration: underline;
            color: #ffeb3b;
        }
        .info-anime ul {
            list-style: none;
            padding-left: 0;
            font-size: 1.1rem;
            line-height: 1.6;
        }
        .info-anime ul li {
            margin-bottom: 12px;
            border-left: 4px solid #f9d71c;
            padding-left: 12px;
            transition: background 0.3s ease;
        }
        .info-anime ul li:hover {
            background: #333;
            border-color: #ffd600;
            cursor: default;
        }
        .texto-sinopse {
            max-width: 1200px;
            margin: 40px auto 0 auto;
            background: #222;
            border-radius: 15px;
            padding: 20px 30px;
            box-shadow: 0 0 30px #f9d71c88;
            font-size: 1.2rem;
            color: #fff;
            line-height: 1.5;
            text-align: justify;
        }
        .texto-sinopse h2 {
            margin-bottom: 15px;
            color: #ffd600;
            text-shadow: 0 0 6px #ffd600cc;
        }
        .assistir {
            max-width: 900px;
            margin: 50px auto 0 auto;
            padding: 20px;
            background: #222;
            border-radius: 15px;
            box-shadow: 0 0 40px #f9d71caa;
            text-align: center;
        }
        .assistir h2 {
            margin-bottom: 25px;
            font-weight: 900;
            font-size: 2rem;
            color: #ffd600;
            text-shadow: 0 0 8px #ffd600bb;
        }
        .assistir video {
            width: 100%;
            max-height: 500px;
            border-radius: 15px;
            box-shadow: 0 0 25px #f9d71c;
            outline: none;
            background: #000;
        }
        @media (max-width: 800px) {
            .sinopse-content {
                flex-direction: column;
                padding: 20px;
            }
            .lado-esquerdo {
                flex: 1 0 auto;
                max-width: 100%;
                margin-bottom: 30px;
            }
        }
    </style>
</head>
<body>

<div class="nome">
    <h1>AnimaXone</h1>
</div>

<?php include("includes/menu.php"); ?>

<section class="sinopse">
    <div class="sinopse-content">
        <div class="lado-esquerdo" title="Clique para ampliar a capa">
            <img src="<?= htmlspecialchars($imagem) ?>" alt="Capa de <?= htmlspecialchars($nome) ?>">
        </div>
        <div class="lado-direito">
            <div class="titulo">
                <h2><?= htmlspecialchars($nome) ?></h2>
            </div>
            <div class="info-anime">
                <h3>Informações</h3>
                <ul>
                    <li><strong>Temporada:</strong> <?= htmlspecialchars($temporada) ?></li>
                    <li><strong>Gênero:</strong> <?= htmlspecialchars($genero) ?></li>
                    <li><strong>Subgêneros:</strong> <?= htmlspecialchars($subgeneros) ?></li>
                    <li><strong>Estúdio:</strong> <?= htmlspecialchars($estudio) ?></li>
                    <li><strong>Diretor:</strong> <?= htmlspecialchars($diretor) ?></li>
                    <li><strong>Ano de Lançamento:</strong> <?= htmlspecialchars($ano_lancamento) ?></li>
                    <li><strong>Fonte:</strong> <?= htmlspecialchars($fonte) ?></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="texto-sinopse">
        <h2>Sinopse:</h2>
        <p><?= nl2br(htmlspecialchars($sinopse)) ?></p>
    </div>
</section>

<section class="assistir">
    <h2>Assistir Filme:</h2>
    <video controls preload="metadata" poster="<?= htmlspecialchars($imagem) ?>">
        <source src="videos/filme<?= $idFilme ?>.mp4" type="video/mp4">
        Seu navegador não suporta o elemento de vídeo.
    </video>
</section>

</body>
</html>
