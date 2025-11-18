<?php
require_once 'config.php';
require_once 'functions.php';
require_login();
// Start output buffering so included pages can send headers (redirects)
ob_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Jurnal Sekolah</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
        }
        
        .header {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .btn {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            border-radius: 5px;
            padding: 8px 15px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .btn:hover {
            background-color: rgba(255, 255, 255, 0.3);
        }
        
        .container {
            display: flex;
            min-height: calc(100vh - 60px);
        }
        
        .sidebar {
            width: 250px;
            background-color: #fff;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .nav-menu {
            list-style: none;
        }
        
        .nav-item {
            border-bottom: 1px solid #eee;
        }
        
        .nav-link {
            display: block;
            padding: 15px 20px;
            color: #333;
            text-decoration: none;
            transition: background-color 0.3s, color 0.3s;
        }
        
        .nav-link:hover, .nav-link.active {
            background-color: #f0f0f0;
            color: #6a11cb;
        }
        
        .content {
            flex: 1;
            padding: 30px;
        }
        
        .dashboard-title {
            font-size: 28px;
            margin-bottom: 20px;
            color: #333;
        }
        
        .dashboard-subtitle {
            font-size: 16px;
            color: #666;
            margin-bottom: 30px;
        }
        
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .card {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .card-title {
            font-size: 18px;
            margin-bottom: 10px;
            color: #333;
        }
        
        .card-value {
            font-size: 36px;
            font-weight: bold;
            color: #6a11cb;
        }
        
        .search-container {
            margin-bottom: 20px;
        }
        
        .search-input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        .table-container {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background-color: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 1px solid #eee;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        tr:last-child td {
            border-bottom: none;
        }
        
        .action-btn {
            padding: 5px 10px;
            margin-right: 5px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .edit-btn {
            background-color: #4CAF50;
            color: white;
        }
        
        .delete-btn {
            background-color: #f44336;
            color: white;
        }
        
        .add-btn {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            cursor: pointer;
            font-size: 16px;
            margin-bottom: 20px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        .form-group textarea {
            height: 100px;
            resize: vertical;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }
        
        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 20px;
            border-radius: 10px;
            width: 80%;
            max-width: 600px;
        }
        
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .close:hover {
            color: #000;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">TIK</div>
        <div class="user-info">
            <span>Guru: <?php echo $_SESSION['user_name']; ?></span>
            <button class="btn" onclick="window.location.reload()">Refresh</button>
            <button class="btn" onclick="window.location.href='logout.php'">Logout</button>
        </div>
    </header>
    
    <div class="container">
        <aside class="sidebar">
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="index.php?page=jurnal" class="nav-link <?php echo (isset($_GET['page']) && $_GET['page'] == 'jurnal') ? 'active' : ''; ?>">Jurnal</a>
                </li>
                <li class="nav-item">
                    <a href="index.php?page=absensi" class="nav-link <?php echo (isset($_GET['page']) && $_GET['page'] == 'absensi') ? 'active' : ''; ?>">Absensi</a>
                </li>
                <li class="nav-item">
                    <a href="index.php?page=siswa" class="nav-link <?php echo (isset($_GET['page']) && $_GET['page'] == 'siswa') ? 'active' : ''; ?>">Siswa</a>
                </li>
                <li class="nav-item">
                    <a href="index.php?page=dashboard" class="nav-link <?php echo (!isset($_GET['page']) || $_GET['page'] == 'dashboard') ? 'active' : ''; ?>">Dashboard</a>
                </li>
            </ul>
        </aside>
        
        <main class="content">
            <?php
            $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
            
            switch ($page) {
                case 'jurnal':
                    include 'jurnal.php';
                    break;
                case 'absensi':
                    include 'absensi.php';
                    break;
                case 'siswa':
                    include 'siswa.php';
                    break;
                case 'dashboard':
                default:
                    include 'dashboard.php';
                    break;
            }
            ?>
        </main>
    </div>
    <?php
    // Flush output buffer (send buffered output)
    if (ob_get_level()) {
        ob_end_flush();
    }
    ?>
</body>
</html>