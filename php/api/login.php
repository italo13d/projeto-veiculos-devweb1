<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexao.php';
require_once __DIR__ . '/../model/Anunciante.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['sucesso' => false, 'erro' => 'Método não permitido']);
    exit;
}

$inputRaw = file_get_contents('php://input');
$dados = json_decode($inputRaw, true) ?: $_POST;

$email = trim($dados['email'] ?? '');
$senha = $dados['senha'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $senha === '') {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => 'Preencha o e-mail e a senha corretamente.']);
    exit;
}

try {
    $pdo = Conexao::getConexao();
    $anunciante = Anunciante::buscarPorEmail($pdo, $email);

    if (!$anunciante || !password_verify($senha, $anunciante['SenhaHash'])) {
        http_response_code(401);
        echo json_encode(['sucesso' => false, 'erro' => 'E-mail ou senha incorretos.']);
        exit;
    }

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $_SESSION['usuario'] = [
        'id'    => (int)$anunciante['Id'],
        'nome'  => $anunciante['Nome'],
        'email' => $anunciante['Email']
    ];

    echo json_encode([
        'sucesso' => true,
        'usuario' => $_SESSION['usuario'],
        'mensagem' => 'Login efetuado com sucesso!'
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'erro' => 'Erro ao processar login: ' . $e->getMessage()]);
}
