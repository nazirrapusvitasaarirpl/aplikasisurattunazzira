<?php

require_once __DIR__ . '/../Models/ArsipSurat.php';

class ArsipSuratController
{
    private $db;
    private $model;

    public function __construct($db)
    {
        $this->db = $db;
        $this->model = new ArsipSurat($this->db);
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

    private function uploadFileSurat($existingFile = '')
    {
        if (empty($_FILES['file_surat']) || $_FILES['file_surat']['error'] === UPLOAD_ERR_NO_FILE) {
            return $existingFile;
        }

        if ($_FILES['file_surat']['error'] !== UPLOAD_ERR_OK) {
            return $existingFile;
        }

        $uploadDir = __DIR__ . '/../../assets/images/surat/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $origName = basename($_FILES['file_surat']['name']);
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $allowedExt = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];

        if (!in_array($ext, $allowedExt, true)) {
            return $existingFile;
        }

        $safeBase = preg_replace('/[^a-zA-Z0-9_-]/', '_', pathinfo($origName, PATHINFO_FILENAME));
        $newName = time() . '_' . $safeBase . '.' . $ext;
        $targetPath = $uploadDir . $newName;

        if (move_uploaded_file($_FILES['file_surat']['tmp_name'], $targetPath)) {
            if ($existingFile !== '' && file_exists($uploadDir . $existingFile)) {
                @unlink($uploadDir . $existingFile);
            }
            return $newName;
        }

        return $existingFile;
    }

    public function index()
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $dataArsip = $this->model->all();
        include __DIR__ . '/../../views/ArsipSurat/index.php';
    }

    public function create()
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($_POST['id_surat']) || empty(trim($_POST['lokasi_arsip'] ?? ''))) {
                $error = "Surat dan lokasi arsip wajib diisi.";
            } else {
                $payload = $_POST;
                $payload['file_surat'] = $this->uploadFileSurat('');

                if ($this->model->create($payload)) {
                    header('Location: ' . $this->redirectUrl('index.php?page=arsip'));
                    exit;
                }
                $error = "Gagal menyimpan data arsip surat.";
            }
        }

        $suratList = $this->model->getSuratList();
        include __DIR__ . '/../../views/ArsipSurat/create.php';
    }

    public function edit($id = null)
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $id = $id ?? ($_GET['id'] ?? null);

        if (!$id) {
            header('Location: ' . $this->redirectUrl('index.php?page=arsip'));
            exit;
        }

        $arsip = $this->model->find($id);
        if (!$arsip) {
            header('Location: ' . $this->redirectUrl('index.php?page=arsip'));
            exit;
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($_POST['id_surat']) || empty(trim($_POST['lokasi_arsip'] ?? ''))) {
                $error = "Surat dan lokasi arsip wajib diisi.";
            } else {
                $currentFile = $arsip['file_surat'] ?? '';
                $payload = $_POST;
                $payload['file_surat'] = $this->uploadFileSurat($currentFile);

                if ($this->model->update($id, $payload)) {
                    header('Location: ' . $this->redirectUrl('index.php?page=arsip'));
                    exit;
                }
                $error = "Gagal memperbarui data arsip surat.";
            }
        }

        $suratList = $this->model->getSuratList();
        include __DIR__ . '/../../views/ArsipSurat/edit.php';
    }

    public function show($id = null)
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $id = $id ?? ($_GET['id'] ?? null);

        if (!$id) {
            header('Location: ' . $this->redirectUrl('index.php?page=arsip'));
            exit;
        }

        $arsip = $this->model->find($id);
        if (!$arsip) {
            header('Location: ' . $this->redirectUrl('index.php?page=arsip'));
            exit;
        }

        include __DIR__ . '/../../views/ArsipSurat/show.php';
    }

    public function delete($id = null)
    {
        $this->checkAuth();
        $id = $id ?? ($_GET['id'] ?? null);

        if ($id) {
            $arsip = $this->model->find($id);
            if ($arsip && !empty($arsip['file_surat'])) {
                $filePath = __DIR__ . '/../../assets/images/surat/' . $arsip['file_surat'];
                if (file_exists($filePath)) {
                    @unlink($filePath);
                }
            }
            $this->model->delete($id);
        }

        header('Location: ' . $this->redirectUrl('index.php?page=arsip'));
        exit;
    }
}