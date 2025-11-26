<?php
session_start();
require_once '../main/connect.php';
require_once __DIR__ . '/../main/auth.php'; // __DIR__ = folder file ini sekarang

if (!isset($_SESSION['adminUsername'])) {
    header("Location: index.php"); // kembali ke login
    exit();
}
// Escape helper
function e($s){ return htmlspecialchars($s, ENT_QUOTES); }

/* ============================
   CREATE BUKU
============================ */
if (isset($_POST['create'])) {
    $judul      = trim($_POST['bukuJudul']);
    $desc       = trim($_POST['bukuDesc']);
    $penulis    = trim($_POST['bukuPenulis']);
    $penerbit   = trim($_POST['bukuPenerbit']);
    $tahun      = intval($_POST['bukuTahun']);
    $stock      = intval($_POST['bukuStock']);

    $stmt = $conn->prepare("INSERT INTO buku (bukuJudul, bukuDesc, bukuPenulis, bukuPenerbit, bukuTahun, bukuStock) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssii", $judul, $desc, $penulis, $penerbit, $tahun, $stock);
    $stmt->execute();
    $stmt->close();

    $_SESSION['flash'] = "Buku berhasil ditambahkan.";
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

/* ============================
   UPDATE BUKU
============================ */
if (isset($_POST['update'])) {
    $id         = intval($_POST['bukuId']);
    $judul      = trim($_POST['bukuJudul']);
    $desc       = trim($_POST['bukuDesc']);
    $penulis    = trim($_POST['bukuPenulis']);
    $penerbit   = trim($_POST['bukuPenerbit']);
    $tahun      = intval($_POST['bukuTahun']);
    $stock      = intval($_POST['bukuStock']);

    $stmt = $conn->prepare("UPDATE buku SET bukuJudul=?, bukuDesc=?, bukuPenulis=?, bukuPenerbit=?, bukuTahun=?, bukuStock=? WHERE bukuId=?");
    $stmt->bind_param("ssssiii", $judul, $desc, $penulis, $penerbit, $tahun, $stock, $id);
    $stmt->execute();
    $stmt->close();

    $_SESSION['flash'] = "Data buku berhasil diperbarui.";
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

/* ============================
   DELETE BUKU
============================ */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM buku WHERE bukuId = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    $_SESSION['flash'] = "Data buku berhasil dihapus.";
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Data Buku</title>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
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

<?php require_once __DIR__ . '/inc/sidebar.php'; ?>

<div class="content">
<?php require_once __DIR__ . '/inc/navbar.php'; ?>

<!-- FLASH MESSAGE -->
<?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= e($_SESSION['flash']) ?>
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-book me-2"></i> Data Buku</h2>
        <button class="btn btn-primary rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus me-1"></i> Tambah Buku
        </button>
    </div>

    <!-- CARD TOTAL BUKU -->
    <div class="row mb-4">
        <div class="col-lg-4">
            <div class="card text-center shadow-sm border-start border-primary border-5">
                <div class="card-body">
                    <h5 class="text-primary">Total Buku</h5>
                    <p class="fs-3 fw-bold">
                        <?= $conn->query("SELECT * FROM buku")->num_rows ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- TABLE BUKU -->
    <div class="card shadow-lg">
        <div class="card-header bg-white fw-bold py-3">Daftar Buku Perpustakaan</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr class="table-light">
                            <th>#</th>
                            <th>Judul Buku</th>
                            <th>Deskripsi</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Stock</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php
                        $no = 1;
                        $res = $conn->query("SELECT * FROM buku ORDER BY bukuId DESC");
                        while ($r = $res->fetch_assoc()):
                    ?>

                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="fw-bold"><?= e($r['bukuJudul']) ?></td>
                            <td><?= e($r['bukuDesc']) ?></td>
                            <td><?= e($r['bukuPenulis']) ?></td>
                            <td><?= e($r['bukuPenerbit']) ?></td>
                            <td><?= e($r['bukuTahun']) ?></td>
                            <td><?= e($r['bukuStock']) ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#edit<?= $r['bukuId'] ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a onclick="return confirm('Hapus buku ini?')" href="?delete=<?= $r['bukuId'] ?>" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>

                        <!-- MODAL EDIT -->
                        <div class="modal fade" id="edit<?= $r['bukuId'] ?>">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Buku</h5>
                                        </div>

                                        <div class="modal-body">
                                            <input type="hidden" name="bukuId" value="<?= $r['bukuId'] ?>">

                                            <label>Judul Buku</label>
                                            <input name="bukuJudul" value="<?= e($r['bukuJudul']) ?>" class="form-control" required>

                                            <label class="mt-2">Deskripsi</label>
                                            <textarea name="bukuDesc" class="form-control"><?= e($r['bukuDesc']) ?></textarea>

                                            <label class="mt-2">Penulis</label>
                                            <input name="bukuPenulis" value="<?= e($r['bukuPenulis']) ?>" class="form-control">

                                            <label class="mt-2">Penerbit</label>
                                            <input name="bukuPenerbit" value="<?= e($r['bukuPenerbit']) ?>" class="form-control">

                                            <label class="mt-2">Tahun</label>
                                            <input type="number" name="bukuTahun" value="<?= e($r['bukuTahun']) ?>" class="form-control">

                                            <label class="mt-2">Stock</label>
                                            <input type="number" name="bukuStock" value="<?= e($r['bukuStock']) ?>" class="form-control">

                                        </div>

                                        <div class="modal-footer">
                                            <button class="btn btn-primary" name="update">Simpan Perubahan</button>
                                            <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    <?php endwhile; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/inc/footer.php'; ?>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog">
        <div class="modal-content">

            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Buku</h5>
                </div>

                <div class="modal-body">
                    <label>Judul Buku</label>
                    <input name="bukuJudul" class="form-control" required>

                    <label class="mt-2">Deskripsi</label>
                    <textarea name="bukuDesc" class="form-control"></textarea>

                    <label class="mt-2">Penulis</label>
                    <input name="bukuPenulis" class="form-control">

                    <label class="mt-2">Penerbit</label>
                    <input name="bukuPenerbit" class="form-control">

                    <label class="mt-2">Tahun</label>
                    <input type="number" name="bukuTahun" class="form-control">

                    <label class="mt-2">Stock</label>
                    <input type="number" name="bukuStock" class="form-control">
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary" name="create">Tambah</button>
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>

            </form>

        </div>
    </div>
</div>

</body>
</html>
