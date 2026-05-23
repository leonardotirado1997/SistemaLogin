<?php

declare(strict_types=1);

require_once __DIR__ . '/inc/auth.php';

if (user_logged_in()) {
    redirect('bem-vindo.php');
}

$errors = [];
$old = ['nome' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['_csrf'] ?? '';
    if (!csrf_verify($token)) {
        $errors[] = 'Sessão expirada. Atualize a página e tente novamente.';
    } else {
        $nome = trim((string) ($_POST['nome'] ?? ''));
        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')), 'UTF-8');
        $senha = (string) ($_POST['senha'] ?? '');
        $senha2 = (string) ($_POST['senha_confirm'] ?? '');
        $old = ['nome' => $nome, 'email' => $email];

        if ($nome === '' || mb_strlen($nome) < 2) {
            $errors[] = 'Informe seu nome com pelo menos 2 caracteres.';
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Informe um e-mail válido.';
        }
        if (!password_meets_policy($senha)) {
            $errors[] = 'A senha deve ter no mínimo 8 caracteres, uma letra maiúscula, um número e um caractere especial.';
        }
        if ($senha !== $senha2) {
            $errors[] = 'As senhas não coincidem.';
        }

        if ($errors === [] && find_user_by_email($email)) {
            $errors[] = 'Este e-mail já está cadastrado.';
        }

        if ($errors === []) {
            try {
                $id = register_user($nome, $email, $senha);
                login_user($id);
                redirect('bem-vindo.php');
            } catch (PDOException $e) {
                if (str_contains($e->getMessage(), 'UNIQUE')) {
                    $errors[] = 'Este e-mail já está cadastrado.';
                } else {
                    $errors[] = 'Não foi possível concluir o cadastro. Tente novamente.';
                }
            }
        }
    }
}

$pageTitle = 'Cadastro';
require __DIR__ . '/inc/header.php';
?>

<main class="shell">
    <section class="card card--narrow">
        <div class="card__brand">
            <?php $logoClasses = 'logo'; require __DIR__ . '/inc/logo-mark.php'; ?>
            <h1 class="card__title">Criar conta</h1>
            <p class="card__subtitle">Preencha os dados abaixo para começar.</p>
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

        <form class="form" id="form-cadastro" method="post" action="cadastro.php" novalidate>
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">

            <div class="field">
                <label for="nome">Nome completo</label>
                <input type="text" id="nome" name="nome" autocomplete="name"
                       value="<?= htmlspecialchars($old['nome'], ENT_QUOTES, 'UTF-8') ?>"
                       required minlength="2" maxlength="120" placeholder="Seu nome">
                <span class="field__hint" data-error-for="nome"></span>
            </div>

            <div class="field">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" autocomplete="email"
                       value="<?= htmlspecialchars($old['email'], ENT_QUOTES, 'UTF-8') ?>"
                       required maxlength="180" placeholder="voce@exemplo.com">
                <span class="field__hint" data-error-for="email"></span>
            </div>

            <div class="field">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" autocomplete="new-password"
                       required minlength="8" maxlength="128" placeholder="Maiúscula, número e símbolo">
                <span class="field__hint" data-error-for="senha"></span>
            </div>

            <div class="field">
                <label for="senha_confirm">Confirmar senha</label>
                <input type="password" id="senha_confirm" name="senha_confirm" autocomplete="new-password"
                       required minlength="8" maxlength="128" placeholder="Repita a senha">
                <span class="field__hint" data-error-for="senha_confirm"></span>
            </div>

            <button type="submit" class="btn btn--primary btn--block">Cadastrar</button>
        </form>

        <p class="card__footer">
            Já tem conta? <a href="login.php">Fazer login</a>
        </p>
    </section>
</main>

<?php require __DIR__ . '/inc/footer.php'; ?>
