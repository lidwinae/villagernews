<?php
// Villager7771.php - HANYA UNTUK PROSES
error_reporting(0);

$username = $_POST['username'] ?? '';

if (trim($username) === "lidwinae give you this flag") {
    header("Location: AnjaySelamaat.php");
    exit();
} else {
    // Redirect kembali ke article.php dengan pesan error
    header("Location: article.php?error=1");
    exit();
}
?>