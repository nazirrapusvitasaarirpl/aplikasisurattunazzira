<?php

require_once __DIR__ . '/../Models/PegawaiTU.php';

class PegawaiTUController
{
    private $db;
    private $model;

    public function __construct($db)
    {
        $this->db = $db;
        $this->model = new PegawaiTU($this->db);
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
        $dataPegawai = $this->model->all();
        include __DIR__ . '/../../views/PegawaiTU/index.php';
    }

    public function create()
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty(trim($_POST['nama_pegawai'] ?? '')) || empty(trim($_POST['jabatan'] ?? ''))) {
                $error = "Nama pegawai dan jabatan wajib diisi.";
            } elseif ($this->model->create($_POST)) {
                header('Location: ' . $this->redirectUrl('index.php?page=pegawai'));
                exit;
            } else {
                $error = "Gagal menyimpan data pegawai TU.";
            }
        }

        include __DIR__ . '/../../views/PegawaiTU/create.php';
    }

    public function edit($id = null)
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $id = $id ?? ($_GET['id'] ?? null);

        if (!$id) {
            header('Location: ' . $this->redirectUrl('index.php?page=pegawai'));
            exit;
        }

        $pegawai = $this->model->find($id);
        if (!$pegawai) {
            header('Location: ' . $this->redirectUrl('index.php?page=pegawai'));
            exit;
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty(trim($_POST['nama_pegawai'] ?? '')) || empty(trim($_POST['jabatan'] ?? ''))) {
                $error = "Nama pegawai dan jabatan wajib diisi.";
            } elseif ($this->model->update($id, $_POST)) {
                header('Location: ' . $this->redirectUrl('index.php?page=pegawai'));
                exit;
            } else {
                $error = "Gagal memperbarui data pegawai TU.";
            }
        }

        include __DIR__ . '/../../views/PegawaiTU/edit.php';
    }

    public function show($id = null)
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $id = $id ?? ($_GET['id'] ?? null);

        if (!$id) {
            header('Location: ' . $this->redirectUrl('index.php?page=pegawai'));
            exit;
        }

        $pegawai = $this->model->find($id);
        if (!$pegawai) {
            header('Location: ' . $this->redirectUrl('index.php?page=pegawai'));
            exit;
        }

        include __DIR__ . '/../../views/PegawaiTU/show.php';
    }

    public function delete($id = null)
    {
        $this->checkAuth();
        $id = $id ?? ($_GET['id'] ?? null);

        if ($id) {
            $this->model->delete($id);
        }

        header('Location: ' . $this->redirectUrl('index.php?page=pegawai'));
        exit;
    }
}