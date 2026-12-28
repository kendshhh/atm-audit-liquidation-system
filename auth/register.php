<?php
require_once __DIR__ . '/../config/database.php';
flash('warning', 'Account creation is disabled. Ask your administrator to create an account.');
redirect(BASE_URL . '/auth/login.php');
