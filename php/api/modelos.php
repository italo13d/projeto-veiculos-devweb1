<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexao.php';
require_once __DIR__ . '/../model/Anuncio.php';

$marca = $_GET['marca'] ?? null;

try {
    $pdo = Conexao::getConexao();
    $modelos = Anuncio::obterModelos($pdo, $marca);
    echo json_encode(['sucesso' => true, 'modelos' => $modelos]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'erro' => 'Erro ao carregar modelos: ' . $e->getMessage()]);
}
