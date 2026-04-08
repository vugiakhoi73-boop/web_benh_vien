<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['lifetime'=>7200,'path'=>'/','httponly'=>true,'samesite'=>'Lax']);
    session_start();
}

function auth(string $role = ''): array {
    if (empty($_SESSION['u'])) { redirect('/login.php'); }
    $u = $_SESSION['u'];
    if ($role && $u['role'] !== $role) redirect('/pages/'.$u['role'].'/dashboard.php');
    return $u;
}

function me(): ?array { return $_SESSION['u'] ?? null; }
function logged(): bool { return !empty($_SESSION['u']); }
function myRole(): string { return $_SESSION['u']['role'] ?? ''; }

function redirect(string $path): never {
    header('Location: '.ROOT_URL.$path); exit;
}

function flash(string $k, string $msg): void {
    $_SESSION['flash'][$k] = $msg;
}

function getFlash(string $k): string {
    if (!empty($_SESSION['flash'][$k])) {
        $m = $_SESSION['flash'][$k];
        unset($_SESSION['flash'][$k]);
        return $m;
    }
    return '';
}

function logout(): never {
    $_SESSION = []; session_destroy();
    redirect('/login.php');
}

function e(mixed $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function old(string $k, string $def = ''): string { return e($_POST[$k] ?? $def); }
