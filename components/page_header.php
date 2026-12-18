<?php
/**
 * components/page_header.php
 * Cabeçalho padrão de página — título, subtítulo e botão voltar.
 *
 * Variáveis esperadas (definidas antes do include):
 *   $pageTitle    string  — Título principal (obrigatório)
 *   $pageSubtitle string  — Subtítulo/descrição (opcional, padrão '')
 *   $backUrl      string  — URL do botão "Voltar" (opcional, padrão '' = sem botão voltar)
 *   $backLabel    string  — Texto do botão voltar (opcional, padrão 'Voltar ao Painel')
 */

$pageTitle    = $pageTitle    ?? '';
$pageSubtitle = $pageSubtitle ?? '';
$backUrl      = $backUrl      ?? '';
$backLabel    = $backLabel    ?? 'Voltar ao Painel';
?>
<div class="page-header">
    <div>
        <h1 class="page-title"><?= htmlspecialchars($pageTitle) ?></h1>
        <?php if ($pageSubtitle): ?>
            <p class="text-gray-400"><?= htmlspecialchars($pageSubtitle) ?></p>
        <?php endif; ?>
    </div>
    <?php if ($backUrl): ?>
        <div class="page-header-actions">
            <a href="<?= htmlspecialchars($backUrl) ?>"
               class="btn-back">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <?= htmlspecialchars($backLabel) ?>
            </a>
        </div>
    <?php endif; ?>
</div>
