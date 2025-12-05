<?php
session_start();
include("conexion.php");

$mensaje = "";

/* ------------------- CLUBS VÁLIDOS ------------------- */
$clubs_validos = [
    'ajedrez' => 'Ajedrez',
    'artesanias' => 'Artesanías',
    'atletismo' => 'Atletismo',
    'banda_reglamentaria' => 'Banda Reglamentaria',
    'banda_monumental' => 'Banda Monumental',
    'banderolas' => 'Banderolas',
    'basquetbol_femenil' => 'Básquetbol Femenil',
    'basquetbol_varonil' => 'Básquetbol Varonil',
    'bastoneras' => 'Bastoneras',
    'boxeo' => 'Box',
    'dancelatino' => 'Dance Latino',
    'danza' => 'Danza',
    'dibujo' => 'Dibujo',
    'futbol_femenil' => 'Fútbol Femenil',
    'futbol_varonil' => 'Fútbol Varonil',
    'idiomas' => 'Idiomas',
    'mariachi' => 'Mariachi',
    'manualidades' => 'Manualidades',
    'panderos' => 'Panderos',
    'robotica' => 'Robótica',
    'rondalla' => 'Rondalla',
    'suertes_charras' => 'Suertes Charras',
    'taekwondo' => 'Taekwondo',
    'volibol_femenil' => 'Voleibol Femenil',
    'volibol_varonil' => 'Voleibol Varonil'
];

/* ------------------- CONSULTA ESTUDIANTE ------------------- */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['buscar_nombre'], $_POST['buscar_club'], $_POST['matricula'])) {
    $nombre = $_POST['buscar_nombre'];
    $club = $_POST['buscar_club'];
    $matricula = $_POST['matricula'];

    if (!array_key_exists($club, $clubs_validos)) {
        $mensaje = "⚠️ Club inválido.";
    } else {
        $tabla = $club;
        $query = "SELECT id FROM $tabla WHERE Matricula = ? LIMIT 1";

        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $matricula);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $id);

        if (mysqli_stmt_fetch($stmt)) {
            header("Location: perfil.php?club=$club&id=$id");
            exit();
        } else {
            $mensaje = "Alumno no encontrado en ese club.";
        }
        mysqli_stmt_close($stmt);
    }
}

/* ------------------- LOGIN ADMIN ------------------- */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['login_admin'])) {
    $nombre_admin = trim($_POST['buscar_nombre']);
    $password = $_POST['password_admin'];
    $password_correcta = "adminparaescolarcbta162";

    if ($password === $password_correcta) {
        $query_check = "SELECT id_admin FROM administrador WHERE nombre = ?";
        $stmt_check = mysqli_prepare($conn, $query_check);
        mysqli_stmt_bind_param($stmt_check, "s", $nombre_admin);
        mysqli_stmt_execute($stmt_check);
        mysqli_stmt_store_result($stmt_check);

        if (mysqli_stmt_num_rows($stmt_check) == 0) {
            mysqli_stmt_close($stmt_check);
            $query_insert = "INSERT INTO administrador (nombre) VALUES (?)";
            $stmt_insert = mysqli_prepare($conn, $query_insert);
            mysqli_stmt_bind_param($stmt_insert, "s", $nombre_admin);
            mysqli_stmt_execute($stmt_insert);
            $id_admin = mysqli_insert_id($conn);
            mysqli_stmt_close($stmt_insert);
        } else {
            mysqli_stmt_bind_result($stmt_check, $id_admin);
            mysqli_stmt_fetch($stmt_check);
            mysqli_stmt_close($stmt_check);
        }

        $_SESSION['rol'] = 'admin';
        $_SESSION['nombre'] = $nombre_admin;
        $_SESSION['id_admin'] = $id_admin;
        
        header("Location: inicio.php");
        exit();
    } else {
        $mensaje = "Contraseña de administrador incorrecta.";
    }
}

/* ------------------- FUNCION NORMALIZAR NOMBRE ------------------- */
function normalizar_nombre($nombre) {
    $nombre = trim($nombre);
    $nombre = mb_strtolower($nombre, 'UTF-8');
    $buscar = ['á','é','í','ó','ú','ü','ñ'];
    $reemplazar = ['a','e','i','o','u','u','n'];
    return str_replace($buscar, $reemplazar, $nombre);
}

