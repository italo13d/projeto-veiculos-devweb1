<?php
header('Content-Type: application/json; charset=utf-8');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario']) || empty($_SESSION['usuario']['id'])) {
    http_response_code(401);
    echo json_encode(['sucesso' => false, 'erro' => 'Acesso restrito. Faça login para cadastrar anúncios.']);
    exit;
}

require_once __DIR__ . '/../conexao.php';
require_once __DIR__ . '/../model/Anuncio.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['sucesso' => false, 'erro' => 'Método não permitido']);
    exit;
}

$idAnunciante = (int)$_SESSION['usuario']['id'];
$marca        = trim($_POST['marca'] ?? '');
$modelo       = trim($_POST['modelo'] ?? '');
$ano          = filter_var($_POST['ano'] ?? 0, FILTER_VALIDATE_INT);
$cor          = trim($_POST['cor'] ?? '');
$km           = filter_var($_POST['km'] ?? -1, FILTER_VALIDATE_INT);
$descricao    = trim($_POST['descricao'] ?? '');
$valor        = filter_var($_POST['valor'] ?? -1, FILTER_VALIDATE_FLOAT);
$estado       = trim($_POST['estado'] ?? '');
$cidade       = trim($_POST['cidade'] ?? '');

if ($marca === '' || $modelo === '' || !$ano || $ano < 1900 || $cor === '' || $km < 0 || $descricao === '' || $valor < 0 || $estado === '' || $cidade === '') {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => 'Preencha todos os campos corretamente.']);
    exit;
}

// Validação do upload de fotos (mínimo 3 fotos)
if (!isset($_FILES['fotos']) || !is_array($_FILES['fotos']['name']) || count($_FILES['fotos']['name']) < 3) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => 'Selecione pelo menos 3 fotos do veículo.']);
    exit;
}

$diretorioUpload = __DIR__ . '/../../uploads/';
if (!is_dir($diretorioUpload)) {
    mkdir($diretorioUpload, 0755, true);
}

$nomesFotosSalvas = [];
$arquivosSalvosFisicamente = [];

try {
    $totalFotos = count($_FILES['fotos']['name']);
    for ($i = 0; $i < $totalFotos; $i++) {
        if ($_FILES['fotos']['error'][$i] !== UPLOAD_ERR_OK) {
            continue;
        }

        $nomeTemp = $_FILES['fotos']['tmp_name'][$i];
        $extensao = strtolower(pathinfo($_FILES['fotos']['name'][$i], PATHINFO_EXTENSION));

        $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($extensao, $extensoesPermitidas)) {
            throw new Exception("Formato de imagem não suportado ($extensao). Use JPG, PNG ou WEBP.");
        }

        $novoNome = 'foto_' . uniqid() . '_' . $i . '.' . $extensao;
        $caminhoDestino = $diretorioUpload . $novoNome;

        if (move_uploaded_file($nomeTemp, $caminhoDestino)) {
            $nomesFotosSalvas[] = $novoNome;
            $arquivosSalvosFisicamente[] = $caminhoDestino;
        }
    }

    if (count($nomesFotosSalvas) < 3) {
        throw new Exception("Ocorreu uma falha ao enviar as fotos. É necessário o envio com sucesso de pelo menos 3 fotos.");
    }

    $pdo = Conexao::getConexao();
    $idAnuncio = Anuncio::cadastrarComFotos($pdo, [
        'marca'        => $marca,
        'modelo'       => $modelo,
        'ano'          => $ano,
        'cor'          => $cor,
        'km'           => $km,
        'descricao'    => $descricao,
        'valor'        => $valor,
        'estado'       => $estado,
        'cidade'       => $cidade,
        'idAnunciante' => $idAnunciante
    ], $nomesFotosSalvas);

    echo json_encode([
        'sucesso'   => true,
        'idAnuncio' => $idAnuncio,
        'mensagem'  => 'Anúncio publicado com sucesso!'
    ]);
} catch (Exception $e) {
    // Apaga os arquivos salvos em caso de erro na transação
    foreach ($arquivosSalvosFisicamente as $file) {
        if (file_exists($file)) @unlink($file);
    }

    http_response_code(500);
    echo json_encode(['sucesso' => false, 'erro' => 'Erro ao cadastrar anúncio: ' . $e->getMessage()]);
}
