<?php

require_once __DIR__ . '/../config/Database.php';

class MateriaDAO
{
    public function listarPorUsuario(int $usuarioId): array
    {
        $sql = 'SELECT id, nome, descricao
                  FROM materias
                 WHERE usuario_id = :usuario_id
                 ORDER BY nome';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([':usuario_id' => $usuarioId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId(int $id, int $usuarioId): ?array
    {
        $sql = 'SELECT id, nome, descricao
                  FROM materias
                 WHERE id = :id AND usuario_id = :usuario_id';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([':id' => $id, ':usuario_id' => $usuarioId]);
        $materia = $stmt->fetch(PDO::FETCH_ASSOC);

        return $materia ?: null;
    }

    public function salvar(string $nome, string $descricao, int $usuarioId, ?int $id = null): bool
    {
        $pdo = Database::getConnection();

        if ($id === null) {
            $sql = 'INSERT INTO materias (usuario_id, nome, descricao)
                    VALUES (:usuario_id, :nome, :descricao)';
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([
                ':usuario_id' => $usuarioId,
                ':nome' => $nome,
                ':descricao' => $descricao,
            ]);
        }

        $sql = 'UPDATE materias
                   SET nome = :nome, descricao = :descricao
                 WHERE id = :id AND usuario_id = :usuario_id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nome' => $nome,
            ':descricao' => $descricao,
            ':id' => $id,
            ':usuario_id' => $usuarioId,
        ]);

        return $this->buscarPorId($id, $usuarioId) !== null;
    }

    public function excluir(int $id, int $usuarioId): bool
    {
        $sql = 'DELETE FROM materias WHERE id = :id AND usuario_id = :usuario_id';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([':id' => $id, ':usuario_id' => $usuarioId]);

        return $stmt->rowCount() > 0;
    }

    public function contarPorUsuario(int $usuarioId): int
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT COUNT(*) FROM materias WHERE usuario_id = :usuario_id'
        );
        $stmt->execute([':usuario_id' => $usuarioId]);

        return (int) $stmt->fetchColumn();
    }
}
