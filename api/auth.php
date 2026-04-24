<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/session.php';

$action = $_POST['action'] ?? '';

try {
    $db = getDB();
    requireCsrfOrFail();

    if ($action === 'register') {
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($name === '' || $email === '' || $password === '') {
            throw new RuntimeException('All fields are required.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Please enter a valid email address.');
        }
        if ($password !== $confirmPassword) {
            throw new RuntimeException('Passwords do not match.');
        }

        $existsStmt = $db->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $existsStmt->execute(['email' => $email]);
        if ($existsStmt->fetch()) {
            throw new RuntimeException('Email already registered.');
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $insertStmt = $db->prepare('INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)');
        $insertStmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => $hash,
            'role' => 'customer',
        ]);

        setFlash('success', 'Registration successful. Please login.');
        redirect('/glowra-beauty/login.php');
    }

    if ($action === 'login') {
        $_SESSION['login_attempts'] = (int) ($_SESSION['login_attempts'] ?? 0);
        if ($_SESSION['login_attempts'] >= 5) {
            throw new RuntimeException('Too many failed attempts. Please wait and try later.');
        }

        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            throw new RuntimeException('Email and password are required.');
        }

        $stmt = $db->prepare('SELECT id, name, email, password, role FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, (string) $user['password'])) {
            $_SESSION['login_attempts']++;
            throw new RuntimeException('Invalid email or password.');
        }

        $_SESSION['login_attempts'] = 0;
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['name'] = (string) $user['name'];
        $_SESSION['email'] = (string) $user['email'];
        $_SESSION['role'] = (string) $user['role'];

        redirect('/glowra-beauty/index.php');
    }

    throw new RuntimeException('Invalid auth action.');
} catch (Throwable $e) {
    setFlash('error', $e->getMessage());
    if ($action === 'register') {
        redirect('/glowra-beauty/register.php');
    }
    redirect('/glowra-beauty/login.php');
}
