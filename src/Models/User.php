<?php

class User
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function all()
    {
        $result = $this->db->query("SELECT id_user, username, nama_user, level FROM user ORDER BY id_user DESC");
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
        $stmt = $this->db->prepare("SELECT id_user, username, nama_user, level FROM user WHERE id_user = ?");
        $id = (int) $id;
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        return $row ?: null;
    }

    public function findByUsername($username)
    {
        $stmt = $this->db->prepare("SELECT id_user, username, password, nama_user, level FROM user WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        return $row ?: null;
    }

    // Alias agar kompatibel jika ada pemanggilan findByEmail()
    public function findByEmail($emailOrUsername)
    {
        return $this->findByUsername($emailOrUsername);
    }

    public function create($d)
    {
        $username  = trim($d['username'] ?? $d['email'] ?? '');
        $nama_user = trim($d['nama_user'] ?? $d['nama'] ?? $username);
        $password  = $d['password'] ?? '';
        $level     = $d['level'] ?? $d['role'] ?? 'pegawai';

        if (!in_array($level, ['admin', 'pegawai'], true)) {
            $level = 'pegawai';
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare("INSERT INTO user (username, password, nama_user, level) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $hash, $nama_user, $level);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function update($id, $d)
    {
        $id        = (int) $id;
        $username  = trim($d['username'] ?? $d['email'] ?? '');
        $nama_user = trim($d['nama_user'] ?? $d['nama'] ?? '');
        $level     = $d['level'] ?? $d['role'] ?? 'pegawai';

        if (!in_array($level, ['admin', 'pegawai'], true)) {
            $level = 'pegawai';
        }

        if (!empty($d['password'])) {
            $hash = password_hash($d['password'], PASSWORD_DEFAULT);
            $stmt = $this->db->prepare("UPDATE user SET username = ?, password = ?, nama_user = ?, level = ? WHERE id_user = ?");
            $stmt->bind_param("ssssi", $username, $hash, $nama_user, $level, $id);
        } else {
            $stmt = $this->db->prepare("UPDATE user SET username = ?, nama_user = ?, level = ? WHERE id_user = ?");
            $stmt->bind_param("sssi", $username, $nama_user, $level, $id);
        }

        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function delete($id)
    {
        $id = (int) $id;
        $stmt = $this->db->prepare("DELETE FROM user WHERE id_user = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }
}