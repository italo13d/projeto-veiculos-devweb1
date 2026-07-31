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

$idAnuncio = isset($_GET['idAnuncio']) ? (int)$_GET['idAnuncio'] : 0;
$idAnunciante = (int)$_SESSION['usuario']['id'];

if ($idAnuncio <= 0) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => 'ID do anúncio é obrigatório.']);
    exit;
}

try {
    $pdo = Conexao::getConexao();
    $interesses = Interesse::buscarPorAnuncio($pdo, $idAnuncio, $idAnunciante);

    $interessesFormatados = array_map(function($i) {
        return [
            'id'        => (int)$i['Id'],
            'nome'      => $i['Nome'],
            'telefone'  => $i['Telefone'],
            'mensagem'  => $i['Mensagem'],
            'dataHora'  => $i['DataHora']
        ];
    }, $interesses);

    echo json_encode(['sucesso' => true, 'interesses' => $interessesFormatados]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'erro' => 'Erro ao buscar interesses: ' . $e->getMessage()]);
}
