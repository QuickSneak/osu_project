<?php
session_start();
require 'db.php';

if (!isset($_SESSION['id_utilizator'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id_utilizator'];

$stmt = $pdo->prepare("
    SELECT a.*, 
           (SELECT cale_fisier FROM imagini_articole 
            WHERE id_articol = a.id_articol AND este_principal = 1 
            LIMIT 1) as featured_image 
    FROM articole a 
    WHERE a.id_autor = ? 
    ORDER BY a.data_creare DESC
");
$stmt->execute([$user_id]);
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Articles</title>
    <link rel="stylesheet" href="css/my-articles.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="container">
    <h1 style="margin-top: 3%">My Articles</h1>

    <?php if (isset($_GET['submitted'])): ?>
        <div class="alert alert-success">Your article has been submitted successfully and is pending review.</div>
    <?php endif; ?>

    <a href="write-article.php" class="btn-new-article">Write New Article</a>

    <div class="article-list">
        <?php if ($articles): ?>
            <?php foreach ($articles as $article): ?>
                <div class="article-card" data-article-id="<?= $article['id_articol'] ?>">
                    <button class="delete-btn" onclick="deleteArticle(<?= $article['id_articol'] ?>)" title="Delete Article">×</button>
                    
                    <?php if ($article['featured_image']): ?>
                        <img src="<?= htmlspecialchars($article['featured_image']) ?>" alt="Article image">
                    <?php else: ?>
                        <div class="no-image" style="height: 150px; background-color: #f5f5f5; display: flex; align-items: center; justify-content: center;">
                            <span>No Image</span>
                        </div>
                    <?php endif; ?>

                    <h3><?= htmlspecialchars($article['titlu']) ?></h3>

                    <div class="article-status status-<?= $article['status'] ?>">
                        <?php
                        switch ($article['status']) {
                            case 'draft': echo 'Draft'; break;
                            case 'trimis': echo 'Submitted'; break;
                            default: echo ucfirst($article['status']);
                        }
                        ?>
                    </div>

                    <div class="article-date">Created: <?= date('M j, Y', strtotime($article['data_creare'])) ?></div>

                    <div class="article-actions">
                        <a href="write-article.php?id=<?= $article['id_articol'] ?>" class="btn btn-edit">Edit</a>
                        <a href="view-feedback.php?id=<?= $article['id_articol'] ?>" class="btn btn-info">View Feedback</a>
                        
                        <?php if ($article['status'] == 'trimis'): ?>
                            <span class="btn btn-info" style="opacity: 0.7;">Pending Review</span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-articles">
                <p>You haven't created any articles yet.</p>
            </div>
        <?php endif; ?>
    </div> 
</div> 

<script>
function deleteArticle(articleId) {
    if (confirm('Are you sure you want to delete this article? This action cannot be undone.')) {
        fetch('delete-article.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: 'article_id=' + articleId
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // sterge articolul 
                const articleCard = document.querySelector(`[data-article-id="${articleId}"]`);
                if (articleCard) {
                    articleCard.remove();
                }
                
                // verifica dc nu mai sunt articole de vizualizat
                const remainingCards = document.querySelectorAll('.article-card').length;
                if (remainingCards === 0) {
                    document.querySelector('.article-list').innerHTML = 
                        '<div class="no-articles"><p>You haven\'t created any articles yet.</p></div>';
                }
                
                alert('Article deleted successfully!');
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting the article.');
        });
    }
}
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>