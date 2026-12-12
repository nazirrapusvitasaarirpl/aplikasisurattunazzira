<?php

require_once __DIR__ . '/../Models/Disposisi.php';

class DisposisiController
{
    private $db;
    private $model;

    public function __construct($db)
    {
        $this->db = $db;
        $this->model = new Disposisi($this->db);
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
        $dataDisposisi = $this->model->all();
        include __DIR__ . '/../../views/Disposisi/index.php';
    }

    public function create()
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($_POST['id_surat']) || empty(trim($_POST['isi_disposisi'] ?? ''))) {
                $error = "Surat dan isi disposisi wajib diisi.";
            } elseif ($this->model->create($_POST)) {
                header('Location: ' . $this->redirectUrl('index.php?page=disposisi'));
                exit;
            } else {
                $error = "Gagal menyimpan data disposisi.";
            }
        }

        $suratList   = $this->model->getSuratList();
        $pegawaiList = $this->model->getPegawaiList();
        include __DIR__ . '/../../views/Disposisi/create.php';
    }

    public function edit($id = null)
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $id = $id ?? ($_GET['id'] ?? null);

        if (!$id) {
            header('Location: ' . $this->redirectUrl('index.php?page=disposisi'));
            exit;
        }

        $disposisi = $this->model->find($id);
        if (!$disposisi) {
            header('Location: ' . $this->redirectUrl('index.php?page=disposisi'));
            exit;
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($_POST['id_surat']) || empty(trim($_POST['isi_disposisi'] ?? ''))) {
                $error = "Surat dan isi disposisi wajib diisi.";
            } elseif ($this->model->update($id, $_POST)) {
                header('Location: ' . $this->redirectUrl('index.php?page=disposisi'));
                exit;
            } else {
                $error = "Gagal memperbarui data disposisi.";
            }
        }

        $suratList   = $this->model->getSuratList();
        $pegawaiList = $this->model->getPegawaiList();
        include __DIR__ . '/../../views/Disposisi/edit.php';
    }

    public function show($id = null)
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $id = $id ?? ($_GET['id'] ?? null);

        if (!$id) {
            header('Location: ' . $this->redirectUrl('index.php?page=disposisi'));
            exit;
        }

        $disposisi = $this->model->find($id);
        if (!$disposisi) {
            header('Location: ' . $this->redirectUrl('index.php?page=disposisi'));
            exit;
        }

        include __DIR__ . '/../../views/Disposisi/show.php';
    }

    public function delete($id = null)
    {
        $this->checkAuth();
        $id = $id ?? ($_GET['id'] ?? null);

        if ($id) {
            $this->model->delete($id);
        }

        header('Location: ' . $this->redirectUrl('index.php?page=disposisi'));
        exit;
    }
}