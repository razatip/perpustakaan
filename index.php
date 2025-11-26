

<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["adminId"])) {
    header("Location: ../main/index.php");
    exit;
}
?>
