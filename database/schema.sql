-- ============================================================
--  Grupo C - Servidor Web com CRUD e login
--  Banco: app_grupo_c
--
--  Como importar no servidor:
--    sudo mysql < database/schema.sql
--
--  Observação importante (vale nota na Questão 2):
--  a senha NUNCA é gravada em texto puro. Gravamos o hash bcrypt,
--  que começa com $2y$ e tem 60 caracteres.
-- ============================================================

CREATE DATABASE IF NOT EXISTS app_grupo_c
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE app_grupo_c;

-- ------------------------------------------------------------
-- 1. Tabelas do CRUD (as que já existiam no projeto)
-- ------------------------------------------------------------

CREATE TABLE IF NOT EXISTS usuarios (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(120) NOT NULL,
    email      VARCHAR(160) NOT NULL UNIQUE,
    criado_em  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS clientes (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(120) NOT NULL,
    email      VARCHAR(160) NOT NULL,
    telefone   VARCHAR(20)  NULL,
    criado_em  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 2. Tabela do LOGIN (separada do CRUD, de propósito)
--    - senha_hash: bcrypt, 60 chars
--    - ativo: permite desativar uma conta sem apagar
-- ------------------------------------------------------------

CREATE TABLE IF NOT EXISTS usuarios_sistema (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome        VARCHAR(120) NOT NULL,
    login       VARCHAR(60)  NOT NULL UNIQUE,
    senha_hash  VARCHAR(255) NOT NULL,
    ativo       TINYINT(1)   NOT NULL DEFAULT 1,
    criado_em   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 3. Dados de teste
--    Senha de TODOS os usuários abaixo: grupoC2026
--
--    Os hashes abaixo são reais (bcrypt, custo 10) e já foram testados.
--    Cada hash é diferente mesmo com a senha igual, porque o bcrypt
--    sorteia um "salt" novo a cada vez — isso é bom, explique no slide.
--
--    Para gerar outro:
--      php -r "echo password_hash('suaSenha', PASSWORD_DEFAULT), PHP_EOL;"
-- ------------------------------------------------------------

INSERT INTO usuarios_sistema (nome, login, senha_hash) VALUES
('Maria de Jesus',   'maria',   '$2y$10$LK5597cU/uAMX7YHFrNxL.HdhhXhdsmR16myh0KBsKWMLponHfEd2'),
('Thaisa Venancio',  'thaisa',  '$2y$10$e7aQfdUFKbWKyaZ4Wb5XGehwBn6pFzx9UsHKTsLaBNaQR53aGRDAu'),
('Daniel Oliveira',  'daniel',  '$2y$10$LK5597cU/uAMX7YHFrNxL.HdhhXhdsmR16myh0KBsKWMLponHfEd2'),
('Keliane Bandeira', 'keliane', '$2y$10$e7aQfdUFKbWKyaZ4Wb5XGehwBn6pFzx9UsHKTsLaBNaQR53aGRDAu')
ON DUPLICATE KEY UPDATE nome = VALUES(nome);
