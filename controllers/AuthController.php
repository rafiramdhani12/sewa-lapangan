<?php

class AuthController
{
    public static function login(PDO $pdo): void
    {
        $userModel = new User($pdo);
        $email     = trim($_POST['email'] ?? '');
        $password  = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            setFlash('error', 'Email dan password wajib diisi.');
            header('Location: index.php?action=login');
            exit;
        }

        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            setFlash('error', 'Email atau password salah.');
            header('Location: index.php?action=login');
            exit;
        }

        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];

        if ($user['role'] === 'admin') {
            header('Location: index.php?action=admin_dashboard');
        } else {
            header('Location: index.php?action=home');
        }
        exit;
    }

    public static function register(PDO $pdo): void
    {
        $userModel = new User($pdo);
        $username  = trim($_POST['username'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $password  = $_POST['password'] ?? '';
        $confirm   = $_POST['confirm_password'] ?? '';

        if (empty($username) || empty($email) || empty($password)) {
            setFlash('error', 'Semua field wajib diisi.');
            header('Location: index.php?action=register');
            exit;
        }

        if ($password !== $confirm) {
            setFlash('error', 'Konfirmasi password tidak cocok.');
            header('Location: index.php?action=register');
            exit;
        }

        if ($userModel->findByEmail($email)) {
            setFlash('error', 'Email sudah terdaftar.');
            header('Location: index.php?action=register');
            exit;
        }

        $userModel->create($username, $email, $password);
        setFlash('success', 'Registrasi berhasil! Silakan login.');
        header('Location: index.php?action=login');
        exit;
    }

    public static function logout(): void
    {
        session_destroy();
        header('Location: index.php?action=login');
        exit;
    }
}
