<?php
 $id_guru = $_SESSION['user_id'];

// Proses tambah jurnal
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $tanggal = $_POST['tanggal'];
    $pertemuan = $_POST['pertemuan'];
    $materi = $_POST['materi'];
    $metode = $_POST['metode'];
    
    $query = "INSERT INTO jurnal (id_guru, tanggal, pertemuan, materi, metode) 
              VALUES ($id_guru, '$tanggal', $pertemuan, '$materi', '$metode')";
    mysqli_query($conn, $query);
    
    header('Location: index.php?page=jurnal');
    exit;
}

// Proses edit jurnal
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id = $_POST['id'];
    $tanggal = $_POST['tanggal'];
    $pertemuan = $_POST['pertemuan'];
    $materi = $_POST['materi'];
    $metode = $_POST['metode'];
    
    $query = "UPDATE jurnal SET tanggal = '$tanggal', pertemuan = $pertemuan, materi = '$materi', metode = '$metode' 
              WHERE id = $id AND id_guru = $id_guru";
    mysqli_query($conn, $query);
    
    header('Location: index.php?page=jurnal');
    exit;
}

// Proses hapus jurnal
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $query = "DELETE FROM jurnal WHERE id = $id AND id_guru = $id_guru";
    mysqli_query($conn, $query);
    
    header('Location: index.php?page=jurnal');
    exit;
}

// Ambil data jurnal
 $query = "SELECT * FROM jurnal WHERE id_guru = $id_guru ORDER BY tanggal DESC, pertemuan DESC";
 $result = mysqli_query($conn, $query);
?>

<div class="dashboard-title">Jurnal Mengajar</div>
<div class="dashboard-subtitle">Catat kegiatan pembelajaran harian</div>

<button class="add-btn" onclick="document.getElementById('add-jurnal-modal').style.display='block'">Tambah Jurnal</button>

<div class="search-container">
    <input type="text" class="search-input" placeholder="Cari materi jurnal..." id="search-jurnal">
</div>

<div class="table-container">
    <table id="jurnal-table">
        <thead>
            <tr>
                <th>TANGGAL</th>
                <th>PERTEMUAN</th>
                <th>MATERI</th>
                <th>METODE</th>
                <th>AKSI</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
            <tr>
                <td><?php echo format_tanggal($row['tanggal']); ?></td>
                <td><?php echo $row['pertemuan']; ?></td>
                <td><?php echo $row['materi']; ?></td>
                <td><?php echo $row['metode']; ?></td>
                <td>
                    <button class="action-btn edit-btn" onclick="editJurnal(<?php echo $row['id']; ?>, '<?php echo $row['tanggal']; ?>', <?php echo $row['pertemuan']; ?>, '<?php echo $row['materi']; ?>', '<?php echo $row['metode']; ?>')">Edit</button>
                    <button class="action-btn delete-btn" onclick="confirmDelete(<?php echo $row['id']; ?>)">Hapus</button>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah Jurnal -->
<div id="add-jurnal-modal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="document.getElementById('add-jurnal-modal').style.display='none'">&times;</span>
        <h2>Tambah Jurnal</h2>
        <form method="POST" action="">
            <input type="hidden" name="action" value="add">
            
            <div class="form-group">
                <label for="tanggal">Tanggal</label>
                <input type="date" id="tanggal" name="tanggal" required>
            </div>
            
            <div class="form-group">
                <label for="pertemuan">Pertemuan Ke</label>
                <input type="number" id="pertemuan" name="pertemuan" min="1" required>
            </div>
            
            <div class="form-group">
                <label for="materi">Materi</label>
                <textarea id="materi" name="materi" required></textarea>
            </div>
            
            <div class="form-group">
                <label for="metode">Metode</label>
                <select id="metode" name="metode" required>
                    <option value="">Pilih Metode</option>
                    <option value="Ceramah">Ceramah</option>
                    <option value="Diskusi">Diskusi</option>
                    <option value="Demonstrasi">Demonstrasi</option>
                    <option value="Praktikum">Praktikum</option>
                    <option value="Tugas">Tugas</option>
                </select>
            </div>
            
            <button type="submit" class="btn">Simpan</button>
        </form>
    </div>
</div>

<!-- Modal Edit Jurnal -->
<div id="edit-jurnal-modal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="document.getElementById('edit-jurnal-modal').style.display='none'">&times;</span>
        <h2>Edit Jurnal</h2>
        <form method="POST" action="">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" id="edit-id" name="id">
            
            <div class="form-group">
                <label for="edit-tanggal">Tanggal</label>
                <input type="date" id="edit-tanggal" name="tanggal" required>
            </div>
            
            <div class="form-group">
                <label for="edit-pertemuan">Pertemuan Ke</label>
                <input type="number" id="edit-pertemuan" name="pertemuan" min="1" required>
            </div>
            
            <div class="form-group">
                <label for="edit-materi">Materi</label>
                <textarea id="edit-materi" name="materi" required></textarea>
            </div>
            
            <div class="form-group">
                <label for="edit-metode">Metode</label>
                <select id="edit-metode" name="metode" required>
                    <option value="">Pilih Metode</option>
                    <option value="Ceramah">Ceramah</option>
                    <option value="Diskusi">Diskusi</option>
                    <option value="Demonstrasi">Demonstrasi</option>
                    <option value="Praktikum">Praktikum</option>
                    <option value="Tugas">Tugas</option>
                </select>
            </div>
            
            <button type="submit" class="btn">Update</button>
        </form>
    </div>
</div>

<script>
// Fungsi untuk pencarian jurnal
document.getElementById('search-jurnal').addEventListener('keyup', function() {
    const searchValue = this.value.toLowerCase();
    const rows = document.querySelectorAll('#jurnal-table tbody tr');
    
    rows.forEach(row => {
        const materi = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
        if (materi.includes(searchValue)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

// Fungsi untuk edit jurnal
function editJurnal(id, tanggal, pertemuan, materi, metode) {
    document.getElementById('edit-id').value = id;
    document.getElementById('edit-tanggal').value = tanggal;
    document.getElementById('edit-pertemuan').value = pertemuan;
    document.getElementById('edit-materi').value = materi;
    document.getElementById('edit-metode').value = metode;
    document.getElementById('edit-jurnal-modal').style.display = 'block';
}

// Fungsi untuk konfirmasi hapus
function confirmDelete(id) {
    if (confirm('Apakah Anda yakin ingin menghapus jurnal ini?')) {
        window.location.href = 'index.php?page=jurnal&action=delete&id=' + id;
    }
}
</script>