CREATE DATABASE IF NOT EXISTS atm_audit_liquidation CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE atm_audit_liquidation;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    username VARCHAR(60) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('Admin', 'User') NOT NULL DEFAULT 'User',
    account_id INT NULL,
    must_change_password TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at DATETIME NULL,
    INDEX idx_users_account (account_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    account_name VARCHAR(160) NOT NULL UNIQUE,
    current_balance DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at DATETIME NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS deposits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT NOT NULL,
    deposit_date DATE NOT NULL,
    total_amount DECIMAL(15,2) NOT NULL,
    notes TEXT NULL,
    created_by INT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at DATETIME NULL,
    CONSTRAINT fk_deposits_account FOREIGN KEY (account_id) REFERENCES accounts(id),
    CONSTRAINT fk_deposits_user FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_deposits_account_date (account_id, deposit_date)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS allocations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    deposit_id INT NULL,
    account_id INT NOT NULL,
    purpose VARCHAR(180) NOT NULL,
    category VARCHAR(100) NOT NULL,
    allocated_amount DECIMAL(15,2) NOT NULL,
    amount_paid DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    remaining_amount DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    status ENUM('Paid', 'Pending', 'Not Yet Paid', 'Partially Paid', 'Saved', 'Transferred', 'Borrowed', 'Withdrawn') NOT NULL DEFAULT 'Not Yet Paid',
    notes TEXT NULL,
    related_transfer_id INT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL,
    deleted_at DATETIME NULL,
    CONSTRAINT fk_allocations_deposit FOREIGN KEY (deposit_id) REFERENCES deposits(id),
    CONSTRAINT fk_allocations_account FOREIGN KEY (account_id) REFERENCES accounts(id),
    INDEX idx_allocations_account_status (account_id, status),
    INDEX idx_allocations_category (category)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS transfers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    from_account_id INT NOT NULL,
    to_account_id INT NULL,
    transfer_date DATE NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    notes TEXT NULL,
    created_by INT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at DATETIME NULL,
    CONSTRAINT fk_transfers_from FOREIGN KEY (from_account_id) REFERENCES accounts(id),
    CONSTRAINT fk_transfers_to FOREIGN KEY (to_account_id) REFERENCES accounts(id),
    CONSTRAINT fk_transfers_user FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_transfers_date (transfer_date)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT NOT NULL,
    transaction_date DATE NOT NULL,
    transaction_type ENUM('Deposit', 'Payment', 'Withdrawal', 'Transfer In', 'Transfer Out', 'Borrowed', 'Adjustment') NOT NULL,
    category VARCHAR(100) NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    description TEXT NULL,
    status VARCHAR(50) NOT NULL,
    running_balance DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    related_allocation_id INT NULL,
    related_deposit_id INT NULL,
    related_transfer_id INT NULL,
    created_by INT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at DATETIME NULL,
    CONSTRAINT fk_transactions_account FOREIGN KEY (account_id) REFERENCES accounts(id),
    CONSTRAINT fk_transactions_allocation FOREIGN KEY (related_allocation_id) REFERENCES allocations(id),
    CONSTRAINT fk_transactions_deposit FOREIGN KEY (related_deposit_id) REFERENCES deposits(id),
    CONSTRAINT fk_transactions_transfer FOREIGN KEY (related_transfer_id) REFERENCES transfers(id),
    CONSTRAINT fk_transactions_user FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_transactions_account_date (account_id, transaction_date),
    INDEX idx_transactions_type (transaction_type)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    action VARCHAR(80) NOT NULL,
    table_name VARCHAR(80) NOT NULL,
    record_id INT NULL,
    old_value LONGTEXT NULL,
    new_value LONGTEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_audit_user FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX idx_audit_created (created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reconciliations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT NOT NULL,
    reconciliation_date DATE NOT NULL,
    system_balance DECIMAL(15,2) NOT NULL,
    actual_atm_balance DECIMAL(15,2) NOT NULL,
    difference DECIMAL(15,2) NOT NULL,
    notes TEXT NULL,
    created_by INT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at DATETIME NULL,
    CONSTRAINT fk_reconciliations_account FOREIGN KEY (account_id) REFERENCES accounts(id),
    CONSTRAINT fk_reconciliations_user FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS php_sessions (
    id VARCHAR(128) NOT NULL PRIMARY KEY,
    session_data MEDIUMTEXT NOT NULL,
    expires_at DATETIME NOT NULL,
    INDEX idx_php_sessions_expires (expires_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS login_attempts (
    username_hash CHAR(64) NOT NULL,
    ip_hash CHAR(64) NOT NULL,
    failed_count TINYINT UNSIGNED NOT NULL DEFAULT 0,
    window_started_at DATETIME NOT NULL,
    blocked_until DATETIME NULL,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (username_hash, ip_hash),
    INDEX idx_login_attempts_blocked_until (blocked_until)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ai_usage_limits (
    user_id INT NOT NULL PRIMARY KEY,
    request_count TINYINT UNSIGNED NOT NULL DEFAULT 0,
    window_started_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Schema only. The application creates the local development demo users or a one-time production admin.
