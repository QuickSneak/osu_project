<?php
require 'db.php';
session_start();

$token = $_GET['token'] ?? '';
$valid_token = false;
$user_id = null;

// Check if token is valid
if ($token) {
    $token_hash = hash("sha256", $token);
    
    $stmt = $pdo->prepare('
        SELECT pr.id_utilizator, pr.token_expires_at 
        FROM password_resets pr 
        WHERE pr.reset_token_hash = ? AND pr.token_expires_at > NOW()
    ');
    $stmt->execute([$token_hash]);
    $reset_data = $stmt->fetch();
    
    if ($reset_data) {
        $valid_token = true;
        $user_id = $reset_data['id_utilizator'];
    }
}

// Handle password reset form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token_from_form = $_POST['token'] ?? '';
    $new_password = $_POST['password'] ?? '';
    
    if ($token_from_form && $new_password) {
        // Re-validate token on POST
        $token_hash = hash("sha256", $token_from_form);
        
        $stmt = $pdo->prepare('
            SELECT pr.id_utilizator 
            FROM password_resets pr 
            WHERE pr.reset_token_hash = ? AND pr.token_expires_at > NOW()
        ');
        $stmt->execute([$token_hash]);
        $reset_data = $stmt->fetch();
        
        if ($reset_data) {
            // Update password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('UPDATE utilizatori SET parola = ? WHERE id_utilizator = ?');
            $stmt->execute([$hashed_password, $reset_data['id_utilizator']]);
            
            // Delete the reset token
            $stmt = $pdo->prepare('DELETE FROM password_resets WHERE id_utilizator = ?');
            $stmt->execute([$reset_data['id_utilizator']]);
            
            echo "password_updated";
            exit;
        } else {
            echo "token_expired";
            exit;
        }
    } else {
        echo "invalid_input";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Reset Password</h2>
        
        <?php if ($valid_token): ?>
            <div id="resetForm">
                <p>Enter your new password below:</p>
                <form id="passwordResetForm">
                    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                    <div class="form-group mb-3">
                        <input class="form-control" type="password" name="password" placeholder="New Password:" required>
                    </div>
                    <div class="form-group mb-3">
                        <input class="form-control" type="password" name="confirm_password" placeholder="Confirm Password:" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Reset Password</button>
                </form>
            </div>
            <div id="successMessage" style="display:none;">
                <div class="alert alert-success">
                    <h4>Password Updated Successfully!</h4>
                    <p>You can now <a href="practice.php">login with your new password</a>.</p>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-danger">
                <h4>Invalid or Expired Token</h4>
                <p>This password reset link is invalid or has expired. Please <a href="practice.php">request a new one</a>.</p>
            </div>
        <?php endif; ?>
    </div>

    <script>
        const form = document.getElementById('passwordResetForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const password = this.querySelector('input[name="password"]').value;
                const confirmPassword = this.querySelector('input[name="confirm_password"]').value;
                
                if (password !== confirmPassword) {
                    alert('Passwords do not match!');
                    return;
                }
                
                const formData = new FormData(this);
                
                fetch('reset_password.php', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.text())
                .then(response => {
                    if (response === 'password_updated') {
                        document.getElementById('resetForm').style.display = 'none';
                        document.getElementById('successMessage').style.display = 'block';
                    } else {
                        alert('Failed to update password. Please try again.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred. Please try again.');
                });
            });
        }
    </script>
</body>
</html>