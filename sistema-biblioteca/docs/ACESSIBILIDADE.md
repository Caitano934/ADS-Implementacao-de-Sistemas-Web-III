# Checklist de Acessibilidade — Sistema de Biblioteca (Web 3, Entrega 1)

**Disciplina:** Projeto e Implementação de Sistemas para Web 3  
**Equipe:** Hezron Daniel M. C. Canturil, Leandro Caitano dos Santos e Luilson Vieira Martins  
**Polo:** Sobradinho — BA  
**Referências:** Aulas 3 e 5 da disciplina e diretrizes WCAG (perceptível, operável, compreensível e robusto).

Este checklist registra o que foi verificado e ajustado no sistema, onde está a evidência no código e como a equipe pode repetir cada teste. Os itens marcados como “a confirmar” dependem de teste manual no navegador/XAMPP.

## 1. Perceptível

- [x] **Contraste de texto mínimo de 4,5:1 (WCAG 1.4.3)** — todos os pares de cores usados foram calculados e aprovados (tabela na seção 5). Evidência: variáveis de cor em `public/css/app.css`.
- [x] **Informação não depende só de cor (WCAG 1.4.1)** — a disponibilidade do livro é exibida em texto (“Disponível/Indisponível”) além do selo colorido; erros têm texto explicativo, não apenas borda vermelha. Evidência: `app/views/livros/index.php`, `app/views/livros/show.php` e `public/js/app.js`.
- [x] **Texto alternativo nas imagens (WCAG 1.1.1)** — capas usam “Capa do livro {título}”; elementos decorativos usam `aria-hidden`. Evidência: views de livros.
- [x] **Zoom e telas pequenas (WCAG 1.4.4 e 1.4.10)** — layout responsivo sem rolagem horizontal da página em 360, 768 e 1280 px; campos com fonte de 1rem evitam zoom automático no celular. Evidência: media queries em `public/css/app.css`.

## 2. Operável

- [x] **Tudo funciona por teclado (WCAG 2.1.1)** — links, botões, menu, formulários e modal são alcançáveis com Tab e acionáveis com Enter/Espaço.
- [x] **Foco visível (WCAG 2.4.7)** — contorno laranja de 3 px em `:focus-visible` e destaque nos campos focados. Evidência: `public/css/app.css`.
- [x] **Pular a navegação (WCAG 2.4.1)** — link “Pular para o conteúdo” aparece ao receber foco e leva ao conteúdo principal (`#conteudo`). Evidência: `app/views/layout/header.php` e `app/views/auth/login.php`.
- [x] **Modal de exclusão operável por teclado** — abre com foco no botão “Cancelar”, fecha com Esc, mantém o foco dentro do modal (Tab/Shift+Tab) e devolve o foco ao botão que o abriu. Evidência: `public/js/app.js`.
- [x] **Alvos de toque (WCAG 2.5.8)** — botões e campos com altura mínima de 40–44 px.
- [x] **Movimento reduzido** — transições são desligadas para quem ativa `prefers-reduced-motion` no sistema operacional.

## 3. Compreensível

- [x] **Rótulos associados aos campos (WCAG 3.3.2)** — todo campo tem `<label for>` ligado ao `id` correspondente; o grupo de autores usa `<fieldset>` e `<legend>`. Evidência: componente `app/views/components/campo.php` e views de formulários.
- [x] **Erros identificados e descritos (WCAG 3.3.1)** — mensagem em português junto ao campo, ligada por `aria-describedby`, com `aria-invalid` e foco no primeiro campo inválido. Evidência: `public/js/app.js`.
- [x] **Ajuda de preenchimento** — dicas de formato (ISBN, tamanho da capa, senha mínima), `autocomplete` e `inputmode` adequados em e-mail, senha e números.
- [x] **Navegação consistente e página atual indicada** — mesmo menu em todas as telas, com `aria-current="page"` no item ativo. Evidência: `app/views/layout/header.php`.
- [x] **Idioma da página declarado** — `lang="pt-BR"` em todas as telas.

## 4. Robusto

- [x] **HTML semântico** — `header`, `nav` com `aria-label`, `main`, `footer`, títulos em hierarquia (um `h1` por página) e tabelas com `th scope="col/row"`.
- [x] **Mensagens de status anunciadas** — alertas com `role="status"`/`role="alert"` e área de feedback dos formulários com `aria-live="polite"`, incluindo o estado “Aguarde…”. Evidência: `app/views/components/alerta.php` e formulários.
- [x] **Componentes com nome acessível** — botões sempre com texto visível (sem botão só de ícone) e menu com `aria-expanded`/`aria-controls`.

## 5. Pares de cores testados (contraste)

| Uso | Texto | Fundo | Contraste | Resultado |
|---|---|---|---|---|
| Texto principal | #1f2937 | #f0f2f5 | 13,09:1 | ✅ |
| Título | #1a3a5c | #ffffff | 11,64:1 | ✅ |
| Menu | #c8ddf0 | #1a3a5c | 8,35:1 | ✅ |
| Alerta de sucesso | #14532d | #dcfce7 | 8,30:1 | ✅ |
| Alerta de erro | #7f1d1d | #fee2e2 | 8,20:1 | ✅ |
| Alerta de aviso | #713f12 | #fef9c3 | 8,07:1 | ✅ |
| Texto secundário | #4b5563 | #ffffff | 7,56:1 | ✅ |
| Botão secundário | #ffffff | #4b5563 | 7,56:1 | ✅ |
| Botão de perigo | #ffffff | #b91c1c | 6,47:1 | ✅ |
| Link “Sair” | #fca5a5 | #1a3a5c | 6,13:1 | ✅ |
| Link e botão primário | #2e6da4 / #ffffff | #ffffff / #2e6da4 | 5,47:1 | ✅ |
| Botão de sucesso | #ffffff | #15803d | 5,02:1 | ✅ |
| Botão de aviso | #ffffff | #b45309 | 5,02:1 | ✅ |

Todos os pares superam o mínimo de 4,5:1 exigido para texto normal.

## 6. Roteiro de teste manual da equipe

1. **Teclado:** sem usar o mouse, percorra login → acervo → detalhes → formulário usando Tab/Shift+Tab. Confira se o foco está sempre visível, se o link “Pular para o conteúdo” aparece no primeiro Tab e se o modal de exclusão fecha com Esc.
2. **Zoom:** amplie o navegador para 200% e confira se nenhum conteúdo é cortado e se não surge rolagem horizontal da página.
3. **Celular:** no DevTools, teste 360, 768 e 1280 px nas telas de login, acervo e cadastro de livro.
4. **Formulário com erro:** envie o cadastro de livro sem título e com quantidade 0; confira a mensagem junto ao campo e o foco no primeiro erro.
5. **Leitor de tela (a confirmar):** com NVDA (Windows) ou VoiceOver, navegue pelo menu, pela tabela do acervo e por um formulário, conferindo rótulos, títulos e anúncios de erro/sucesso.

## 7. Limitações e próximos passos

- O teste com leitor de tela e a captura de evidências (prints em 360/768/1280 px e do foco visível) devem ser feitos pela equipe no ambiente local antes da entrega.
- Como evolução, recomenda-se testar com usuários reais, incluindo pessoas com baixa visão, e repetir este checklist a cada módulo.
