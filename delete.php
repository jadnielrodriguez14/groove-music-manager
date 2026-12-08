<?php
require 'auth.php';
require 'database/db.php';

// Solo aceptamos POST: un enlace (GET) nunca debe borrar datos
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: guitars.php");
    exit;
}

// Validamos que el id sea un número entero
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM guitars WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: guitars.php");
exit;