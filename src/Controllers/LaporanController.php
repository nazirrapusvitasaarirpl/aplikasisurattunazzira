<?php

class LaporanController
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

    private function getSuratByWhere($whereSql, $types = '', $params = [])
    {
        $sql = "SELECT s.id_surat, s.nomor_surat, s.jenis_surat, s.tanggal_surat,
                       s.perihal, s.asal_surat, t.nama_tujuan, p.nama_pegawai
                FROM surat s
                LEFT JOIN tujuan_surat t ON s.id_tujuan = t.id_tujuan
                LEFT JOIN pegawai_tu p ON s.id_pegawai = p.id_pegawai
                WHERE {$whereSql}
                ORDER BY s.tanggal_surat ASC, s.id_surat ASC";

        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            return [];
        }

        if ($types !== '' && !empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }

        $stmt->close();
        return $rows;
    }

    public function index()
    {
        $this->laporanharian();
    }

    public function laporanharian()
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $tanggal   = $_GET['tanggal'] ?? date('Y-m-d');
        $jenis     = $_GET['jenis'] ?? '';

        $where  = "s.tanggal_surat = ?";
        $types  = "s";
        $params = [$tanggal];

        if (in_array($jenis, ['Masuk', 'Keluar'], true)) {
            $where   .= " AND s.jenis_surat = ?";
            $types   .= "s";
            $params[] = $jenis;
        }

        $dataLaporan = $this->getSuratByWhere($where, $types, $params);
        include __DIR__ . '/../../views/Laporan/laporanharian.php';
    }

    public function cetaklaporanharian()
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $tanggal   = $_GET['tanggal'] ?? date('Y-m-d');
        $jenis     = $_GET['jenis'] ?? '';

        $where  = "s.tanggal_surat = ?";
        $types  = "s";
        $params = [$tanggal];

        if (in_array($jenis, ['Masuk', 'Keluar'], true)) {
            $where   .= " AND s.jenis_surat = ?";
            $types   .= "s";
            $params[] = $jenis;
        }

        $dataLaporan = $this->getSuratByWhere($where, $types, $params);
        include __DIR__ . '/../../views/Laporan/cetaklaporanharian.php';
    }

    public function laporanbulanan()
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $bulan     = (int) ($_GET['bulan'] ?? date('m'));
        $tahun     = (int) ($_GET['tahun'] ?? date('Y'));
        $jenis     = $_GET['jenis'] ?? '';

        if ($bulan < 1 || $bulan > 12) {
            $bulan = (int) date('m');
        }
        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = (int) date('Y');
        }

        $where  = "MONTH(s.tanggal_surat) = ? AND YEAR(s.tanggal_surat) = ?";
        $types  = "ii";
        $params = [$bulan, $tahun];

        if (in_array($jenis, ['Masuk', 'Keluar'], true)) {
            $where   .= " AND s.jenis_surat = ?";
            $types   .= "s";
            $params[] = $jenis;
        }

        $dataLaporan = $this->getSuratByWhere($where, $types, $params);
        include __DIR__ . '/../../views/Laporan/laporanbulanan.php';
    }

    public function cetaklaporanbulanan()
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $bulan     = (int) ($_GET['bulan'] ?? date('m'));
        $tahun     = (int) ($_GET['tahun'] ?? date('Y'));
        $jenis     = $_GET['jenis'] ?? '';

        if ($bulan < 1 || $bulan > 12) {
            $bulan = (int) date('m');
        }
        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = (int) date('Y');
        }

        $where  = "MONTH(s.tanggal_surat) = ? AND YEAR(s.tanggal_surat) = ?";
        $types  = "ii";
        $params = [$bulan, $tahun];

        if (in_array($jenis, ['Masuk', 'Keluar'], true)) {
            $where   .= " AND s.jenis_surat = ?";
            $types   .= "s";
            $params[] = $jenis;
        }

        $dataLaporan = $this->getSuratByWhere($where, $types, $params);
        include __DIR__ . '/../../views/Laporan/cetaklaporanbulanan.php';
    }

    public function laporantahunan()
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $tahun     = (int) ($_GET['tahun'] ?? date('Y'));
        $jenis     = $_GET['jenis'] ?? '';

        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = (int) date('Y');
        }

        $where  = "YEAR(s.tanggal_surat) = ?";
        $types  = "i";
        $params = [$tahun];

        if (in_array($jenis, ['Masuk', 'Keluar'], true)) {
            $where   .= " AND s.jenis_surat = ?";
            $types   .= "s";
            $params[] = $jenis;
        }

        $dataLaporan = $this->getSuratByWhere($where, $types, $params);
        include __DIR__ . '/../../views/Laporan/laporantahunan.php';
    }

    public function cetaklaporantahunan()
    {
        $this->checkAuth();
        $userLogin = $_SESSION['user'];
        $tahun     = (int) ($_GET['tahun'] ?? date('Y'));
        $jenis     = $_GET['jenis'] ?? '';

        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = (int) date('Y');
        }

        $where  = "YEAR(s.tanggal_surat) = ?";
        $types  = "i";
        $params = [$tahun];

        if (in_array($jenis, ['Masuk', 'Keluar'], true)) {
            $where   .= " AND s.jenis_surat = ?";
            $types   .= "s";
            $params[] = $jenis;
        }

        $dataLaporan = $this->getSuratByWhere($where, $types, $params);
        include __DIR__ . '/../../views/Laporan/cetaklaporantahunan.php';
    }
}