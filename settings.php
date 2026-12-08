<?php
require 'auth.php';
require 'database/db.php';

$msg = '';
$msgType = '';

// Datos del usuario que tiene la sesión iniciada
$stmt = $pdo->prepare("SELECT name, email, password FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Si el usuario ya no existe en la base, cerrar la sesión
if (!$user) {
    header("Location: logout.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['currentPassword'] ?? '';
    $new = $_POST['newPassword'] ?? '';
    $confirm = $_POST['confirmPassword'] ?? '';

    if (!password_verify($current, $user['password'])) {
        $msg = 'La contraseña actual es incorrecta.';
        $msgType = 'error';
    } elseif (strlen($new) < 8) {
        $msg = 'La nueva contraseña debe tener al menos 8 caracteres.';
        $msgType = 'error';
    } elseif ($new !== $confirm) {
        $msg = 'La confirmación no coincide con la nueva contraseña.';
        $msgType = 'error';
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $upd = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $upd->execute([$hash, $_SESSION['user_id']]);
        $msg = 'Contraseña actualizada correctamente.';
        $msgType = 'success';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración | Groove Manager</title>
    <!-- Ruta relativa limpia para que funcione en el servidor web -->
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <h2>Groove Manager</h2>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="guitars.php">Inventario</a>
            <a href="new.php">Agregar guitarra</a>           
            <a href="settings.php" class="active">Configuración</a>
        </nav>
    </aside>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="main-content">

        <header class="topbar">
            <div>
                <h1>Configuración de la Cuenta</h1>
                <p class="subtitle">Gestiona tu perfil y preferencias de acceso.</p>
            </div>
        </header>

        <section class="form-container">

            <!-- BLOQUE: PERFIL -->
            <div class="setting-block">
                <h3>Perfil de Empleado</h3>
                <p><strong>Usuario activo:</strong> <?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars($user['email']) ?>)</p>
            </div>

            <hr style="margin: 20px 0; border: 0; border-top: 1px solid var(--border);">

            <!-- BLOQUE: SEGURIDAD / CAMBIO DE CONTRASEÑA -->
            <div class="setting-block">
                <h3>Seguridad</h3>
                <p class="subtitle" style="margin-bottom: 12px;">
                    Se recomienda actualizar tu contraseña periódicamente.
                </p>

                <?php if ($msg): ?>
                     <p class="<?= $msgType ?>"><?= htmlspecialchars($msg) ?></p>
                <?php endif; ?>

                <!-- Botón para activar el despliegue -->
                <button type="button" id="togglePasswordBtn" class="btn-secondary"
                    style="<?= $msgType === 'error' ? 'display: none;' : '' ?>">
                    🔒 Cambiar contraseña
                </button>

                <!-- Formulario oculto por defecto -->
               <form id="passwordForm" class="form" method="post"
                style="display: <?= $msgType === 'error' ? 'flex' : 'none' ?>; margin-top: 16px;">
                
                    <label for="currentPassword">Contraseña Actual</label>
                    <input type="password" id="currentPassword" name="currentPassword" required>

                    <label for="newPassword">Nueva Contraseña</label>
                    <input type="password" id="newPassword" name="newPassword" required>

                    <label for="confirmPassword">Confirmar Nueva Contraseña</label>
                    <input type="password" id="confirmPassword" name="confirmPassword" required>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Guardar Nueva Contraseña</button>
                        <button type="button" id="cancelPasswordBtn" class="btn-secondary">Cancelar</button>
                    </div>
                </form>
            </div>

            <hr style="margin: 20px 0; border: 0; border-top: 1px solid var(--border);">

            <!-- BLOQUE: CIERRE DE SESIÓN -->
            <div class="setting-block">
                <h3>Sesión</h3>
                <p class="subtitle" style="margin-bottom: 12px;">
                    Finaliza tu sesión actual en este dispositivo.
                </p>
                
                <!-- Enlace/Botón para Logout -->
                <a  href="logout.php" class="btn-secondary">
                    🚪 Cerrar Sesión
                </a>
            </div>

        </section>

    </main>

</div>

<script src="js/app.js"></script>
</body>
</html>