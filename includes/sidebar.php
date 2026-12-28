<?php
$current = basename($_SERVER['SCRIPT_NAME']);
$groups = [
    ['Overview', [
        ['dashboard.php', 'bi-grid-1x2-fill', 'Dashboard'],
        ['accounts.php', 'bi-wallet2', 'Accounts'],
    ]],
    ['Money movement', [
        ['deposits.php', 'bi-plus-circle', 'Deposits'],
        ['allocations.php', 'bi-list-check', 'Payables'],
        ['transactions.php', 'bi-receipt', 'Transactions'],
        ['transfers.php', 'bi-arrow-left-right', 'Transfers'],
    ]],
    ['Audit', [
        ['reports.php', 'bi-file-earmark-bar-graph', 'Reports'],
        ['reconciliation.php', 'bi-calculator', 'Reconciliation'],
        ['settings.php', 'bi-gear', 'Settings'],
    ]],
];
?>
<aside class="sidebar" id="sidebar" aria-label="Main navigation">
    <button class="sidebar-edge-toggle d-none d-lg-inline-flex" id="sidebarCollapseToggle" type="button" aria-label="Collapse navigation" title="Collapse navigation">
        <i class="bi bi-chevron-left"></i>
    </button>
    <div class="brand-block">
        <div class="brand-icon"><i class="bi bi-bank2"></i></div>
        <div>
            <div class="brand-title">VaultLedger</div>
            <div class="brand-subtitle">ATM Audit &amp; Liquidation</div>
        </div>
    </div>
    <nav class="side-nav">
        <?php foreach ($groups as [$groupLabel, $items]): ?>
            <div class="nav-group-label"><?= e($groupLabel) ?></div>
            <?php foreach ($items as [$file, $icon, $label]): ?>
                <a class="nav-link <?= $current === $file ? 'active' : '' ?>" href="<?= pageUrl($file) ?>" aria-label="<?= e($label) ?>" title="<?= e($label) ?>">
                    <i class="bi <?= e($icon) ?>"></i><span><?= e($label) ?></span>
                </a>
            <?php endforeach; ?>
        <?php endforeach; ?>
        <div class="nav-group-label">Account</div>
        <a class="nav-link" href="<?= e(BASE_URL . '/auth/change_password.php') ?>" aria-label="Change Password" title="Change Password">
            <i class="bi bi-key-fill"></i><span>Change Password</span>
        </a>
    </nav>
    <form method="post" action="<?= e(BASE_URL . '/auth/logout.php') ?>" class="logout-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <button class="nav-link logout-link" type="submit" aria-label="Log out" title="Log out">
            <i class="bi bi-box-arrow-right"></i><span>Logout</span>
        </button>
    </form>
</aside>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>
