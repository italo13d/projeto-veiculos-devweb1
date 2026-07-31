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
require_once __DIR__ . '/../model/Anuncio.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['sucesso' => false, 'erro' => 'Método não permitido']);
    exit;
}

$inputRaw = file_get_contents('php://input');
$dados = json_decode($inputRaw, true) ?: $_POST;

$idAnuncio = isset($dados['id']) ? (int)$dados['id'] : 0;
$idAnunciante = (int)$_SESSION['usuario']['id'];

if ($idAnuncio <= 0) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => 'ID do anúncio é obrigatório.']);
    exit;
}

try {
    $pdo = Conexao::getConexao();
    $fotosRemovidas = Anuncio::excluir($pdo, $idAnuncio, $idAnunciante);

    // Apaga os arquivos físicos das fotos do servidor
    $diretorioUpload = __DIR__ . '/../../uploads/';
    foreach ($fotosRemovidas as $nomeFoto) {
        $caminhoArquivo = $diretorioUpload . $nomeFoto;
        if (file_exists($caminhoArquivo) && is_file($caminhoArquivo)) {
            @unlink($caminhoArquivo);
        }
    }

    echo json_encode(['sucesso' => true, 'mensagem' => 'Anúncio e suas fotos foram excluídos com sucesso.']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'erro' => 'Erro ao excluir anúncio: ' . $e->getMessage()]);
}
