<?php

/**
 * Usuário do SISTEMA (quem faz login).
 * Não confundir com model/Usuario.php, que é o registro do CRUD.
 */
class UsuarioSistema
{
    private ?int $id;
    private string $nome;
    private string $login;
    private string $senhaHash;

    public function __construct(
        ?int $id = null,
        string $nome = '',
        string $login = '',
        string $senhaHash = ''
    ) {
        $this->id        = $id;
        $this->nome      = $nome;
        $this->login     = $login;
        $this->senhaHash = $senhaHash;
    }

    public function getId(): ?int { return $this->id; }
    public function getNome(): string { return $this->nome; }
    public function getLogin(): string { return $this->login; }
    public function getSenhaHash(): string { return $this->senhaHash; }

    /** Confere a senha digitada contra o hash guardado no banco. */
    public function senhaConfere(string $senhaDigitada): bool
    {
        return password_verify($senhaDigitada, $this->senhaHash);
    }
}
