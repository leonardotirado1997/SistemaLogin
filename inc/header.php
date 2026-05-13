<?php
require_once __DIR__ . '/auth.php';
/** @var string $pageTitle */
if (!isset($pageTitle)) {
    $pageTitle = 'SystemCar-CWB';
}
$cssPath = 'assets/css/style.css';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <script>
    (function () {
        try {
            var t = localStorage.getItem("systemcar-theme");
            if (t === "red" || t === "blue" || t === "green") {
                document.documentElement.setAttribute("data-theme", t);
            }
        } catch (e) {}
    })();
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> · SystemCar-CWB</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= htmlspecialchars($cssPath, ENT_QUOTES, 'UTF-8') ?>">
</head>
<body>
    <div class="page-bg" aria-hidden="true"></div>
    <header class="topbar">
        <a class="topbar__brand" href="index.php">
            <?php $logoClasses = 'logo logo--sm'; require __DIR__ . '/logo-mark.php'; ?>
            <span>SystemCar-CWB</span>
        </a>
        <nav class="topbar__nav" aria-label="Principal">
            <?php if (user_logged_in()): ?>
                <a href="bem-vindo.php">Início</a>
                <a href="logout.php" class="topbar__link--muted">Sair</a>
            <?php else: ?>
                <a href="login.php">Entrar</a>
                <a href="cadastro.php" class="btn btn--sm btn--primary">Cadastro</a>
            <?php endif; ?>
        </nav>
    </header>
