<?php
session_start();
  require_once __DIR__ . "/../main/auth.php";
require_once '../main/connect.php';

if (!isset($_SESSION['adminUsername'])) {
    header("Location: index.php"); // kembali ke login
    exit();
}
// helper untuk escape output
function e($s){ return htmlspecialchars($s, ENT_QUOTES); }

// ========== GET LISTS for dropdowns ==========
$siswaList = $conn->query("SELECT siswaId, siswaName FROM siswa ORDER BY siswaId ASC");
$bukuList  = $conn->query("SELECT bukuId, bukuJudul FROM buku ORDER BY bukuId ASC");
$adminList = $conn->query("SELECT adminId, adminUsername FROM admin ORDER BY adminId ASC");

// ========== CREATE ==========
if (isset($_POST["create"])) {
    $siswaId    = intval($_POST['siswa_id']);
    $bukuId     = intval($_POST['buku_id']);
    $adminId    = intval($_POST['admin_id']);
    $tanggalPinjam  = $_POST['tgl_pinjam'];
    $tanggalKembali = $_POST['tgl_kembali'];

    $stmt = $conn->prepare("INSERT INTO peminjaman (siswaId, bukuId, adminId, peminjamTanggalPinjam, peminjamTanggalKembali) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiss", $siswaId, $bukuId, $adminId, $tanggalPinjam, $tanggalKembali);
    $stmt->execute();
    $stmt->close();

    $_SESSION['flash'] = "Peminjaman berhasil ditambahkan.";
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ========== UPDATE ==========
if (isset($_POST["update"])) {
    $id          = intval($_POST['id']);
    $siswaId     = intval($_POST['siswa_id']);
    $bukuId      = intval($_POST['buku_id']);
    $adminId     = intval($_POST['admin_id']);
    $tanggalPinjam  = $_POST['tgl_pinjam'];
    $tanggalKembali = $_POST['tgl_kembali'];

    $stmt = $conn->prepare("UPDATE peminjaman SET siswaId=?, bukuId=?, adminId=?, peminjamTanggalPinjam=?, peminjamTanggalKembali=? WHERE peminjamanId=?");
    $stmt->bind_param("iiis si", $siswaId, $bukuId, $adminId, $tanggalPinjam, $tanggalKembali, $id);
    // NOTE: some PHP versions require contiguous types, so to be safe use "iiissi" (i,i,i,s,s,i)
    // Re-bind correctly:
    $stmt->close();

    // Re-prepare with correct types:
    $stmt = $conn->prepare("UPDATE peminjaman SET siswaId=?, bukuId=?, adminId=?, peminjamTanggalPinjam=?, peminjamTanggalKembali=? WHERE peminjamanId=?");
    $stmt->bind_param("iiissi", $siswaId, $bukuId, $adminId, $tanggalPinjam, $tanggalKembali, $id);
    $stmt->execute();
    $stmt->close();

    $_SESSION['flash'] = "Peminjaman berhasil diperbarui.";
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ========== DELETE ==========
if (isset($_GET["delete"])) {
    $id = intval($_GET["delete"]);
    $stmt = $conn->prepare("DELETE FROM peminjaman WHERE peminjamanId = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    $_SESSION['flash'] = "Peminjaman berhasil dihapus.";
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ========== FETCH peminjaman with joins for display ==========
$query = "SELECT p.*, s.siswaName, b.bukuJudul, a.adminUsername
          FROM peminjaman p
          LEFT JOIN siswa s ON p.siswaId = s.siswaId
          LEFT JOIN buku b  ON p.bukuId = b.bukuId
          LEFT JOIN admin a ON p.adminId = a.adminId
          ORDER BY p.peminjamanId DESC";
$data = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Peminjaman</title>

    <!-- Bootstrap & Fontawesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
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

    <!-- Flash -->
    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= e($_SESSION['flash']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-handshake me-2"></i> Data Peminjaman</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="fas fa-plus me-1"></i> Tambah Peminjaman</button>
    </div>

    <!-- Card total -->
    <div class="row mb-4">
        <div class="col-lg-4 col-md-6">
            <div class="card shadow-sm text-center border-start border-primary border-4">
                <div class="card-body">
                    <h5 class="card-title text-primary">Total Peminjaman</h5>
                    <p class="fs-3 fw-bold"><?= $conn->query("SELECT * FROM peminjaman")->num_rows ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card shadow-lg">
        <div class="card-header bg-white fw-bold py-3">Daftar Peminjaman</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>ID Pinjam</th>
                            <th>ID Siswa</th>
                            <th>ID Buku</th>
                            <th>ID Admin</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while ($row = $data->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= e($row['peminjamanId']) ?></td>
                            <td><?= e($row['siswaId']) ?></td>
                            <td><?= e($row['bukuId']) ?></td>
                            <td><?= e($row['adminId']) ?></td>
                            <td><?= e($row['peminjamTanggalPinjam']) ?></td>
                            <td><?= e($row['peminjamTanggalKembali']) ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-warning me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['peminjamanId'] ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="?delete=<?= $row['peminjamanId'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus data peminjaman ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>

                        <!-- EDIT MODAL -->
                        <div class="modal fade" id="modalEdit<?= $row['peminjamanId'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Peminjaman #<?= e($row['peminjamanId']) ?></h5>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="id" value="<?= e($row['peminjamanId']) ?>">

                                            <label>ID Siswa</label>
                                            <select name="siswa_id" class="form-control" required>
                                                <?php
                                                // fetch fresh list for edit dropdown
                                                $sList = $conn->query("SELECT siswaId, siswaName FROM siswa ORDER BY siswaId ASC");
                                                while ($s = $sList->fetch_assoc()):
                                                ?>
                                                    <option value="<?= e($s['siswaId']) ?>" <?= ($s['siswaId'] == $row['siswaId']) ? 'selected' : '' ?>>
                                                        <?= e($s['siswaId']) ?> - <?= e($s['siswaName']) ?>
                                                    </option>
                                                <?php endwhile; ?>
                                            </select>

                                            <label class="mt-2">ID Buku</label>
                                            <select name="buku_id" class="form-control" required>
                                                <?php
                                                $bList = $conn->query("SELECT bukuId, bukuJudul FROM buku ORDER BY bukuId ASC");
                                                while ($b = $bList->fetch_assoc()):
                                                ?>
                                                    <option value="<?= e($b['bukuId']) ?>" <?= ($b['bukuId'] == $row['bukuId']) ? 'selected' : '' ?>>
                                                        <?= e($b['bukuId']) ?> - <?= e($b['bukuJudul']) ?>
                                                    </option>
                                                <?php endwhile; ?>
                                            </select>

                                            <label class="mt-2">ID Admin</label>
                                            <select name="admin_id" class="form-control" required>
                                                <?php
                                                $aList = $conn->query("SELECT adminId, adminUsername FROM admin ORDER BY adminId ASC");
                                                while ($a = $aList->fetch_assoc()):
                                                ?>
                                                    <option value="<?= e($a['adminId']) ?>" <?= ($a['adminId'] == $row['adminId']) ? 'selected' : '' ?>>
                                                        <?= e($a['adminId']) ?> - <?= e($a['adminUsername']) ?>
                                                    </option>
                                                <?php endwhile; ?>
                                            </select>

                                            <label class="mt-2">Tanggal Pinjam</label>
                                            <input type="date" name="tgl_pinjam" value="<?= e($row['peminjamTanggalPinjam']) ?>" class="form-control" required>

                                            <label class="mt-2">Tanggal Kembali</label>
                                            <input type="date" name="tgl_kembali" value="<?= e($row['peminjamTanggalKembali']) ?>" class="form-control" required>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-primary" name="update">Simpan Perubahan</button>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- END EDIT MODAL -->

                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/inc/footer.php'; ?>
</div>

<!-- ADD MODAL -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header"><h5>Tambah Peminjaman</h5></div>
                <div class="modal-body">
                    <label>ID Siswa</label>
                    <select name="siswa_id" class="form-control" required>
                        <option value="">-- Pilih Siswa --</option>
                        <?php
                        // reset pointer & use initial $siswaList (we fetched earlier)
                        $siswaList2 = $conn->query("SELECT siswaId, siswaName FROM siswa ORDER BY siswaId ASC");
                        while ($s = $siswaList2->fetch_assoc()):
                        ?>
                            <option value="<?= e($s['siswaId']) ?>"><?= e($s['siswaId']) ?> - <?= e($s['siswaName']) ?></option>
                        <?php endwhile; ?>
                    </select>

                    <label class="mt-2">ID Buku</label>
                    <select name="buku_id" class="form-control" required>
                        <option value="">-- Pilih Buku --</option>
                        <?php
                        $bukuList2 = $conn->query("SELECT bukuId, bukuJudul FROM buku ORDER BY bukuId ASC");
                        while ($b = $bukuList2->fetch_assoc()):
                        ?>
                            <option value="<?= e($b['bukuId']) ?>"><?= e($b['bukuId']) ?> - <?= e($b['bukuJudul']) ?></option>
                        <?php endwhile; ?>
                    </select>

                    <label class="mt-2">ID Admin</label>
                    <select name="admin_id" class="form-control" required>
                        <option value="">-- Pilih Admin --</option>
                        <?php
                        $adminList2 = $conn->query("SELECT adminId, adminUsername FROM admin ORDER BY adminId ASC");
                        while ($a = $adminList2->fetch_assoc()):
                        ?>
                            <option value="<?= e($a['adminId']) ?>"><?= e($a['adminId']) ?> - <?= e($a['adminUsername']) ?></option>
                        <?php endwhile; ?>
                    </select>

                    <label class="mt-2">Tanggal Pinjam</label>
                    <input type="date" name="tgl_pinjam" class="form-control" required>

                    <label class="mt-2">Tanggal Kembali</label>
                    <input type="date" name="tgl_kembali" class="form-control" required>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" name="create">Tambah</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
