<?php
require_once __DIR__ . '/../config/database.php';
requireLogin(true);

$user = currentUser();
if (!$user) {
    redirect(BASE_URL . '/auth/login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrf($_POST['csrf_token'] ?? null)) {
        flash('error', 'Invalid password change request. Please try again.');
        redirect(BASE_URL . '/auth/change_password.php');
    }

    $currentPasswordInput = $_POST['current_password'] ?? '';
    $newPasswordInput = $_POST['new_password'] ?? '';
    $confirmPasswordInput = $_POST['confirm_password'] ?? '';
    $currentPassword = is_string($currentPasswordInput) ? $currentPasswordInput : '';
    $newPassword = is_string($newPasswordInput) ? $newPasswordInput : '';
    $confirmPassword = is_string($confirmPasswordInput) ? $confirmPasswordInput : '';

    if (strlen($newPassword) < 12 || strlen($newPassword) > 256) {
        flash('error', 'Use a new password between 12 and 256 characters.');
        redirect(BASE_URL . '/auth/change_password.php');
    }
    if (!hash_equals($newPassword, $confirmPassword)) {
        flash('error', 'The new password and confirmation do not match.');
        redirect(BASE_URL . '/auth/change_password.php');
    }
    if (isKnownDemoCredential((string) $user['username'], $newPassword)) {
        flash('error', 'Choose a password that is not one of the published demo passwords.');
        redirect(BASE_URL . '/auth/change_password.php');
    }

    $stmt = db()->prepare(
        'SELECT password FROM users WHERE id = :id AND deleted_at IS NULL LIMIT 1'
    );
    $stmt->execute(['id' => (int) $user['id']]);
    $storedPassword = $stmt->fetchColumn();
    if (!is_string($storedPassword) || !password_verify($currentPassword, $storedPassword)) {
        flash('error', 'Current password is incorrect.');
        redirect(BASE_URL . '/auth/change_password.php');
    }
    if (password_verify($newPassword, $storedPassword)) {
        flash('error', 'Choose a new password that differs from the current one.');
        redirect(BASE_URL . '/auth/change_password.php');
    }

    db()->prepare(
        'UPDATE users SET password = :password, must_change_password = 0 WHERE id = :id'
    )->execute([
        'password' => password_hash($newPassword, PASSWORD_DEFAULT),
        'id' => (int) $user['id'],
    ]);
    addAudit('CHANGE_PASSWORD', 'users', (int) $user['id'], null, ['username' => $user['username']]);

    $user['must_change_password'] = 0;
    loginUser($user, false);
    flash('success', 'Password updated.');
    redirect(pageUrl('dashboard.php'));
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/footer.php';
renderHeader('Change Password');
?>
<div class="glass-card">
    <h2>Change Password</h2>
    <?php if (!empty($user['must_change_password'])): ?>
        <p class="text-muted">Set a new password before continuing to the ATM audit system.</p>
    <?php else: ?>
        <p class="text-muted">Use a unique password with at least 12 characters.</p>
    <?php endif; ?>
    <form method="post" action="<?= e(BASE_URL . '/auth/change_password.php') ?>" class="row g-3">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div class="col-12 col-lg-6">
            <label class="form-label" for="currentPassword">Current password</label>
            <input class="form-control" id="currentPassword" name="current_password" type="password" maxlength="256" autocomplete="current-password" required>
        </div>
        <div class="col-12 col-lg-6"></div>
        <div class="col-12 col-lg-6">
            <label class="form-label" for="newPassword">New password</label>
            <input class="form-control" id="newPassword" name="new_password" type="password" minlength="12" maxlength="256" autocomplete="new-password" required>
        </div>
        <div class="col-12 col-lg-6">
            <label class="form-label" for="confirmPassword">Confirm new password</label>
            <input class="form-control" id="confirmPassword" name="confirm_password" type="password" minlength="12" maxlength="256" autocomplete="new-password" required>
        </div>
        <div class="col-12">
            <button class="btn btn-primary-soft" type="submit">Update Password</button>
        </div>
    </form>
</div>
<?php renderFooter(); ?>
