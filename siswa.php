<?php
// Proses tambah siswa
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $nama = $_POST['nama'];
    
    $query = "INSERT INTO siswa (nama) VALUES ('$nama')";
    mysqli_query($conn, $query);
    
    header('Location: index.php?page=siswa');
    exit;
}

// Proses edit siswa
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    
    $query = "UPDATE siswa SET nama = '$nama' WHERE id = $id";
    mysqli_query($conn, $query);
    
    header('Location: index.php?page=siswa');
    exit;
}

// Proses hapus siswa
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Hapus data absensi siswa terlebih dahulu
    $query_absensi = "DELETE FROM absensi_siswa WHERE id_siswa = $id";
    mysqli_query($conn, $query_absensi);
    
    // Hapus siswa
    $query = "DELETE FROM siswa WHERE id = $id";
    mysqli_query($conn, $query);
    
    header('Location: index.php?page=siswa');
    exit;
}

// Ambil data siswa
 $query = "SELECT * FROM siswa ORDER BY nama ASC";
 $result = mysqli_query($conn, $query);
?>

<div class="dashboard-title">Kelola Data Siswa</div>

<button class="add-btn" onclick="document.getElementById('add-siswa-modal').style.display='block'">Tambah Siswa</button>

<div class="search-container">
    <input type="text" class="search-input" placeholder="Cari siswa..." id="search-siswa">
</div>

<div class="table-container">
    <table id="siswa-table">
        <thead>
            <tr>
                <th>NO</th>
                <th>NAMA SISWA</th>
                <th>AKSI</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)) : 
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $row['nama']; ?></td>
                <td>
                    <button class="action-btn edit-btn" onclick="editSiswa(<?php echo $row['id']; ?>, '<?php echo $row['nama']; ?>')">Edit</button>
                    <button class="action-btn delete-btn" onclick="confirmDelete(<?php echo $row['id']; ?>)">Hapus</button>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah Siswa -->
<div id="add-siswa-modal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="document.getElementById('add-siswa-modal').style.display='none'">&times;</span>
        <h2>Tambah Siswa</h2>
        <form method="POST" action="">
            <input type="hidden" name="action" value="add">
            
            <div class="form-group">
                <label for="nama">Nama Siswa</label>
                <input type="text" id="nama" name="nama" required>
            </div>
            
            <button type="submit" class="btn">Simpan</button>
        </form>
    </div>
</div>

<!-- Modal Edit Siswa -->
<div id="edit-siswa-modal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="document.getElementById('edit-siswa-modal').style.display='none'">&times;</span>
        <h2>Edit Siswa</h2>
        <form method="POST" action="">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" id="edit-id" name="id">
            
            <div class="form-group">
                <label for="edit-nama">Nama Siswa</label>
                <input type="text" id="edit-nama" name="nama" required>
            </div>
            
            <button type="submit" class="btn">Update</button>
        </form>
    </div>
</div>

<script>
// Fungsi untuk pencarian siswa
document.getElementById('search-siswa').addEventListener('keyup', function() {
    const searchValue = this.value.toLowerCase();
    const rows = document.querySelectorAll('#siswa-table tbody tr');
    
    rows.forEach(row => {
        const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
        if (name.includes(searchValue)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

// Fungsi untuk edit siswa
function editSiswa(id, nama) {
    document.getElementById('edit-id').value = id;
    document.getElementById('edit-nama').value = nama;
    document.getElementById('edit-siswa-modal').style.display = 'block';
}

// Fungsi untuk konfirmasi hapus
function confirmDelete(id) {
    if (confirm('Apakah Anda yakin ingin menghapus data siswa ini?')) {
        window.location.href = 'index.php?page=siswa&action=delete&id=' + id;
    }
}
</script>