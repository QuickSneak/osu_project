<?php
// Start the session at the very beginning
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include database connection if not already included
if (!isset($pdo)) {
    include_once 'db.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'osu! Project'; ?></title>
    
    <link rel="shortcut icon" href="#">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/header.css">
    
</head>
<body>
    <nav class="header-nav">
        <!-- Left: Project Title -->
        <h1 class="project-title">osu! Project</h1>
        
        <!-- Center: Home Link -->
        <a href="index.php" class="home-link">Home</a>
        
        <!-- Right: User Menu -->
        <div class="user-menu-container">
            <?php if (isset($_SESSION['id_utilizator'])): ?>
                <!-- Logged in user dropdown -->
                <div class="dropdown">
                    <img class="user-profile dropdown-toggle" id="userImage" 
                         src="images/user.png" alt="User" 
                         data-bs-toggle="dropdown" aria-expanded="false">
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userImage">
                        <li><h6 class="dropdown-header">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h6></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php if ($_SESSION['rol'] === 'admin'): ?>
                            <li><a class="dropdown-item" href="../admin-pannel.php">Admin Panel</a></li>
                        <?php elseif ($_SESSION['rol'] === 'editor'): ?>
                            <li><a class="dropdown-item" href="../editor-articles.php">My Editor Articles</a></li>
                        <?php else: ?>
                            <li><a class="dropdown-item" href="/MyFolder/OSU_PROJECT_MK2/my-articles.php">My Articles</a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item logout-btn" href="#" id="logoutBtn">Logout</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <!-- Fallback: If somehow not logged in, redirect to home -->
                <script>
                    window.location.href = '/MyFolder/OSU_PROJECT_MK2/index.php';
                </script>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Header JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Logout functionality
            const logoutBtn = document.getElementById("logoutBtn");
            if (logoutBtn) {
                logoutBtn.addEventListener("click", function(e) {
                    e.preventDefault();
                    
                    if (confirm("Are you sure you want to logout?")) {
                        fetch("logout.php", {
                            method: "POST"
                        })
                        .then(res => res.text())
                        .then(data => {
                            if (data === "success") {
                                alert("Logged out successfully!");
                                window.location.href = "index.php";
                            } else {
                                alert("Logout failed");
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert("Logout failed");
                        });
                    }
                });
            }
        });
    </script>