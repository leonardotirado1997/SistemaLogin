<?php

declare(strict_types=1);

require_once __DIR__ . '/inc/auth.php';

if (user_logged_in()) {
    redirect('bem-vindo.php');
}

$errors = [];
$old = ['email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['_csrf'] ?? '';
    if (!csrf_verify($token)) {
        $errors[] = 'Sessão expirada. Atualize a página e tente novamente.';
    } else {
        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')), 'UTF-8');
        $senha = (string) ($_POST['senha'] ?? '');
        $old['email'] = $email;

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Informe um e-mail válido.';
        }
        if ($senha === '') {
            $errors[] = 'Informe a senha.';
        }

        if ($errors === []) {
            $user = find_user_by_email($email);
            if (!$user || !password_verify($senha, $user['senha'])) {
                $errors[] = 'E-mail ou senha incorretos.';
            } else {
                login_user((int) $user['id']);
                redirect('bem-vindo.php');
            }
        }
    }
}

$pageTitle = 'Entrar';
require __DIR__ . '/inc/header.php';
?>

<main class="shell">
    <section class="card card--narrow">
        <div class="card__brand">
            <?php $logoClasses = 'logo'; require __DIR__ . '/inc/logo-mark.php'; ?>
            <h1 class="card__title">Entrar</h1>
            <p class="card__subtitle">Acesse sua conta com e-mail e senha.</p>
        </div>

        <?php if ($errors !== []): ?>
            <div class="alert alert--error" role="alert">
                <ul>
                    <?php foreach ($errors as $e): ?>
                        <li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form class="form" id="form-login" method="post" action="login.php" novalidate>
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">

            <div class="field">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" autocomplete="email"
                       value="<?= htmlspecialchars($old['email'], ENT_QUOTES, 'UTF-8') ?>"
                       required maxlength="180" placeholder="voce@exemplo.com">
                <span class="field__hint" data-error-for="email"></span>
            </div>

            <div class="field">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" autocomplete="current-password"
                       required minlength="6" maxlength="128" placeholder="••••••••">
                <span class="field__hint" data-error-for="senha"></span>
            </div>

            <button type="submit" class="btn btn--primary btn--block">Entrar</button>
        </form>

        <p class="card__footer">
            Ainda não tem conta? <a href="cadastro.php">Criar cadastro</a>
        </p>
    </section>
</main>

<?php require __DIR__ . '/inc/footer.php'; ?>
