<?php
session_start();

require_once __DIR__ . '/../main/auth.php'; // __DIR__ = folder file ini sekarang

require_once '../main/connect.php';


if (!isset($_SESSION['adminUsername'])) {
    header("Location: index.php"); // kembali ke login
    exit();
}
// helper escape
function e($s){ return htmlspecialchars($s, ENT_QUOTES); }

// CREATE
if (isset($_POST['create'])) {
    $nis    = trim($_POST['siswaNIS']);
    $name   = trim($_POST['siswaName']);
    $class  = trim($_POST['siswaClass']);
    $hp     = trim($_POST['siswaHp']);
    $reg_raw = $_POST['siswaRegisterDate'] ?? '';
    $status = $_POST['siswaStatus'] ?? 'inactive';

    // convert datetime-local to unix timestamp (int); if empty use time()
    $reg_ts = $reg_raw ? intval(strtotime($reg_raw)) : time();

    $stmt = $conn->prepare("INSERT INTO siswa (siswaNIS, siswaName, siswaClass, siswaHp, siswaRegisterDate, siswaStatus) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssis", $nis, $name, $class, $hp, $reg_ts, $status);
    $stmt->execute();
    $stmt->close();

    $_SESSION['flash'] = "Siswa berhasil ditambahkan.";
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// UPDATE
if (isset($_POST['update'])) {
    $id     = intval($_POST['siswaId']);
    $nis    = trim($_POST['siswaNIS']);
    $name   = trim($_POST['siswaName']);
    $class  = trim($_POST['siswaClass']);
    $hp     = trim($_POST['siswaHp']);
    $reg_raw = $_POST['siswaRegisterDate'] ?? '';
    $status = $_POST['siswaStatus'] ?? 'inactive';

    $reg_ts = $reg_raw ? intval(strtotime($reg_raw)) : time();

    $stmt = $conn->prepare("UPDATE siswa SET siswaNIS = ?, siswaName = ?, siswaClass = ?, siswaHp = ?, siswaRegisterDate = ?, siswaStatus = ? WHERE siswaId = ?");
    $stmt->bind_param("ssssisi", $nis, $name, $class, $hp, $reg_ts, $status, $id);
    $stmt->execute();
    $stmt->close();

    $_SESSION['flash'] = "Data siswa berhasil diperbarui.";
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// DELETE
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM siswa WHERE siswaId = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    $_SESSION['flash'] = "Data siswa berhasil dihapus.";
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Data Siswa</title>
    <!-- Bootstrap 5.3 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- Font Awesome (Icons) -->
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

    <!-- Flash message -->
    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= e($_SESSION['flash']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <!-- PAGE CONTENT -->
    <div class="container-fluid" id="siswa-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-user-graduate me-2"></i> Data Siswa</h2>
            <!-- tombol tambah buka modal -->
            <button class="btn btn-primary rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fas fa-plus me-1"></i> Tambah Siswa
            </button>
        </div>

        <!-- Card Total Siswa -->
        <div class="row mb-4">
            <div class="col-lg-4 col-md-6">
                <div class="card text-center shadow-sm border-start border-primary border-5">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Total Siswa Terdaftar</h5>
                        <p class="card-text fs-3 fw-bold">
                            <?= $conn->query("SELECT * FROM siswa")->num_rows ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Data Siswa -->
        <div class="card shadow-lg">
            <div class="card-header bg-white fw-bold py-3">Daftar Siswa Aktif</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr class="table-light">
                                <th>#</th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>No. Telp</th>
                                <th>Register Date</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                            $no = 1;
                            $res = $conn->query("SELECT * FROM siswa ORDER BY siswaId DESC");

                            while ($r = $res->fetch_assoc()):
                                $reg = $r['siswaRegisterDate'] ? date('Y-m-d', intval($r['siswaRegisterDate'])) : '-';
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= e($r['siswaNIS']) ?></td>
                                <td class="fw-bold"><?= e($r['siswaName']) ?></td>
                                <td><?= e($r['siswaClass']) ?></td>
                                <td><?= e($r['siswaHp']) ?></td>
                                <td><?= e($reg) ?></td>
                                <td><span class="badge <?= $r['siswaStatus'] === 'active' ? 'bg-success' : 'bg-danger' ?> rounded-pill"><?= e($r['siswaStatus']) ?></span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-warning me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $r['siswaId'] ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a onclick="return confirm('Hapus data siswa <?= e($r['siswaName']) ?>?')" href="?delete=<?= $r['siswaId'] ?>" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>

                            <!-- EDIT MODAL for this row -->
                            <div class="modal fade" id="modalEdit<?= $r['siswaId'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Siswa - <?= e($r['siswaName']) ?></h5>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="siswaId" value="<?= $r['siswaId'] ?>">

                                                <label>NIS</label>
                                                <input name="siswaNIS" value="<?= e($r['siswaNIS']) ?>" class="form-control" required>

                                                <label class="mt-2">Nama Siswa</label>
                                                <input name="siswaName" value="<?= e($r['siswaName']) ?>" class="form-control" required>

                                                <label class="mt-2">Kelas</label>
                                                <input name="siswaClass" value="<?= e($r['siswaClass']) ?>" class="form-control">

                                                <label class="mt-2">No. Telp</label>
                                                <input name="siswaHp" value="<?= e($r['siswaHp']) ?>" class="form-control">

                                                <label class="mt-2">Tanggal Register</label>
                                                <input name="siswaRegisterDate" type="datetime-local" value="<?= $r['siswaRegisterDate'] ? date('Y-m-d\TH:i', intval($r['siswaRegisterDate'])) : '' ?>" class="form-control">

                                                <label class="mt-2">Status</label>
                                                <select name="siswaStatus" class="form-control">
                                                    <option value="active" <?= $r['siswaStatus'] === 'active' ? 'selected' : '' ?>>active</option>
                                                    <option value="inactive" <?= $r['siswaStatus'] === 'inactive' ? 'selected' : '' ?>>inactive</option>
                                                </select>
                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn btn-primary" name="update">Simpan Perubahan</button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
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

<!-- ADD MODAL -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Siswa</h5>
                </div>
                <div class="modal-body">
                    <label>NIS</label>
                    <input name="siswaNIS" class="form-control" required>

                    <label class="mt-2">Nama Siswa</label>
                    <input name="siswaName" class="form-control" required>

                    <label class="mt-2">Kelas</label>
                    <input name="siswaClass" class="form-control">

                    <label class="mt-2">No. Telp</label>
                    <input name="siswaHp" class="form-control">

                    <label class="mt-2">Tanggal Register</label>
                    <input name="siswaRegisterDate" type="datetime-local" class="form-control">

                    <label class="mt-2">Status</label>
                    <select name="siswaStatus" class="form-control">
                        <option value="active" selected>active</option>
                        <option value="inactive">inactive</option>
                    </select>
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
