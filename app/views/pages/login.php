<?php
require dirname(__DIR__, 3) . '/app/bootstrap.php';

if (!empty($_SESSION['user_id'])) {
    if ((int)($_SESSION['is_admin'] ?? 0) >= 1) {
        header('Location: ' . route_url('restricted.php'));
    } else {
        header('Location: ' . route_url('escala.php'));
    }
    exit;
}

// Exibe mensagem de erro quando redirecionado por login_post.php
$error_msg = '';
if (!empty($_GET['error'])) {
    switch ($_GET['error']) {
        case '1':
            $error_msg = 'Usuário ou senha inválidos. Verifique suas credenciais.';
            break;
        case '2':
            $error_msg = 'Muitas tentativas de login. Aguarde alguns minutos e tente novamente.';
            break;
        case 'session_expired':
            $error_msg = 'Sua sessão expirou por inatividade. Faça login novamente.';
            break;
        default:
            $error_msg = 'Erro ao efetuar login.';
    }
}

$forgot_error_msg = '';
if (!empty($_GET['forgot_error'])) {
    switch ($_GET['forgot_error']) {
        case 'invalid_username':
            $forgot_error_msg = 'Informe um usuário válido para solicitar o reset.';
            break;
        case 'invalid_phone':
            $forgot_error_msg = 'Informe um número de celular válido para contato.';
            break;
        case 'user_not_found':
            $forgot_error_msg = 'Usuário não encontrado ou inativo.';
            break;
        default:
            $forgot_error_msg = 'Não foi possível registrar sua solicitação.';
    }
}

$forgot_success_msg = '';
if (!empty($_GET['forgot_msg']) && $_GET['forgot_msg'] === 'requested') {
    $forgot_success_msg = 'Solicitação enviada com sucesso. A equipe entrará em contato no celular informado.';
}

$show_forgot_panel = ($forgot_error_msg !== '' || $forgot_success_msg !== '');
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar | Restrito</title>
    <link rel="shortcut icon" href="<?= htmlspecialchars(asset_url('img/ico.ico')) ?>" type="image/x-icon">
    <link rel="stylesheet" href="<?= htmlspecialchars(asset_url('css/output.css', true)) ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars(asset_url('css/style.css', true)) ?>">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="<?= htmlspecialchars(asset_url('js/app-routes.js')) ?>"></script>
    <script src="<?= htmlspecialchars(asset_url('js/theme.js', true)) ?>"></script>
    <!-- session-guard ANTES dos outros scripts para agir imediatamente -->
    <script src="<?= htmlspecialchars(asset_url('js/session-guard.js', true)) ?>"></script>
    <script src="<?= htmlspecialchars(asset_url('js/components.js', true)) ?>" defer></script>
    <?php require APP_ROOT . '/components/google-analytics.php'; ?>
</head>

<body class="auth-page">
    <header class="auth-header">
        <span class="microgate-logo" role="img" aria-label="Microgate IT Solutions"></span>
        <?php require APP_ROOT . '/components/theme_picker.php'; ?>
    </header>

    <main class="auth-panel" aria-labelledby="auth-title">
        <h1 id="auth-title">Restrito</h1>
        <form method="post" action="<?= htmlspecialchars(action_url('auth/login_post.php')) ?>" class="auth-form" id="login-form">
            <div>
                <label for="username">Usuário</label>
                <input type="text" id="username" name="username" placeholder="Informe seu usuário"
                    autocomplete="username" required autofocus>
            </div>
            <div>
                <label for="password">Senha</label>
                <div class="password-field">
                    <input type="password" id="password" name="password" placeholder="Informe sua senha"
                        autocomplete="current-password" required>
                    <button type="button" id="toggle-password" aria-label="Mostrar senha" aria-pressed="false">
                        <i data-lucide="eye" class="w-5 h-5" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <?php if ($error_msg !== ''): ?>
                <p class="auth-notice auth-notice-error" role="alert"><?= htmlspecialchars($error_msg) ?></p>
            <?php endif; ?>

            <button type="submit" id="login-submit" class="btn-primary">
                <span id="login-submit-label">Entrar</span>
            </button>
        </form>

        <section class="auth-recovery">
            <?php if ($forgot_success_msg !== ''): ?>
                <p class="auth-notice auth-notice-success" role="status"><?= htmlspecialchars($forgot_success_msg) ?></p>
            <?php endif; ?>
            <?php if ($forgot_error_msg !== ''): ?>
                <p class="auth-notice auth-notice-error" role="alert"><?= htmlspecialchars($forgot_error_msg) ?></p>
            <?php endif; ?>

            <button type="button" id="toggle-forgot-password" class="btn-secondary"
                aria-expanded="<?= $show_forgot_panel ? 'true' : 'false' ?>" aria-controls="forgot-password-panel">
                Esqueci minha senha
            </button>

            <div id="forgot-password-panel" class="<?= $show_forgot_panel ? '' : 'hidden' ?>">
                <p>Informe seu usuário e celular para solicitar o reset manual da senha.</p>
                <form method="post" action="<?= htmlspecialchars(action_url('auth/forgot_password_request_post.php')) ?>" class="auth-form">
                    <div>
                        <label for="forgot-username">Usuário</label>
                        <input type="text" id="forgot-username" name="username"
                            placeholder="Informe seu usuário" autocomplete="username" required>
                    </div>
                    <div>
                        <label for="forgot-phone">Celular para contato</label>
                        <input type="tel" id="forgot-phone" name="phone"
                            placeholder="(00) 00000-0000" autocomplete="tel" required>
                    </div>
                    <button type="submit" class="btn-primary">Enviar Solicitação</button>
                </form>
            </div>
        </section>
    </main>
    <script>
        const forgotToggleBtn = document.getElementById('toggle-forgot-password');
        const forgotPanel = document.getElementById('forgot-password-panel');
        const loginForm = document.getElementById('login-form');
        const loginSubmitBtn = document.getElementById('login-submit');
        const loginSubmitLabel = document.getElementById('login-submit-label');
        const passwordInput = document.getElementById('password');
        const passwordToggleBtn = document.getElementById('toggle-password');

        if (forgotToggleBtn && forgotPanel) {
            forgotToggleBtn.addEventListener('click', function () {
                const isHidden = forgotPanel.classList.toggle('hidden');
                forgotToggleBtn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
            });
        }

        if (passwordInput && passwordToggleBtn) {
            passwordToggleBtn.addEventListener('click', function () {
                const showPassword = passwordInput.type === 'password';

                passwordInput.type = showPassword ? 'text' : 'password';
                passwordToggleBtn.setAttribute('aria-label', showPassword ? 'Ocultar senha' : 'Mostrar senha');
                passwordToggleBtn.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
                passwordToggleBtn.innerHTML = showPassword
                    ? '<i data-lucide="eye-off" class="w-5 h-5" aria-hidden="true"></i>'
                    : '<i data-lucide="eye" class="w-5 h-5" aria-hidden="true"></i>';

                if (window.lucide) {
                    lucide.createIcons();
                }
            });
        }

        if (loginForm && loginSubmitBtn && loginSubmitLabel) {
            loginForm.addEventListener('submit', function () {
                loginSubmitBtn.disabled = true;
                loginSubmitLabel.textContent = 'Entrando...';
            });
        }
    </script>
</body>

</html>
