<?php
// 1. Conexión a la base de datos
require 'auth.php';
require 'database/db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: guitars.php");
    exit;
}

// Procesar actualización al enviar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brand = $_POST['brand'] ?? '';
    $model = $_POST['model'] ?? '';
    $year = $_POST['year'] ?? '';
    $price = $_POST['price'] ?? '';
    $stock = $_POST['stock'] ?? '';
    $status = $_POST['status'] ?? 'available';

    $stmt = $pdo->prepare("UPDATE guitars SET brand=?, model=?, year=?, price=?, stock=?, status=? WHERE id=?");
    $stmt->execute([$brand, $model, $year, $price, $stock, $status, $id]);

    header("Location: guitars.php?msg=updated");
    exit;
}

// Consultar los datos actuales de la guitarra
$stmt = $pdo->prepare("SELECT * FROM guitars WHERE id = ?");
$stmt->execute([$id]);
$guitar = $stmt->fetch();

if (!$guitar) {
    die("La guitarra no existe.");
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar guitarra | Groove Music Center Manager</title>

    <link rel="stylesheet" href="css/styles.css">
</head>

<body>

    <div class="layout">

        <!-- SIDEBAR -->
        <aside class="sidebar">
            <h2>Groove Manager</h2>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="guitars.php" class="active">Inventario</a>
            <a href="new.php">Agregar guitarra</a>         
            <a href="settings.php">Configuración</a>
        </nav>
        </aside>

        <!-- CONTENIDO -->
        <main class="main-content">

            <header class="topbar">
                <div>
                    <h1>Editar guitarra</h1>
                    <p class="subtitle">
                        Actualiza la información del instrumento seleccionado.
                    </p>
                </div>

                <a href="guitars.php" class="btn-secondary">
                    ← Volver al inventario
                </a>
            </header>

            <section class="form-container">
                <form id="editGuitarForm" class="form" method="post">

                    <label for="brand">Marca</label>
                    <input type="text" id="brand" name="brand" value="<?= htmlspecialchars($guitar['brand']) ?>" required>

                    <label for="model">Modelo</label>
                    <input type="text" id="model" name="model" value="<?= htmlspecialchars($guitar['model']) ?>" required>

                    <label for="year">Año</label>
                    <input type="number" id="year" name="year" value="<?= htmlspecialchars($guitar['year']) ?>" min="1900" max="2100" required>

                    <label for="price">Precio ($)</label>
                    <input type="number" id="price" name="price" value="<?= htmlspecialchars($guitar['price']) ?>" step="0.01" required>

                    <label for="stock">Stock</label>
                    <input type="number" id="stock" name="stock" value="<?= htmlspecialchars($guitar['stock']) ?>" min="0" required>

                    <label for="status">Disponibilidad</label>
                    <select id="status" name="status" required>
                        <option value="available" <?= $guitar['status'] === 'available' ? 'selected' : '' ?>>Disponible</option>
                        <option value="out_of_stock" <?= $guitar['status'] === 'out_of_stock' ? 'selected' : '' ?>>Agotado</option>

                    </select>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Guardar cambios</button>
                        <a href="guitars.php" class="btn-secondary">Cancelar</a>
                    </div>

                </form>
            </section>

        </main>

    </div>

    <script src="js/app.js"></script>
</body>
</html>