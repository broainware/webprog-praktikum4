<?php
require 'connection.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim = $_POST['npm'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    // Gunakan Prepared Statement (?) untuk keamanan
    $sql = "INSERT INTO mahasiswa (npm, nama, jurusan) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$nim, $nama, $jurusan])) {
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>

    <link rel="stylesheet" type="text/css" href="style.css">

<body>
    <div class="container">
        <h2>Tambah Mahasiswa</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label>NIM:</label>
                <input type="text" name="npm" required placeholder="Contoh: 123456">
            </div>
            
            <div class="form-group">
                <label>Nama:</label>
                <input type="text" name="nama" required placeholder="Nama Lengkap">
            </div>
            
            <div class="form-group">
                <label>Jurusan:</label>
                <input type="text" name="jurusan" required placeholder="Program Studi">
            </div>

            <button type="submit">Simpan Data</button>
            <a href="index.php" class="btn-batal">Batal</a>
        </form>
    </div>
</body>

</html>