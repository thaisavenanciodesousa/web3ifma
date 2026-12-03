# StudyManager

Aplicação de organização de estudos desenvolvida com PHP, MySQL/MariaDB e Bootstrap.

## Módulos

- **Matérias:** cadastro, consulta, edição e exclusão.
- **Atividades:** matéria relacionada, prazo e status pendente/concluída.
- **Conteúdos:** assuntos de estudo vinculados a uma matéria.
- **Progresso:** visão de pendências, conclusões, matérias e percentual concluído.

Os registros de estudo são separados por conta. Cada matéria pertence ao usuário autenticado; atividades e conteúdos pertencem à matéria. Excluir uma matéria também remove suas atividades e conteúdos relacionados.

## Banco de dados

O banco e as tabelas precisam estar provisionados antes de iniciar a aplicação.
Configure a conexão com as variáveis `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`
e `DB_PASS`; os valores padrão estão definidos em `config/Database.php`.

Os dados de login ficam em `usuarios_sistema`. Os módulos de estudo usam as
tabelas `materias`, `atividades` e `conteudos`; as duas últimas dependem de
`materias`.