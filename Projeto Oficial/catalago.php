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

/*
|--------------------------------------------------------------------------
| FUNÇÕES
|--------------------------------------------------------------------------
*/

function contarTemporadas($conexao, $anime_id) {

    $stmt = $conexao->prepare("
        SELECT COUNT(*) AS total
        FROM temporadas_animes
        WHERE anime_id = ?
    ");

    $stmt->bind_param("i", $anime_id);
    $stmt->execute();

    $res = $stmt->get_result();

    $total = 0;

    if ($res && $row = $res->fetch_assoc()) {
        $total = $row['total'];
    }

    $stmt->close();

    return $total;
}

function contarEpisodios($conexao, $anime_id) {

    $stmt = $conexao->prepare("
        SELECT COUNT(e.id) AS total
        FROM episodios e
        JOIN temporadas_animes t
        ON e.temporada_id = t.id
        WHERE t.anime_id = ?
    ");

    $stmt->bind_param("i", $anime_id);
    $stmt->execute();

    $res = $stmt->get_result();

    $total = 0;

    if ($res && $row = $res->fetch_assoc()) {
        $total = $row['total'];
    }

    $stmt->close();

    return $total;
}

/*
|--------------------------------------------------------------------------
| AÇÕES
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!empty($_POST['acao'])) {

        $acao = $_POST['acao'];

        $anime_id = intval($_POST['anime_id'] ?? 0);

        /*
        |--------------------------------------------------------------------------
        | ADICIONAR TEMPORADA
        |--------------------------------------------------------------------------
        */

        if (
            $acao === 'adicionar_temporada' &&
            $anime_id > 0 &&
            !empty($_POST['qtd_eps'])
        ) {

            $qtd_eps = intval($_POST['qtd_eps']);

            if ($qtd_eps > 0) {

                $stmt = $conexao->prepare("
                    SELECT MAX(numero) AS max_num
                    FROM temporadas_animes
                    WHERE anime_id = ?
                ");

                $stmt->bind_param("i", $anime_id);
                $stmt->execute();

                $res = $stmt->get_result();

                $max_num = 0;

                if ($res && $row = $res->fetch_assoc()) {
                    $max_num = intval($row['max_num']);
                }

                $stmt->close();

                $novo_numero = $max_num + 1;

                $nome_temporada = "Temporada $novo_numero";

                $stmt = $conexao->prepare("
                    INSERT INTO temporadas_animes
                    (anime_id, numero, nome)
                    VALUES (?, ?, ?)
                ");

                $stmt->bind_param(
                    "iis",
                    $anime_id,
                    $novo_numero,
                    $nome_temporada
                );

                if ($stmt->execute()) {

                    $temporada_id = $stmt->insert_id;

                    $stmt->close();

                    $stmt = $conexao->prepare("
                        INSERT INTO episodios
                        (temporada_id, numero, conteudo)
                        VALUES (?, ?, ?)
                    ");

                    $conteudo_padrao = "Vídeo padrão";

                    for ($i = 1; $i <= $qtd_eps; $i++) {

                        $stmt->bind_param(
                            "iis",
                            $temporada_id,
                            $i,
                            $conteudo_padrao
                        );

                        $stmt->execute();
                    }

                    $stmt->close();

                    $_SESSION['msg_sucesso'] =
                        "Temporada adicionada com sucesso!";

                } else {

                    $_SESSION['msg_erro'] =
                        "Erro ao adicionar temporada.";
                }

            } else {

                $_SESSION['msg_erro'] =
                    "Quantidade inválida.";
            }
        }

        /*
        |--------------------------------------------------------------------------
        | REMOVER TEMPORADA
        |--------------------------------------------------------------------------
        */

        if (
            $acao === 'remover_temporada' &&
            !empty($_POST['temporada_id'])
        ) {

            $temporada_id = intval($_POST['temporada_id']);

            $stmt = $conexao->prepare("
                DELETE FROM episodios
                WHERE temporada_id = ?
            ");

            $stmt->bind_param("i", $temporada_id);
            $stmt->execute();
            $stmt->close();

            $stmt = $conexao->prepare("
                DELETE FROM temporadas_animes
                WHERE id = ?
            ");

            $stmt->bind_param("i", $temporada_id);

            if ($stmt->execute()) {

                $_SESSION['msg_sucesso'] =
                    "Temporada removida.";

            } else {

                $_SESSION['msg_erro'] =
                    "Erro ao remover temporada.";
            }

            $stmt->close();
        }

        /*
        |--------------------------------------------------------------------------
        | REMOVER ANIME
        |--------------------------------------------------------------------------
        */

        if (
            $acao === 'remover_anime' &&
            $anime_id > 0
        ) {

            $stmt = $conexao->prepare("
                DELETE e
                FROM episodios e
                JOIN temporadas_animes t
                ON e.temporada_id = t.id
                WHERE t.anime_id = ?
            ");

            $stmt->bind_param("i", $anime_id);
            $stmt->execute();
            $stmt->close();

            $stmt = $conexao->prepare("
                DELETE FROM temporadas_animes
                WHERE anime_id = ?
            ");

            $stmt->bind_param("i", $anime_id);
            $stmt->execute();
            $stmt->close();

            $stmt = $conexao->prepare("
                DELETE FROM informacoes
                WHERE anime_id = ?
            ");

            $stmt->bind_param("i", $anime_id);
            $stmt->execute();
            $stmt->close();

            $stmt = $conexao->prepare("
                DELETE FROM animes_geral
                WHERE id = ?
            ");

            $stmt->bind_param("i", $anime_id);

            if ($stmt->execute()) {

                $_SESSION['msg_sucesso'] =
                    "Anime removido.";

            } else {

                $_SESSION['msg_erro'] =
                    "Erro ao remover anime.";
            }

            $stmt->close();
        }

        /*
        |--------------------------------------------------------------------------
        | REMOVER FILME
        |--------------------------------------------------------------------------
        */

        if (
            $acao === 'remover_filme' &&
            !empty($_POST['filme_id'])
        ) {

            $filme_id = intval($_POST['filme_id']);

            $stmt = $conexao->prepare("
                DELETE FROM filmes
                WHERE id = ?
            ");

            $stmt->bind_param("i", $filme_id);

            if ($stmt->execute()) {

                $_SESSION['msg_sucesso'] =
                    "Filme removido.";

            } else {

                $_SESSION['msg_erro'] =
                    "Erro ao remover filme.";
            }

            $stmt->close();
        }

        header("Location: catalago.php");
        exit;
    }
}

/*
|--------------------------------------------------------------------------
| CONSULTAS
|--------------------------------------------------------------------------
*/

$sqlAnimes = "
    SELECT
        a.id,
        a.nome,
        a.imagem,
        a.genero,
        i.estudio,
        i.diretor,
        i.ano_lancamento

    FROM animes_geral a

    LEFT JOIN informacoes i
    ON a.id = i.anime_id

    ORDER BY a.nome ASC
";

$animes = $conexao->query($sqlAnimes);

$sqlFilmes = "
    SELECT
        id,
        nome,
        imagem,
        diretor,
        ano_lancamento,
        estudio

    FROM filmes

    ORDER BY nome ASC
";

$filmes = $conexao->query($sqlFilmes);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<title>Catálogo Admin</title>

<link rel="stylesheet" href="catalago.css">

</head>

<body>

<div class="topo">

    <div class="titulo">
        Painel de Catálogo
    </div>

    <div class="botoes-topo">

        <a href="cadastro.php" class="btn">
            Cadastro
        </a>

        <a href="logout.php" class="btn btn-danger">
            Sair
        </a>

    </div>

</div>

<?php if (!empty($_SESSION['msg_sucesso'])): ?>

    <div class="msg success">
        <?= htmlspecialchars($_SESSION['msg_sucesso']) ?>
    </div>

    <?php unset($_SESSION['msg_sucesso']); ?>

<?php endif; ?>

<?php if (!empty($_SESSION['msg_erro'])): ?>

    <div class="msg error">
        <?= htmlspecialchars($_SESSION['msg_erro']) ?>
    </div>

    <?php unset($_SESSION['msg_erro']); ?>

<?php endif; ?>

<div class="container">

    <!-- ANIMES -->

    <div class="box">

        <h2>Animes</h2>

        <?php while ($row = $animes->fetch_assoc()): ?>

            <?php

            $idAnime = $row['id'];

            $totalTemporadas = contarTemporadas(
                $conexao,
                $idAnime
            );

            $totalEpisodios = contarEpisodios(
                $conexao,
                $idAnime
            );

            ?>

            <div class="card">

                <img
                    src="<?= htmlspecialchars($row['imagem']) ?>"
                    class="poster">

                <div class="info">

                    <div class="nome">
                        <?= htmlspecialchars($row['nome']) ?>
                    </div>

                    <div class="detalhes">

                        <strong>Diretor:</strong>
                        <?= htmlspecialchars($row['diretor'] ?? '—') ?>

                        <br>

                        <strong>Estúdio:</strong>
                        <?= htmlspecialchars($row['estudio'] ?? '—') ?>

                        <br>

                        <strong>Ano:</strong>
                        <?= htmlspecialchars($row['ano_lancamento'] ?? '—') ?>

                        <br>

                        <strong>Temporadas:</strong>
                        <?= $totalTemporadas ?>

                        <br>

                        <strong>Episódios:</strong>
                        <?= $totalEpisodios ?>

                    </div>

                    <div class="acoes">

                        <!-- ADICIONAR TEMPORADA -->

                        <form method="POST">

                            <input
                                type="hidden"
                                name="acao"
                                value="adicionar_temporada">

                            <input
                                type="hidden"
                                name="anime_id"
                                value="<?= $idAnime ?>">

                            <input
                                type="number"
                                name="qtd_eps"
                                placeholder="Eps"
                                min="1"
                                required>

                            <button
                                type="submit"
                                class="btn-add">

                                + Temporada

                            </button>

                        </form>

                        <!-- TEMPORADAS -->

                        <?php

                        $sqlTemp = $conexao->prepare("
                            SELECT id, nome
                            FROM temporadas_animes
                            WHERE anime_id = ?
                            ORDER BY numero ASC
                        ");

                        $sqlTemp->bind_param("i", $idAnime);
                        $sqlTemp->execute();

                        $resTemp = $sqlTemp->get_result();

                        while ($temp = $resTemp->fetch_assoc()):

                        ?>

                            <form
                                method="POST"
                                onsubmit="return confirm('Remover <?= htmlspecialchars($temp['nome']) ?>?');">

                                <input
                                    type="hidden"
                                    name="acao"
                                    value="remover_temporada">

                                <input
                                    type="hidden"
                                    name="temporada_id"
                                    value="<?= $temp['id'] ?>">

                                <button
                                    type="submit"
                                    class="temp-btn">

                                    <?= htmlspecialchars($temp['nome']) ?>

                                </button>

                            </form>

                        <?php endwhile; ?>

                        <?php $sqlTemp->close(); ?>

                        <!-- REMOVER -->

                        <form
                            method="POST"
                            onsubmit="return confirm('Remover anime <?= htmlspecialchars($row['nome']) ?>?');">

                            <input
                                type="hidden"
                                name="acao"
                                value="remover_anime">

                            <input
                                type="hidden"
                                name="anime_id"
                                value="<?= $idAnime ?>">

                            <button
                                type="submit"
                                class="btn-remove">

                                Remover

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        <?php endwhile; ?>

    </div>

    <!-- FILMES -->

    <div class="box">

        <h2>Filmes</h2>

        <?php while ($row = $filmes->fetch_assoc()): ?>

            <div class="card">

                <img
                    src="<?= htmlspecialchars($row['imagem']) ?>"
                    class="poster">

                <div class="info">

                    <div class="nome">
                        <?= htmlspecialchars($row['nome']) ?>
                    </div>

                    <div class="detalhes">

                        <strong>Diretor:</strong>
                        <?= htmlspecialchars($row['diretor'] ?? '—') ?>

                        <br>

                        <strong>Estúdio:</strong>
                        <?= htmlspecialchars($row['estudio'] ?? '—') ?>

                        <br>

                        <strong>Ano:</strong>
                        <?= htmlspecialchars($row['ano_lancamento'] ?? '—') ?>

                    </div>

                    <div class="acoes">

                        <form
                            method="POST"
                            onsubmit="return confirm('Remover filme <?= htmlspecialchars($row['nome']) ?>?');">

                            <input
                                type="hidden"
                                name="acao"
                                value="remover_filme">

                            <input
                                type="hidden"
                                name="filme_id"
                                value="<?= $row['id'] ?>">

                            <button
                                type="submit"
                                class="btn-remove">

                                Remover Filme

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        <?php endwhile; ?>

    </div>

</div>

</body>
</html>