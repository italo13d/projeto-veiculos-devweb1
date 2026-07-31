<?php
header('Content-Type: application/json; charset=utf-8');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario']) || empty($_SESSION['usuario']['id'])) {
    http_response_code(401);
    echo json_encode(['sucesso' => false, 'erro' => 'Acesso não autorizado.']);
    exit;
}

require_once __DIR__ . '/../conexao.php';
require_once __DIR__ . '/../model/Interesse.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['sucesso' => false, 'erro' => 'Método não permitido']);
    exit;
}

$inputRaw = file_get_contents('php://input');
$dados = json_decode($inputRaw, true) ?: $_POST;

$idInteresse = isset($dados['id']) ? (int)$dados['id'] : 0;
$idAnunciante = (int)$_SESSION['usuario']['id'];

if ($idInteresse <= 0) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => 'ID de interesse inválido.']);
    exit;
}

try {
    $pdo = Conexao::getConexao();
    Interesse::excluir($pdo, $idInteresse, $idAnunciante);

    echo json_encode(['sucesso' => true, 'mensagem' => 'Mensagem de interesse excluída com sucesso.']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'erro' => 'Erro ao excluir interesse: ' . $e->getMessage()]);
}
