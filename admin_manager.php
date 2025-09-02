<?php
require 'db.php';
session_start();

// Security check - only allow access to already logged-in admins
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    die("Access denied. This tool is only available to administrators.");
}

$availableRoles = ['admin', 'editor'];
$feedback = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect and sanitize input
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? '';
    
    // Validate input
    $errors = [];
    
    if (empty($username)) {
        $errors[] = "Username is required";
    } elseif (strlen($username) < 3) {
        $errors[] = "Username must be at least 3 characters";
    }
    
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters";
    }
    
    if ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }
    
    if (empty($role) || !in_array($role, $availableRoles)) {
        $errors[] = "Valid role is required";
    }
    
    // Check if username already exists
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("SELECT username FROM utilizatori WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->fetch()) {
                $errors[] = "Username already exists";
            }
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
    
    // If no errors, create the account
    if (empty($errors)) {
        try {
            // Hash the password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert the new user
            $stmt = $pdo->prepare("INSERT INTO utilizatori (username, parola, email, rol) VALUES (?, ?, ?, ?)");
            $result = $stmt->execute([$username, $hashedPassword, $email, $role]);
            
            if ($result) {
                $feedback = "<div class='alert alert-success'>Account created successfully!</div>";
            } else {
                $feedback = "<div class='alert alert-danger'>Failed to create account</div>";
            }
        } catch (PDOException $e) {
            $feedback = "<div class='alert alert-danger'>Database error: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    } else {
        $feedback = "<div class='alert alert-danger'><strong>Errors:</strong><ul>";
        foreach ($errors as $error) {
            $feedback .= "<li>" . htmlspecialchars($error) . "</li>";
        }
        $feedback .= "</ul></div>";
    }
}

// Get existing special accounts
$existingAccounts = [];
try {
    $stmt = $pdo->query("SELECT id_utilizator, username, email, rol FROM utilizatori WHERE rol IN ('admin', 'editor') ORDER BY rol, username");
    $existingAccounts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $feedback .= "<div class='alert alert-warning'>Could not fetch existing accounts: " . htmlspecialchars($e->getMessage()) . "</div>";
}

// HTML output with Bootstrap styling
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Account Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/admin_manager.css">
</head>
<body>
        <?php include 'includes/header.php'; ?>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 style="margin-top: 3%;">Admin Account Manager</h1>
                <?php echo $feedback; ?>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-section">
                    <h2>Create New Account</h2>
                    <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <div class="password-strength"></div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="">Select Role</option>
                                <?php foreach ($availableRoles as $role): ?>
                                    <option value="<?php echo htmlspecialchars($role); ?>"><?php echo ucfirst(htmlspecialchars($role)); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Create Account</button>
                    </form>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-section">
                    <h2>Existing Special Accounts</h2>
                    <?php if (count($existingAccounts) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover accounts-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($existingAccounts as $account): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($account['id_utilizator']); ?></td>
                                            <td><?php echo htmlspecialchars($account['username']); ?></td>
                                            <td><?php echo htmlspecialchars($account['email']); ?></td>
                                            <td>
                                                <span class="badge bg-<?php echo $account['rol'] === 'admin' ? 'danger' : 'warning'; ?>">
                                                    <?php echo ucfirst(htmlspecialchars($account['rol'])); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">No special accounts found.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        /*
        // Simple password strength indicator
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.querySelector('.password-strength');
            
            // Evaluate password strength
            let strength = 0;
            if (password.length >= 8) strength += 25;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength += 25;
            if (password.match(/\d/)) strength += 25;
            if (password.match(/[^a-zA-Z\d]/)) strength += 25;
            
            // Update strength bar
            strengthBar.style.width = strength + '%';
            
            // Set color based on strength
            if (strength < 25) {
                strengthBar.style.backgroundColor = '#dc3545'; // Red
            } else if (strength < 50) {
                strengthBar.style.backgroundColor = '#ffc107'; // Yellow
            } else if (strength < 75) {
                strengthBar.style.backgroundColor = '#fd7e14'; // Orange
            } else {
                strengthBar.style.backgroundColor = '#198754'; // Green
            }
        });
        
        */

        // Check if passwords match
        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            
            if (password !== confirmPassword) {
                this.setCustomValidity('Passwords do not match');
            } else {
                this.setCustomValidity('');
            }
        });
    </script>
</body>
</html>