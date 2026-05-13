<?php

declare(strict_types=1);

require_once __DIR__ . '/inc/auth.php';

if (user_logged_in()) {
    redirect('bem-vindo.php');
}
redirect('login.php');
