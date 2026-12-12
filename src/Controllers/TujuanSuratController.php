<?php

require_once __DIR__ . '/../Models/TujuanSurat.php';

class TujuanSuratController
{
    private $db;
    private $model;

    public function __construct($db)
    {
        $this->db = $db;
        $this->model = new TujuanSurat($this->db);
    }

    private function redirectUrl($path)
    {
        if (function_exists('base_url')) {
            return base_url($path);
        }
        return ltrim($path, '/');
    }

    private function checkAuth()
    {
        if (empty($_SESSION['user'])) {
            header('Location: ' . $this->redirectUrl('index.php?page=login'));
            exit;
        }
    }

    public function index()
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $dataTujuan = $this->model->all();
        include __DIR__ . '/../../views/TujuanSurat/index.php';
    }

    public function create()
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty(trim($_POST['nama_tujuan'] ?? ''))) {
                $error = "Nama tujuan surat wajib diisi.";
            } elseif ($this->model->create($_POST)) {
                header('Location: ' . $this->redirectUrl('index.php?page=tujuan'));
                exit;
            } else {
                $error = "Gagal menyimpan data tujuan surat.";
            }
        }

        include __DIR__ . '/../../views/TujuanSurat/create.php';
    }

    public function edit($id = null)
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $id = $id ?? ($_GET['id'] ?? null);

        if (!$id) {
            header('Location: ' . $this->redirectUrl('index.php?page=tujuan'));
            exit;
        }

        $tujuan = $this->model->find($id);
        if (!$tujuan) {
            header('Location: ' . $this->redirectUrl('index.php?page=tujuan'));
            exit;
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty(trim($_POST['nama_tujuan'] ?? ''))) {
                $error = "Nama tujuan surat wajib diisi.";
            } elseif ($this->model->update($id, $_POST)) {
                header('Location: ' . $this->redirectUrl('index.php?page=tujuan'));
                exit;
            } else {
                $error = "Gagal memperbarui data tujuan surat.";
            }
        }

        include __DIR__ . '/../../views/TujuanSurat/edit.php';
    }

    public function show($id = null)
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $id = $id ?? ($_GET['id'] ?? null);

        if (!$id) {
            header('Location: ' . $this->redirectUrl('index.php?page=tujuan'));
            exit;
        }

        $tujuan = $this->model->find($id);
        if (!$tujuan) {
            header('Location: ' . $this->redirectUrl('index.php?page=tujuan'));
            exit;
        }

        include __DIR__ . '/../../views/TujuanSurat/show.php';
    }

    public function delete($id = null)
    {
        $this->checkAuth();
        $id = $id ?? ($_GET['id'] ?? null);

        if ($id) {
            $this->model->delete($id);
        }

        header('Location: ' . $this->redirectUrl('index.php?page=tujuan'));
        exit;
    }
}