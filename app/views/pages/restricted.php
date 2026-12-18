<?php
declare(strict_types=1);

require dirname(__DIR__, 3) . '/app/bootstrap.php';

// 1. Bloqueia acesso se não estiver logado
if (empty($_SESSION['user_id'])) {
    header('Location: ' . route_url('login.php'));
    exit;
}

// 2. Se NÃO for administrador, redireciona para escala.php
if (empty($_SESSION['is_admin']) || (int)$_SESSION['is_admin'] === 0) {
    header('Location: ' . route_url('escala.php'));
    exit;
}

$isAdmin = ((int)$_SESSION['is_admin'] === 1);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?><!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel | Microgate IT Solutions</title>
    <link rel="shortcut icon" href="<?= htmlspecialchars(asset_url('img/ico.ico')) ?>" type="image/x-icon">
    <link rel="stylesheet" href="<?= htmlspecialchars(asset_url('css/output.css', true)) ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars(asset_url('css/style.css', true)) ?>">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="<?= htmlspecialchars(asset_url('js/app-routes.js')) ?>"></script>
    <script src="<?= htmlspecialchars(asset_url('js/theme.js', true)) ?>"></script>
    <script src="<?= htmlspecialchars(asset_url('js/components.js', true)) ?>" defer></script>
    <?php require APP_ROOT . '/components/google-analytics.php'; ?>
</head>

<body>
    <div class="content-wrapper">
            <?php require APP_ROOT . '/components/app_shell.php'; ?>

            <main class="page-main flex-1">
                <div class="max-w-site mx-auto px-4">

                    <?php
                        $pageTitle    = 'Painel';
                        $pageSubtitle = 'Bem-vindo, ' . ($_SESSION['full_name'] ?? $_SESSION['username']);
                        $backUrl      = '';
                        require APP_ROOT . '/components/page_header.php';
                    ?>

                    <!-- Cards de navegação rápida -->
                    <div class="dashboard-shortcuts">

                        <a href="<?= htmlspecialchars(route_url('km_report.php')) ?>" class="nav-card">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="icon bg-purple-500/15">
                                    <i data-lucide="gauge" class="w-6 h-6 md:w-5 md:h-5 text-purple-400"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-white font-semibold text-base md:text-sm truncate">Quilometragem</p>
                                    <p class="text-gray-400 text-xs hidden md:block">KM por técnico</p>
                                </div>
                            </div>
                            <i data-lucide="chevron-right" class="w-5 h-5 md:w-4 md:h-4 text-gray-500 flex-shrink-0 ml-2"></i>
                        </a>

                        <a href="<?= htmlspecialchars(route_url('gerenciamento_usuarios.php')) ?>" class="nav-card">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="icon bg-blue-500/15">
                                    <i data-lucide="users" class="w-6 h-6 md:w-5 md:h-5 text-blue-400"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-white font-semibold text-base md:text-sm truncate">Usuários</p>
                                    <p class="text-gray-400 text-xs hidden md:block">Gerenciamento</p>
                                </div>
                            </div>
                            <i data-lucide="chevron-right" class="w-5 h-5 md:w-4 md:h-4 text-gray-500 flex-shrink-0 ml-2"></i>
                        </a>

                        <?php if ($isAdmin): ?>
                        <a href="<?= htmlspecialchars(debug_url('test_location.php')) ?>" class="nav-card">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="icon bg-emerald-500/15">
                                    <i data-lucide="map-pinned" class="w-6 h-6 md:w-5 md:h-5 text-emerald-400"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-white font-semibold text-base md:text-sm truncate">Teste Localização</p>
                                    <p class="text-gray-400 text-xs hidden md:block">GPS no navegador</p>
                                </div>
                            </div>
                            <i data-lucide="chevron-right" class="w-5 h-5 md:w-4 md:h-4 text-gray-500 flex-shrink-0 ml-2"></i>
                        </a>
                        <?php endif; ?>

                        <?php if ($isAdmin): ?>
                        <a href="<?= htmlspecialchars(action_url('schedule/import_schedules.php')) ?>" class="nav-card">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="icon bg-green-500/15">
                                    <i data-lucide="upload" class="w-6 h-6 md:w-5 md:h-5 text-green-400"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-white font-semibold text-base md:text-sm truncate">Importar</p>
                                    <p class="text-gray-400 text-xs hidden md:block">Escala CSV</p>
                                </div>
                            </div>
                            <i data-lucide="chevron-right" class="w-5 h-5 md:w-4 md:h-4 text-gray-500 flex-shrink-0 ml-2"></i>
                        </a>

                        <a href="<?= htmlspecialchars(route_url('access_logs.php')) ?>" class="nav-card">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="icon bg-yellow-500/15">
                                    <i data-lucide="shield-check" class="w-6 h-6 md:w-5 md:h-5 text-yellow-400"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-white font-semibold text-base md:text-sm truncate">Logs</p>
                                    <p class="text-gray-400 text-xs hidden md:block">Auditoria</p>
                                </div>
                            </div>
                            <i data-lucide="chevron-right" class="w-5 h-5 md:w-4 md:h-4 text-gray-500 flex-shrink-0 ml-2"></i>
                        </a>
                        <?php endif; ?>

                    </div>

                    <!-- Calendário de escalas -->
                    <div class="dashboard-calendar bg-brand-dark border border-white/10 rounded-xl">

                        <!-- Header do calendário -->
                        <div class="dashboard-calendar-heading border-b border-white/10">
                            <div>
                                <h2 class="dashboard-calendar-title">
                                    Escala de Técnicos
                                </h2>
                                <p class="text-gray-400 text-sm md:text-xs mt-1">Clique em um dia para ver quem está disponível</p>
                            </div>
                            <div class="calendar-legend">
                                <span class="flex items-center gap-1.5">
                                    <span class="legend-swatch legend-swatch--green"></span>
                                    <span>Trabalhando</span>
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <span class="legend-swatch legend-swatch--blue"></span>
                                    <span>Sem agenda</span>
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <span class="legend-swatch legend-swatch--orange"></span>
                                    <span>Férias</span>
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <span class="legend-swatch legend-swatch--red"></span>
                                    <span>Feriado</span>
                                </span>
                            </div>
                        </div>

                        <!-- Abas de meses -->
                        <div class="dashboard-calendar-controls">
                            <div id="month-tab-wrap" class="flex gap-2 overflow-x-auto flex-wrap"></div>
                        </div>

                        <!-- Corpo do calendário -->
                        <div class="dashboard-calendar-body">
                            <div id="calendar-wrap"></div>
                        </div>

                    </div>

                </div>
            </main>
    </div>

    <script>
        window.IS_ADMIN   = <?= $isAdmin ? 'true' : 'false' ?>;
        window.CSRF_TOKEN = <?= json_encode($_SESSION['csrf_token'] ?? '') ?>;
    </script>
    <script src="<?= htmlspecialchars(asset_url('js/escala-admin.js', true)) ?>"></script>
</body>

</html>
