<?php
header('Content-Type: application/json; charset=utf-8');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario']) || empty($_SESSION['usuario']['id'])) {
    http_response_code(401);
    echo json_encode(['sucesso' => false, 'erro' => 'Acesso não autorizado. Faça login.']);
    exit;
}

require_once __DIR__ . '/../conexao.php';
require_once __DIR__ . '/../model/Anuncio.php';

$idAnunciante = (int)$_SESSION['usuario']['id'];

try {
    $pdo = Conexao::getConexao();
    $anuncios = Anuncio::buscarPorAnunciante($pdo, $idAnunciante);

    $anunciosFormatados = array_map(function($a) {
        $foto = $a['FotoPrincipal'] ?: 'default.jpg';
        $caminhoFoto = (str_contains($foto, '/') || str_contains($foto, '\\')) ? $foto : 'uploads/' . $foto;

        return [
            'id'       => (int)$a['Id'],
            'marca'    => $a['Marca'],
            'modelo'   => $a['Modelo'],
            'ano'      => (int)$a['Ano'],
            'cor'      => $a['Cor'],
            'km'       => (int)$a['Quilometragem'],
            'valor'    => (float)$a['Valor'],
            'estado'   => $a['Estado'],
            'cidade'   => $a['Cidade'],
            'dataHora' => $a['DataHora'],
            'foto'     => $caminhoFoto
        ];
    }, $anuncios);

    echo json_encode(['sucesso' => true, 'anuncios' => $anunciosFormatados]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'erro' => 'Erro ao buscar anúncios: ' . $e->getMessage()]);
}
