<?php

class DashboardController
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

    private function checkAuth()
    {
        if (empty($_SESSION['user'])) {
            header('Location: ' . $this->redirectUrl('index.php?page=login'));
            exit;
        }
    }

    private function countTable($table, $where = '')
    {
        $allowedTables = [
            'user',
            'pegawai_tu',
            'surat',
            'tujuan_surat',
            'disposisi',
            'arsip_surat',
            'pengajuan_surat',
        ];

        if (!in_array($table, $allowedTables, true)) {
            return 0;
        }

        $sql = "SELECT COUNT(*) AS total FROM `{$table}`";
        if ($where !== '') {
            $sql .= " WHERE {$where}";
        }

        $result = $this->db->query($sql);
        if (!$result) {
            return 0;
        }

        $row = $result->fetch_assoc();
        return (int) ($row['total'] ?? 0);
    }

    public function index()
    {
        $this->checkAuth();

        $userLogin = $_SESSION['user'];

        $stats = [
            'total_surat'       => $this->countTable('surat'),
            'surat_masuk'       => $this->countTable('surat', "jenis_surat = 'Masuk'"),
            'surat_keluar'      => $this->countTable('surat', "jenis_surat = 'Keluar'"),
            'total_disposisi'   => $this->countTable('disposisi'),
            'total_arsip'       => $this->countTable('arsip_surat'),
            'pengajuan_menunggu'=> $this->countTable('pengajuan_surat', "status = 'Menunggu'"),
            'total_pegawai'     => $this->countTable('pegawai_tu'),
            'total_user'        => $this->countTable('user'),
        ];

        $suratTerbaru = [];
        $sqlSurat = "SELECT s.id_surat, s.nomor_surat, s.jenis_surat, s.tanggal_surat, s.perihal, s.asal_surat, t.nama_tujuan
                     FROM surat s
                     LEFT JOIN tujuan_surat t ON s.id_tujuan = t.id_tujuan
                     ORDER BY s.id_surat DESC
                     LIMIT 5";
        $resSurat = $this->db->query($sqlSurat);
        if ($resSurat) {
            while ($row = $resSurat->fetch_assoc()) {
                $suratTerbaru[] = $row;
            }
        }

        $pengajuanTerbaru = [];
        $sqlPengajuan = "SELECT id_pengajuan, nama_pemohon, jenis_pengajuan, tanggal_pengajuan, status
                         FROM pengajuan_surat
                         ORDER BY id_pengajuan DESC
                         LIMIT 5";
        $resPengajuan = $this->db->query($sqlPengajuan);
        if ($resPengajuan) {
            while ($row = $resPengajuan->fetch_assoc()) {
                $pengajuanTerbaru[] = $row;
            }
        }

        $pageTitle = 'Dashboard - Tata Usaha';
        include __DIR__ . '/../../views/Dashboard/index.php';
    }
}