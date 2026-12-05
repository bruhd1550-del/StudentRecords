<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$baseUrl = Config::baseUrl();
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$isStudentsPage = str_contains($currentPath, '/students');
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
if (!isset($_SESSION['_csrf']) || !is_string($_SESSION['_csrf'])) {
    $_SESSION['_csrf'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b1120">
    <title><?= e($pageTitle ?? 'Student Records') ?> | Student Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e($baseUrl) ?>/../css/style.css" rel="stylesheet">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="<?= e($baseUrl) ?>/">
            <span class="brand-mark">SR</span>
            <span><strong>Student Records</strong><small>Management portal</small></span>
        </a>
        <div class="nav-caption">Workspace</div>
        <nav class="side-nav" aria-label="Main navigation">
            <a class="<?= !$isStudentsPage ? 'active' : '' ?>" href="<?= e($baseUrl) ?>/">
                <span class="nav-icon">▦</span> Dashboard
            </a>
            <a class="<?= $isStudentsPage ? 'active' : '' ?>" href="<?= e($baseUrl) ?>/students">
                <span class="nav-icon">♙</span> Student records
            </a>
        </nav>
        <div class="sidebar-footer">
            <span class="status-dot"></span>
            <span>Records portal</span>
        </div>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <div class="mobile-brand"><span class="brand-mark">SR</span><strong>Student Records</strong></div>
            <div class="topbar-context">Administration <span>/</span> <?= e($pageTitle ?? 'Dashboard') ?></div>
            <a class="button button-outline button-small topbar-action" href="<?= e($baseUrl) ?>/students/create">＋ <span>Add student</span></a>
        </header>
        <div class="page-content">
            <?php if (is_array($flash) && isset($flash['message'], $flash['type'])): ?>
                <div class="alert alert-<?= e($flash['type'] === 'success' ? 'success' : 'danger') ?> app-alert" role="status">
                    <?= e($flash['message']) ?>
                </div>
            <?php endif; ?>
            <?php require $viewFile; ?>
        </div>
        <footer class="page-footer">Student Records Management System <span>•</span> Secure records, clear insights</footer>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
