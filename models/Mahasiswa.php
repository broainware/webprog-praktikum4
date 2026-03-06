<?php
class Mahasiswa
{
    private $conn;
    private $table_name = "mahasiswa";

    public $id;
    public $npm;   
    public $nama;
    public $kamar;  
    public $jurusan;

    public function __construct($db)
    {
        $this->conn = $db;
    }

   
    public function read()
    {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }


    public function create()
    {
       
        $query = "INSERT INTO " . $this->table_name . " (npm, nama, kamar, jurusan) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);

        // Sanitasi semua data
        $this->npm = htmlspecialchars(strip_tags($this->npm));
        $this->nama = htmlspecialchars(strip_tags($this->nama));
        $this->kamar = htmlspecialchars(strip_tags($this->kamar));
        $this->jurusan = htmlspecialchars(strip_tags($this->jurusan));

        if ($stmt->execute([$this->npm, $this->nama, $this->kamar, $this->jurusan])) {
            return true;
        }
        return false;
    }


    public function update()
    {
        $query = "UPDATE " . $this->table_name . " SET npm = ?, nama = ?, kamar = ?, jurusan = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);

        // Sanitasi data
        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->npm = htmlspecialchars(strip_tags($this->npm));
        $this->nama = htmlspecialchars(strip_tags($this->nama));
        $this->kamar = htmlspecialchars(strip_tags($this->kamar));
        $this->jurusan = htmlspecialchars(strip_tags($this->jurusan));

        if ($stmt->execute([$this->npm, $this->nama, $this->kamar, $this->jurusan, $this->id])) {
            return true;
        }
        return false;
    }

  
    public function delete()
    {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));

        if ($stmt->execute([$this->id])) {
            return true;
        }
        return false;
    }

    // Pencarian berdasarkan Nama, NPM, atau Kamar
    public function search($keywords)
    {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE nama LIKE ? OR npm LIKE ? OR kamar LIKE ? 
                  ORDER BY id DESC";

        $stmt = $this->conn->prepare($query);
        $keywords = "%" . htmlspecialchars(strip_tags($keywords)) . "%";

        // Bind keyword ke tiga parameter (nama, npm, kamar)
        $stmt->execute([$keywords, $keywords, $keywords]);
        return $stmt;
    }
}