<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexao.php';
require_once __DIR__ . '/../model/Anuncio.php';

$marca  = $_GET['marca'] ?? null;
$modelo = $_GET['modelo'] ?? null;

try {
    $pdo = Conexao::getConexao();
    $cidades = Anuncio::obterCidades($pdo, $marca, $modelo);
    echo json_encode(['sucesso' => true, 'cidades' => $cidades]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'erro' => 'Erro ao carregar cidades: ' . $e->getMessage()]);
}
