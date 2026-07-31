<?php
class Interesse {
    public static function cadastrar(PDO $pdo, int $idAnuncio, string $nome, string $telefone, string $mensagem): int {
        // Confere se o anúncio existe
        $stmtAnuncio = $pdo->prepare("SELECT Id FROM anuncio WHERE Id = :id LIMIT 1");
        $stmtAnuncio->execute([':id' => $idAnuncio]);
        if (!$stmtAnuncio->fetch()) {
            throw new Exception("Anúncio não encontrado.");
        }

        $stmt = $pdo->prepare("INSERT INTO interesse (Nome, Telefone, Mensagem, DataHora, IdAnuncio) VALUES (:nome, :telefone, :mensagem, NOW(), :idAnuncio)");
        $stmt->execute([
            ':nome'      => $nome,
            ':telefone'  => $telefone,
            ':mensagem'  => $mensagem,
            ':idAnuncio' => $idAnuncio
        ]);
        return (int)$pdo->lastInsertId();
    }

    public static function buscarPorAnuncio(PDO $pdo, int $idAnuncio, int $idAnunciante): array {
        // Verifica se o anúncio pertence ao anunciante
        $stmtVerifica = $pdo->prepare("SELECT Id FROM anuncio WHERE Id = :id AND IdAnunciante = :idAnunciante LIMIT 1");
        $stmtVerifica->execute([':id' => $idAnuncio, ':idAnunciante' => $idAnunciante]);
        if (!$stmtVerifica->fetch()) {
            throw new Exception("Permissão negada ou anúncio não encontrado.");
        }

        $stmt = $pdo->prepare("SELECT Id, Nome, Telefone, Mensagem, DataHora FROM interesse WHERE IdAnuncio = :idAnuncio ORDER BY DataHora DESC");
        $stmt->execute([':idAnuncio' => $idAnuncio]);
        return $stmt->fetchAll();
    }

    public static function excluir(PDO $pdo, int $idInteresse, int $idAnunciante): bool {
        // Confere se o interesse pertence a um anúncio do anunciante logado
        $stmtVerifica = $pdo->prepare("
            SELECT i.Id
            FROM interesse i
            INNER JOIN anuncio a ON i.IdAnuncio = a.Id
            WHERE i.Id = :idInteresse AND a.IdAnunciante = :idAnunciante
            LIMIT 1
        ");
        $stmtVerifica->execute([':idInteresse' => $idInteresse, ':idAnunciante' => $idAnunciante]);

        if (!$stmtVerifica->fetch()) {
            throw new Exception("Permissão negada para excluir esta mensagem.");
        }

        $stmtDel = $pdo->prepare("DELETE FROM interesse WHERE Id = :id");
        return $stmtDel->execute([':id' => $idInteresse]);
    }
}
