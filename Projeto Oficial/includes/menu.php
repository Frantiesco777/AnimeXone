<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once("conexao.php");

/*
|--------------------------------------------------------------------------
| USUÁRIO PADRÃO
|--------------------------------------------------------------------------
*/

$usuario = [
    "nome" => "Visitante",
    "email" => "",
    "imagem_perfil" => "imagens/usuario_padrao.jpg"
];

/*
|--------------------------------------------------------------------------
| BUSCA DADOS DO USUÁRIO LOGADO
|--------------------------------------------------------------------------
*/

if (isset($_SESSION['usuario']['id'])) {

    $usuarioId = $_SESSION['usuario']['id'];

    $sql = $conexao->prepare("
        SELECT nome, email, imagem_perfil
        FROM usuarios
        WHERE id = ?
    ");

    $sql->bind_param("i", $usuarioId);
    $sql->execute();

    $resultado = $sql->get_result();

    if ($resultado && $resultado->num_rows > 0) {

        $usuarioDB = $resultado->fetch_assoc();

        $imagemPerfil = !empty($usuarioDB['imagem_perfil'])
            ? $usuarioDB['imagem_perfil']
            : 'imagens/usuario_padrao.jpg';

        $usuario = [
            "nome" => $usuarioDB['nome'],
            "email" => $usuarioDB['email'],
            "imagem_perfil" => $imagemPerfil
        ];
    }

    $sql->close();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8" />

<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>AnimeXone</title>

<link rel="stylesheet" href="estilo-site.css">

<style>

.search-bar {
    position: relative;
    display: flex;
    align-items: center;
}

.search-bar input {
    width: 260px;
    padding: 10px 40px 10px 14px;
    border-radius: 8px;
    border: 1px solid #444;
    background: #1f1f1f;
    color: #fff;
    outline: none;
}

.search-bar button {
    position: absolute;
    right: 8px;
    background: transparent;
    border: none;
    color: #fbc02d;
    cursor: pointer;
    font-size: 18px;
}

#searchResults {
    position: absolute;
    top: 50px;
    left: 0;
    width: 100%;
    background: #1f1f1f;
    border: 1px solid #333;
    border-radius: 8px;
    overflow: hidden;
    z-index: 9999;
    display: none;
}

#searchResults li {
    list-style: none;
    padding: 12px;
    cursor: pointer;
    transition: 0.2s;
    border-bottom: 1px solid #2c2c2c;
}

#searchResults li:hover {
    background: #fbc02d;
    color: #000;
}

.user-profile {
    position: relative;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
}

.user-image {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #fbc02d;
}

.user-submenu {
    position: absolute;
    top: 60px;
    left: 0;
    width: 240px;
    background: #1f1f1f;
    border-radius: 10px;
    padding: 15px;
    display: none;
    box-shadow: 0 0 10px rgba(0,0,0,0.5);
    z-index: 999;
}

.user-profile.active .user-submenu {
    display: block;
}

.user-submenu p {
    margin-bottom: 10px;
    color: #ccc;
    word-break: break-word;
}

.btn-logout,
.btn-edit-profile {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    margin-top: 10px;
    transition: 0.3s;
}

.btn-logout {
    background: #d32f2f;
    color: white;
}

.btn-logout:hover {
    background: #b71c1c;
}

.btn-edit-profile {
    background: #fbc02d;
    color: #000;
}

.btn-edit-profile:hover {
    background: #f9a825;
}

/*
|--------------------------------------------------------------------------
| MODAL
|--------------------------------------------------------------------------
*/

.modal {
    display: none;
    position: fixed;
    z-index: 99999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.7);
    justify-content: center;
    align-items: center;
}

.modal-content {
    background: #1e1e1e;
    padding: 25px;
    width: 90%;
    max-width: 450px;
    border-radius: 12px;
    position: relative;
    color: white;
}

.modal-content h2 {
    margin-bottom: 20px;
    color: #fbc02d;
}

.modal-content label {
    display: block;
    margin-top: 14px;
    margin-bottom: 6px;
}

.modal-content input {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #444;
    background: #2a2a2a;
    color: white;
}

.close {
    position: absolute;
    top: 10px;
    right: 15px;
    font-size: 28px;
    cursor: pointer;
}

.preview-image {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    margin-top: 15px;
    border: 3px solid #fbc02d;
}

.btn-save-profile {
    margin-top: 20px;
    width: 100%;
    background: #fbc02d;
    color: black;
    border: none;
    padding: 12px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
}

.btn-save-profile:hover {
    background: #f9a825;
}

</style>

</head>

<body>

<header>

<div class="menu-container">

<nav class="navegacao">

<div class="links-menu">

<!-- PERFIL -->

<div class="user-profile" id="userProfile">

<div class="user-info">

<img
    src="<?= htmlspecialchars($usuario['imagem_perfil']) ?>"
    alt="Perfil"
    class="user-image"
    id="userImage">

<span>
    <?= htmlspecialchars($usuario['nome']) ?>
