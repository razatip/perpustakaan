<?php
// ===============================
// AUTH & FLASH SYSTEM ADMIN
// ===============================

// Mulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


function set_flash($tipe, $pesan) {
    $_SESSION['flash'] = [
        'tipe' => $tipe,
        'text' => $pesan
    ];
}

/**
 * Tampilkan flash message
 * Pesan akan hilang otomatis setelah ditampilkan
 */
function tampil_flash() {
    if (isset($_SESSION['flash'])) {
        $tipe = htmlspecialchars($_SESSION['flash']['tipe']);
        $text = htmlspecialchars($_SESSION['flash']['text']);

        // HTML + JS untuk auto hide
        echo "
        <div id='flash-message' class='alert alert-$tipe text-white fw-bold position-fixed top-0 start-50 translate-middle-x mt-3 shadow-lg' style='z-index:9999; min-width:250px; text-align:center;'>
            $text
        </div>
        <script>
            setTimeout(() => {
                const flash = document.getElementById('flash-message');
                if (flash) {
                    flash.style.transition = 'opacity 0.5s ease';
                    flash.style.opacity = '0';
                    setTimeout(() => flash.remove(), 500);
                }
            }, 3000); // tampil 3 detik
        </script>";

        // Hapus session flash setelah ditampilkan
        unset($_SESSION['flash']);
    }
}

// ===============================
// OPTIONAL: Ambil info admin dari session
// ===============================
$adminUsername = $_SESSION['adminUsername'] ?? "Admin";
$adminId       = $_SESSION['adminId'] ?? 0;
