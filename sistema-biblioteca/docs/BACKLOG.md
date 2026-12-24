# Backlog — Sistema de Biblioteca (Web 3)

Issues prontas para criar no GitHub. Cada issue traz história de usuário, critérios de aceite e tarefas técnicas. Sugestão de labels: `entrega-1`, `entrega-2`, `entrega-3`, `usabilidade`, `acessibilidade`, `seguranca`, `funcionalidade`.

> As issues 1 a 5 correspondem à Entrega 1 e já foram implementadas nesta versão; ao criá-las no GitHub, elas podem ser fechadas referenciando o commit correspondente.

---

## Issue 1 — Views responsivas em 360, 768 e 1280 px
**Labels:** `entrega-1`, `usabilidade` · **Prioridade:** alta

**História:** Como leitor, quero consultar o acervo pelo celular sem rolagem horizontal, para verificar a disponibilidade de um livro entre as aulas.

**Critérios de aceite:**
- [ ] Login, acervo, detalhes e formulários funcionam em 360 px sem rolagem horizontal da página
- [ ] Layout se adapta em 768 px (tablet) e 1280 px (desktop)
- [ ] Menu vira botão “Menu” em telas pequenas e fica completo no desktop
- [ ] Tabelas largas rolam dentro do próprio contêiner, sem quebrar a página
- [ ] Botões e campos têm alvo de toque de pelo menos 40 px

**Tarefas técnicas:** CSS mobile-first em `public/css/app.css`; media queries em 768 px e 1024 px; contêiner `.tabela-responsiva`; menu com `aria-expanded`.

---

## Issue 2 — Componentes reutilizáveis (botão, campo, card e alerta)
**Labels:** `entrega-1` · **Prioridade:** alta

**História:** Como equipe de desenvolvimento, queremos componentes reutilizáveis de botão, campo, card e alerta, para manter consistência visual e facilitar a manutenção das telas.

**Critérios de aceite:**
- [ ] Botão, campo, card (cabeçalho) e alerta existem como componentes próprios
- [ ] Cada componente é usado em mais de uma tela
- [ ] Alterar o estilo do componente reflete em todas as telas que o usam

**Tarefas técnicas:** partials em `app/views/components/` (`botao.php`, `campo.php`, `card-cabecalho.php`, `alerta.php`) e classes correspondentes em `public/css/app.css`.

---

## Issue 3 — Validação e feedback em todos os formulários
**Labels:** `entrega-1`, `usabilidade` · **Prioridade:** alta

**História:** Como usuário, quero ser avisado sobre erros de preenchimento junto ao campo correspondente e saber quando o envio está em andamento, para corrigir os dados sem perder o que já digitei.

**Critérios de aceite:**
- [ ] Todos os formulários (login, livro, autor, categoria, usuário e perfil) validam no cliente antes do envio
- [ ] Mensagem de erro aparece junto ao campo, em português e orientada à correção
- [ ] O foco vai para o primeiro campo inválido e os dados preenchidos são mantidos
- [ ] Ao enviar, o botão mostra “Aguarde…” e o envio duplicado é bloqueado
- [ ] Mensagens de sucesso e erro do servidor continuam sendo exibidas após a operação
- [ ] A validação do servidor em PHP é mantida como barreira final

**Tarefas técnicas:** `public/js/app.js` com validação por campo (`aria-invalid`, `aria-describedby`), confirmação de senha, tamanho/tipo da capa e estado de espera.

---

## Issue 4 — Acessibilidade das telas principais
**Labels:** `entrega-1`, `acessibilidade` · **Prioridade:** alta

**História:** Como leitora que usa teclado e zoom, quero navegar e preencher formulários sem depender apenas da cor ou do mouse, para concluir minhas tarefas com autonomia.

**Critérios de aceite:**
- [ ] Todos os campos têm rótulo associado (`for`/`id`)
- [ ] Textos têm contraste mínimo de 4,5:1
- [ ] Foco do teclado é visível em links, botões e campos
- [ ] Modal de exclusão fecha com Esc e devolve o foco ao elemento de origem
- [ ] Disponibilidade do livro é informada também em texto, não só por cor
- [ ] Capas têm texto alternativo com o título do livro

