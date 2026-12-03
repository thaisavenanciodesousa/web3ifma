<?php

require_once __DIR__ . '/../config/Database.php';

class ConteudoDAO
{
    public function listarPorUsuario(int $usuarioId): array
    {
        $sql = 'SELECT c.id, c.materia_id, c.titulo, c.descricao, m.nome AS materia_nome
                  FROM conteudos c
                  INNER JOIN materias m ON m.id = c.materia_id
                 WHERE m.usuario_id = :usuario_id
                 ORDER BY m.nome, c.titulo';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([':usuario_id' => $usuarioId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId(int $id, int $usuarioId): ?array
    {
        $sql = 'SELECT c.id, c.materia_id, c.titulo, c.descricao
                  FROM conteudos c
                  INNER JOIN materias m ON m.id = c.materia_id
                 WHERE c.id = :id AND m.usuario_id = :usuario_id';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([':id' => $id, ':usuario_id' => $usuarioId]);
        $conteudo = $stmt->fetch(PDO::FETCH_ASSOC);

        return $conteudo ?: null;
    }

    public function salvar(
        int $materiaId,
        string $titulo,
        string $descricao,
        int $usuarioId,
        ?int $id = null
    ): bool {
        $pdo = Database::getConnection();

        if ($id === null) {
            $sql = 'INSERT INTO conteudos (materia_id, titulo, descricao)
                    SELECT m.id, :titulo, :descricao
                      FROM materias m
                     WHERE m.id = :materia_id AND m.usuario_id = :usuario_id';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':titulo' => $titulo,
                ':descricao' => $descricao,
                ':materia_id' => $materiaId,
                ':usuario_id' => $usuarioId,
            ]);

            return $stmt->rowCount() > 0;
        }

        if (!$this->materiaPertenceAUsuario($materiaId, $usuarioId)) {
            return false;
        }

        $sql = 'UPDATE conteudos c
                INNER JOIN materias atual ON atual.id = c.materia_id
                INNER JOIN materias destino
                        ON destino.id = :materia_destino
                       AND destino.usuario_id = :usuario_destino
                   SET c.materia_id = destino.id,
                       c.titulo = :titulo,
                       c.descricao = :descricao
                 WHERE c.id = :id AND atual.usuario_id = :usuario_atual';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':materia_destino' => $materiaId,
            ':usuario_destino' => $usuarioId,
            ':titulo' => $titulo,
            ':descricao' => $descricao,
            ':id' => $id,
            ':usuario_atual' => $usuarioId,
        ]);

        return $this->buscarPorId($id, $usuarioId) !== null;
    }

    private function materiaPertenceAUsuario(int $materiaId, int $usuarioId): bool
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT 1 FROM materias WHERE id = :materia_id AND usuario_id = :usuario_id'
        );
        $stmt->execute([':materia_id' => $materiaId, ':usuario_id' => $usuarioId]);

        return $stmt->fetchColumn() !== false;
    }

    public function excluir(int $id, int $usuarioId): bool
    {
        $sql = 'DELETE c
                  FROM conteudos c
                  INNER JOIN materias m ON m.id = c.materia_id
                 WHERE c.id = :id AND m.usuario_id = :usuario_id';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([':id' => $id, ':usuario_id' => $usuarioId]);

        return $stmt->rowCount() > 0;
    }

    public function contarPorUsuario(int $usuarioId): int
    {
        $sql = 'SELECT COUNT(*)
                  FROM conteudos c
                  INNER JOIN materias m ON m.id = c.materia_id
                 WHERE m.usuario_id = :usuario_id';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([':usuario_id' => $usuarioId]);

        return (int) $stmt->fetchColumn();
    }
}
