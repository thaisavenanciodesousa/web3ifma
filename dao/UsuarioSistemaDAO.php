<?php

require_once __DIR__ . '/../model/UsuarioSistema.php';
require_once __DIR__ . '/../config/Database.php';

class UsuarioSistemaDAO
{
    /** Busca pelo login. Devolve null se não existir. */
    public function buscarPorLogin(string $login): ?UsuarioSistema
    {
        $pdo = Database::getConnection();

        $sql = "SELECT id, nome, login, senha_hash
                  FROM usuarios_sistema
                 WHERE login = :login AND ativo = 1
                 LIMIT 1";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([':login' => $login]);
        $linha = $stmt->fetch();

        if (!$linha) {
            return null;
        }

        return new UsuarioSistema(
            (int) $linha['id'],
            $linha['nome'],
            $linha['login'],
            $linha['senha_hash']
        );
    }

    /**
     * Cria um usuário de login a partir de uma senha em texto puro.
     * O password_hash() aplica bcrypt + salt aleatório.
     */
    public function criar(string $nome, string $login, string $senhaPura): bool
    {
        $pdo = Database::getConnection();

        $sql = "INSERT INTO usuarios_sistema (nome, login, senha_hash)
                VALUES (:nome, :login, :hash)";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            ':nome'  => $nome,
            ':login' => $login,
            ':hash'  => password_hash($senhaPura, PASSWORD_DEFAULT),
        ]);
    }
}
