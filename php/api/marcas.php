<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexao.php';
require_once __DIR__ . '/../model/Anuncio.php';

try {
    $pdo = Conexao::getConexao();
    $marcas = Anuncio::obterMarcas($pdo);
    echo json_encode(['sucesso' => true, 'marcas' => $marcas]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'erro' => 'Erro ao carregar marcas: ' . $e->getMessage()]);
}
