<?php
/**
 * Conexão com o banco.
 *
 * Mudanças em relação ao projeto original (que usava 'test' / root / ''):
 *  - banco próprio: app_grupo_c
 *  - usuário próprio: appuser (NÃO é o root)
 *  - host 127.0.0.1: no servidor, o MariaDB escuta SÓ em localhost
 *  - erros ligados como exceção, para a aplicação devolver 500 em vez de tela branca
 *
 * As credenciais podem vir de variáveis de ambiente, para não deixar senha no código.
 */

class Database
{
    private static ?PDO $conexao = null;

    public static function getConnection(): PDO
    {
        if (self::$conexao instanceof PDO) {
            return self::$conexao;
        }

        $host  = getenv('DB_HOST') ?: '127.0.0.1';
        $porta = getenv('DB_PORT') ?: '3306';
        $nome  = getenv('DB_NAME') ?: 'app_grupo_c';
        $user  = getenv('DB_USER') ?: 'appuser';
        $senha = getenv('DB_PASS') ?: 'SenhaForte123';

        $dsn = "mysql:host={$host};port={$porta};dbname={$nome};charset=utf8mb4";

        self::$conexao = new PDO($dsn, $user, $senha, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_TIMEOUT            => 3,
        ]);

        return self::$conexao;
    }
}
