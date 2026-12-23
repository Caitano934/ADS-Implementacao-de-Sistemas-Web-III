/* Sistema de Biblioteca — Web 3 / Entrega 1
   Menu responsivo, modal acessível e validação com feedback.
   A validação no cliente complementa (não substitui) a do servidor em PHP. */
(function () {
  'use strict';

  /* ---------- Menu responsivo ---------- */
  var botaoMenu = document.querySelector('.nav-toggle');
  var menu = document.getElementById('menu-principal');
  if (botaoMenu && menu) {
    botaoMenu.addEventListener('click', function () {
      var aberto = menu.classList.toggle('aberto');
      botaoMenu.setAttribute('aria-expanded', aberto ? 'true' : 'false');
    });
  }

  /* ---------- Modal de confirmação de exclusão ---------- */
  var modal = document.getElementById('modalExcluir');
  var elementoAnterior = null;

  window.confirmarExclusao = function (url, nome) {
    if (!modal) return;
    elementoAnterior = document.activeElement;
    var mensagem = document.getElementById('modalMensagem');
    mensagem.textContent = '';
    mensagem.appendChild(document.createTextNode('Tem certeza que deseja remover '));
    var forte = document.createElement('strong');
    forte.textContent = '"' + nome + '"';
    mensagem.appendChild(forte);
    mensagem.appendChild(document.createTextNode('? Esta ação não pode ser desfeita.'));
    document.getElementById('formExcluir').action = url;
    modal.classList.add('ativo');
    var cancelar = document.getElementById('btnCancelarExclusao');
    if (cancelar) cancelar.focus();
  };

  window.fecharModal = function () {
    if (!modal) return;
    modal.classList.remove('ativo');
    if (elementoAnterior && elementoAnterior.focus) elementoAnterior.focus();
  };

  if (modal) {
    modal.addEventListener('click', function (evento) {
      if (evento.target === modal) window.fecharModal();
    });
    document.addEventListener('keydown', function (evento) {
      if (!modal.classList.contains('ativo')) return;
      if (evento.key === 'Escape') {
        window.fecharModal();
      }
      if (evento.key === 'Tab') {
        var focaveis = modal.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
        if (focaveis.length === 0) return;
        var primeiro = focaveis[0];
        var ultimo = focaveis[focaveis.length - 1];
        if (evento.shiftKey && document.activeElement === primeiro) {
          evento.preventDefault();
          ultimo.focus();
        } else if (!evento.shiftKey && document.activeElement === ultimo) {
          evento.preventDefault();
          primeiro.focus();
        }
      }
    });
  }

  /* ---------- Validação e feedback dos formulários ---------- */
  function rotuloDoCampo(campo) {
    if (campo.id) {
      var rotulo = document.querySelector('label[for="' + campo.id + '"]');
      if (rotulo) return rotulo.textContent.replace('*', '').trim();
    }
    return campo.name || 'Campo';
  }

  function elementoErro(campo) {
    if (!campo.id) campo.id = 'campo-' + campo.name;
    var idErro = 'erro-' + campo.id;
    var erro = document.getElementById(idErro);
    if (!erro) {
      erro = document.createElement('span');
      erro.id = idErro;
      erro.className = 'campo-erro';
      erro.setAttribute('role', 'alert');
      campo.insertAdjacentElement('afterend', erro);
    }
    var descritos = (campo.getAttribute('aria-describedby') || '').split(/\s+/).filter(Boolean);
    if (descritos.indexOf(idErro) === -1) {
      descritos.push(idErro);
      campo.setAttribute('aria-describedby', descritos.join(' '));
    }
    return erro;
  }

  function mostrarErro(campo, mensagem) {
    var erro = elementoErro(campo);
    erro.textContent = mensagem;
    erro.classList.add('visivel');
    campo.classList.add('erro');
    campo.setAttribute('aria-invalid', 'true');
  }

  function limparErro(campo) {
    var erro = document.getElementById('erro-' + campo.id);
    if (erro) {
      erro.textContent = '';
      erro.classList.remove('visivel');
    }
    campo.classList.remove('erro');
    campo.removeAttribute('aria-invalid');
  }

  function validarCampo(campo) {
    if (campo.disabled || campo.type === 'hidden' || campo.type === 'submit') return true;
    var rotulo = rotuloDoCampo(campo);
    var valor = (campo.value || '').trim();

    if (campo.required && valor === '') {
      mostrarErro(campo, rotulo + ' é obrigatório.');
      return false;
    }
    if (valor !== '' && campo.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(valor)) {
      mostrarErro(campo, 'Informe um e-mail válido, por exemplo nome@exemplo.com.');
      return false;
    }
    if (valor !== '' && campo.minLength > 0 && valor.length < campo.minLength) {
      mostrarErro(campo, rotulo + ' deve ter no mínimo ' + campo.minLength + ' caracteres.');
      return false;
    }
    if (valor !== '' && campo.maxLength > 0 && valor.length > campo.maxLength) {
      mostrarErro(campo, rotulo + ' deve ter no máximo ' + campo.maxLength + ' caracteres.');
      return false;
    }
    if (valor !== '' && campo.type === 'number') {
      var numero = Number(valor);
      if (Number.isNaN(numero)) {
        mostrarErro(campo, rotulo + ' deve ser um número.');
        return false;
      }
      if (campo.min !== '' && numero < Number(campo.min)) {
        mostrarErro(campo, rotulo + ' deve ser no mínimo ' + campo.min + '.');
        return false;
      }
      if (campo.max !== '' && numero > Number(campo.max)) {
        mostrarErro(campo, rotulo + ' deve ser no máximo ' + campo.max + '.');
        return false;
      }
    }
    if (campo.type === 'file' && campo.files && campo.files.length > 0) {
      var arquivo = campo.files[0];
      var tamanhoMaximo = Number(campo.getAttribute('data-tamanho-maximo') || 0);
      if (tamanhoMaximo > 0 && arquivo.size > tamanhoMaximo) {
        mostrarErro(campo, 'O arquivo deve ter no máximo ' + Math.round(tamanhoMaximo / 1024 / 1024) + ' MB.');
        return false;
      }
      if (arquivo.type && arquivo.type.indexOf('image/') !== 0) {
        mostrarErro(campo, 'Selecione uma imagem válida (JPG, PNG, GIF ou WebP).');
        return false;
      }
    }
    var confirmarId = campo.getAttribute('data-confirmar');
    if (confirmarId) {
      var original = document.getElementById(confirmarId);
      if (original && valor !== '' && valor !== original.value) {
        mostrarErro(campo, 'As senhas não conferem. Digite a mesma senha nos dois campos.');
        return false;
      }
    }

    limparErro(campo);
    return true;
  }

  document.querySelectorAll('form[data-validar]').forEach(function (formulario) {
    formulario.setAttribute('novalidate', 'novalidate');
    var campos = formulario.querySelectorAll('input, select, textarea');

    campos.forEach(function (campo) {
      campo.addEventListener('blur', function () { validarCampo(campo); });
      campo.addEventListener('input', function () {
        if (campo.getAttribute('aria-invalid') === 'true') validarCampo(campo);
      });
      campo.addEventListener('change', function () { validarCampo(campo); });
    });

    formulario.addEventListener('submit', function (evento) {
      var primeiroInvalido = null;
      campos.forEach(function (campo) {
        if (!validarCampo(campo) && !primeiroInvalido) primeiroInvalido = campo;
      });

      var retorno = formulario.querySelector('.form-feedback');
      if (primeiroInvalido) {
        evento.preventDefault();
        if (retorno) {
          retorno.textContent = 'Verifique os campos destacados e tente novamente.';
          retorno.className = 'alert alert-erro form-feedback';
        }
        primeiroInvalido.focus();
        return;
      }

      /* Feedback de espera e prevenção de envio duplicado. */
      if (formulario.dataset.enviando === 'true') {
        evento.preventDefault();
        return;
      }
      formulario.dataset.enviando = 'true';
      formulario.setAttribute('aria-busy', 'true');
      if (retorno) {
        retorno.textContent = 'Aguarde, enviando…';
        retorno.className = 'alert alert-warning form-feedback';
      }
      formulario.querySelectorAll('button[type="submit"]').forEach(function (botao) {
        botao.disabled = true;
        botao.dataset.textoOriginal = botao.textContent;
        botao.textContent = 'Aguarde…';
      });
    });
  });
})();
