<?php

class Disposisi
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function all()
    {
        $sql = "SELECT d.*, s.nomor_surat, s.perihal, p.nama_pegawai, p.jabatan
                FROM disposisi d
                LEFT JOIN surat s ON d.id_surat = s.id_surat
                LEFT JOIN pegawai_tu p ON d.id_pegawai = p.id_pegawai
                ORDER BY d.id_disposisi DESC";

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
        $sql = "SELECT d.*, s.nomor_surat, s.jenis_surat, s.tanggal_surat, s.perihal, s.asal_surat,
                       p.nama_pegawai, p.nip, p.jabatan
                FROM disposisi d
                LEFT JOIN surat s ON d.id_surat = s.id_surat
                LEFT JOIN pegawai_tu p ON d.id_pegawai = p.id_pegawai
                WHERE d.id_disposisi = ?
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
        $id_surat          = !empty($d['id_surat']) ? (int) $d['id_surat'] : null;
        $id_pegawai        = !empty($d['id_pegawai']) ? (int) $d['id_pegawai'] : null;
        $tanggal_disposisi = $d['tanggal_disposisi'] ?? date('Y-m-d');
        $isi_disposisi     = trim($d['isi_disposisi'] ?? '');
        $status            = trim($d['status'] ?? 'Diproses');

        $sql = "INSERT INTO disposisi (id_surat, id_pegawai, tanggal_disposisi, isi_disposisi, status)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param(
            "iisss",
            $id_surat,
            $id_pegawai,
            $tanggal_disposisi,
            $isi_disposisi,
            $status
        );

        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function update($id, $d)
    {
        $id                = (int) $id;
        $id_surat          = !empty($d['id_surat']) ? (int) $d['id_surat'] : null;
        $id_pegawai        = !empty($d['id_pegawai']) ? (int) $d['id_pegawai'] : null;
        $tanggal_disposisi = $d['tanggal_disposisi'] ?? date('Y-m-d');
        $isi_disposisi     = trim($d['isi_disposisi'] ?? '');
        $status            = trim($d['status'] ?? 'Diproses');

        $sql = "UPDATE disposisi
                SET id_surat = ?, id_pegawai = ?, tanggal_disposisi = ?, isi_disposisi = ?, status = ?
                WHERE id_disposisi = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param(
            "iisssi",
            $id_surat,
            $id_pegawai,
            $tanggal_disposisi,
            $isi_disposisi,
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
        $stmt = $this->db->prepare("DELETE FROM disposisi WHERE id_disposisi = ?");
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