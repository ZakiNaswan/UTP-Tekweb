<?php

class Database {
    public $db;
    private $host = "localhost";
    private $username = "root";   
    private $password = ""; 
    private $database = "actionfigure";

    public function __construct() {
        try {
            $this->db = new mysqli($this->host, $this->username, $this->password, $this->database);
            if ($this->db->connect_error) {
                echo "Gagal terkoneksi ke database.";
                exit();
            }
            $this->createTable();
        } catch (mysqli_sql_exception $e) {
            echo "Kesalahan terjadi pada database.";
            exit();
        }
    }

    public function __destruct() {
        $this->db->close();
    }

    // CREATE TABLE
    private function createTable() {
        $sql = "CREATE TABLE IF NOT EXISTS produk (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            nama_figur VARCHAR(150) NOT NULL,
            kategori VARCHAR(50) NOT NULL,
            harga INT(11) NOT NULL,
            stok INT(11) NOT NULL,
            gambar VARCHAR(255) NOT NULL
        )";
        $this->db->query($sql);
    }

    // CREATE (TAMBAH DATA)
    public function insertProduk($nama_figur, $kategori, $harga, $stok, $gambar) {
        $stmt = $this->db->prepare("INSERT INTO produk (nama_figur, kategori, harga, stok, gambar) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiis", $nama_figur, $kategori, $harga, $stok, $gambar);
        return $stmt->execute();
    }

    // READ (TAMPILKAN SEMUA)
    public function getAllProduk() {
        $data = [];
        $result = $this->db->query("SELECT * FROM produk ORDER BY id DESC");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    // READ SPESIFIK (UNTUK EDIT)
    public function getProduk($id) {
        $stmt = $this->db->prepare("SELECT * FROM produk WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // UPDATE (EDIT DATA)
    public function updateProduk($id, $nama_figur, $kategori, $harga, $stok, $gambar) {
        $stmt = $this->db->prepare("UPDATE produk SET nama_figur=?, kategori=?, harga=?, stok=?, gambar=? WHERE id=?");
        $stmt->bind_param("ssiisi", $nama_figur, $kategori, $harga, $stok, $gambar, $id);
        return $stmt->execute();
    }

    // DELETE (HAPUS DATA)
    public function deleteProduk($id) {
        $stmt = $this->db->prepare("DELETE FROM produk WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}