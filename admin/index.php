<?php
session_start();
require_once '../main/connect.php'; // koneksi DB

// Jika admin sudah login, langsung ke dashboard
if (isset($_SESSION['adminUsername'])) {
    header("Location: dashboard.php"); // pastikan dashboard.php di folder yang sama
    exit();
}

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    $stmt = $conn->prepare("SELECT * FROM admin WHERE adminUsername = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        if (password_verify($password, $admin["adminPassword"])) {
            // Simpan session
            $_SESSION["adminId"] = $admin["adminId"];
            $_SESSION["adminUsername"] = $admin["adminUsername"];

            // Redirect ke dashboard
            header("Location: dashboard.php");
            exit();
        } else {
            $error_message = "Password salah!";
        }
    } else {
        $error_message = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #020374ff, #2d30e2ff);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 35px;
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            animation: fadeIn .6s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .login-header {
            color: #100068ff;
            font-weight: 700;
        }
        .input-group-text {
            background: #f0f0ff;
            border-right: none;
        }
        .form-control {
            border-left: none;
        }
        .btn-primary {
            background: #0b00e0ff;
            border: none;
        }
        .btn-primary:hover {
            background: #0e00a8ff;
        }

        /* Flash message otomatis hilang */
        .flash-message {
            animation: fadeOut 3s forwards;
        }
        @keyframes fadeOut {
            0% {opacity:1;}
            80% {opacity:1;}
            100% {opacity:0;}
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="card-body">
        <h3 class="text-center login-header mb-3">
            <i class="fas fa-user-shield me-2"></i> Login Admin
        </h3>
        <p class="text-center text-muted mb-4">Sistem Perpustakaan Digital</p>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger text-center flash-message"><?= $error_message ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" class="form-control" name="username" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" class="form-control" name="password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 mt-3">
                <i class="fas fa-sign-in-alt me-1"></i> Masuk
            </button>
        </form>
    </div>

    <div class="text-center text-muted mt-3">
        &copy; <?= date('Y') ?> Perpustakaan. All rights reserved.
    </div>
</div>

</body>
</html>
