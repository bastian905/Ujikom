<?php

class Produk
{
    private $conn;
    private $id_produk;
    private $nama_produk;
    private $harga;
    private $stok;
    private $error = "";

    
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    
    public function getError()
    {
        return $this->error;
    }

    
    public function tampil()
    {
        $stmt = $this->conn->prepare("SELECT id_produk, nama_produk, harga, stok FROM produk ORDER BY id_produk ASC");
        $stmt->execute();
        $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $hasil;
    }

    
    public function cariById($id)
    {
        $stmt = $this->conn->prepare("SELECT id_produk, nama_produk, harga, stok FROM produk WHERE id_produk = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($row) {
            $this->id_produk   = $row['id_produk'];
            $this->nama_produk = $row['nama_produk'];
            $this->harga       = $row['harga'];
            $this->stok        = $row['stok'];
        }
        return $row ?: null;
    }

    
    public function validasi($nama, $harga, $stok)
    {
        $error = [];
        if ($nama === "") {
            $error[] = "Nama produk wajib diisi.";
        } elseif (strlen($nama) > 100) {
            $error[] = "Nama produk maksimal 100 karakter.";
        }

        if ($harga === "") {
            $error[] = "Harga wajib diisi.";
        } elseif (filter_var($harga, FILTER_VALIDATE_INT) === false) {
            $error[] = "Harga harus berupa angka.";
        } elseif ((int)$harga < 0) {
            $error[] = "Harga tidak boleh negatif.";
        }

        if ($stok === "") {
            $error[] = "Stok wajib diisi.";
        } elseif (filter_var($stok, FILTER_VALIDATE_INT) === false) {
            $error[] = "Stok harus berupa angka.";
        } elseif ((int)$stok < 0) {
            $error[] = "Stok tidak boleh negatif (harus >= 0).";
        }
        return $error;
    }

    
    public function tambah($nama, $harga, $stok)
    {
        try {
            $harga = (int)$harga;
            $stok  = (int)$stok;
            $stmt = $this->conn->prepare("INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)");
            $stmt->bind_param("sii", $nama, $harga, $stok);
            $ok = $stmt->execute();
            $stmt->close();
            return $ok;
        } catch (mysqli_sql_exception $e) {
            $this->error = "Terjadi kesalahan database.";
            return false;
        }
    }

    
    public function ubah($id, $nama, $harga, $stok)
    {
        try {
            $harga = (int)$harga;
            $stok  = (int)$stok;
            $stmt = $this->conn->prepare("UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?");
            $stmt->bind_param("siii", $nama, $harga, $stok, $id);
            $ok = $stmt->execute();
            $stmt->close();
            return $ok;
        } catch (mysqli_sql_exception $e) {
            $this->error = "Terjadi kesalahan database.";
            return false;
        }
    }

    
    public function hapus($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM produk WHERE id_produk = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $terhapus = $stmt->affected_rows > 0;
        $stmt->close();
        return $terhapus;
    }
}
