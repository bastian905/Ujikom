<?php

class Pengguna
{
    private $conn;
    private $id_pengguna;
    private $nama;
    private $email;
    private $error = "";   

    
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    
    public function getError()
    {
        return $this->error;
    }

    /**
     * READ: mengambil semua data pengguna.
     */
    public function tampil()
    {
        $stmt = $this->conn->prepare("SELECT id_pengguna, nama, email FROM pengguna ORDER BY id_pengguna ASC");
        $stmt->execute();
        $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $hasil;
    }

    
    public function cariById($id)
    {
        $stmt = $this->conn->prepare("SELECT id_pengguna, nama, email FROM pengguna WHERE id_pengguna = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($row) {
            $this->id_pengguna = $row['id_pengguna'];
            $this->nama        = $row['nama'];
            $this->email       = $row['email'];
        }
        return $row ?: null;
    }

    
    public function validasi($nama, $email)
    {
        $error = [];
        if ($nama === "") {
            $error[] = "Nama wajib diisi.";
        } elseif (strlen($nama) > 100) {
            $error[] = "Nama maksimal 100 karakter.";
        }
        if ($email === "") {
            $error[] = "Email wajib diisi.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error[] = "Format email tidak valid (contoh: nama@domain.com).";
        } elseif (strlen($email) > 100) {
            $error[] = "Email maksimal 100 karakter.";
        }
        return $error;
    }

    
    public function tambah($nama, $email)
    {
        try {
            $stmt = $this->conn->prepare("INSERT INTO pengguna (nama, email) VALUES (?, ?)");
            $stmt->bind_param("ss", $nama, $email);
            $ok = $stmt->execute();
            $stmt->close();
            return $ok;
        } catch (mysqli_sql_exception $e) {
            $this->error = ($e->getCode() == 1062) ? "Email sudah terdaftar." : "Terjadi kesalahan database.";
            return false;
        }
    }

    
    public function ubah($id, $nama, $email)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE pengguna SET nama = ?, email = ? WHERE id_pengguna = ?");
            $stmt->bind_param("ssi", $nama, $email, $id);
            $ok = $stmt->execute();
            $stmt->close();
            return $ok;
        } catch (mysqli_sql_exception $e) {
            $this->error = ($e->getCode() == 1062) ? "Email sudah dipakai pengguna lain." : "Terjadi kesalahan database.";
            return false;
        }
    }

    
    public function hapus($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM pengguna WHERE id_pengguna = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $terhapus = $stmt->affected_rows > 0;
        $stmt->close();
        return $terhapus;
    }
}
