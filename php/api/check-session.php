<?php
header('Content-Type: application/json; charset=utf-8');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['usuario']) && !empty($_SESSION['usuario'])) {
    echo json_encode([
        'logado'  => true,
        'usuario' => $_SESSION['usuario']
    ]);
} else {
    echo json_encode([
        'logado'  => false,
        'usuario' => null
    ]);
}
