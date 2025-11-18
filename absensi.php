<?php
 $id_guru = $_SESSION['user_id'];

// Proses tambah absensi
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $tanggal = $_POST['tanggal'];
    $pertemuan = $_POST['pertemuan'];
    
    // Cek apakah absensi untuk tanggal dan pertemuan ini sudah ada
    $check_query = "SELECT * FROM absensi WHERE id_guru = $id_guru AND tanggal = '$tanggal' AND pertemuan = $pertemuan";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) == 0) {
        // Insert absensi baru
        $query = "INSERT INTO absensi (id_guru, tanggal, pertemuan) VALUES ($id_guru, '$tanggal', $pertemuan)";
        mysqli_query($conn, $query);
        $id_absensi = mysqli_insert_id($conn);
        
        // Insert detail absensi untuk setiap siswa
        $query_siswa = "SELECT * FROM siswa";
        $result_siswa = mysqli_query($conn, $query_siswa);
        
        while ($siswa = mysqli_fetch_assoc($result_siswa)) {
            $status = isset($_POST['status_' . $siswa['id']]) ? $_POST['status_' . $siswa['id']] : 'Alpa';
            $query_detail = "INSERT INTO absensi_siswa (id_absensi, id_siswa, status) VALUES ($id_absensi, {$siswa['id']}, '$status')";
            mysqli_query($conn, $query_detail);
        }
        
        // Update statistik absensi
        updateAttendanceStats($id_absensi);
    }
    
    header('Location: index.php?page=absensi');
    exit;
}

// Proses edit absensi
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id = $_POST['id'];
    
    // Update detail absensi untuk setiap siswa
    $query_siswa = "SELECT * FROM siswa";
    $result_siswa = mysqli_query($conn, $query_siswa);
    
    while ($siswa = mysqli_fetch_assoc($result_siswa)) {
        $status = isset($_POST['status_' . $siswa['id']]) ? $_POST['status_' . $siswa['id']] : 'Alpa';
        
        // Cek apakah detail absensi sudah ada
        $check_detail = "SELECT * FROM absensi_siswa WHERE id_absensi = $id AND id_siswa = {$siswa['id']}";
        $result_detail = mysqli_query($conn, $check_detail);
        
        if (mysqli_num_rows($result_detail) > 0) {
            // Update existing record
            $query_detail = "UPDATE absensi_siswa SET status = '$status' WHERE id_absensi = $id AND id_siswa = {$siswa['id']}";
            mysqli_query($conn, $query_detail);
        } else {
            // Insert new record
            $query_detail = "INSERT INTO absensi_siswa (id_absensi, id_siswa, status) VALUES ($id, {$siswa['id']}, '$status')";
            mysqli_query($conn, $query_detail);
        }
    }
    
    // Update statistik absensi
    updateAttendanceStats($id);
    
    header('Location: index.php?page=absensi');
    exit;
}

// Proses hapus absensi
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Hapus detail absensi
    $query_detail = "DELETE FROM absensi_siswa WHERE id_absensi = $id";
    mysqli_query($conn, $query_detail);
    
    // Hapus absensi
    $query = "DELETE FROM absensi WHERE id = $id AND id_guru = $id_guru";
    mysqli_query($conn, $query);
    
    header('Location: index.php?page=absensi');
    exit;
}

// Fungsi untuk update statistik absensi
function updateAttendanceStats($id_absensi) {
    global $conn;
    
    // Hitung jumlah untuk setiap status
    $query_stats = "SELECT 
                    SUM(CASE WHEN status = 'Hadir' THEN 1 ELSE 0 END) as hadir,
                    SUM(CASE WHEN status = 'Sakit' THEN 1 ELSE 0 END) as sakit,
                    SUM(CASE WHEN status = 'Izin' THEN 1 ELSE 0 END) as izin,
                    SUM(CASE WHEN status = 'Alpa' THEN 1 ELSE 0 END) as alpa
                    FROM absensi_siswa WHERE id_absensi = $id_absensi";
    $result_stats = mysqli_query($conn, $query_stats);
    $stats = mysqli_fetch_assoc($result_stats);
    
    // Update tabel absensi
    $query_update = "UPDATE absensi SET 
                    hadir = {$stats['hadir']},
                    sakit = {$stats['sakit']},
                    izin = {$stats['izin']},
                    alpa = {$stats['alpa']}
                    WHERE id = $id_absensi";
    mysqli_query($conn, $query_update);
}

// Ambil data absensi
 $query = "SELECT * FROM absensi WHERE id_guru = $id_guru ORDER BY tanggal DESC, pertemuan DESC";
 $result = mysqli_query($conn, $query);

