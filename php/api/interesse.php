<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexao.php';
require_once __DIR__ . '/../model/Interesse.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['sucesso' => false, 'erro' => 'Método não permitido']);
    exit;
}

$inputRaw = file_get_contents('php://input');
$dados = json_decode($inputRaw, true) ?: $_POST;

$idAnuncio = filter_var($dados['idAnuncio'] ?? 0, FILTER_VALIDATE_INT);
$nome      = trim($dados['nome'] ?? '');
$telefone  = trim($dados['telefone'] ?? '');
$mensagem  = trim($dados['mensagem'] ?? '');

if (!$idAnuncio || $nome === '' || $telefone === '' || $mensagem === '') {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => 'Preencha todos os campos do formulário de interesse.']);
    exit;
}

try {
    $pdo = Conexao::getConexao();
    $idInteresse = Interesse::cadastrar($pdo, $idAnuncio, $nome, $telefone, $mensagem);

    echo json_encode([
        'sucesso'     => true,
        'idInteresse' => $idInteresse,
        'mensagem'    => 'Mensagem de interesse enviada com sucesso!'
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'erro' => 'Erro ao enviar interesse: ' . $e->getMessage()]);
}
