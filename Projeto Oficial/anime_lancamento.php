<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

require_once("conexao.php");

$idAnime = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($idAnime <= 0) {
    echo "Anime inválido.";
    exit;
}

// Buscar dados do anime em lançamentos
$sql = $conexao->prepare("SELECT * FROM animes_lancamentos WHERE id = ?");
$sql->bind_param("i", $idAnime);
$sql->execute();
$result = $sql->get_result();

if ($result->num_rows !== 1) {
    echo "Anime não encontrado.";
    exit;
}

$anime = $result->fetch_assoc();
$nome = $anime['nome'];
$imagem = $anime['imagem'];
$genero = $anime['genero'] ?? 'N/A';

// Campos opcionais, com fallback
$temporada = $anime['temporada'] ?? 'Indefinida';
$subgeneros = $anime['subgeneros'] ?? 'N/A';
$estudio = $anime['estudio'] ?? 'Desconhecido';
$fonte = $anime['fonte'] ?? 'N/A';
$sinopse = $anime['sinopse'] ?? 'Sinopse não disponível.';
$diretor = $anime['diretor'] ?? 'Desconhecido';
$ano_lancamento = $anime['ano_lancamento'] ?? 'Indefinido';
$episodios = $anime['episodios'] ?? 'N/A';

// Buscar total de episódios reais do anime (caso existam temporadas e episódios)
$sqlTotalEps = $conexao->prepare("
    SELECT COUNT(e.id) as total_episodios
    FROM episodios e
    JOIN temporadas_animes t ON e.temporada_id = t.id
    WHERE t.anime_id = ?
");
$sqlTotalEps->bind_param("i", $idAnime);
$sqlTotalEps->execute();
$resultTotalEps = $sqlTotalEps->get_result();

if ($resultTotalEps && $resultTotalEps->num_rows > 0) {
    $rowTotalEps = $resultTotalEps->fetch_assoc();
    $episodios = $rowTotalEps['total_episodios'];
} else {
    $episodios = 0;
}

// Buscar temporadas e episódios
$temporadas = [];
$sqlTemporadas = $conexao->prepare("SELECT id, numero, nome FROM temporadas_animes WHERE anime_id = ? ORDER BY numero ASC");
$sqlTemporadas->bind_param("i", $idAnime);
$sqlTemporadas->execute();
$resultTemporadas = $sqlTemporadas->get_result();

while ($temp = $resultTemporadas->fetch_assoc()) {
    $temporadaId = $temp['id'];
    $temporadaNome = $temp['nome'] ?: 'Temporada ' . $temp['numero'];

    $stmtEps = $conexao->prepare("SELECT id, numero FROM episodios WHERE temporada_id = ? ORDER BY numero ASC");
    $stmtEps->bind_param("i", $temporadaId);
    $stmtEps->execute();
    $resultEps = $stmtEps->get_result();

    $listaEpisodios = [];
    while ($ep = $resultEps->fetch_assoc()) {
        $titulo = 'Episódio ' . $ep['numero'];
        $listaEpisodios[$titulo] = "ep.php?id=" . $ep['id'];
    }
    $stmtEps->close();

    $temporadas[$temporadaNome] = $listaEpisodios;
}

$sql->close();
$sqlTotalEps->close();
$sqlTemporadas->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <title><?= htmlspecialchars($nome) ?> - AnimaXone</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="estilo-site.css" />
    <link rel="stylesheet" href="estilo-menu.css" />
    <link rel="stylesheet" href="anime.css" />
    <style>
        body {
            background-color: #121212;
            color: #eee;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0 20px 40px;
        }

        .nome h1 {
            color: #fbc02d;
            text-align: center;
            margin: 20px 0;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .sinopse {
            max-width: 1000px;
            margin: 0 auto 50px;
        }

        .sinopse-content {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            align-items: flex-start;
            background-color: #1e1e1e;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px #f9a825;
        }

        .lado-esquerdo {
            flex: 0 0 280px;
        }

        .lado-esquerdo img {
            width: 100%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 0 12px #fbc02d;
            border: 2px solid #fbc02d;
        }

        .lado-direito {
            flex: 1;
            color: #ddd;
        }

        .lado-direito h2 {
            margin-top: 0;
            color: #fbc02d;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .info-anime h3 {
            color: #f9a825;
            margin-bottom: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            border-bottom: 2px solid #fbc02d;
            padding-bottom: 4px;
        }

        .info-anime ul {
            list-style: none;
            padding-left: 0;
        }

        .info-anime ul li {
            margin-bottom: 8px;
            font-size: 16px;
            line-height: 1.4;
        }

        .texto-sinopse {
            margin: 30px auto 0;
            max-width: 900px;
            padding: 0 10px;
            color: #ccc;
            font-size: 17px;
            line-height: 1.6;
            background-color: #1e1e1e;
            border-radius: 8px;
            box-shadow: 0 0 15px #f9a825;
            border: 1px solid #fbc02d;
        }

        /* Temporadas */
        .temporadas {
            max-width: 900px;
            margin: 40px auto 0;
            background-color: #1e1e1e;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px #fbc02d;
        }

        .temporadas h2 {
            color: #fbc02d;
            font-weight: 700;
            margin-bottom: 20px;
            letter-spacing: 1.2px;
            border-bottom: 2px solid #f9a825;
            padding-bottom: 6px;
            text-align: center;
        }

        .temporada {
            margin-bottom: 15px;
        }

        .temporada-toggle {
            width: 100%;
            background-color: #fbc02d;
            border: none;
            padding: 12px 16px;
            font-weight: 700;
            font-size: 18px;
            cursor: pointer;
            border-radius: 6px;
            color: #121212;
            letter-spacing: 1px;
            transition: background-color 0.3s ease;
            text-align: left;
            box-shadow: 0 0 8px #f9a825;
        }

        .temporada-toggle:hover {
            background-color: #f9a825;
        }

        .episodios {
            margin: 8px 0 0 0;
            padding-left: 20px;
            list-style: disc;
            max-height: 300px;
            overflow-y: auto;
            background-color: #2a2a2a;
            border-radius: 6px;
            box-shadow: inset 0 0 8px #fbc02d;
        }

        .episodios li {
            margin-bottom: 8px;
        }

        .episodios li a {
            color: #fbc02d;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .episodios li a:hover {
            color: #f9a825;
            text-decoration: underline;
        }

        /* Scrollbar personalizada */
        .episodios::-webkit-scrollbar {
            width: 8px;
        }

        .episodios::-webkit-scrollbar-thumb {
            background-color: #f9a825;
            border-radius: 10px;
        }

        /* Responsivo */
        @media (max-width: 768px) {
            .sinopse-content {
                flex-direction: column;
                align-items: center;
            }

            .lado-esquerdo {
                width: 100%;
                max-width: 320px;
                margin-bottom: 20px;
            }

            .lado-direito {
                width: 100%;
                text-align: center;
            }

            .info-anime ul li {
                font-size: 14px;
            }

            .texto-sinopse {
                font-size: 15px;
            }

            .temporada-toggle {
                font-size: 16px;
                padding: 10px 14px;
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
        <div class="lado-esquerdo">
            <img src="<?= htmlspecialchars($imagem) ?>" alt="Capa de <?= htmlspecialchars($nome) ?>" loading="lazy" />
        </div>
        <div class="lado-direito">
            <h2><?= htmlspecialchars($nome) ?></h2>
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
                    <li><strong>Total de Episódios:</strong> <?= htmlspecialchars($episodios) ?></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="texto-sinopse">
        <h2>Sinopse:</h2>
        <p><?= nl2br(htmlspecialchars($sinopse)) ?></p>
    </div>
</section>

<?php if (count($temporadas) > 0): ?>
<section class="temporadas">
    <h2>Temporadas</h2>
    <?php $primeira = true; ?>
    <?php foreach ($temporadas as $nomeTemporada => $eps): ?>
        <div class="temporada">
            <button class="temporada-toggle" aria-expanded="<?= $primeira ? 'true' : 'false' ?>" aria-controls="lista-<?= md5($nomeTemporada) ?>">
                <?= htmlspecialchars($nomeTemporada) ?>
            </button>
            <ul class="episodios" id="lista-<?= md5($nomeTemporada) ?>" style="display: <?= $primeira ? 'block' : 'none' ?>;">
                <?php foreach ($eps as $nomeEp => $linkEp): ?>
                    <li><a href="<?= htmlspecialchars($linkEp) ?>"><?= htmlspecialchars($nomeEp) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php $primeira = false; ?>
    <?php endforeach; ?>
</section>
<?php endif; ?>

<script>
document.querySelectorAll('.temporada-toggle').forEach(button => {
    button.addEventListener('click', () => {
        const ul = document.getElementById(button.getAttribute('aria-controls'));
        const isExpanded = button.getAttribute('aria-expanded') === 'true';

        if (isExpanded) {
            ul.style.display = 'none';
            button.setAttribute('aria-expanded', 'false');
        } else {
            ul.style.display = 'block';
            button.setAttribute('aria-expanded', 'true');
        }
    });
});
</script>

</body>
</html>
