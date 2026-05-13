<?php

declare(strict_types=1);

require_once __DIR__ . '/inc/auth.php';

if (!user_logged_in()) {
    redirect('login.php');
}

$user = current_user();
if (!$user) {
    logout_user();
    redirect('login.php');
}

$pageTitle = 'Bem-vindo';
require __DIR__ . '/inc/header.php';
$nome = htmlspecialchars($user['nome'], ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8');
?>

<main class="shell shell--wide">
    <section class="hero">
        <div class="hero__glow" aria-hidden="true"></div>
        <div class="hero__content card card--welcome">
            <div class="welcome-badge">Você está dentro</div>
            <h1 class="hero__title">Olá, <?= $nome ?>!</h1>
            <p class="hero__lead">
                Seja bem-vindo ao <strong>SystemCar-CWB</strong>. Seu acesso está ativo com o e-mail
                <strong><?= $email ?></strong>.
            </p>
            <div class="hero__actions">
                <a class="btn btn--ghost" href="index.php">Página inicial</a>
                <a class="btn btn--primary" href="logout.php">Sair da conta</a>
            </div>
        </div>
        <aside class="panel">
            <h2 class="panel__title">Resumo</h2>
            <ul class="panel__list">
                <li><span>Conta</span><span>Verificada</span></li>
                <li><span>Sessão</span><span>Segura</span></li>
                <li class="panel__list-item--theme">
                    <span class="panel__theme-label">Tema</span>
                    <div class="theme-picker" role="radiogroup" aria-label="Cor do tema">
                        <button type="button" class="theme-picker__btn" role="radio" data-theme-set="green" aria-checked="false">
                            Verde e branco
                        </button>
                        <button type="button" class="theme-picker__btn" role="radio" data-theme-set="red" aria-checked="false">
                            Vermelho e preto
                        </button>
                        <button type="button" class="theme-picker__btn" role="radio" data-theme-set="blue" aria-checked="false">
                            Azul e branco
                        </button>
                    </div>
                </li>
            </ul>
        </aside>
    </section>
</main>

<?php require __DIR__ . '/inc/footer.php'; ?>