</span>

</div>

<div class="user-submenu">

<p>
    <?= htmlspecialchars($usuario['email']) ?>
</p>

<?php if (isset($_SESSION['usuario']['id'])): ?>

<form action="logout.php" method="POST">

<button type="submit" class="btn-logout">
    Logout
</button>

</form>

<button
    type="button"
    class="btn-edit-profile"
    id="openEditProfile">
    Editar Perfil
</button>

<?php else: ?>

<a href="index.php">
    Fazer Login
</a>

<?php endif; ?>

</div>

</div>

<a href="site.php">Home</a>

<a href="lancamentos.php">Lançamentos</a>

<a href="filmes.php">Filmes</a>

<div class="dropdown">

<a href="#">Gêneros</a>

<div class="submenu">

<a href="shounen.php">Shounen</a>
<a href="comedia.php">Comédia</a>
<a href="romance.php">Romance</a>
<a href="seinen.php">Seinen</a>
<a href="mecha.php">Mecha</a>
<a href="terror.php">Terror</a>
<a href="isekai.php">Isekai</a>

</div>

</div>

</div>

<!-- BUSCA -->

<div class="search-bar">

<input
    type="text"
    id="searchInput"
    placeholder="Buscar anime ou filme...">

<button id="searchBtn">
    🔍
</button>

<ul id="searchResults"></ul>

</div>

</nav>

</div>

</header>

<!-- MODAL PERFIL -->

<div class="modal" id="editProfileModal">

<div class="modal-content">

<span class="close" id="closeModal">
    &times;
</span>

<h2>Editar Perfil</h2>

<form
    action="atualizar_perfil.php"
    method="POST"
    enctype="multipart/form-data">

<label>Nome</label>

<input
    type="text"
    name="editName"
    value="<?= htmlspecialchars($usuario['nome']) ?>"
    required>

<label>Email</label>

<input
    type="email"
    name="editEmail"
    value="<?= htmlspecialchars($usuario['email']) ?>"
    required>

<label>Nova Foto de Perfil</label>

<input
    type="file"
    name="editImage"
    id="editImage"
    accept="image/*">

<img
    src="<?= htmlspecialchars($usuario['imagem_perfil']) ?>"
    class="preview-image"
    id="previewImage">

<button type="submit" class="btn-save-profile">
    Salvar Alterações
</button>

</form>

</div>

</div>

<script>

/*
|--------------------------------------------------------------------------
| ABRIR E FECHAR MODAL
|--------------------------------------------------------------------------
*/

const userProfile = document.getElementById('userProfile');

userProfile.addEventListener('click', () => {
    userProfile.classList.toggle('active');
});

const modal = document.getElementById('editProfileModal');

document
.getElementById('openEditProfile')
.addEventListener('click', () => {

    modal.style.display = 'flex';
});

document
.getElementById('closeModal')
.addEventListener('click', () => {

    modal.style.display = 'none';
});

window.addEventListener('click', (e) => {

    if (e.target === modal) {
        modal.style.display = 'none';
    }
});

/*
|--------------------------------------------------------------------------
| PREVIEW DA FOTO
|--------------------------------------------------------------------------
*/

const editImage = document.getElementById('editImage');
const previewImage = document.getElementById('previewImage');

editImage.addEventListener('change', function() {

    const file = this.files[0];

    if (file) {

        const reader = new FileReader();

        reader.onload = function(e) {
            previewImage.src = e.target.result;
        };

        reader.readAsDataURL(file);
    }
});

/*
|--------------------------------------------------------------------------
| BUSCA
|--------------------------------------------------------------------------
*/

const searchInput = document.getElementById('searchInput');
const resultsBox = document.getElementById('searchResults');
const searchBtn = document.getElementById('searchBtn');

function performSearch(query) {

    if (query.length < 2) {

        resultsBox.style.display = 'none';
        resultsBox.innerHTML = '';

        return;
    }

    fetch('buscar.php?q=' + encodeURIComponent(query))

    .then(response => response.json())

    .then(data => {

        resultsBox.innerHTML = '';

        if (data.length === 0) {

            resultsBox.style.display = 'none';

            return;
        }

        data.forEach(item => {

            const li = document.createElement('li');

            li.textContent = item.nome + ' (' + item.tipo + ')';

            li.onclick = () => {

                if (item.tipo === 'Anime') {

                    window.location.href =
                        'anime.php?id=' + item.id;

                } else {

                    window.location.href =
                        'filme.php?id=' + item.id;
                }
            };

            resultsBox.appendChild(li);
        });

        resultsBox.style.display = 'block';
    });
}

searchInput.addEventListener('input', () => {

    performSearch(searchInput.value.trim());
});

searchBtn.addEventListener('click', () => {

    performSearch(searchInput.value.trim());
});

document.addEventListener('click', (e) => {

    if (
        !searchInput.contains(e.target) &&
        !resultsBox.contains(e.target)
    ) {
        resultsBox.style.display = 'none';
    }
});

</script>

</body>
</html>