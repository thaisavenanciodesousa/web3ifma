<?php

require_once __DIR__ . '/../config/Database.php';

class AtividadeDAO
{
    public function listarPorUsuario(int $usuarioId): array
    {
        $sql = 'SELECT a.id, a.materia_id, a.titulo, a.prazo, a.status, m.nome AS materia_nome
                  FROM atividades a
                  INNER JOIN materias m ON m.id = a.materia_id
                 WHERE m.usuario_id = :usuario_id
                 ORDER BY (a.status = \'pendente\') DESC, a.prazo, a.titulo';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([':usuario_id' => $usuarioId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId(int $id, int $usuarioId): ?array
    {
        $sql = 'SELECT a.id, a.materia_id, a.titulo, a.prazo, a.status
                  FROM atividades a
                  INNER JOIN materias m ON m.id = a.materia_id
                 WHERE a.id = :id AND m.usuario_id = :usuario_id';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([':id' => $id, ':usuario_id' => $usuarioId]);
        $atividade = $stmt->fetch(PDO::FETCH_ASSOC);

        return $atividade ?: null;
    }

    public function salvar(
        int $materiaId,
        string $titulo,
        string $prazo,
        string $status,
        int $usuarioId,
        ?int $id = null
    ): bool {
        $pdo = Database::getConnection();

        if ($id === null) {
            $sql = 'INSERT INTO atividades (materia_id, titulo, prazo, status)
                    SELECT m.id, :titulo, :prazo, :status
                      FROM materias m
                     WHERE m.id = :materia_id AND m.usuario_id = :usuario_id';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':titulo' => $titulo,
                ':prazo' => $prazo,
                ':status' => $status,
                ':materia_id' => $materiaId,
                ':usuario_id' => $usuarioId,
            ]);

            return $stmt->rowCount() > 0;
        }

        if (!$this->materiaPertenceAUsuario($materiaId, $usuarioId)) {
            return false;
        }

        $sql = 'UPDATE atividades a
                INNER JOIN materias atual ON atual.id = a.materia_id
                INNER JOIN materias destino
                        ON destino.id = :materia_destino
                       AND destino.usuario_id = :usuario_destino
                   SET a.materia_id = destino.id,
                       a.titulo = :titulo,
                       a.prazo = :prazo,
                       a.status = :status
                 WHERE a.id = :id AND atual.usuario_id = :usuario_atual';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':materia_destino' => $materiaId,
            ':usuario_destino' => $usuarioId,
            ':titulo' => $titulo,
            ':prazo' => $prazo,
            ':status' => $status,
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
        $sql = 'DELETE a
                  FROM atividades a
                  INNER JOIN materias m ON m.id = a.materia_id
                 WHERE a.id = :id AND m.usuario_id = :usuario_id';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([':id' => $id, ':usuario_id' => $usuarioId]);

        return $stmt->rowCount() > 0;
    }

    public function resumoPorUsuario(int $usuarioId): array
    {
        $sql = "SELECT COUNT(*) AS total,
                       COALESCE(SUM(status = 'concluida'), 0) AS concluidas,
                       COALESCE(SUM(status = 'pendente'), 0) AS pendentes
                  FROM atividades a
                  INNER JOIN materias m ON m.id = a.materia_id
                 WHERE m.usuario_id = :usuario_id";
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([':usuario_id' => $usuarioId]);
        $resumo = $stmt->fetch(PDO::FETCH_ASSOC);

        return [
            'total' => (int) $resumo['total'],
            'concluidas' => (int) $resumo['concluidas'],
            'pendentes' => (int) $resumo['pendentes'],
        ];
    }
}
