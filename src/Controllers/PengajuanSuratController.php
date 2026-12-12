<?php

require_once __DIR__ . '/../Models/PengajuanSurat.php';

class PengajuanSuratController
{
    private $db;
    private $model;

    public function __construct($db)
    {
        $this->db = $db;
        $this->model = new PengajuanSurat($this->db);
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
        $dataPengajuan = $this->model->all();
        include __DIR__ . '/../../views/PengajuanSurat/index.php';
    }

    public function create()
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty(trim($_POST['nama_pemohon'] ?? '')) || empty(trim($_POST['jenis_pengajuan'] ?? ''))) {
                $error = "Nama pemohon dan jenis pengajuan wajib diisi.";
            } elseif ($this->model->create($_POST)) {
                header('Location: ' . $this->redirectUrl('index.php?page=pengajuan'));
                exit;
            } else {
                $error = "Gagal menyimpan data pengajuan surat.";
            }
        }

        include __DIR__ . '/../../views/PengajuanSurat/create.php';
    }

    public function edit($id = null)
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $id = $id ?? ($_GET['id'] ?? null);

        if (!$id) {
            header('Location: ' . $this->redirectUrl('index.php?page=pengajuan'));
            exit;
        }

        $pengajuan = $this->model->find($id);
        if (!$pengajuan) {
            header('Location: ' . $this->redirectUrl('index.php?page=pengajuan'));
            exit;
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty(trim($_POST['nama_pemohon'] ?? '')) || empty(trim($_POST['jenis_pengajuan'] ?? ''))) {
                $error = "Nama pemohon dan jenis pengajuan wajib diisi.";
            } elseif ($this->model->update($id, $_POST)) {
                header('Location: ' . $this->redirectUrl('index.php?page=pengajuan'));
                exit;
            } else {
                $error = "Gagal memperbarui data pengajuan surat.";
            }
        }

        include __DIR__ . '/../../views/PengajuanSurat/edit.php';
    }

    public function show($id = null)
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $id = $id ?? ($_GET['id'] ?? null);

        if (!$id) {
            header('Location: ' . $this->redirectUrl('index.php?page=pengajuan'));
            exit;
        }

        $pengajuan = $this->model->find($id);
        if (!$pengajuan) {
            header('Location: ' . $this->redirectUrl('index.php?page=pengajuan'));
            exit;
        }

        include __DIR__ . '/../../views/PengajuanSurat/show.php';
    }

    public function delete($id = null)
    {
        $this->checkAuth();
        $id = $id ?? ($_GET['id'] ?? null);

        if ($id) {
            $this->model->delete($id);
        }

        header('Location: ' . $this->redirectUrl('index.php?page=pengajuan'));
        exit;
    }
}