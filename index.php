<?php
// 1. Conexión a la base de datos
require 'auth.php';
require 'database/db.php';


try {
    // Totales para las tarjetas del Dashboard
    $totalGuitars = $pdo->query("SELECT COUNT(*) FROM guitars")->fetchColumn();
    $availableGuitars = $pdo->query("SELECT COUNT(*) FROM guitars WHERE status = 'available'")->fetchColumn();
    $outOfStockGuitars = $pdo->query("SELECT COUNT(*) FROM guitars WHERE status = 'out_of_stock'")->fetchColumn();
    $totalBrands = $pdo->query("SELECT COUNT(DISTINCT brand) FROM guitars")->fetchColumn();
} catch (PDOException $e) {
    die("Error al obtener estadísticas: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Groove Manager</title>

    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<div class="layout">

    <aside class="sidebar">
        <h2>Groove Manager</h2>

        <nav>
            <a href="index.php" class="active">Dashboard</a>
            <a href="guitars.php">Inventario</a>
            <a href="new.php">Agregar guitarra</a>           
            <a href="settings.php">Configuración</a>
        </nav>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <span><?= htmlspecialchars($_SESSION['user_name'] ?? 'Invitado') ?></span>
            <button type="button">Cerrar sesión</button>
        </header>

        <h1>Dashboard</h1>

        <section class="cards">
            <div class="card">
                <h3>Total</h3>
                <strong><?= (int) $totalGuitars ?></strong>
            </div>

            <div class="card">
                <h3>Disponibles</h3>
                <strong><?= (int) $availableGuitars ?></strong>
            </div>

            <div class="card">
                <h3>Agotadas</h3>
                <strong><?= (int) $outOfStockGuitars ?></strong>
            </div>

            <div class="card">
                <h3>Marcas</h3>
                <strong><?= (int) $totalBrands ?></strong>
            </div>
        </section>
    </main>

</div>

<script src="js/app.js"></script>
</body>
</html>