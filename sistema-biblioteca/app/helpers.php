<?php
function url(string $path = ''): string { return BASE_URL . '/' . ltrim($path, '/'); }
function redirect(string $path): void   { header('Location: ' . url($path)); exit; }
function e(string $value): string       { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }

function flash(string $key): ?string {
    if (isset($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}
function setFlash(string $key, string $msg): void { $_SESSION['flash'][$key] = $msg; }

function isLoggedIn(): bool { return isset($_SESSION['usuario_id']); }

function requireLogin(): void {
    if (!isLoggedIn()) {
        setFlash('erro', 'Faça login para continuar.');
        redirect('auth/login');
    }
}

/** Exige perfil específico; redireciona com erro se não tiver permissão */
function requirePerfil(string $perfil): void {
    requireLogin();
    if (($_SESSION['usuario_perfil'] ?? '') !== $perfil) {
        setFlash('erro', 'Acesso negado. Você não tem permissão para esta área.');
        redirect('home/index');
    }
}

/** Retorna true se o usuário logado é admin */
function isAdmin(): bool {
    return ($_SESSION['usuario_perfil'] ?? '') === 'admin';
}

/** Gera (uma vez por sessão) e retorna o token CSRF */

function csrf_token(): string {

    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

/** Campo escondido para colocar dentro de todo formulário POST */

function csrf_field(): string {
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

/** Bloqueia a requisição se o token não conferir */

function csrf_verify(): void {

    $enviado = $_POST['_csrf'] ?? '';
    if (empty($_SESSION['_csrf']) || !is_string($enviado) || !hash_equals($_SESSION['_csrf'], $enviado)) {

        http_response_code(403);
        exit('Token CSRF inválido. Volte e tente novamente.');
    }
}

