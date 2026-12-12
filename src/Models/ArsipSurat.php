<?php

class ArsipSurat
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function all()
    {
        $sql = "SELECT a.*, s.nomor_surat, s.jenis_surat, s.tanggal_surat, s.perihal
                FROM arsip_surat a
                LEFT JOIN surat s ON a.id_surat = s.id_surat
                ORDER BY a.id_arsip DESC";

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
        $sql = "SELECT a.*, s.nomor_surat, s.jenis_surat, s.tanggal_surat, s.perihal, s.asal_surat
                FROM arsip_surat a
                LEFT JOIN surat s ON a.id_surat = s.id_surat
                WHERE a.id_arsip = ?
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
        $id_surat      = !empty($d['id_surat']) ? (int) $d['id_surat'] : null;
        $tanggal_arsip = $d['tanggal_arsip'] ?? date('Y-m-d');
        $lokasi_arsip  = trim($d['lokasi_arsip'] ?? '');
        $file_surat    = trim($d['file_surat'] ?? '');

        $sql = "INSERT INTO arsip_surat (id_surat, tanggal_arsip, lokasi_arsip, file_surat)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param(
            "isss",
            $id_surat,
            $tanggal_arsip,
            $lokasi_arsip,
            $file_surat
        );

        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function update($id, $d)
    {
        $id            = (int) $id;
        $id_surat      = !empty($d['id_surat']) ? (int) $d['id_surat'] : null;
        $tanggal_arsip = $d['tanggal_arsip'] ?? date('Y-m-d');
        $lokasi_arsip  = trim($d['lokasi_arsip'] ?? '');
        $file_surat    = trim($d['file_surat'] ?? '');

        $sql = "UPDATE arsip_surat
                SET id_surat = ?, tanggal_arsip = ?, lokasi_arsip = ?, file_surat = ?
                WHERE id_arsip = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param(
            "isssi",
            $id_surat,
            $tanggal_arsip,
            $lokasi_arsip,
            $file_surat,
            $id
        );

        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function delete($id)
    {
        $id = (int) $id;
        $stmt = $this->db->prepare("DELETE FROM arsip_surat WHERE id_arsip = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function getSuratList()
    {
        $rows = [];
        $res = $this->db->query("SELECT id_surat, nomor_surat, perihal FROM surat ORDER BY id_surat DESC");
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        return $rows;
    }
}