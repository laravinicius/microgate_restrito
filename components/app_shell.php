<?php
$activePage = basename($_SERVER['SCRIPT_NAME'] ?? '');
$menuItems = isAdmin()
    ? [
        'restricted.php' => 'Painel',
        'km_report.php' => 'Quilometragem',
        'gerenciamento_usuarios.php' => 'Usuários',
    ]
    : ['escala.php' => 'Escala Técnica', 'historico.php' => 'Histórico'];

if (isSuperAdmin()) {
    $menuItems['access_logs.php'] = 'Logs de Acesso';
}

if (!isAdmin() && hasFuelAccess()) {
    $menuItems['quilometragem.php'] = 'Quilometragem';
    $menuItems['abastecimento.php'] = 'Abastecimento';
}
?>
<div class="workspace-bar">
    <button type="button" id="workspace-menu" class="workspace-menu-button" aria-label="Abrir menu"
        aria-controls="workspace-sidebar" aria-expanded="false" hidden>
        <span class="workspace-menu-icon" aria-hidden="true"></span>
    </button>
    <strong class="workspace-mobile-title">Restrito</strong>
    <?php require APP_ROOT . '/components/theme_picker.php'; ?>
</div>

<aside id="workspace-sidebar" class="workspace-sidebar">
    <a class="workspace-brand" href="<?= htmlspecialchars(route_url('index.php')) ?>">
        <span class="microgate-logo" role="img" aria-label="Microgate IT Solutions"></span>
        <strong>Restrito</strong>
    </a>
    <nav class="workspace-nav" aria-label="Navegação principal">
        <?php foreach ($menuItems as $page => $label): ?>
            <a href="<?= htmlspecialchars(route_url($page)) ?>"<?= $page === $activePage ? ' aria-current="page"' : '' ?>>
                <?= htmlspecialchars($label) ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="workspace-account">
        <p><?= htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username'] ?? '') ?></p>
        <a href="<?= htmlspecialchars(route_url('logout.php')) ?>">Sair</a>
    </div>
</aside>
<div class="workspace-scrim" hidden></div>