// Ambil data siswa untuk dropdown
 $query_siswa = "SELECT * FROM siswa";
 $result_siswa = mysqli_query($conn, $query_siswa);
 $siswa_list = [];
while ($siswa = mysqli_fetch_assoc($result_siswa)) {
    $siswa_list[] = $siswa;
}
?>

<div class="dashboard-title">Input Absensi Harian</div>

<button class="add-btn" onclick="document.getElementById('add-absensi-modal').style.display='block'">Input Absensi</button>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>TANGGAL</th>
                <th>PERTEMUAN</th>
                <th>HADIR</th>
                <th>SAKIT</th>
                <th>IZIN</th>
                <th>ALPA</th>
                <th>AKSI</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
            <tr>
                <td><?php echo format_tanggal($row['tanggal']); ?></td>
                <td><?php echo $row['pertemuan']; ?></td>
                <td><?php echo $row['hadir']; ?></td>
                <td><?php echo $row['sakit']; ?></td>
                <td><?php echo $row['izin']; ?></td>
                <td><?php echo $row['alpa']; ?></td>
                <td>
                    <button class="action-btn edit-btn" onclick="editAbsensi(<?php echo $row['id']; ?>)">Edit</button>
                    <button class="action-btn delete-btn" onclick="confirmDelete(<?php echo $row['id']; ?>)">Hapus</button>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah Absensi -->
<div id="add-absensi-modal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="document.getElementById('add-absensi-modal').style.display='none'">&times;</span>
        <h2>Input Absensi</h2>
        <form method="POST" action="">
            <input type="hidden" name="action" value="add">
            
            <div class="form-group">
                <label for="tanggal">Tanggal *</label>
                <input type="date" id="tanggal" name="tanggal" required>
            </div>
            
            <div class="form-group">
                <label for="pertemuan">Pertemuan Ke - *</label>
                <select id="pertemuan" name="pertemuan" required>
                    <option value="">Pilih Pertemuan</option>
                    <option value="1">Pertemuan 1</option>
                    <option value="2">Pertemuan 2</option>
                    <option value="3">Pertemuan 3</option>
                    <option value="4">Pertemuan 4</option>
                    <option value="5">Pertemuan 5</option>
                    <option value="6">Pertemuan 6</option>
                    <option value="7">Pertemuan 7</option>
                    <option value="8">Pertemuan 8</option>
                </select>
            </div>
            
            <h3>Status Kehadiran Siswa</h3>
            <?php foreach ($siswa_list as $siswa): ?>
            <div class="form-group">
                <label><?php echo $siswa['nama']; ?></label>
                <select name="status_<?php echo $siswa['id']; ?>">
                    <option value="Hadir">Hadir</option>
                    <option value="Sakit">Sakit</option>
                    <option value="Izin">Izin</option>
                    <option value="Alpa">Alpa</option>
                </select>
            </div>
            <?php endforeach; ?>
            
            <button type="submit" class="btn">Simpan</button>
        </form>
    </div>
</div>

<!-- Modal Edit Absensi -->
<div id="edit-absensi-modal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="document.getElementById('edit-absensi-modal').style.display='none'">&times;</span>
        <h2>Edit Absensi</h2>
        <form method="POST" action="">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" id="edit-id" name="id">
            
            <h3>Status Kehadiran Siswa</h3>
            <?php foreach ($siswa_list as $siswa): ?>
            <div class="form-group">
                <label><?php echo $siswa['nama']; ?></label>
                <select name="status_<?php echo $siswa['id']; ?>" id="status_<?php echo $siswa['id']; ?>">
                    <option value="Hadir">Hadir</option>
                    <option value="Sakit">Sakit</option>
                    <option value="Izin">Izin</option>
                    <option value="Alpa">Alpa</option>
                </select>
            </div>
            <?php endforeach; ?>
            
            <button type="submit" class="btn">Update</button>
        </form>
    </div>
</div>

<script>
// Fungsi untuk edit absensi
function editAbsensi(id) {
    document.getElementById('edit-id').value = id;
    
    // Load data absensi siswa
    fetch('get_attendance.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            data.forEach(item => {
                const select = document.getElementById('status_' + item.id_siswa);
                if (select) {
                    select.value = item.status;
                }
            });
            
            document.getElementById('edit-absensi-modal').style.display = 'block';
        })
        .catch(error => console.error('Error:', error));
}

// Fungsi untuk konfirmasi hapus
function confirmDelete(id) {
    if (confirm('Apakah Anda yakin ingin menghapus data absensi ini?')) {
        window.location.href = 'index.php?page=absensi&action=delete&id=' + id;
    }
}
</script>