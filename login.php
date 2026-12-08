<?php
session_start();
require 'database/db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Correo o contraseña incorrectos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Groove Manager</title>

    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="login-page">

<div class="login-container">

    <h1>Groove Music Center Manager</h1>

    <form class="login-form" id="loginForm" method="post">

    <?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    
        <label for="email" class="sr-only">Correo electrónico</label>
        <input type="email" id="email" name="email" placeholder="Correo electrónico" required>

        <label for="password" class="sr-only">Contraseña</label>
        <input type="password" id="password" name="password" placeholder="Contraseña" required>

        <button type="submit">Iniciar sesión</button>

    </form>

</div>

<script src="js/app.js"></script>
</body>
</html>