<?php

require_once __DIR__ . '/../Models/User.php';

class AuthController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    private function redirectUrl($path)
    {
        if (function_exists('base_url')) {
            return base_url($path);
        }
        return ltrim($path, '/');
    }

    public function login()
    {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $loginInput = trim($_POST['username'] ?? $_POST['email'] ?? '');
            $password   = $_POST['password'] ?? '';

            $m = new User($this->db);
            $u = $m->findByUsername($loginInput);

            if ($u && password_verify($password, $u['password'])) {
                unset($u['password']);
                $_SESSION['user'] = $u;
                header('Location: ' . $this->redirectUrl('index.php?page=dashboard'));
                exit;
            }

            $error = "Username / Password salah!";
        }

        include __DIR__ . '/../../views/Auth/login.php';
    }

    public function register()
    {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $m = new User($this->db);
            $username = trim($_POST['username'] ?? $_POST['email'] ?? '');

            if ($username !== '' && $m->findByUsername($username)) {
                $error = "Username sudah terdaftar!";
            } else {
                $m->create($_POST);
                header('Location: ' . $this->redirectUrl('index.php?page=login'));
                exit;
            }
        }

        include __DIR__ . '/../../views/Auth/register.php';
    }

    public function logout()
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        header('Location: ' . $this->redirectUrl('index.php?page=landing'));
        exit;
    }

    public function index()
    {
        $this->login();
    }
}