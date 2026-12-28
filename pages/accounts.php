<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/footer.php';
requireLogin();
recalculateAllAccounts();

$accounts = fetchAccounts();
renderHeader('Accounts');
?>
<div class="page-actions">
    <a class="btn btn-primary-soft" href="<?= pageUrl('transfers.php') ?>"><i class="bi bi-arrow-left-right"></i> Make Transfer</a>
    <a class="btn btn-soft" href="<?= pageUrl('deposits.php') ?>"><i class="bi bi-plus-circle"></i> View Deposits</a>
</div>
<section class="glass-card account-comparison" aria-labelledby="accountComparisonTitle">
    <div class="section-title-row">
        <div>
            <div class="eyebrow">Account comparison</div>
            <h2 id="accountComparisonTitle">Balances and money movement</h2>
            <p>Compare deposits, payments and transfers across the accounts available to you.</p>
        </div>
        <span class="scope-count"><?= e(count($accounts) . ' account' . (count($accounts) === 1 ? '' : 's')) ?></span>
    </div>
    <div class="table-responsive">
        <table class="table soft-table account-compare-table">
            <thead><tr><th>ATM account</th><th>Current balance</th><th>Deposits</th><th>Payments</th><th>Transferred</th><th>Remaining due</th><th>Latest reconciliation</th><th>Open records</th></tr></thead>
            <tbody>
            <?php foreach ($accounts as $account): $s = accountStats((int) $account['id']); $summary = reconciliationSummary((int) $account['id']); ?>
                <tr>
                    <td class="account-cell">
                        <div class="account-cell-inner">
                            <span class="account-mark"><i class="bi bi-bank"></i></span>
                            <div>
                                <strong><?= e($account['account_name']) ?></strong>
                                <small><?= isAdmin() ? 'Available for comparison' : 'Assigned to your profile' ?></small>
                            </div>
                        </div>
                    </td>
                    <td><span class="account-balance"><?= money($s['balance']) ?></span></td>
                    <td><?= money($s['deposited']) ?></td>
                    <td><?= money($s['paid']) ?></td>
                    <td><?= money($s['transferred']) ?></td>
                    <td><?= money($s['remaining_due']) ?></td>
                    <td>
                        <?php if ($summary['has_record']): ?>
                            <span class="status-pill <?= $summary['label'] === 'Balanced' ? 'status-balanced' : 'status-needs-review' ?>"><?= e($summary['label']) ?></span>
                            <small class="d-block text-muted mt-1"><?= e($summary['reconciliation_date']) ?> · Difference <?= money($summary['difference']) ?></small>
                        <?php else: ?>
                            <span class="text-muted">No reconciliation yet</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="account-actions">
                            <a class="btn btn-soft" href="<?= pageUrl('deposits.php?account_id=' . (int) $account['id']) ?>">Deposits</a>
                            <a class="btn btn-soft" href="<?= pageUrl('allocations.php?account_id=' . (int) $account['id']) ?>">Payables</a>
                            <a class="btn btn-soft" href="<?= pageUrl('reconciliation.php?account_id=' . (int) $account['id']) ?>">Reconcile</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$accounts): ?><tr><td colspan="8"><div class="empty-state">No ATM accounts are available in your scope.</div></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php renderFooter(); ?>
