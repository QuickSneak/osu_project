<?php
session_start();
require 'db.php';

if (!isset($_SESSION['id_utilizator'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: my-articles.php");
    exit();
}

$article_id = $_GET['id'];
$user_id = $_SESSION['id_utilizator'];

// Verifică dacă articolul aparține utilizatorului
$stmt = $pdo->prepare("SELECT titlu FROM articole WHERE id_articol = ? AND id_autor = ?");
$stmt->execute([$article_id, $user_id]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {
    header("Location: my-articles.php");
    exit();
}

// Obține feedback-ul
$stmt = $pdo->prepare("
    SELECT f.*, u.username 
    FROM feedback_editori f
    JOIN utilizatori u ON f.id_editor = u.id_utilizator
    WHERE f.id_articol = ?
    ORDER BY f.data_feedback DESC
");
$stmt->execute([$article_id]);
$feedback_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Feedback - <?php echo htmlspecialchars($article['titlu']); ?></title>
    <link rel="stylesheet" href="css/view-feedback.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="container">
    <h2>Editor Feedback</h2>
    
    <div class="feedback-container">
        <?php if (count($feedback_items) > 0): ?>
            <?php foreach ($feedback_items as $feedback): ?>
                <div class="feedback-item">
                    <div class="feedback-meta">
                        <div class="feedback-editor">
                            <strong>Editor:</strong> <?php echo htmlspecialchars($feedback['username']); ?>
                        </div>
                        <div class="feedback-date">
                            <?php echo date('F j, Y', strtotime($feedback['data_feedback'])); ?>
                        </div>
                    </div>
                    <div class="feedback-content">
                        <?php echo nl2br(htmlspecialchars($feedback['comentariu'])); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-feedback">
                <p>No feedback has been provided for this article yet.</p>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="action-buttons">
        <a href="write-article.php?id=<?php echo $article_id; ?>" class="btn btn-primary">Edit Article</a>
        <a href="my-articles.php" class="btn btn-info">Back to My Articles</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
