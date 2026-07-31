<?php
class Anunciante {
    public static function buscarPorEmail(PDO $pdo, string $email): ?array {
        $stmt = $pdo->prepare("SELECT * FROM anunciante WHERE Email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $res = $stmt->fetch();
        return $res ?: null;
    }

    public static function buscarPorCPF(PDO $pdo, string $cpf): ?array {
        $stmt = $pdo->prepare("SELECT * FROM anunciante WHERE CPF = :cpf LIMIT 1");
        $stmt->execute([':cpf' => $cpf]);
        $res = $stmt->fetch();
        return $res ?: null;
    }

    public static function buscarPorId(PDO $pdo, int $id): ?array {
        $stmt = $pdo->prepare("SELECT Id, Nome, Email, Telefone FROM anunciante WHERE Id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $res = $stmt->fetch();
        return $res ?: null;
    }

    public static function cadastrar(PDO $pdo, string $nome, string $cpf, string $email, string $senhaHash, string $telefone): int {
        $stmt = $pdo->prepare("INSERT INTO anunciante (Nome, CPF, Email, SenhaHash, Telefone) VALUES (:nome, :cpf, :email, :senhaHash, :telefone)");
        $stmt->execute([
            ':nome'      => $nome,
            ':cpf'       => $cpf,
            ':email'     => $email,
            ':senhaHash' => $senhaHash,
            ':telefone'  => $telefone
        ]);
        return (int)$pdo->lastInsertId();
    }
}
