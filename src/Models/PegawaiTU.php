<?php

class PegawaiTU
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function all()
    {
        $sql = "SELECT * FROM pegawai_tu ORDER BY id_pegawai DESC";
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
        $stmt = $this->db->prepare("SELECT * FROM pegawai_tu WHERE id_pegawai = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        return $row ?: null;
    }

    public function create($d)
    {
        $nip          = trim($d['nip'] ?? '');
        $nama_pegawai = trim($d['nama_pegawai'] ?? '');
        $jabatan      = trim($d['jabatan'] ?? '');
        $nohp         = trim($d['nohp'] ?? '');
        $alamat       = trim($d['alamat'] ?? '');

        $sql = "INSERT INTO pegawai_tu (nip, nama_pegawai, jabatan, nohp, alamat)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param(
            "sssss",
            $nip,
            $nama_pegawai,
            $jabatan,
            $nohp,
            $alamat
        );

        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function update($id, $d)
    {
        $id           = (int) $id;
        $nip          = trim($d['nip'] ?? '');
        $nama_pegawai = trim($d['nama_pegawai'] ?? '');
        $jabatan      = trim($d['jabatan'] ?? '');
        $nohp         = trim($d['nohp'] ?? '');
        $alamat       = trim($d['alamat'] ?? '');

        $sql = "UPDATE pegawai_tu
                SET nip = ?, nama_pegawai = ?, jabatan = ?, nohp = ?, alamat = ?
                WHERE id_pegawai = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param(
            "sssssi",
            $nip,
            $nama_pegawai,
            $jabatan,
            $nohp,
            $alamat,
            $id
        );

        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function delete($id)
    {
        $id = (int) $id;
        $stmt = $this->db->prepare("DELETE FROM pegawai_tu WHERE id_pegawai = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }
}