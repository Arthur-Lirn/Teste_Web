# Arena Sports

## Executar com Docker

1. Altere `ADMIN_PASSWORD` em `docker-compose.yml` antes do primeiro uso.
2. Execute `docker compose up --build` na raiz do projeto.
3. Abra http://localhost:8080/home/pagina_inicial.html.
4. Acesse http://localhost:8080/admin/ para administrar usuários.

A base SQLite fica no volume Docker `arena_data` e não é perdida ao recriar o container. A API PHP está em `/api/` e usa sessões PHP e senhas protegidas com `password_hash`.

Para apagar todos os dados, use `docker compose down -v`.
