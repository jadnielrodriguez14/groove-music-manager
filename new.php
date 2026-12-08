<?php
// 1. Conexión a la base de datos
require 'auth.php';
require 'database/db.php';

$mensaje = "";

// 2. Si el formulario fue enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brand = $_POST['brand'] ?? '';
    $model = $_POST['model'] ?? '';
    $year = $_POST['year'] ?? '';
    $price = $_POST['price'] ?? '';
    $stock = $_POST['stock'] ?? '';
    $status = $_POST['status'] ?? 'available';

    if (!empty($brand) && !empty($model) && !empty($price)) {
        $stmt = $pdo->prepare("INSERT INTO guitars (brand, model, year, price, stock, status) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$brand, $model, $year, $price, $stock, $status])) {
            header("Location: guitars.php?msg=added");
            exit;
        } else {
            $mensaje = "Error al guardar la guitarra.";
        }
    } else {
        $mensaje = "Por favor completa todos los campos requeridos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Nueva Guitarra | Groove Manager</title>

    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<div class="layout">

    <aside class="sidebar">
        <h2>Groove Manager</h2>
        <nav>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="guitars.php">Inventario</a>
            <a href="new.php" class="active">Agregar guitarra</a>          
            <a href="settings.php">Configuración</a>
        </nav>
        </nav>
    </aside>

    <main class="main-content">

        <h1>Agregar guitarra</h1>

        <form class="form" id="newGuitarForm" method="post">

            <label for="brand">Marca</label>
            <input type="text" id="brand" name="brand" required>

            <label for="model">Modelo</label>
            <input type="text" id="model" name="model" required>

            <label for="year">Año</label>
            <input type="number" id="year" name="year" min="1900" max="2100" required>

            <label for="price">Precio ($)</label>
            <input type="number" id="price" name="price" step="0.01" required>

            <label for="stock">Stock</label>
            <input type="number" id="stock" name="stock" min="0" required>

            <label for="status">Disponibilidad</label>
            <select id="status" name="status" required>
                <option value="available">Disponible</option>
                <option value="out_of_stock">Agotado</option>
            </select>

            <button type="submit" class="btn-primary">Guardar guitarra</button>

        </form>

    </main>

</div>

<script src="js/app.js"></script>
</body>
</html>