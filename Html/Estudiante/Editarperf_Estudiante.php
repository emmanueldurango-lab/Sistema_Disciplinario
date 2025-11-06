<?php
session_start();
require("../../Conexion.php"); 

if (!isset($_SESSION['id_estudiante'])) {
    header("Location: ../login_Estudiante.php");
    exit();
}

$nombre = $_SESSION['usuario'] ?? '';

$id = $_SESSION['id_estudiante'];

// Imagen por defecto
$carpetaBase = "../../imagenes/estudiantes/";
$foto_perfil = $carpetaBase . "Foto perfil.png";

$sql = "SELECT foto_perfil FROM estudiante WHERE id_estudiante = ? LIMIT 1";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $id);
$stmt->execute();
$stmt->bind_result($rutaFoto);

if ($stmt->fetch() && !empty($rutaFoto)) {
    $foto_perfil = $carpetaBase . $rutaFoto . "?t=" . time(); // evitar caché
}
$stmt->close();

// 1) Validar sesión con la misma clave usada en login
if (!isset($_SESSION['id_estudiante'])) {
    header("Location: ../login_Estudiante.php");
    exit();
}

// 2) Conexión a la BD
require_once "../../Conexion.php";

// Función para manejar respuestas JSON
function sendJsonResponse($success, $message = '') {
    header('Content-Type: application/json');
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}

// Detectar si es una petición AJAX (POST con JSON)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && strpos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false) {
    $data = json_decode(file_get_contents('php://input'), true);
    $action = $data['action'] ?? '';

    // Verificar sesión
    $id = $_SESSION['id_estudiante'];
    if (!$id) {
        sendJsonResponse(false, 'Sesión no válida');
    }

    if ($action === 'verify_password') {
        $password = $data['password'] ?? '';
        if (empty($password)) {
            sendJsonResponse(false, 'Contraseña requerida');
        }

        // Obtener la contraseña hashed de la BD (campo 'password')
        $sql = "SELECT password FROM estudiante WHERE id_estudiante = ? LIMIT 1";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->bind_result($hashedPassword);
        $stmt->fetch();
        $stmt->close();

        if (password_verify($password, $hashedPassword)) {
            sendJsonResponse(true);
        } else {
            sendJsonResponse(false, 'Contraseña incorrecta');
        }
    } elseif ($action === 'update_profile') {
        $type = $data['type'] ?? '';
        $nombre = trim($data['nombre'] ?? '');
        $apellido = trim($data['apellido'] ?? '');
        $correo = trim($data['correo'] ?? '');

        if ($type === 'name') {
            if (empty($nombre) || empty($apellido)) {
                sendJsonResponse(false, 'Nombre y apellidos requeridos');
            }
            $sql = "UPDATE estudiante SET nombre = ?, apellidos = ? WHERE id_estudiante = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("ssi", $nombre, $apellido, $id);
            if ($stmt->execute()) {
                // Actualizar sesión
                $_SESSION['usuario'] = $nombre;
                $_SESSION['apellidos'] = $apellido;
                $_SESSION['correo'] = $correo;
                sendJsonResponse(true);
            } else {
                sendJsonResponse(false, 'Error al actualizar nombre');
            }
            $stmt->close();
        } elseif ($type === 'email') {
            if (empty($correo) || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                sendJsonResponse(false, 'Correo válido requerido');
            }
            $sql = "UPDATE estudiante SET correo = ? WHERE id_estudiante = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("si", $correo, $id);
            if ($stmt->execute()) {
                // Actualizar sesión
                $_SESSION['correo'] = $correo;
                sendJsonResponse(true);
            } else {
                sendJsonResponse(false, 'Error al actualizar correo');
            }
            $stmt->close();
        } else {
            sendJsonResponse(false, 'Tipo de edición inválido');
        }
    } else {
        sendJsonResponse(false, 'Acción inválida');
    }
}

// Si no es AJAX, continuar con el HTML normal
$nombre = $_SESSION['usuario'] ?? '';
$apellido = $_SESSION['apellidos'] ?? '';
$correo = $_SESSION['correo'] ?? '';
$nombrecompleto = trim($nombre . ' ' . $apellido);

