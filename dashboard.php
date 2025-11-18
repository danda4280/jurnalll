<?php
// Query untuk mendapatkan data statistik
 $id_guru = $_SESSION['user_id'];

// Total jurnal
 $query_total_jurnal = "SELECT COUNT(*) as total FROM jurnal WHERE id_guru = $id_guru";
 $result_total_jurnal = mysqli_query($conn, $query_total_jurnal);
 $total_jurnal = mysqli_fetch_assoc($result_total_jurnal)['total'];

// Total siswa
 $query_total_siswa = "SELECT COUNT(*) as total FROM siswa";
 $result_total_siswa = mysqli_query($conn, $query_total_siswa);
 $total_siswa = mysqli_fetch_assoc($result_total_siswa)['total'];

// Total absensi hari ini
 $today = date('Y-m-d');
 $query_absensi_today = "SELECT COUNT(*) as total FROM absensi WHERE id_guru = $id_guru AND tanggal = '$today'";
 $result_absensi_today = mysqli_query($conn, $query_absensi_today);
 $total_absensi_today = mysqli_fetch_assoc($result_absensi_today)['total'];

// Data untuk grafik kehadiran (7 hari terakhir)
 $query_attendance = "SELECT DATE(tanggal) as tanggal, SUM(hadir) as hadir, SUM(sakit) as sakit, SUM(izin) as izin, SUM(alpa) as alpa 
                     FROM absensi 
                     WHERE id_guru = $id_guru AND tanggal >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                     GROUP BY DATE(tanggal)
                     ORDER BY tanggal ASC";
 $result_attendance = mysqli_query($conn, $query_attendance);

 $attendance_data = [];
while ($row = mysqli_fetch_assoc($result_attendance)) {
    $attendance_data[] = $row;
}
?>

<div class="dashboard-title">Dashboard Absensi Siswa</div>
<div class="dashboard-subtitle">Transparansi kehadiran siswa untuk semua</div>

<div class="dashboard-cards">
    <div class="card">
        <div class="card-title">Total Jurnal</div>
        <div class="card-value"><?php echo $total_jurnal; ?></div>
    </div>
    
    <div class="card">
        <div class="card-title">Total Siswa</div>
        <div class="card-value"><?php echo $total_siswa; ?></div>
    </div>
    
    <div class="card">
        <div class="card-title">Absensi Hari Ini</div>
        <div class="card-value"><?php echo $total_absensi_today; ?></div>
    </div>
</div>

<div class="table-container">
    <div class="search-container">
        <input type="text" class="search-input" placeholder="Cari siswa..." id="search-student">
    </div>
    
    <table id="attendance-table">
        <thead>
            <tr>
                <th>NO</th>
                <th>NAMA SISWA</th>
                <th>STATUS TERAKHIR</th>
                <th>HADIR</th>
                <th>SAKIT</th>
                <th>IZIN</th>
                <th>ALPA</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query_students = "SELECT s.*, 
                              (SELECT status FROM absensi_siswa asi 
                               JOIN absensi a ON asi.id_absensi = a.id 
                               WHERE asi.id_siswa = s.id AND a.id_guru = $id_guru 
                               ORDER BY a.tanggal DESC, a.pertemuan DESC LIMIT 1) as last_status,
                              (SELECT COUNT(*) FROM absensi_siswa asi 
                               JOIN absensi a ON asi.id_absensi = a.id 
                               WHERE asi.id_siswa = s.id AND a.id_guru = $id_guru AND asi.status = 'Hadir') as hadir_count,
                              (SELECT COUNT(*) FROM absensi_siswa asi 
                               JOIN absensi a ON asi.id_absensi = a.id 
                               WHERE asi.id_siswa = s.id AND a.id_guru = $id_guru AND asi.status = 'Sakit') as sakit_count,
                              (SELECT COUNT(*) FROM absensi_siswa asi 
                               JOIN absensi a ON asi.id_absensi = a.id 
                               WHERE asi.id_siswa = s.id AND a.id_guru = $id_guru AND asi.status = 'Izin') as izin_count,
                              (SELECT COUNT(*) FROM absensi_siswa asi 
                               JOIN absensi a ON asi.id_absensi = a.id 
                               WHERE asi.id_siswa = s.id AND a.id_guru = $id_guru AND asi.status = 'Alpa') as alpa_count
                              FROM siswa s";
            $result_students = mysqli_query($conn, $query_students);
            $no = 1;
            
            while ($student = mysqli_fetch_assoc($result_students)) {
                $last_status = $student['last_status'] ? $student['last_status'] : '-';
                $hadir_count = $student['hadir_count'] ? $student['hadir_count'] : 0;
                $sakit_count = $student['sakit_count'] ? $student['sakit_count'] : 0;
                $izin_count = $student['izin_count'] ? $student['izin_count'] : 0;
                $alpa_count = $student['alpa_count'] ? $student['alpa_count'] : 0;
                
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>" . $student['nama'] . "</td>";
                echo "<td>" . $last_status . "</td>";
                echo "<td>" . $hadir_count . "</td>";
                echo "<td>" . $sakit_count . "</td>";
                echo "<td>" . $izin_count . "</td>";
                echo "<td>" . $alpa_count . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<script>
// Fungsi untuk pencarian siswa
document.getElementById('search-student').addEventListener('keyup', function() {
    const searchValue = this.value.toLowerCase();
    const rows = document.querySelectorAll('#attendance-table tbody tr');
    
    rows.forEach(row => {
        const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
        if (name.includes(searchValue)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>