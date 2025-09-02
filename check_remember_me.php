<?php
// This file checks if user has a valid remember me cookie
// Include this at the top of any page that needs auto-login

if (!isset($_SESSION['username']) && isset($_COOKIE['SES'])) {
    // User is not logged in via session but has a cookie
    
    $cookieValue = $_COOKIE['SES'];
    
    // Split the cookie value (token_key:token_value)
    if (strpos($cookieValue, ':') !== false) {
        list($token_key, $token_value) = explode(':', $cookieValue, 2);
        
        // Look for user with matching tokens in database
        $stmt = $pdo->prepare("SELECT id_utilizator, username, rol FROM utilizatori WHERE token_key = ? AND token_value = ?");
        $stmt->execute([$token_key, $token_value]);
        $user = $stmt->fetch();
        
        if ($user) {
            // Valid tokens found - log the user in
            $_SESSION['id_utilizator'] = $user['id_utilizator'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['rol'] = $user['rol'];
            
            // Optional: Generate new tokens for security (token rotation)
            // $new_token_key = hash('sha256', time());
            // $new_token_value = hash('sha256', 'Logged_in');
            // Update database and cookie with new tokens...
        } else {
            // Invalid tokens - clear the cookie
            setcookie('SES', '', time() - 3600, '/');
        }
    }
}
?>