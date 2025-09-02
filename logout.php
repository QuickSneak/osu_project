<?php
require 'db.php';
session_start();

// Clear remember me tokens from database if user is logged in
if (isset($_SESSION['id_utilizator'])) {
    $stmt = $pdo->prepare("UPDATE utilizatori SET token_key = NULL, token_value = NULL WHERE id_utilizator = ?");
    $stmt->execute([$_SESSION['id_utilizator']]);
}

// Clear session
session_unset();
session_destroy();

// Clear remember me cookie
setcookie('SES', '', time() - 3600, '/');

echo "success";
?>