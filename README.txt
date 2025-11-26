Projeto: Ler para Crescer - Biblioteca Online (PHP + MySQL)

1) Importe o arquivo db.sql no seu MySQL (pode ser via phpMyAdmin).
2) Coloque a pasta 'biblioteca' dentro do htdocs (XAMPP) ou pasta do servidor.
3) Crie manualmente (se não existirem) as pastas:
   - capas/
   - books/
   Elas já estão incluídas no zip, mas precisam ter permissão de escrita.
4) Acesse http://localhost/biblioteca/create_admin.php UMA VEZ para criar o usuário admin (senha criptografada).
5) Depois acesse http://localhost/biblioteca/ para usar o sistema.

Admin padrão:
  E-mail: admin@biblioteca.com
  Senha: admin123

Funcionalidades:
- Login, registro com senha criptografada
- Listagem de livros por categoria, todos os livros, busca
- Favoritos por usuário
- Painel admin com dashboard
- CRUD de livros com upload de capa (imagem) e arquivos (PDF/TXT)
- Leitura online de livros (PDF, TXT ou conteúdo digitado)
- Tema responsivo em vermelho e cinza
- Rodapé fixo no final da página
