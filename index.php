<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Asrama</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="app-container">
        <header>
            <div class="brand">
                <h1>ASRAMA<span>KENCANA</span></h1>
                <p>Data Penghuni Terkini: <strong><?php echo date('d M Y'); ?></strong></p>
            </div>
            <div class="search-bar">
                <input type="text" id="inputCari" placeholder="Cari Nama, NPM, atau No. Kamar...">
                <button id="btnCari">Cari</button>
            </div>
        </header>

        <section class="form-section">
            <h3>Tambah Penghuni</h3>
            <form id="formMahasiswa">
                <input type="hidden" id="id_mhs"> <input type="text" id="npm" placeholder="NPM" required>
                <input type="text" id="nama" placeholder="Nama Lengkap" required>
                <input type="text" id="kamar" placeholder="No. Kamar (Contoh: A03)" required>
                <input type="text" id="jurusan" placeholder="Program Studi" required>
                <button type="submit" id="btnSimpan">Simpan Data</button>
                <button type="button" id="btnBatal" style="display:none; background:#94a3b8;">Batal</button>
            </form>
        </section>

        <section class="table-section">
            <table id="tabelMahasiswa">
                <thead>
                    <tr>
                        <th>NPM</th>
                        <th>Nama Lengkap</th>
                        <th>Nomor Kamar</th>
                        <th>Program Studi</th>
                    </tr>
                </thead>
                <tbody id="isiTabel">
                </tbody>
            </table>
            <div id="loading" class="info-text">Menghubungkan ke server...</div>
        </section>
    </div>

    <script src="main.js"></script>
</body>

</html>