/* ------------------- LOGIN MAESTRO ------------------- */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['login_maestro'])) {
    $usuario = $_POST['buscar_nombre'];
    $contrasena = $_POST['password_maestro'];
    $contrasena_sistema = "instructorcbta1620348";

    $usuario_normalizado = normalizar_nombre($usuario);

    $sql = "SELECT id_maestro, nombre FROM maestros";
    $result = mysqli_query($conn, $sql);
    $usuario_encontrado = false;

    while($row = mysqli_fetch_assoc($result)){
        $nombre_bd_normalizado = normalizar_nombre($row['nombre']);
        if($nombre_bd_normalizado === $usuario_normalizado){
            $usuario_encontrado = true;
            $id = $row['id_maestro'];
            $nombre_real = $row['nombre'];
            break;
        }
    }

    if($usuario_encontrado){
        if($contrasena === $contrasena_sistema){
            $_SESSION['rol'] = 'maestro';
            $_SESSION['nombre'] = $nombre_real;
            $_SESSION['id_maestro'] = $id;
            header("Location: perfil_profesor.php");
            exit();
        } else {
            $mensaje = "Contraseña incorrecta.";
        }
    } else {
        $mensaje = "Usuario no encontrado.";
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<link rel="icon" href="../images/icono.ico" type="image/png">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sistema de Gestión Escolar</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body, html {
    height: 100%;
    font-family: 'Segoe UI', sans-serif;
    overflow-x: hidden;
}

/* Pantalla de inicio */
.splash-screen {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    width: 100%;
    background: url('images/Fondoprincipal.jpg') no-repeat center center fixed;
    background-size: cover;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 9999;
    transition: transform 1s ease-in-out;
}

.splash-screen.hidden {
    transform: translateY(-100vh);
}

.btn-iniciar {
    padding: 15px 50px;
    font-size: 24px;
    font-weight: bold;
    color: #000;
    background: rgba(255,255,255,0.8);
    border: 4px solid #16b07d;
    border-radius: 30px;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-iniciar:hover {
    background: hsl(167, 81%, 37%);
    color: #fff;
    transform: scale(1.05);
}

/* Contenido principal */
.main-content {
    opacity: 0;
    transition: opacity 0.5s ease-in;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: url('images/Fondoprincipal.jpg') no-repeat center center fixed;
    background-size: cover;
    padding: 20px;
}

.main-content.show {
    opacity: 1;
}

.container-custom {
    background: rgba(255, 255, 255, 0.3);
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    max-width: 1000px;
    width: 100%;
}

.card-custom {
    background-color: rgba(255, 255, 255, 1);
    border: none;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: transform 0.2s ease;
}

.card-custom:hover {
    transform: translateY(-5px);
}

h4 {
    color: #001f3f;
    text-shadow: -1px -1px 0 #fff, 1px -1px 0 #fff, -1px 1px 0 #fff, 1px 1px 0 #fff;
}

.btn-toggle {
    border: 2px solid #001f3f;
    background-color: white;
    color: #001f3f;
    font-weight: bold;
    margin: 0 10px;
    cursor: pointer;
    padding: 10px 25px;
    border-radius: 30px;
    transition: 0.3s;
    display: inline-block;
}

.btn-toggle:hover, .btn-toggle.active {
    background-color: #001f3f;
    color: white;
}

label {
    font-weight: 600;
    color: #0f9616;
}

.btn-submit {
    background: #001f3f;
    border: none;
    color: white;
    font-weight: bold;
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    transition: 0.3s;
}

.btn-submit:hover {
    background: #0f9616;
}

.hidden {
    display: none;
}

.buttons-container {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

/* Responsivo para tablets */
@media (max-width: 992px) {
    .container-custom {
        padding: 30px 20px;
    }
    
    .btn-toggle {
        margin: 5px;
        padding: 10px 20px;
    }
}

/* Responsivo para móviles */
@media (max-width: 768px) {
    .splash-screen, .main-content {
        background: url('images/fondocel.jpg') no-repeat center top;
        background-size: cover;
        background-attachment: scroll;
    }

    .main-content {
        padding: 15px;
        align-items: flex-start;
        padding-top: 30px;
    }

    .btn-iniciar {
        padding: 12px 40px;
        font-size: 20px;
    }

    .container-custom {
        padding: 20px 15px;
        margin: 0;
        border-radius: 15px;
    }

    h4 {
        font-size: 1.3rem;
        margin-bottom: 1rem !important;
    }

    .buttons-container {
        flex-direction: column;
        gap: 12px;
        width: 100%;
        margin-bottom: 1.5rem !important;
    }

    .btn-toggle {
        width: 100%;
        max-width: 300px;
        margin: 0;
        padding: 12px 20px;
        font-size: 16px;
        text-align: center;
    }

    .card-custom {
        padding: 20px 15px;
    }

    .card-custom h5 {
        font-size: 1.1rem;
    }

    .form-control, .form-select {
        font-size: 16px;
        padding: 12px;
    }

    .btn-submit {
        padding: 14px;
        font-size: 16px;
    }

    label {
        font-size: 15px;
    }

    .mb-3 {
        margin-bottom: 1rem !important;
    }

    /* Ajustar columnas en móvil */
    .col-md-6, .col-md-12 {
        padding-left: 0;
        padding-right: 0;
    }

    .row.g-4 {
        --bs-gutter-x: 0;
        --bs-gutter-y: 1rem;
    }
}

/* Responsivo para móviles pequeños */
@media (max-width: 480px) {
    .btn-iniciar {
        padding: 10px 30px;
        font-size: 18px;
    }

    h4 {
        font-size: 1.1rem;
    }

    .container-custom {
        padding: 15px 10px;
        border-radius: 12px;
    }

    .card-custom {
        padding: 15px 12px;
        border-radius: 12px;
    }

    .btn-toggle {
        padding: 10px 15px;
        font-size: 15px;
        max-width: 280px;
    }

    .form-control, .form-select {
        font-size: 15px;
        padding: 10px;
    }

    .btn-submit {
        padding: 12px;
        font-size: 15px;
    }

    label {
        font-size: 14px;
    }
}

/* Prevenir zoom en inputs iOS */
@supports (-webkit-touch-callout: none) {
    input, select, textarea {
        font-size: 16px !important;
    }
}
</style>
</head>
<body>

<!-- Pantalla de inicio -->
<div class="splash-screen" id="splashScreen">
    <button class="btn-iniciar" id="btnIniciar">Iniciar</button>
</div>

<!-- Contenido principal -->
<div class="main-content" id="mainContent">
    <div class="container-custom text-center">
        <h4 class="mb-4">Selecciona tu posición escolar</h4>
        
        <div class="buttons-container mb-4">
            <span id="btnAdmin" class="btn-toggle">Administrador</span>
            <span id="btnMaestro" class="btn-toggle">Maestro</span>
            <span id="btnEstudiante" class="btn-toggle">Estudiante</span>
        </div>

        <?php if($mensaje): ?>
        <div class="alert alert-warning alert-dismissible fade show text-start" role="alert">
            <?= htmlspecialchars($mensaje) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <div class="row justify-content-center g-4">
            <!-- ADMIN -->
            <div id="formAdmin" class="col-md-6 hidden">
                <h4 class="mb-3">Consulta los Paraescolares</h4>
                <div class="card-custom">
                    <h5 class="mb-3 text-danger">Acceso Administrador</h5>
                    <form method="POST">
                        <div class="mb-3 text-start">
                            <label>Nombre completo</label>
                            <input type="text" name="buscar_nombre" class="form-control" required>
                        </div>
                        <div class="mb-3 text-start">
                            <label>Contraseña</label>
                            <input type="password" class="form-control" name="password_admin" required>
                        </div>
                        <button type="submit" name="login_admin" class="btn btn-submit">Entrar</button>
                    </form>
                </div>
            </div>

            <!-- MAESTRO -->
            <div id="formMaestro" class="col-md-6 hidden">
                <h4 class="mb-3">Consulta tu clase Paraescolar</h4>
                <div class="card-custom">
                    <h5 class="mb-3 text-danger">Acceso Maestro / Instructor</h5>
                    <form method="POST">
                        <div class="mb-3 text-start">
                            <label>Nombre completo</label>
                            <input type="text" name="buscar_nombre" class="form-control" required>
                        </div>
                        <div class="mb-3 text-start">
                            <label>Acceso al sistema</label>
                            <input type="password" class="form-control" name="password_maestro" required>
                        </div>
                        <button type="submit" name="login_maestro" class="btn btn-submit">Entrar</button>
                    </form>
                </div>
            </div>

            <!-- ESTUDIANTE -->
            <div id="formEstudiante" class="col-md-12 hidden">
                <h4 class="mb-3">Consulta tu Paraescolar</h4>
                <div class="col-md-6 mx-auto">
                    <div class="card-custom">
                        <h5 class="mb-3 text-danger">Inserta tus datos</h5>
                        <form method="POST">
                            <div class="mb-3 text-start">
                                <label>Nombre completo</label>
                                <input type="text" name="buscar_nombre" class="form-control" required>
                            </div>
                            <div class="mb-3 text-start">
                                <label>No. Matrícula</label>
                                <input type="text" name="matricula" class="form-control" required>
                            </div>
                            <div class="mb-3 text-start">
                                <label>Paraescolar</label>
                                <select name="buscar_club" class="form-select" required>
                                    <option value="">Selecciona tu disciplina</option>
                                    <?php foreach($clubs_validos as $clave => $nombre): ?>
                                        <option value="<?= $clave ?>"><?= $nombre ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-submit">Consultar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Animación de inicio
document.getElementById('btnIniciar').addEventListener('click', function() {
    document.getElementById('splashScreen').classList.add('hidden');
    setTimeout(() => {
        document.getElementById('mainContent').classList.add('show');
    }, 500);
});

// Toggle entre formularios
const btnAdmin = document.getElementById("btnAdmin");
const btnMaestro = document.getElementById("btnMaestro");
const btnEstudiante = document.getElementById("btnEstudiante");
const formAdmin = document.getElementById("formAdmin");
const formMaestro = document.getElementById("formMaestro");
const formEstudiante = document.getElementById("formEstudiante");

function toggleSection(activeBtn, section) {
    [btnAdmin, btnMaestro, btnEstudiante].forEach(b => b.classList.remove("active"));
    [formAdmin, formMaestro, formEstudiante].forEach(s => s.classList.add("hidden"));
    activeBtn.classList.add("active");
    section.classList.remove("hidden");
}

btnAdmin.addEventListener("click", () => toggleSection(btnAdmin, formAdmin));
btnMaestro.addEventListener("click", () => toggleSection(btnMaestro, formMaestro));
btnEstudiante.addEventListener("click", () => toggleSection(btnEstudiante, formEstudiante));
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>