// 4) Rutas y valores por defecto
$carpetaBasePublica = "../../imagenes/estudiantes/";
$foto_defecto = "../../imagenes/estudiantes/Foto perfil.png";
$foto_perfil = $foto_defecto;

$id = $_SESSION['id_estudiante'];

// 5) Leer la foto desde la BD
if ($id && isset($conexion)) {
    $sql = "SELECT foto_perfil FROM estudiante WHERE id_estudiante = ? LIMIT 1";
    if ($stmt = $conexion->prepare($sql)) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($rutaFoto);
            $stmt->fetch();

            if (!empty($rutaFoto)) {
                $candidate = $carpetaBasePublica . $rutaFoto;
                if (file_exists($candidate)) {
                    $foto_perfil = $candidate;
                }
            }
        }

        $stmt->close();
    } else {
        error_log("Prepare fallo (perfil estudiante): " . ($conexion->error ?? 'sin conexion'));
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de Usuario</title>
    <link rel="stylesheet" href="../../Css/editarperfil.css">
    
</head>
<body>
    <div class="content-box">
        <!-- Foto de perfil -->
        <div class="marco-foto">
            <img id="preview"
                 class="foto-perfil"
                 src="<?php echo htmlspecialchars($foto_perfil); ?>"
                 alt="Foto de Perfil">
        </div>
        <h2 class="Nombre"><?php echo htmlspecialchars($nombrecompleto); ?> <button class="edit-btn" onclick="openPasswordModal('name')">Editar</button></h2>
        <p class="correo:"><strong>Correo: </strong><?php echo htmlspecialchars($correo); ?> <button class="edit-btn" onclick="openPasswordModal('email')">Editar</button></p>
    </div>

    <!-- Modal para verificar contraseña -->
    <div id="passwordModal" class="modal" style="display:none;">
        <div class="modal-content">
            <h3>Verificar Contraseña</h3>
            <form id="passwordForm">
                <input type="password" id="passwordInput" placeholder="Ingresa tu contraseña" required>
                <button type="submit" class="modal-btn">Verificar</button>
                <button type="button" class="modal-btn-cerrar" onclick="closeModal('passwordModal')">Cancelar</button>
            </form>
        </div>
    </div>

    <!-- Modal para editar nombre y apellidos -->
    <div id="editNameModal" class="modal" style="display:none;">
        <div class="modal-content">
            <h3>Editar Nombre y Apellidos</h3>
            <form id="editNameForm">
                <input type="text" id="newNombre" placeholder="Nuevo Nombre" value="<?php echo htmlspecialchars($nombre); ?>" required>
                <input type="text" id="newApellido" placeholder="Nuevos Apellidos" value="<?php echo htmlspecialchars($apellido); ?>" required>
                <button type="submit" class="modal-btn">Guardar</button>
                <button type="button" class="modal-btn-cerrar" onclick="closeModal('editNameModal')">Cancelar</button>
            </form>
        </div>
    </div>

    <!-- Modal para editar correo -->
    <div id="editEmailModal" class="modal" style="display:none;">
        <div class="modal-content">
            <h3>Editar Correo</h3>
            <form id="editEmailForm">
                <input type="email" id="newCorreo" placeholder="Nuevo Correo" value="<?php echo htmlspecialchars($correo); ?>" required>
                <button type="submit" class="modal-btn">Guardar</button>
                <button type="button" class="modal-btn-cerrar" onclick="closeModal('editEmailModal')">Cancelar</button>
            </form>
        </div>
    </div>

    <!-- Modal para confirmación de éxito -->
    <div id="successModal" class="modal" style="display:none;">
        <div class="modal-content">
            <h3>Edición Exitosa</h3>
            <p>Los cambios se han guardado correctamente.</p>
            <button type="button" class="modal-btn" onclick="closeModal('successModal')">Aceptar</button>
        </div>
    </div>

    <!-- Modal para foto -->
    <div id="photoModal" class="modal" style="display:none;">
        <div class="modal-content">
            <h3>Opciones de foto</h3>

            <!-- Cambiar foto -->
            <form action="subirfoto_Estudiante.php" method="POST" enctype="multipart/form-data" id="formUpload">
                <input type="hidden" name="usuario" value="<?php echo htmlspecialchars($nombre); ?>">
                <input type="file" name="profileImage" id="fileInput" accept="image/*" style="display:none;"
                       onchange="document.getElementById('formUpload').submit();">
                <button type="button" class="modal-btn-subir" onclick="document.getElementById('fileInput').click();">
                    Cambiar foto
                </button>
            </form>

            <!-- Cancelar -->
            <button type="button" class="modal-btn-cerrar" onclick="closePhotoModal()">Cancelar</button>
        </div>
    </div>

    <!-- Botón volver -->
    <button class="boton-volver" onclick="window.location.href='perfil Estudiante.php';">Volver</button>

<script>
    let currentEditType = '';

    // Abrir modal de contraseña
    function openPasswordModal(type) {
        currentEditType = type;
        document.getElementById("passwordInput").value = ''; // Limpiar campo de contraseña por seguridad
        document.getElementById("passwordModal").style.display = "flex";
    }

    // Cerrar modal (con parámetro)
    function closeModal(modalId) {
        console.log('Cerrando modal:', modalId); // Debug
        document.getElementById(modalId).style.display = "none";
    }

    // Cerrar modal de foto (sin parámetro, renombrado para evitar conflicto)
    function closePhotoModal() {
        console.log('Cerrando photoModal'); // Debug
        document.getElementById("photoModal").style.display = "none";
    }

    // Verificar contraseña
    document.getElementById("passwordForm").addEventListener("submit", function(e) {
        e.preventDefault();
        const password = document.getElementById("passwordInput").value;

        fetch('', {  // Llama al mismo archivo
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'verify_password', password: password })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                closeModal("passwordModal");
                if (currentEditType === 'name') {
                    document.getElementById("editNameModal").style.display = "flex";
                } else if (currentEditType === 'email') {
                    document.getElementById("editEmailModal").style.display = "flex";
                }
            } else {
                alert("Contraseña incorrecta");
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert("Error al verificar contraseña");
        });
    });

    // Editar nombre y apellidos
    document.getElementById("editNameForm").addEventListener("submit", function(e) {
        e.preventDefault();
        const newNombre = document.getElementById("newNombre").value;
        const newApellido = document.getElementById("newApellido").value;

        fetch('', {  // Llama al mismo archivo
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'update_profile', type: 'name', nombre: newNombre, apellido: newApellido })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Actualizar DOM
                document.querySelector(".Nombre").innerHTML = newNombre + ' ' + newApellido + ' <button class="edit-btn" onclick="openPasswordModal(\'name\')">Editar</button>';
                closeModal("editNameModal");
                document.getElementById("successModal").style.display = "flex";
            } else {
                alert("Error al actualizar: " + (data.message || "Desconocido"));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert("Error al actualizar");
        });
    });

    // Editar correo
    document.getElementById("editEmailForm").addEventListener("submit", function(e) {
        e.preventDefault();
        const newCorreo = document.getElementById("newCorreo").value;

        fetch('', {  // Llama al mismo archivo
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'update_profile', type: 'email', correo: newCorreo })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Actualizar DOM
                document.querySelector(".correo\\:").innerHTML = '<strong>Correo: </strong>' + newCorreo + ' <button class="edit-btn" onclick="openPasswordModal(\'email\')">Editar</button>';
                closeModal("editEmailModal");
                document.getElementById("successModal").style.display = "flex";
            } else {
                alert("Error al actualizar: " + (data.message || "Desconocido"));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert("Error al actualizar");
        });
    });

    // Abrir modal al hacer clic en la foto
    document.getElementById("preview").onclick = function () {
        document.getElementById("photoModal").style.display = "flex";
    }

    function goBack() {
        window.history.back();
        setTimeout(function() { location.reload(); }, 100);
    }
    window.addEventListener('pageshow', function(event) {
        if (event.persisted || (window.performance && window.performance.navigation && window.performance.navigation.type === 2)) {
            location.reload();
        }
    });
</script>
</body>
</html>
