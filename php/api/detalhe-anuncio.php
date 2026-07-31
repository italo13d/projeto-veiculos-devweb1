<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexao.php';
require_once __DIR__ . '/../model/Anuncio.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => 'ID de anúncio inválido.']);
    exit;
}

try {
    $pdo = Conexao::getConexao();
    $anuncio = Anuncio::buscarPorId($pdo, $id);

    if (!$anuncio) {
        http_response_code(404);
        echo json_encode(['sucesso' => false, 'erro' => 'Anúncio não encontrado.']);
        exit;
    }

    $fotosFormatadas = array_map(function($f) {
        return (str_contains($f, '/') || str_contains($f, '\\')) ? $f : 'uploads/' . $f;
    }, $anuncio['fotos']);

    $res = [
        'id'           => (int)$anuncio['Id'],
        'marca'        => $anuncio['Marca'],
        'modelo'       => $anuncio['Modelo'],
        'ano'          => (int)$anuncio['Ano'],
        'cor'          => $anuncio['Cor'],
        'km'           => (int)$anuncio['Quilometragem'],
        'descricao'    => $anuncio['Descricao'],
        'valor'        => (float)$anuncio['Valor'],
        'estado'       => $anuncio['Estado'],
        'cidade'       => $anuncio['Cidade'],
        'dataHora'     => $anuncio['DataHora'],
        'idAnunciante' => (int)$anuncio['IdAnunciante'],
        'foto'         => $fotosFormatadas[0] ?? 'uploads/default.jpg',
        'fotos'        => $fotosFormatadas
    ];

    echo json_encode(['sucesso' => true, 'anuncio' => $res]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'erro' => 'Erro ao carregar detalhe do anúncio: ' . $e->getMessage()]);
}
