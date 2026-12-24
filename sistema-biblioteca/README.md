# 📚 Sistema de Biblioteca

**Equipe:** Hezron Daniel M C Canturil | Leandro Caitano dos Santos | Luilson Vieira Martins
**Polo:** Sobradinho — BA
**Repositório:** https://github.com/luilsonvmartins/ADS-Implementacao-de-Sistemas-Web-III

## Como rodar
1. Extraia dentro de `C:\xampp\htdocs\sistema-biblioteca`
2. Inicie Apache e MySQL no XAMPP
3. phpMyAdmin → aba SQL → cole `banco.sql` → Executar
4. Acesse: `http://localhost/sistema-biblioteca/public`
5. Faça login com um usuário cadastrado no banco (troque as senhas de teste antes de publicar).

## Entregas
| Entrega | Status |
|---------|--------|
| EP1 — Planejamento | ✅ |
| EP2 — MVC e Rotas  | ✅ |
| EP3 — CRUD Inicial | ✅ |
| EP4 — CRUD Completo| ✅ |
| EP5 — Autenticação | ✅ |
| Final              | ⏳ |


## Web 3 — Entrega 1 (Planejamento e Interface Responsiva)

- **Views responsivas:** layout mobile-first em `public/css/app.css`, testável em 360, 768 e 1280 px, sem rolagem horizontal da página; menu adaptável e tabelas com contêiner próprio.
- **Componentes reutilizáveis:** botão, campo, cabeçalho de card e alerta em `app/views/components/`, usados em várias telas.
- **Validação e feedback:** `public/js/app.js` valida todos os formulários no cliente, mostra o erro junto ao campo, bloqueia envio duplicado e exibe estado de espera; o PHP revalida no servidor e as mensagens de sucesso/erro aparecem após cada operação.
- **Acessibilidade:** rótulos associados aos campos, contraste mínimo de 4,5:1 conferido, foco visível, link “pular para o conteúdo”, modal de exclusão com tecla Esc e foco controlado e disponibilidade informada também em texto. Checklist completo em `docs/ACESSIBILIDADE.md`.
- **Permissões:** apenas administradores criam, editam e removem livros, autores e categorias (na interface e no servidor).
- **Backlog:** histórias e critérios de aceite em `docs/BACKLOG.md`; para criar as issues no GitHub, rode `php docs/criar_issues.php` (requer `gh auth login`).