---

## Issue 5 — Permissões por perfil e remoção de credencial da tela de login
**Labels:** `entrega-1`, `seguranca` · **Prioridade:** alta

**História:** Como administradora, quero que apenas administradores alterem o acervo e que nenhuma credencial apareça na interface, para proteger os dados da biblioteca.

**Critérios de aceite:**
- [ ] Leitor não vê botões de criar, editar e remover livros, autores e categorias
- [ ] Acesso direto às rotas administrativas é negado no servidor para o perfil leitor
- [ ] Tela de login não exibe usuário nem senha padrão

---

## Issue 6 — Busca e filtros no acervo
**Labels:** `entrega-2`, `funcionalidade` · **Prioridade:** alta

**História:** Como leitor, quero buscar um livro por título, autor, categoria ou ISBN e filtrar por disponibilidade, para encontrar rapidamente o que procuro.

**Critérios de aceite:**
- [ ] Busca retorna apenas livros correspondentes ao termo
- [ ] Filtro “somente disponíveis” funciona junto com a busca
- [ ] Busca sem resultados exibe mensagem clara e opção de limpar os filtros
- [ ] A tela continua responsiva em 360 px

---

## Issue 7 — Empréstimos e devoluções
**Labels:** `entrega-2`, `funcionalidade` · **Prioridade:** alta

**História:** Como administradora, quero registrar empréstimos e devoluções informando leitor, livro e prazo, para controlar a disponibilidade e os atrasos.

**Critérios de aceite:**
- [ ] Empréstimo só é registrado se houver exemplar disponível
- [ ] Quantidade disponível diminui no empréstimo e volta na devolução
- [ ] Listagem mostra leitor, livro, data prevista e status (em aberto, devolvido, atrasado)
- [ ] Leitor acompanha seus empréstimos e prazos

---

## Issue 8 — Busca assíncrona com Fetch/AJAX e API
**Labels:** `entrega-2`, `funcionalidade` · **Prioridade:** média

**História:** Como leitor, quero ver os resultados da busca enquanto digito, sem recarregar a página, para encontrar o livro mais rápido.

**Critérios de aceite:**
- [ ] Endpoint retorna os livros em JSON
- [ ] A interface atualiza os resultados com Fetch, com mensagem de espera e de erro
- [ ] Sem JavaScript, a busca tradicional continua funcionando

---

## Issue 9 — Segurança: CSRF e variáveis de ambiente
**Labels:** `entrega-2`, `seguranca` · **Prioridade:** alta

**História:** Como equipe, queremos proteger os formulários contra CSRF e tirar as credenciais do banco do código, para publicar o sistema com segurança.

**Critérios de aceite:**
- [ ] Formulários POST incluem token CSRF validado no servidor
- [ ] Credenciais do banco vêm de variáveis de ambiente
- [ ] Senhas padrão de teste são trocadas antes da publicação

---

## Issue 10 — Relatórios e gráficos do acervo e dos empréstimos
**Labels:** `entrega-3`, `funcionalidade` · **Prioridade:** média

**História:** Como coordenadora, quero relatórios de livros mais emprestados, atrasos e acervo por categoria, para acompanhar o serviço da biblioteca.

**Critérios de aceite:**
- [ ] Relatório lista empréstimos em aberto e atrasados
- [ ] Gráfico mostra a distribuição do acervo por categoria
- [ ] Dados conferem com os registros do banco

---

## Issue 11 — Testes das tarefas principais e publicação
**Labels:** `entrega-3` · **Prioridade:** média

**História:** Como equipe, queremos testar as tarefas principais e publicar o sistema, para entregar a versão final funcionando fora do ambiente local.

**Critérios de aceite:**
- [ ] Login, busca, cadastro e empréstimo são testados de ponta a ponta
- [ ] Sistema publicado e acessível por URL
- [ ] README final com instruções de instalação, uso e tecnologias
