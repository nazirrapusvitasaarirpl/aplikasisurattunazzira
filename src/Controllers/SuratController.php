<?php

require_once __DIR__ . '/../Models/Surat.php';

class SuratController
{
    private $db;
    private $model;

    public function __construct($db)
    {
        $this->db = $db;
        $this->model = new Surat($this->db);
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
        $dataSurat = $this->model->all();
        include __DIR__ . '/../../views/Surat/index.php';
    }

    public function create()
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty(trim($_POST['nomor_surat'] ?? '')) || empty(trim($_POST['perihal'] ?? ''))) {
                $error = "Nomor surat dan perihal wajib diisi.";
            } elseif ($this->model->create($_POST)) {
                header('Location: ' . $this->redirectUrl('index.php?page=surat'));
                exit;
            } else {
                $error = "Gagal menyimpan data surat.";
            }
        }

        $tujuanList  = $this->model->getTujuanList();
        $pegawaiList = $this->model->getPegawaiList();
        include __DIR__ . '/../../views/Surat/create.php';
    }

    public function edit($id = null)
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $id = $id ?? ($_GET['id'] ?? null);

        if (!$id) {
            header('Location: ' . $this->redirectUrl('index.php?page=surat'));
            exit;
        }

        $surat = $this->model->find($id);
        if (!$surat) {
            header('Location: ' . $this->redirectUrl('index.php?page=surat'));
            exit;
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty(trim($_POST['nomor_surat'] ?? '')) || empty(trim($_POST['perihal'] ?? ''))) {
                $error = "Nomor surat dan perihal wajib diisi.";
            } elseif ($this->model->update($id, $_POST)) {
                header('Location: ' . $this->redirectUrl('index.php?page=surat'));
                exit;
            } else {
                $error = "Gagal memperbarui data surat.";
            }
        }

        $tujuanList  = $this->model->getTujuanList();
        $pegawaiList = $this->model->getPegawaiList();
        include __DIR__ . '/../../views/Surat/edit.php';
    }

    public function show($id = null)
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $id = $id ?? ($_GET['id'] ?? null);

        if (!$id) {
            header('Location: ' . $this->redirectUrl('index.php?page=surat'));
            exit;
        }

        $surat = $this->model->find($id);
        if (!$surat) {
            header('Location: ' . $this->redirectUrl('index.php?page=surat'));
            exit;
        }

        include __DIR__ . '/../../views/Surat/show.php';
    }

    public function delete($id = null)
    {
        $this->checkAuth();
        $id = $id ?? ($_GET['id'] ?? null);

        if ($id) {
            $this->model->delete($id);
        }

        header('Location: ' . $this->redirectUrl('index.php?page=surat'));
        exit;
    }
}