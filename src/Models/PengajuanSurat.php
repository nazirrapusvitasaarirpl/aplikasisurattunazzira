<?php

class PengajuanSurat
{
    private $db;
    private $allowedStatus = ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'];

    public function __construct($db)
    {
        $this->db = $db;
    }

    private function normalizeStatus($status)
    {
        return in_array($status, $this->allowedStatus, true) ? $status : 'Menunggu';
    }

    public function all()
    {
        $sql = "SELECT * FROM pengajuan_surat ORDER BY id_pengajuan DESC";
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
        $stmt = $this->db->prepare("SELECT * FROM pengajuan_surat WHERE id_pengajuan = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        return $row ?: null;
    }

    public function create($d)
    {
        $nama_pemohon      = trim($d['nama_pemohon'] ?? '');
        $jenis_pengajuan   = trim($d['jenis_pengajuan'] ?? '');
        $tanggal_pengajuan = $d['tanggal_pengajuan'] ?? date('Y-m-d');
        $keterangan        = trim($d['keterangan'] ?? '');
        $status            = $this->normalizeStatus($d['status'] ?? 'Menunggu');

        $sql = "INSERT INTO pengajuan_surat (nama_pemohon, jenis_pengajuan, tanggal_pengajuan, keterangan, status)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param(
            "sssss",
            $nama_pemohon,
            $jenis_pengajuan,
            $tanggal_pengajuan,
            $keterangan,
            $status
        );

        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function update($id, $d)
    {
        $id                = (int) $id;
        $nama_pemohon      = trim($d['nama_pemohon'] ?? '');
        $jenis_pengajuan   = trim($d['jenis_pengajuan'] ?? '');
        $tanggal_pengajuan = $d['tanggal_pengajuan'] ?? date('Y-m-d');
        $keterangan        = trim($d['keterangan'] ?? '');
        $status            = $this->normalizeStatus($d['status'] ?? 'Menunggu');

        $sql = "UPDATE pengajuan_surat
                SET nama_pemohon = ?, jenis_pengajuan = ?, tanggal_pengajuan = ?, keterangan = ?, status = ?
                WHERE id_pengajuan = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param(
            "sssssi",
            $nama_pemohon,
            $jenis_pengajuan,
            $tanggal_pengajuan,
            $keterangan,
            $status,
            $id
        );

        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function delete($id)
    {
        $id = (int) $id;
        $stmt = $this->db->prepare("DELETE FROM pengajuan_surat WHERE id_pengajuan = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }
}