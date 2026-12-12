<?php

class TujuanSurat
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function all()
    {
        $sql = "SELECT * FROM tujuan_surat ORDER BY id_tujuan DESC";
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
        $stmt = $this->db->prepare("SELECT * FROM tujuan_surat WHERE id_tujuan = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        return $row ?: null;
    }

    public function create($d)
    {
        $nama_tujuan = trim($d['nama_tujuan'] ?? '');
        $alamat      = trim($d['alamat'] ?? '');
        $keterangan  = trim($d['keterangan'] ?? '');

        $sql = "INSERT INTO tujuan_surat (nama_tujuan, alamat, keterangan) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("sss", $nama_tujuan, $alamat, $keterangan);

        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function update($id, $d)
    {
        $id          = (int) $id;
        $nama_tujuan = trim($d['nama_tujuan'] ?? '');
        $alamat      = trim($d['alamat'] ?? '');
        $keterangan  = trim($d['keterangan'] ?? '');

        $sql = "UPDATE tujuan_surat SET nama_tujuan = ?, alamat = ?, keterangan = ? WHERE id_tujuan = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("sssi", $nama_tujuan, $alamat, $keterangan, $id);

        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function delete($id)
    {
        $id = (int) $id;
        $stmt = $this->db->prepare("DELETE FROM tujuan_surat WHERE id_tujuan = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }
}