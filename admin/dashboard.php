<?php


session_start();

// Jika belum login, redirect ke login
if (!isset($_SESSION['adminUsername'])) {
    header("Location: index.php"); // kembali ke login
    exit();
}

$adminName = $_SESSION['adminUsername'];

require_once '../main/connect.php';
require_once '../main/auth.php';

// Total Siswa
$q1 = $conn->query("SELECT COUNT(*) AS total FROM siswa");
$total_siswa = $q1 ? $q1->fetch_assoc()['total'] : 0;

// Total Buku
$q2 = $conn->query("SELECT COUNT(*) AS total FROM buku");
$total_buku = $q2 ? $q2->fetch_assoc()['total'] : 0;

// Total Peminjaman Aktif (belum dikembalikan)
// Total Peminjaman
$q3 = $conn->query("SELECT COUNT(*) AS total FROM peminjaman");
$total_pinjam = $q3 ? $q3->fetch_assoc()['total'] : 0;


// Total Admin
$q4 = $conn->query("SELECT COUNT(*) AS total FROM admin");
$total_admin = $q4 ? $q4->fetch_assoc()['total'] : 0;

// Simpan di array untuk template
$data_dashboard = [
    'siswa_aktif' => $total_siswa,
    'total_buku' => $total_buku,
    'peminjaman_aktif' => $total_pinjam,
    'total_admin' => $total_admin
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin - Perpustakaan</title>

<!-- Bootstrap CSS & FontAwesome -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

 <style>
        /* Desain Layout Admin - tetap sama seperti aslinya */
        :root { --sidebar-width: 250px; --main-blue: #007bff; --sidebar-bg: #050049ff; }
        body { background-color: #f8f9fa; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        .content { margin-left: var(--sidebar-width); padding: 20px; min-height: 100vh; }
        .navbar-top { background-color: white; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 20px; padding: 10px 20px; border-radius: 8px; }
        .profile-img { object-fit: cover; border: 2px solid var(--main-blue); }
        .card { border-radius: 10px; }
        .sidebar { width: 280px; flex-shrink: 0; background-color: #050049; color: #ecf0f1; padding-top: 50px !important; position: fixed; height: 100vh; overflow-y: auto; }
        .sidebar .nav-link { color: #ecf0f1; padding: 15px 20px; font-size: 1.1rem; border-radius: 8px; transition: background-color 0.3s, color 0.3s; }
        .sidebar .nav-link:hover { background-color: #34495e; color: #ffffff; }
        .sidebar .nav-link.active { background-color: #007bff; color: #ffffff; font-weight: bold; }
        @media (max-width: 992px) { .content { margin-left: 0; padding-top: 10px; } .navbar-top { display: none !important; } }
    </style>
</head>
<body>

<?php require_once __DIR__ . '/inc/sidebar.php'; 
 ?>

<div class="content">
    <!-- Top Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4 rounded-3 d-none d-lg-block">
        <div class="container-fluid">
            <span class="navbar-text text-dark fw-bold">Selamat datang kembali, Admin!</span>
        </div>
    </nav>

    <div class="container-fluid p-0">
        <h2 class="mb-4 text-dark"><i class="fas fa-tachometer-alt me-2"></i> Dashboard Perpustakaan</h2>

        <div class="row">
            <!-- Jumlah Siswa Aktif -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-start border-primary border-5 shadow h-100 py-2">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Jumlah Siswa Aktif</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($data_dashboard['siswa_aktif']) ?> Siswa</div>
                        </div>
                        <i class="fas fa-user-graduate fa-2x text-primary"></i>
                    </div>
                </div>
            </div>

            <!-- Total Buku -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-start border-success border-5 shadow h-100 py-2">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Koleksi Buku</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($data_dashboard['total_buku']) ?> Buku</div>
                        </div>
                        <i class="fas fa-book-open fa-2x text-success"></i>
                    </div>
                </div>
            </div>

            <!-- Peminjaman Aktif -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-start border-info border-5 shadow h-100 py-2">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Peminjaman Aktif</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($data_dashboard['peminjaman_aktif']) ?> Transaksi</div>
                        </div>
                        <i class="fas fa-handshake fa-2x text-info"></i>
                    </div>
                </div>
            </div>

            <!-- Total Admin -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-start border-warning border-5 shadow h-100 py-2">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Petugas</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($data_dashboard['total_admin']) ?> Orang</div>
                        </div>
                        <i class="fas fa-user-cog fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pemberitahuan -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-white">
                        <h6 class="m-0 font-weight-bold text-primary">Pemberitahuan & Kegiatan Terakhir</h6>
                    </div>
                    <div class="card-body">
                        <p>Selamat datang kembali, Admin Perpustakaan!</p>
                        <ul>
                            <li><?= number_format($data_dashboard['peminjaman_aktif']) ?> peminjaman aktif saat ini.</li>
                            <li><?= number_format($data_dashboard['total_buku']) ?> buku tersedia dalam koleksi.</li>
                            <li><?= number_format($data_dashboard['siswa_aktif']) ?> siswa terdaftar.</li>
                        </ul>
                        <hr>
                        <a href="#" class="btn btn-sm btn-outline-primary">Lihat Detail Laporan</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <?php require_once __DIR__ . '/inc/footer.php';
 ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>