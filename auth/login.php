<?php
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && currentUser()) {
    if (!empty(currentUser()['must_change_password'])) {
        redirect(BASE_URL . '/auth/change_password.php');
    }
    redirect(BASE_URL . '/pages/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrf($_POST['csrf_token'] ?? null)) {
        flash('error', 'Invalid security token. Please try again.');
        redirect(BASE_URL . '/auth/login.php');
    }

    $usernameInput = $_POST['username'] ?? '';
    $passwordInput = $_POST['password'] ?? '';
    $username = is_string($usernameInput) ? trim($usernameInput) : '';
    $password = is_string($passwordInput) ? $passwordInput : '';

    if (isLoginThrottled($username)) {
        flash('error', 'Too many sign-in attempts. Try again in 15 minutes.');
        redirect(BASE_URL . '/auth/login.php');
    }

    $user = null;
    if ($username !== '' && strlen($username) <= 60 && strlen($password) <= 1024) {
        $stmt = db()->prepare(
            'SELECT * FROM users WHERE LOWER(username) = LOWER(:username) AND deleted_at IS NULL LIMIT 1'
        );
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();
    }

    $passwordValid = $user && password_verify($password, (string) $user['password']);

    if ($user && $passwordValid) {
        $mustChangePassword = !empty($user['must_change_password']) || isKnownDemoCredential($username, $password);
        if ($mustChangePassword) {
            db()->prepare('UPDATE users SET must_change_password = 1 WHERE id = :id')
                ->execute(['id' => (int) $user['id']]);
        } elseif (password_needs_rehash((string) $user['password'], PASSWORD_DEFAULT)) {
            db()->prepare('UPDATE users SET password = :password WHERE id = :id')
                ->execute([
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'id' => (int) $user['id'],
                ]);
        }

        clearFailedLogins($username);
        loginUser($user, $mustChangePassword);
        addAudit('LOGIN', 'users', (int) $user['id'], null, ['username' => $user['username']]);
        redirect($mustChangePassword
            ? BASE_URL . '/auth/change_password.php'
            : BASE_URL . '/pages/dashboard.php');
    }

    recordFailedLogin($username);
    flash('error', 'Incorrect username or password.');
    redirect(BASE_URL . '/auth/login.php');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in | <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= asset('css/style.css') ?>" rel="stylesheet">
</head>
<body class="auth-page">
<main class="auth-wrap">
    <section class="auth-card glass-card">
        <div class="brand-icon mx-auto mb-3"><i class="bi bi-bank2"></i></div>
        <div class="eyebrow">ATM Audit &amp; Liquidation</div>
        <h1>VaultLedger</h1>
        <p class="text-muted">Sign in to review account balances, deposits, payments, and transfers.</p>
        <?php foreach (['success' => 'success', 'error' => 'danger'] as $key => $class): ?>
            <?php if ($message = getFlash($key)): ?>
                <div class="alert alert-<?= $class ?>"><?= e($message) ?></div>
            <?php endif; ?>
        <?php endforeach; ?>
        <form method="post" class="mt-4">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <div class="form-floating mb-3">
                <input class="form-control" id="username" name="username" placeholder="Username" maxlength="60" autocomplete="username" required autofocus>
                <label for="username">Username</label>
            </div>
            <div class="form-floating mb-3">
                <input class="form-control" id="password" name="password" type="password" placeholder="Password" maxlength="1024" autocomplete="current-password" required>
                <label for="password">Password</label>
            </div>
            <button class="btn btn-primary-soft w-100" type="submit">Login</button>
        </form>
    </section>
</main>
</body>
</html>
