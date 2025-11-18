<?php
require_once 'config.php';
require_once 'functions.php';
require_login();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $query = "SELECT asi.id_siswa, asi.status 
              FROM absensi_siswa asi 
              WHERE asi.id_absensi = $id";
    $result = mysqli_query($conn, $query);
    
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    
    echo json_encode($data);
}
?>