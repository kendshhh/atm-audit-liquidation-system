<?php
require_once __DIR__ . '/../config/database.php';
requireLogin();

if (!isAdmin()) {
    flash('error', 'Admin access is required.');
    redirect(pageUrl('settings.php'));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validateCsrf($_POST['csrf_token'] ?? null)) {
    flash('error', 'Invalid user creation request.');
    redirect(pageUrl('settings.php'));
}

$fullNameInput = $_POST['full_name'] ?? '';
$usernameInput = $_POST['username'] ?? '';
$passwordInput = $_POST['initial_password'] ?? '';
$fullName = is_string($fullNameInput) ? trim($fullNameInput) : '';
$username = is_string($usernameInput) ? trim($usernameInput) : '';
$initialPassword = is_string($passwordInput) ? $passwordInput : '';
$accountId = (int) ($_POST['account_id'] ?? 0);

if (strlen($fullName) < 2 || strlen($fullName) > 120) {
    flash('error', 'Enter a name between 2 and 120 characters.');
    redirect(pageUrl('settings.php'));
}
if (preg_match('/^[A-Za-z0-9._-]{3,60}$/', $username) !== 1) {
    flash('error', 'Use a username with 3 to 60 letters, numbers, periods, underscores, or hyphens.');
    redirect(pageUrl('settings.php'));
}
if (strlen($initialPassword) < 12 || strlen($initialPassword) > 256) {
    flash('error', 'Set a temporary password between 12 and 256 characters.');
    redirect(pageUrl('settings.php'));
}
if (isKnownDemoCredential($username, $initialPassword)) {
    flash('error', 'Do not assign a published demo password to a production user.');
    redirect(pageUrl('settings.php'));
}
if (!findAccount($accountId, false)) {
    flash('error', 'Choose a valid ATM account.');
    redirect(pageUrl('settings.php'));
}

$existingUser = db()->prepare('SELECT id FROM users WHERE LOWER(username) = LOWER(:username) LIMIT 1');
$existingUser->execute(['username' => $username]);
if ($existingUser->fetch()) {
    flash('error', 'That username is already in use.');
    redirect(pageUrl('settings.php'));
}

try {
    $stmt = db()->prepare(
        'INSERT INTO users (full_name, username, password, role, account_id, must_change_password, deleted_at)
         VALUES (:full_name, :username, :password, \'User\', :account_id, 1, NULL)'
    );
    $stmt->execute([
        'full_name' => $fullName,
        'username' => $username,
        'password' => password_hash($initialPassword, PASSWORD_DEFAULT),
        'account_id' => $accountId,
    ]);
    $newUserId = (int) db()->lastInsertId();
    addAudit('CREATE_USER', 'users', $newUserId, null, [
        'full_name' => $fullName,
        'username' => $username,
        'role' => 'User',
        'account_id' => $accountId,
    ]);
} catch (PDOException $e) {
    error_log('User creation failed: ' . $e->getMessage());
    flash('error', 'Unable to create that user. Check the username and try again.');
    redirect(pageUrl('settings.php'));
}

flash('success', 'User created. They must change the temporary password at first sign-in.');
redirect(pageUrl('settings.php'));
