<?php

// Pastikan variabel $current_page sudah didefinisikan di file pemanggil
if (!isset($current_page)) {
    $current_page = '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        :root {
            --sidebar-width: 250px;
            --main-blue: #007bff; 
            --sidebar-bg: #050049ff;
        }

        body {
            background: #f8f9fa;
            margin: 0;
            font-family: 'Inter', sans-serif;
        }

        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: var(--sidebar-bg);
            color: white;
            padding-top: 25px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.2);
            z-index: 1000;
        }

        .sidebar .nav-link {
            color: #ecf0f1;
            padding: 12px 25px;
            transition: 0.3s;
        }

        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            background-color: #34495e;
            border-left: 3px solid var(--main-blue);
            color: white;
        }

        .sidebar .nav-link.active i {
            color: var(--main-blue);
        }

        @media(max-width: 992px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding-top: 10px;
            }
            .sidebar .nav {
                flex-direction: row !important;
                justify-content: space-around;
            }
        }

        /* Konten utama */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
        }

        @media(max-width: 992px) {
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

<div class="sidebar d-flex flex-column">
    <h4 class="text-center mb-4">PERPUSTAKAAN</h4>

    <ul class="nav flex-column flex-grow-1">
        <li class="nav-item mb-2">
            <a class="nav-link <?= $current_page == 'dashboard' ? 'active' : '' ?>" href="dashboard.php">
                <i class="fas fa-home me-2"></i> Dashboard
            </a>
        </li>

        <li class="nav-item mb-2">
            <a class="nav-link <?= $current_page == 'siswa' ? 'active' : '' ?>" href="siswa.php">
                <i class="fas fa-user-graduate me-2"></i> Data Siswa
            </a>
        </li>

        <li class="nav-item mb-2">
            <a class="nav-link <?= $current_page == 'buku' ? 'active' : '' ?>" href="buku.php">
                <i class="fas fa-book me-2"></i> Data Buku
            </a>
        </li>

        <li class="nav-item mb-2">
            <a class="nav-link <?= $current_page == 'peminjaman' ? 'active' : '' ?>" href="peminjaman.php">
                <i class="fas fa-handshake me-2"></i> Peminjaman
            </a>
        </li>

        <li class="nav-item mb-2">
            <a class="nav-link <?= $current_page == 'admin' ? 'active' : '' ?>" href="admin.php">
                <i class="fas fa-user-cog me-2"></i> Data Admin
            </a>
        </li>
    </ul>

    <ul class="nav flex-column mt-auto pb-3">
        <li class="nav-item">
            <a class="nav-link" href="logout.php">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </a>
        </li>
    </ul>
</div>
