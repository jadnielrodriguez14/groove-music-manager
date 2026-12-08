<?php
// 1. Incluimos la conexión a la base de datos
require 'auth.php';
require 'database/db.php';

// 2. Consultamos todas las guitarras de la base de datos
$stmt = $pdo->query("SELECT * FROM guitars ORDER BY id DESC");
$guitars = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario | Groove Manager</title>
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

    <!-- CONTENIDO PRINCIPAL -->
    <main class="main-content">

        <header class="topbar">
            <div>
                <h1>Inventario de Guitarras</h1>
                <p class="subtitle">Gestiona, busca y administra el catálogo de la tienda.</p>
            </div>
        </header>

        <section class="form-container" style="max-width: 100%;">

            <!-- Buscador y Filtros -->
            <div style="margin-bottom: 20px;">
                <input type="text" id="searchInput" placeholder="Buscar guitarra..." style="padding: 10px; width: 100%; max-width: 300px; border: 1px solid var(--border); border-radius: 6px;">
            </div>

            <!-- Tabla de Inventario Dinámica -->
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden;">
                    <thead>
                        <tr style="background-color: var(--primary); color: white; text-align: left;">
                            <th style="padding: 12px;">Marca</th>
                            <th style="padding: 12px;">Modelo</th>
                            <th style="padding: 12px;">Año</th>
                            <th style="padding: 12px;">Stock</th>
                            <th style="padding: 12px;">Precio</th>
                            <th style="padding: 12px;">Estado</th>
                            <th style="padding: 12px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($guitars) > 0): ?>
                            <?php foreach ($guitars as $guitar): ?>
                                <tr style="border-bottom: 1px solid var(--border);">
                                    <td style="padding: 12px;"><?php echo htmlspecialchars($guitar['brand']); ?></td>
                                    <td style="padding: 12px;"><?php echo htmlspecialchars($guitar['model']); ?></td>
                                    <td style="padding: 12px;"><?php echo htmlspecialchars($guitar['year']); ?></td>
                                    <td style="padding: 12px;"><?php echo htmlspecialchars($guitar['stock']); ?></td>
                                    <td style="padding: 12px;">$<?php echo number_format($guitar['price'], 2); ?></td>
                                    <td style="padding: 12px;">
                                        <?php if ($guitar['status'] == 'available'): ?>
                                            <span style="background: #e6f4ea; color: #137333; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold;">Disponible</span>
                                        <?php else: ?>
                                            <span style="background: #fce8e6; color: #c5221f; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold;">Agotado</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="padding: 12px;">
                                       <a href="edit.php?id=<?php echo $guitar['id']; ?>" style="color: var(--primary); text-decoration: none; font-weight: bold;">Editar</a>

                                        <form method="post" action="delete.php" style="display:inline; margin-left:10px;"
                                            onsubmit="return confirm('¿Seguro que quieres eliminar esta guitarra?');">
                                            <input type="hidden" name="id" value="<?php echo $guitar['id']; ?>">
                                            <button type="submit" style="background:none; border:none; color:#c5221f; font-weight:bold; cursor:pointer; font-size:inherit;">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="padding: 20px; text-align: center; color: #666;">No hay guitarras registradas en el inventario.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </section>

    </main>

</div>

<script src="js/app.js"></script>
</body>
</html>