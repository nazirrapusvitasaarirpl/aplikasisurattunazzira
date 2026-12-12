<?php

class Surat
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function all()
    {
        $sql = "SELECT s.*, t.nama_tujuan, p.nama_pegawai
                FROM surat s
                LEFT JOIN tujuan_surat t ON s.id_tujuan = t.id_tujuan
                LEFT JOIN pegawai_tu p ON s.id_pegawai = p.id_pegawai
                ORDER BY s.id_surat DESC";

        $result = $this->db->query($sql);
        if (!$result) {
            return [];
        }

        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function find($id)
    {
        $id = (int) $id;
        $sql = "SELECT s.*, t.nama_tujuan, t.alamat AS alamat_tujuan, p.nama_pegawai, p.nip, p.jabatan
                FROM surat s
                LEFT JOIN tujuan_surat t ON s.id_tujuan = t.id_tujuan
                LEFT JOIN pegawai_tu p ON s.id_pegawai = p.id_pegawai
                WHERE s.id_surat = ?
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        return $row ?: null;
    }

    public function create($d)
    {
        $nomor_surat   = trim($d['nomor_surat'] ?? '');
        $jenis_surat   = in_array($d['jenis_surat'] ?? '', ['Masuk', 'Keluar'], true) ? $d['jenis_surat'] : 'Masuk';
        $tanggal_surat = $d['tanggal_surat'] ?? date('Y-m-d');
        $perihal       = trim($d['perihal'] ?? '');
        $asal_surat    = trim($d['asal_surat'] ?? '');
        $id_tujuan     = !empty($d['id_tujuan']) ? (int) $d['id_tujuan'] : null;
        $id_pegawai    = !empty($d['id_pegawai']) ? (int) $d['id_pegawai'] : null;

        $sql = "INSERT INTO surat (nomor_surat, jenis_surat, tanggal_surat, perihal, asal_surat, id_tujuan, id_pegawai)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param(
            "sssssii",
            $nomor_surat,
            $jenis_surat,
            $tanggal_surat,
            $perihal,
            $asal_surat,
            $id_tujuan,
            $id_pegawai
        );

        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function update($id, $d)
    {
        $id            = (int) $id;
        $nomor_surat   = trim($d['nomor_surat'] ?? '');
        $jenis_surat   = in_array($d['jenis_surat'] ?? '', ['Masuk', 'Keluar'], true) ? $d['jenis_surat'] : 'Masuk';
        $tanggal_surat = $d['tanggal_surat'] ?? date('Y-m-d');
        $perihal       = trim($d['perihal'] ?? '');
        $asal_surat    = trim($d['asal_surat'] ?? '');
        $id_tujuan     = !empty($d['id_tujuan']) ? (int) $d['id_tujuan'] : null;
        $id_pegawai    = !empty($d['id_pegawai']) ? (int) $d['id_pegawai'] : null;

        $sql = "UPDATE surat
                SET nomor_surat = ?, jenis_surat = ?, tanggal_surat = ?, perihal = ?, asal_surat = ?, id_tujuan = ?, id_pegawai = ?
                WHERE id_surat = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param(
            "sssssiii",
            $nomor_surat,
            $jenis_surat,
            $tanggal_surat,
            $perihal,
            $asal_surat,
            $id_tujuan,
            $id_pegawai,
            $id
        );

        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function delete($id)
    {
        $id = (int) $id;
        $stmt = $this->db->prepare("DELETE FROM surat WHERE id_surat = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function getTujuanList()
    {
        $rows = [];
        $res = $this->db->query("SELECT id_tujuan, nama_tujuan FROM tujuan_surat ORDER BY nama_tujuan ASC");
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    public function getPegawaiList()
    {
        $rows = [];
        $res = $this->db->query("SELECT id_pegawai, nama_pegawai, jabatan FROM pegawai_tu ORDER BY nama_pegawai ASC");
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        return $rows;
    }
}