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

// ======================================================
// CREATE ADMIN
// ======================================================
if (isset($_POST['create'])) {
    $username = trim($_POST['adminUsername']);
    $password = $_POST['adminPassword'];
    $name     = trim($_POST['adminName']);
    $status   = $_POST['adminStatus'] ?? 'inactive';
    $reg_ts   = !empty($_POST['adminRegisterDate']) ? strtotime($_POST['adminRegisterDate']) : time();
    $last_ts  = !empty($_POST['adminLastLogin']) ? strtotime($_POST['adminLastLogin']) : time();

    $pw_hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO admin (adminUsername, adminPassword, adminName, adminRegisterDate, adminLastLogin, adminStatus) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiss", $username, $pw_hash, $name, $reg_ts, $last_ts, $status);
    $stmt->execute();
    $stmt->close();

    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// ======================================================
// UPDATE ADMIN
// ======================================================
if (isset($_POST['update'])) {
    $id       = intval($_POST['adminId']);
    $username = trim($_POST['adminUsername']);
    $name     = trim($_POST['adminName']);
    $status   = $_POST['adminStatus'];
    $reg_ts   = !empty($_POST['adminRegisterDate']) ? strtotime($_POST['adminRegisterDate']) : time();
    $last_ts  = !empty($_POST['adminLastLogin']) ? strtotime($_POST['adminLastLogin']) : time();

    if (!empty($_POST['adminPassword'])) {
        $pw_hash = password_hash($_POST['adminPassword'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE admin SET adminUsername=?, adminPassword=?, adminName=?, adminRegisterDate=?, adminLastLogin=?, adminStatus=? WHERE adminId=?");
        $stmt->bind_param("sssissi", $username, $pw_hash, $name, $reg_ts, $last_ts, $status, $id);
    } else {
        $stmt = $conn->prepare("UPDATE admin SET adminUsername=?, adminName=?, adminRegisterDate=?, adminLastLogin=?, adminStatus=? WHERE adminId=?");
        $stmt->bind_param("ssiisi", $username, $name, $reg_ts, $last_ts, $status, $id);
    }

    $stmt->execute();
    $stmt->close();
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// ======================================================
// DELETE ADMIN
// ======================================================
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM admin WHERE adminId = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard Admin | Data Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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
      <!-- PAGE CONTENT -->
    <div class="container-fluid" id="siswa-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-user-cog me-2"></i> Data Admin</h2>
            <!-- tombol tambah buka modal -->
            <button class="btn btn-primary rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fas fa-plus me-1"></i> Tambah Admin
            </button>
        </div>
    <div class="row mb-4">
        <div class="col-lg-4 col-md-6">
            <div class="card text-center shadow-sm border-start border-primary border-5">
                <div class="card-body">
                    <h5 class="card-title text-primary">Total Admin Terdaftar</h5>
                    <p class="card-text fs-3 fw-bold"><?= $conn->query("SELECT * FROM admin")->num_rows ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- TABLE ADMIN -->
    <div class="card shadow-lg">
        <div class="card-header bg-white fw-bold">Daftar Admin</div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Username</th>
                        <th>Nama Admin</th>
                        <th>Register Date</th>
                        <th>Last Login</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $no = 1;
                    $res = $conn->query("SELECT * FROM admin ORDER BY adminId DESC");
                    while($r = $res->fetch_assoc()):
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= e($r['adminUsername']) ?></td>
                        <td><?= e($r['adminName']) ?></td>
                        <td><?= $r['adminRegisterDate'] ? date('Y-m-d H:i:s', intval($r['adminRegisterDate'])) : '-' ?></td>
                        <td><?= $r['adminLastLogin'] ? date('Y-m-d H:i:s', intval($r['adminLastLogin'])) : '-' ?></td>
                        <td><span class="badge <?= $r['adminStatus']==='active'?'bg-success':'bg-danger' ?> rounded-pill"><?= e($r['adminStatus']) ?></span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-warning me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $r['adminId'] ?>"><i class="fas fa-edit"></i></button>
                            <a onclick="return confirm('Hapus Admin <?= e($r['adminUsername']) ?> ?')" href="?delete=<?= $r['adminId'] ?>" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>

                    <!-- EDIT MODAL -->
                    <div class="modal fade" id="modalEdit<?= $r['adminId'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST">
                                    <div class="modal-header"><h5 class="modal-title">Edit Admin - <?= e($r['adminUsername']) ?></h5></div>
                                    <div class="modal-body">
                                        <input type="hidden" name="adminId" value="<?= $r['adminId'] ?>">
                                        <label>Username</label>
                                        <input name="adminUsername" value="<?= e($r['adminUsername']) ?>" class="form-control" required>
                                        <label class="mt-2">Password (kosongkan jika tidak ingin mengganti)</label>
                                        <input name="adminPassword" type="password" class="form-control" placeholder="Biarkan kosong untuk tidak mengganti password">
                                        <label class="mt-2">Nama Admin</label>
                                        <input name="adminName" value="<?= e($r['adminName']) ?>" class="form-control">
                                        <label class="mt-2">Register Date</label>
                                        <input name="adminRegisterDate" type="datetime-local" value="<?= $r['adminRegisterDate'] ? date('Y-m-d\TH:i', intval($r['adminRegisterDate'])) : '' ?>" class="form-control">
                                        <label class="mt-2">Last Login</label>
                                        <input name="adminLastLogin" type="datetime-local" value="<?= $r['adminLastLogin'] ? date('Y-m-d\TH:i', intval($r['adminLastLogin'])) : '' ?>" class="form-control">
                                        <label class="mt-2">Status</label>
                                        <select name="adminStatus" class="form-control">
                                            <option value="active" <?= $r['adminStatus']==='active'?'selected':'' ?>>active</option>
                                            <option value="inactive" <?= $r['adminStatus']==='inactive'?'selected':'' ?>>inactive</option>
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

<!-- ADD MODAL -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header"><h5 class="modal-title">Tambah Admin</h5></div>
                <div class="modal-body">
                    <label>Username</label>
                    <input name="adminUsername" class="form-control" required>
                    <label class="mt-2">Password</label>
                    <input name="adminPassword" type="password" class="form-control" required>
                    <label class="mt-2">Nama Admin</label>
                    <input name="adminName" class="form-control">
                    <label class="mt-2">Register Date</label>
                    <input name="adminRegisterDate" type="datetime-local" class="form-control">
                    <label class="mt-2">Last Login</label>
                    <input name="adminLastLogin" type="datetime-local" class="form-control">
                    <label class="mt-2">Status</label>
                    <select name="adminStatus" class="form-control">
                        <option value="active">active</option>
                        <option value="inactive" selected>inactive</option>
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
