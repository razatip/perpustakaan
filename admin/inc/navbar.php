<?php



if (session_status() == PHP_SESSION_NONE) {
    session_start();
}



$adminName = isset($_SESSION['adminUsername']) ? $_SESSION['adminUsername'] : 'Guest';

// kalau punya kolom adminName di DB, bisa pakai itu
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar Admin</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body>

<!-- TOP NAVBAR -->
<nav class="navbar navbar-top navbar-expand-lg bg-light shadow-sm px-3">
    <div class="container-fluid">

        <!-- Search -->
        <form class="d-flex me-auto" role="search">
            <div class="input-group">
                <input class="form-control rounded-start" type="search" placeholder="Cari data..." aria-label="Search">
                <button class="btn btn-outline-secondary rounded-end" type="submit">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>

        <!-- Right Section -->
        <ul class="navbar-nav d-flex flex-row align-items-center ms-auto">

            <!-- Bell -->
            <li class="nav-item me-3">
                <a class="nav-link text-primary" href="#">
                    <i class="fas fa-bell"></i>
                </a>
            </li>

            <!-- Profile -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center" 
                   href="#" role="button" data-bs-toggle="dropdown">
                    
                    <!-- Foto Profil -->
                    <img src="https://placehold.co/30x30/2c3e50/FFFFFF?text=A"
                         class="rounded-circle me-2" width="30" height="30">

                    <!-- Nama Admin -->
                    <span class="fw-bold text-dark">
                        <?= htmlspecialchars($adminName) ?>
                    </span>
                </a>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Profil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Keluar</a></li>
                </ul>
            </li>
        </ul>

    </div>
</nav>

</body>
</html>
