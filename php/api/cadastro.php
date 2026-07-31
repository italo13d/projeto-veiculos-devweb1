<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexao.php';
require_once __DIR__ . '/../model/Anunciante.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['sucesso' => false, 'erro' => 'Método não permitido']);
    exit;
}

// Suporta leitura via JSON raw body ou $_POST
$inputRaw = file_get_contents('php://input');
$dados = json_decode($inputRaw, true) ?: $_POST;

$nome     = trim($dados['nome'] ?? '');
$cpf      = preg_replace('/\D/', '', $dados['cpf'] ?? '');
$email    = trim($dados['email'] ?? '');
$senha    = $dados['senha'] ?? '';
$telefone = trim($dados['telefone'] ?? '');

if ($nome === '' || strlen($cpf) !== 11 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 6 || $telefone === '') {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => 'Dados de cadastro inválidos ou incompletos.']);
    exit;
}

try {
    $pdo = Conexao::getConexao();

    if (Anunciante::buscarPorEmail($pdo, $email)) {
        http_response_code(409);
        echo json_encode(['sucesso' => false, 'erro' => 'Já existe um anunciante cadastrado com este e-mail.']);
        exit;
    }

    if (Anunciante::buscarPorCPF($pdo, $cpf)) {
        http_response_code(409);
        echo json_encode(['sucesso' => false, 'erro' => 'Já existe um anunciante cadastrado com este CPF.']);
        exit;
    }

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
    $id = Anunciante::cadastrar($pdo, $nome, $cpf, $email, $senhaHash, $telefone);

    echo json_encode(['sucesso' => true, 'id' => $id, 'mensagem' => 'Cadastro realizado com sucesso!']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'erro' => 'Erro ao realizar cadastro: ' . $e->getMessage()]);
}
