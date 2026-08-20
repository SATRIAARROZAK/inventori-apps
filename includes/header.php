<?php
// Mendapatkan nama file saat ini untuk menu aktif
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'Modul Manajemen Inventori' ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; }
        .sidebar { min-height: 100vh; width: 250px; background-color: #0f172a; color: white; transition: all 0.3s; }
        .sidebar a { color: #cbd5e1; text-decoration: none; padding: 12px 20px; display: block; border-radius: 8px; margin: 0 10px 5px 10px; }
        .sidebar a:hover, .sidebar a.active { background-color: #3b82f6; color: white; }
        .sidebar .icon { margin-right: 10px; }
        .main-content { flex-grow: 1; min-width: 0; }
        .top-navbar { background-color: white; border-bottom: 1px solid #e2e8f0; padding: 15px 25px; }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>
        
        <!-- Main Content Area -->
        <div class="main-content">
            <!-- Top Navbar -->
            <div class="top-navbar d-flex justify-content-between align-items-center mb-4 shadow-sm">
                <h4 class="mb-0 fw-bold text-secondary"><?= isset($page_title) ? $page_title : 'Dashboard' ?></h4>
                <div class="user-profile d-flex align-items-center">
                    <img src="https://ui-avatars.com/api/?name=Admin+User&background=3b82f6&color=fff" class="rounded-circle me-2" width="35" height="35" alt="User">
                    <span class="fw-medium">Admin User</span>
                </div>
            </div>
            
            <!-- Page Content -->
            <div class="container-fluid px-4 pb-4">
