<?php
class Anuncio {
    public static function obterMarcas(PDO $pdo): array {
        $stmt = $pdo->query("SELECT DISTINCT Marca FROM anuncio ORDER BY Marca ASC");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function obterModelos(PDO $pdo, ?string $marca = null): array {
        if ($marca && trim($marca) !== '') {
            $stmt = $pdo->prepare("SELECT DISTINCT Modelo FROM anuncio WHERE Marca = :marca ORDER BY Modelo ASC");
            $stmt->execute([':marca' => $marca]);
        } else {
            $stmt = $pdo->query("SELECT DISTINCT Modelo FROM anuncio ORDER BY Modelo ASC");
        }
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function obterCidades(PDO $pdo, ?string $marca = null, ?string $modelo = null): array {
        $sql = "SELECT DISTINCT Cidade FROM anuncio WHERE 1=1";
        $params = [];

        if ($marca && trim($marca) !== '') {
            $sql .= " AND Marca = :marca";
            $params[':marca'] = $marca;
        }

        if ($modelo && trim($modelo) !== '') {
            $sql .= " AND Modelo = :modelo";
            $params[':modelo'] = $modelo;
        }

        $sql .= " ORDER BY Cidade ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function buscarAnuncios(PDO $pdo, ?string $marca = null, ?string $modelo = null, ?string $cidade = null, int $limit = 20): array {
        $sql = "SELECT a.Id, a.Marca, a.Modelo, a.Ano, a.Cor, a.Quilometragem, a.Descricao, a.Valor, a.DataHora, a.Estado, a.Cidade, a.IdAnunciante,
                       (SELECT NomeArqFoto FROM foto WHERE IdAnuncio = a.Id LIMIT 1) AS FotoPrincipal
                FROM anuncio a
                WHERE 1=1";
        $params = [];

        if ($marca && trim($marca) !== '') {
            $sql .= " AND a.Marca = :marca";
            $params[':marca'] = $marca;
        }

        if ($modelo && trim($modelo) !== '') {
            $sql .= " AND a.Modelo = :modelo";
            $params[':modelo'] = $modelo;
        }

        if ($cidade && trim($cidade) !== '') {
            $sql .= " AND a.Cidade = :cidade";
            $params[':cidade'] = $cidade;
        }

        $sql .= " ORDER BY a.DataHora DESC LIMIT " . (int)$limit;

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function buscarPorId(PDO $pdo, int $id): ?array {
        $stmt = $pdo->prepare("SELECT * FROM anuncio WHERE Id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $anuncio = $stmt->fetch();

        if (!$anuncio) return null;

        // Busca todas as fotos do anúncio
        $stmtFotos = $pdo->prepare("SELECT NomeArqFoto FROM foto WHERE IdAnuncio = :id");
        $stmtFotos->execute([':id' => $id]);
        $anuncio['fotos'] = $stmtFotos->fetchAll(PDO::FETCH_COLUMN);

        return $anuncio;
    }

    public static function buscarPorAnunciante(PDO $pdo, int $idAnunciante): array {
        $sql = "SELECT a.Id, a.Marca, a.Modelo, a.Ano, a.Cor, a.Quilometragem, a.Descricao, a.Valor, a.DataHora, a.Estado, a.Cidade,
                       (SELECT NomeArqFoto FROM foto WHERE IdAnuncio = a.Id LIMIT 1) AS FotoPrincipal
                FROM anuncio a
                WHERE a.IdAnunciante = :idAnunciante
                ORDER BY a.DataHora DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':idAnunciante' => $idAnunciante]);
        return $stmt->fetchAll();
    }

    public static function cadastrarComFotos(PDO $pdo, array $dados, array $nomesFotos): int {
        $pdo->beginTransaction();
        try {
            $sql = "INSERT INTO anuncio (Marca, Modelo, Ano, Cor, Quilometragem, Descricao, Valor, DataHora, Estado, Cidade, IdAnunciante)
                    VALUES (:marca, :modelo, :ano, :cor, :km, :descricao, :valor, NOW(), :estado, :cidade, :idAnunciante)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':marca'        => $dados['marca'],
                ':modelo'       => $dados['modelo'],
                ':ano'          => $dados['ano'],
                ':cor'          => $dados['cor'],
                ':km'           => $dados['km'],
                ':descricao'    => $dados['descricao'],
                ':valor'        => $dados['valor'],
                ':estado'       => $dados['estado'],
                ':cidade'       => $dados['cidade'],
                ':idAnunciante' => $dados['idAnunciante']
            ]);

            $idAnuncio = (int)$pdo->lastInsertId();

            $stmtFoto = $pdo->prepare("INSERT INTO foto (IdAnuncio, NomeArqFoto) VALUES (:idAnuncio, :nomeFoto)");
            foreach ($nomesFotos as $nomeFoto) {
                $stmtFoto->execute([
                    ':idAnuncio' => $idAnuncio,
                    ':nomeFoto'  => $nomeFoto
                ]);
            }

            $pdo->commit();
            return $idAnuncio;
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function excluir(PDO $pdo, int $idAnuncio, int $idAnunciante): array {
        // Verifica se o anúncio pertence ao anunciante
        $stmtVerifica = $pdo->prepare("SELECT Id FROM anuncio WHERE Id = :id AND IdAnunciante = :idAnunciante LIMIT 1");
        $stmtVerifica->execute([':id' => $idAnuncio, ':idAnunciante' => $idAnunciante]);
        if (!$stmtVerifica->fetch()) {
            throw new Exception("Permissão negada para excluir este anúncio.");
        }

        // Obtém nomes das fotos para exclusão dos arquivos físicos
        $stmtFotos = $pdo->prepare("SELECT NomeArqFoto FROM foto WHERE IdAnuncio = :id");
        $stmtFotos->execute([':id' => $idAnuncio]);
        $fotos = $stmtFotos->fetchAll(PDO::FETCH_COLUMN);

        // Exclui anúncio (deleção em cascata remove registros em foto e interesse)
        $stmtDel = $pdo->prepare("DELETE FROM anuncio WHERE Id = :id AND IdAnunciante = :idAnunciante");
        $stmtDel->execute([':id' => $idAnuncio, ':idAnunciante' => $idAnunciante]);

        return $fotos;
    }
}
