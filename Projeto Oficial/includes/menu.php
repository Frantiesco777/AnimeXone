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

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>AnimeXone</title>

<link rel="stylesheet" href="estilo-site.css">

<!-- CROPPER -->
<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css"
/>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

<style>

/* ========================= */
/* PERFIL */
/* ========================= */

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
    z-index: 9999;
}

.user-profile.active .user-submenu {
    display: block;
}

.user-submenu p {
    margin-bottom: 10px;
    color: #ccc;
    word-break: break-word;
}

/* ========================= */
/* BOTÕES */
/* ========================= */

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

/* ========================= */
/* MODAL */
/* ========================= */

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

/* ========================= */
/* CROPPER */
/* ========================= */

.crop-container{
    width:100%;
    max-height:400px;
    overflow:hidden;
    margin-top:15px;
    border-radius:12px;
}

.preview-image{
    max-width:100%;
    display:block;
}

/* ========================= */
/* BOTÃO SALVAR */
/* ========================= */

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

/* ========================= */
/* BUSCA */
/* ========================= */

.form-busca{
    display:flex;
    align-items:center;
    gap:8px;
    margin-left:20px;
}

.input-busca{
    padding:10px 14px;
    border:none;
    border-radius:8px;
    outline:none;
    background:#2a2a2a;
    color:white;
    width:220px;
}

.input-busca::placeholder{
    color:#aaa;
}

.btn-busca{
    padding:10px 14px;
    border:none;
    border-radius:8px;
    background:#fbc02d;
    color:black;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.btn-busca:hover{
    background:#f9a825;
}

/* ========================= */
/* BOTÃO MANGÁXONE */
/* ========================= */

.btn-mangaxone{
    margin-left:auto;
    background:linear-gradient(135deg,#ff6600,#fbc02d);
    color:#000;
    padding:10px 18px;
    border-radius:10px;
    font-weight:bold;
    text-decoration:none;
    transition:0.3s;
    box-shadow:0 0 10px rgba(255,102,0,0.4);
    display:flex;
    align-items:center;
    justify-content:center;
    white-space:nowrap;
}

.btn-mangaxone:hover{
    transform:scale(1.05);
    box-shadow:0 0 18px rgba(255,102,0,0.7);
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
    class="user-image">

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

<!-- BUSCA -->

<form action="buscar.php" method="GET" class="form-busca">

<input
    type="text"
    name="busca"
    placeholder="Buscar anime..."
    class="input-busca"
    required
>

<button type="submit" class="btn-busca">
    🔍
</button>

</form>

<!-- BOTÃO MANGÁXONE -->

<a href="mangaxone.php" class="btn-mangaxone">
    📚 MangáXone
</a>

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

<div class="crop-container">

<img
    src="<?= htmlspecialchars($usuario['imagem_perfil']) ?>"
    class="preview-image"
    id="previewImage">

</div>

<input type="hidden" name="imagem_cortada" id="imagemCortada">

<button type="submit" class="btn-save-profile">
    Salvar Alterações
</button>

</form>

</div>

</div>

<script>

const userProfile = document.getElementById('userProfile');

userProfile.addEventListener('click', function(e) {

    e.stopPropagation();

    userProfile.classList.toggle('active');
});

document.addEventListener('click', function(e) {

    if (!userProfile.contains(e.target)) {

        userProfile.classList.remove('active');
    }
});

const modal = document.getElementById('editProfileModal');

document
.getElementById('openEditProfile')
.addEventListener('click', function(e) {

    e.stopPropagation();

    modal.style.display = 'flex';

    userProfile.classList.remove('active');
});

document
.getElementById('closeModal')
.addEventListener('click', function() {

    modal.style.display = 'none';
});

window.addEventListener('click', function(e) {

    if (e.target === modal) {

        modal.style.display = 'none';
    }
});

/* =========================
   CROPPER
========================= */

const editImage = document.getElementById('editImage');
const previewImage = document.getElementById('previewImage');
const imagemCortada = document.getElementById('imagemCortada');

let cropper;

editImage.addEventListener('change', function(e){

    const file = e.target.files[0];

    if(file){

        const reader = new FileReader();

        reader.onload = function(event){

            previewImage.src = event.target.result;

            if(cropper){
                cropper.destroy();
            }

            cropper = new Cropper(previewImage, {

                aspectRatio: 1,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 1,
                responsive: true,
                cropBoxResizable: true,
                cropBoxMovable: true,

                crop(event){

                    const canvas = cropper.getCroppedCanvas({
                        width:300,
                        height:300
                    });

                    imagemCortada.value = canvas.toDataURL("image/png");
                }
            });
        };

        reader.readAsDataURL(file);
    }
});

</script>

</body>
</html>