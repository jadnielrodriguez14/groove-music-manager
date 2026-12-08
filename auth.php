<?php
session_start();

// Si no hay sesión iniciada, mandar al login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}