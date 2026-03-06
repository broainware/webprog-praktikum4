const isiTabel = document.getElementById('isiTabel');
const loading = document.getElementById('loading');
const inputCari = document.getElementById('inputCari');
const btnCari = document.getElementById('btnCari');
const formMhs = document.getElementById('formMahasiswa');

// Fungsi utama untuk fetch data (Read)
async function muatDataAsrama(url = 'api/read.php') {
    loading.style.display = 'block';
    loading.textContent = "Sedang mengambil data...";
    isiTabel.innerHTML = '';

    try {
        const response = await fetch(url);
        const data = await response.json();

        if (response.ok && data.length > 0) {
            loading.style.display = 'none';
            data.forEach(item => {
                const baris = `
                    <tr>
                        <td>${item.npm}</td>
                        <td>${item.nama}</td>
                        <td><span class="kamar-tag">${item.kamar}</span></td>
                        <td>${item.jurusan}</td>
                        <td>
                            <button class="btn-edit" onclick="setEdit('${item.id}', '${item.npm}', '${item.nama}', '${item.kamar}', '${item.jurusan}')">Edit</button>
                            <button class="btn-hapus" onclick="hapusData('${item.id}')">Hapus</button>
                        </td>
                    </tr>
                `;
                isiTabel.innerHTML += baris;
            });
        } else {
            loading.textContent = data.message || "Tidak ada data penghuni.";
        }
    } catch (error) {
        loading.textContent = "Koneksi ke API gagal!";
        console.error("Fetch Error:", error);
    }
}

// Fungsi Simpan Data (Create & Update)
formMhs.addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const id = document.getElementById('id_mhs').value;
    const endpoint = id ? 'update.php' : 'create.php'; // Pilih API sesuai kondisi

    const payload = {
        id: id,
        npm: document.getElementById('npm').value,
        nama: document.getElementById('nama').value,
        kamar: document.getElementById('kamar').value,
        jurusan: document.getElementById('jurusan').value
    };

    try {
        const response = await fetch(`api/${endpoint}`, {
            method: 'POST',
            body: JSON.stringify(payload)
        });
        const res = await response.json();
        
        alert(res.message);
        formMhs.reset();
        document.getElementById('id_mhs').value = '';
        document.getElementById('btnBatal').style.display = 'none';
        muatDataAsrama(); // Refresh tabel
    } catch (error) {
        alert("Gagal memproses data.");
    }
});

// Fungsi untuk mengisi form saat tombol Edit diklik
function setEdit(id, npm, nama, kamar, jurusan) {
    document.getElementById('id_mhs').value = id;
    document.getElementById('npm').value = npm;
    document.getElementById('nama').value = nama;
    document.getElementById('kamar').value = kamar;
    document.getElementById('jurusan').value = jurusan;
    
    document.getElementById('btnBatal').style.display = 'inline-block';
    window.scrollTo(0, 0); // Scroll ke atas menuju form
}

// Fungsi Hapus Data (Delete)
async function hapusData(id) {
    if (confirm('Yakin ingin menghapus penghuni ini?')) {
        try {
            const response = await fetch('api/delete.php', {
                method: 'POST',
                body: JSON.stringify({ id: id })
            });
            const res = await response.json();
            alert(res.message);
            muatDataAsrama();
        } catch (error) {
            alert("Gagal menghapus data.");
        }
    }
}

// Fitur Batal Edit
document.getElementById('btnBatal').addEventListener('click', () => {
    formMhs.reset();
    document.getElementById('id_mhs').value = '';
    document.getElementById('btnBatal').style.display = 'none';
});

// Event pencarian
btnCari.addEventListener('click', () => {
    const keyword = inputCari.value;
    const targetUrl = keyword ? `api/search.php?s=${keyword}` : 'api/read.php';
    muatDataAsrama(targetUrl);
});

// Jalankan fungsi saat halaman pertama kali dibuka
document.addEventListener('DOMContentLoaded', () => muatDataAsrama());