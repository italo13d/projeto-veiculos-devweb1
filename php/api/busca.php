<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexao.php';
require_once __DIR__ . '/../model/Anuncio.php';

$marca  = $_GET['marca'] ?? null;
$modelo = $_GET['modelo'] ?? null;
$cidade = $_GET['cidade'] ?? null;

try {
    $pdo = Conexao::getConexao();
    $anuncios = Anuncio::buscarAnuncios($pdo, $marca, $modelo, $cidade, 20);

    // Ajusta o caminho da imagem de exibição
    $anunciosFormatados = array_map(function($a) {
        $foto = $a['FotoPrincipal'] ?: 'default.jpg';
        // Se já for uma URL externa ou caminho relativo, mantém, senão adiciona prefixo uploads/
        if (str_contains($foto, '/') || str_contains($foto, '\\')) {
            $caminhoFoto = $foto;
        } else {
            $caminhoFoto = 'uploads/' . $foto;
        }

        return [
            'id'           => (int)$a['Id'],
            'marca'        => $a['Marca'],
            'modelo'       => $a['Modelo'],
            'ano'          => (int)$a['Ano'],
            'cor'          => $a['Cor'],
            'km'           => (int)$a['Quilometragem'],
            'descricao'    => $a['Descricao'],
            'valor'        => (float)$a['Valor'],
            'estado'       => $a['Estado'],
            'cidade'       => $a['Cidade'],
            'dataHora'     => $a['DataHora'],
            'foto'         => $caminhoFoto,
            'idAnunciante' => (int)$a['IdAnunciante']
        ];
    }, $anuncios);

    echo json_encode(['sucesso' => true, 'anuncios' => $anunciosFormatados]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'erro' => 'Erro ao realizar busca: ' . $e->getMessage()]);
}
