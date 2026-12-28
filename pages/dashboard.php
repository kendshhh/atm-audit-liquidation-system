<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/footer.php';
requireLogin();
recalculateAllAccounts();

$accounts = fetchAccounts();
$accountCount = count($accounts);
$overall = [
    'balance' => 0, 'deposited' => 0, 'paid' => 0, 'withdrawn' => 0, 'total_minus' => 0, 'pending' => 0,
    'not_yet_paid' => 0, 'partially_paid' => 0, 'remaining_due' => 0, 'saved' => 0, 'borrowed' => 0, 'transferred' => 0,
];
foreach ($accounts as $account) {
    $accountStats = accountStats((int) $account['id']);
    foreach ($overall as $key => $value) {
        $overall[$key] += $accountStats[$key] ?? 0;
    }
}
$remainingPayments = $overall['remaining_due'];
$aiConfigured = appEnv('OPENAI_API_KEY') !== '';

renderHeader('Dashboard');
?>
<div class="dashboard-grid">
    <section class="glass-card hero-card">
        <div class="hero-heading">
            <div>
                <div class="eyebrow"><?= isAdmin() ? 'All-account summary' : 'Account summary' ?></div>
                <h2>Current combined balance</h2>
                <p class="hero-context"><?= isAdmin() ? e($accountCount . ' visible ATM account' . ($accountCount === 1 ? '' : 's')) : 'Totals for your assigned ATM account' ?></p>
            </div>
            <div class="hero-total"><?= money($overall['balance']) ?></div>
        </div>
        <div class="summary-grid dashboard-summary">
            <div><span>Total Deposits</span><strong><?= money($overall['deposited']) ?></strong></div>
            <div><span>Total Payments</span><strong><?= money($overall['paid']) ?></strong></div>
            <div><span>Transferred</span><strong><?= money($overall['transferred']) ?></strong></div>
        </div>
        <div class="summary-grid secondary-summary">
            <div><span>Total Withdrawals</span><strong><?= money($overall['withdrawn']) ?></strong></div>
            <div><span>Total Minus</span><strong><?= money($overall['total_minus']) ?></strong></div>
            <div><span>Remaining Payments</span><strong><?= money($remainingPayments) ?></strong></div>
            <div><span>Saved / Reserved</span><strong><?= money($overall['saved']) ?></strong></div>
            <div><span>Borrowed Minus</span><strong><?= money($overall['borrowed']) ?></strong></div>
        </div>
        <div class="quick-action-grid">
            <button class="btn btn-primary-soft" type="button" data-bs-toggle="modal" data-bs-target="#addDepositModal">
                <i class="bi bi-plus-circle"></i> Add Deposit
            </button>
            <a class="btn btn-soft" href="<?= pageUrl('allocations.php') ?>"><i class="bi bi-list-check"></i> Review Payables</a>
            <a class="btn btn-soft" href="<?= pageUrl('transfers.php') ?>"><i class="bi bi-arrow-left-right"></i> View Transfers</a>
        </div>
    </section>

    <section class="glass-card ai-assistant-card" aria-labelledby="aiAssistantTitle">
        <div class="eyebrow"><i class="bi bi-stars me-1"></i> OpenAI Assistant</div>
        <h2 id="aiAssistantTitle">Ask about your ledger</h2>
        <p class="text-muted">Get a short explanation of balances and ledger totals in your access scope.</p>
        <?php if ($aiConfigured): ?>
            <form id="aiAssistantForm" method="post" action="<?= e(actionUrl('ai_insight.php')) ?>">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <label class="form-label" for="aiQuestion">Question</label>
                <textarea class="form-control" id="aiQuestion" name="question" rows="4" maxlength="1000" placeholder="For example: How much is still unpaid?" required></textarea>
                <button class="btn btn-primary-soft w-100 mt-3" id="aiAskButton" type="submit">
                    <i class="bi bi-send me-1"></i> Ask assistant
                </button>
            </form>
            <div class="ai-answer-wrap mt-3 d-none" id="aiAnswerWrap">
                <div class="eyebrow">Assistant response</div>
                <div class="ai-answer" id="aiAnswer" aria-live="polite"></div>
            </div>
            <div class="small text-muted mt-3" id="aiAssistantStatus" role="status" aria-live="polite"></div>
            <p class="ai-disclosure mb-0">When you ask, your question and account balance and ledger summary totals are sent to OpenAI. Account names, notes, and individual ledger entries are not included. The assistant cannot change records.</p>
        <?php else: ?>
            <div class="empty-state ai-not-configured">
                <i class="bi bi-key"></i>
                <strong>Assistant setup needed</strong>
                <span>Add <code>OPENAI_API_KEY</code> to the server environment to enable questions. The key stays on the server.</span>
            </div>
            <p class="ai-disclosure mb-0">When enabled, your question and account balance and ledger summary totals will be sent to OpenAI. Account names, notes, and individual ledger entries will not be included.</p>
        <?php endif; ?>
    </section>
</div>

<section class="glass-card overview-ledger" aria-labelledby="accountOverviewTitle">
    <div class="section-title-row">
        <div>
            <div class="eyebrow">Account comparison</div>
            <h2 id="accountOverviewTitle">Money movement by account</h2>
            <p>Deposits, payments, transfers and current balances in your access scope.</p>
        </div>
        <span class="scope-count"><?= e($accountCount . ' account' . ($accountCount === 1 ? '' : 's')) ?></span>
    </div>
    <div class="table-responsive">
        <table class="table soft-table account-compare-table">
            <thead><tr><th>ATM account</th><th>Current balance</th><th>Deposits</th><th>Payments</th><th>Transferred</th><th>Remaining due</th><th>Reconciliation</th><th>Review</th></tr></thead>
            <tbody>
            <?php foreach ($accounts as $account): $s = accountStats((int) $account['id']); $recon = reconciliationSummary((int) $account['id']); ?>
                <tr>
                    <td class="account-cell">
                        <div class="account-cell-inner">
                            <span class="account-mark"><i class="bi bi-bank"></i></span>
                            <div><strong><?= e($account['account_name']) ?></strong><small><?= isAdmin() ? 'Account record' : 'Your assigned account' ?></small></div>
                        </div>
                    </td>
                    <td><span class="account-balance"><?= money($s['balance']) ?></span></td>
                    <td><?= money($s['deposited']) ?></td>
                    <td><?= money($s['paid']) ?></td>
                    <td><?= money($s['transferred']) ?></td>
                    <td><?= money($s['remaining_due']) ?></td>
                    <td>
                        <?php if ($recon['has_record']): ?>
                            <span class="status-pill <?= $recon['label'] === 'Balanced' ? 'status-balanced' : 'status-needs-review' ?>"><?= e($recon['label']) ?></span>
                        <?php else: ?>
                            <span class="text-muted">No record</span>
                        <?php endif; ?>
                    </td>
                    <td><div class="account-actions"><a class="btn btn-soft" href="<?= pageUrl('accounts.php') ?>">Open</a></div></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$accounts): ?><tr><td colspan="8"><div class="empty-state">No ATM accounts are available in your scope.</div></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/partials/deposit_modal.php'; ?>

<?php if (($_GET['open_deposit'] ?? '') === '1'): ?>
<script nonce="<?= e(CSP_NONCE) ?>">window.openDepositModal = true;</script>
<?php endif; ?>
<?php renderFooter(); ?>
