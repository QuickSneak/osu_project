<?php
session_start();
require 'db.php';

if (!isset($_SESSION['id_utilizator']) || !isset($_SESSION['rol']) || $_SESSION['rol'] != 'editor') {
    header("Location: index.php");
    exit();
}

$editor_id = $_SESSION['id_utilizator'];

// gestioneaza actiunea approve inainte de a prelua articolele din nou
if (isset($_GET['approve']) && !empty($_GET['approve'])) {
    $article_id = $_GET['approve'];
    
    try {
        $stmt = $pdo->prepare("UPDATE articole SET status = 'aprobat' WHERE id_articol = ?");
        $stmt->execute([$article_id]);
        
        // reincarcam pagina
        $current_filter = isset($_GET['status']) ? $_GET['status'] : 'all';
        header("Location: editor-articles.php?status=" . $current_filter . "&approved=1");
        exit();
    } catch (Exception $e) {
        $error_message = "Error: " . $e->getMessage();
    }
}
if (isset($_GET['reject']) && !empty($_GET['reject'])) {
    $article_id = $_GET['reject'];
    
    try {
        $stmt = $pdo->prepare("UPDATE articole SET status = 'respins' WHERE id_articol = ?");
        $stmt->execute([$article_id]);
        
        // reincarcam pagina
        $current_filter = isset($_GET['status']) ? $_GET['status'] : 'all';
        header("Location: editor-articles.php?status=" . $current_filter . "&rejected=1");
        exit();
    } catch (Exception $e) {
        $error_message = "Error: " . $e->getMessage();
    }
}

$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';

$sql = "
    SELECT a.*, u.username,
           (SELECT cale_fisier FROM imagini_articole 
            WHERE id_articol = a.id_articol AND este_principal = 1 
            LIMIT 1) as featured_image 
    FROM articole a 
    JOIN utilizatori u ON a.id_autor = u.id_utilizator
    WHERE 1=1
";

if ($status_filter != 'all') {
    $sql .= " AND a.status = :status";
}

$sql .= " AND (a.status = 'trimis' OR a.status = 'aprobat')";

$sql .= " ORDER BY a.data_creare DESC";

$stmt = $pdo->prepare($sql);
if ($status_filter != 'all') {
    $stmt->bindParam(':status', $status_filter);
}
$stmt->execute();
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_feedback'])) {
    $article_id = $_POST['article_id'];
    $feedback = $_POST['feedback'];
    
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("INSERT INTO feedback_editori (id_articol, id_editor, comentariu, data_feedback) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$article_id, $editor_id, $feedback]);
        
        $pdo->commit();
        
        $success_message = "Feedback submitted successfully!";
    } catch (Exception $e) {
        $pdo->rollBack();
        $error_message = "Error: " . $e->getMessage();
    }
}

if (isset($_GET['approved'])) {
    $success_message = "Article approved for publishing!";
}
if (isset($_GET['rejected'])) {
    $success_message = "Article rejected successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editor Articles</title>
    <link rel="stylesheet" href="css/editor-articles.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <h1>Editor Dashboard</h1>

        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <div class="status-filter">
            <h3>Filter Articles by Status:</h3>
            <a href="editor-articles.php?status=all" class="<?php echo $status_filter == 'all' ? 'active' : ''; ?>">All</a>
            <a href="editor-articles.php?status=trimis" class="<?php echo $status_filter == 'trimis' ? 'active' : ''; ?>">New Submissions</a>
            <a href="editor-articles.php?status=aprobat" class="<?php echo $status_filter == 'aprobat' ? 'active' : ''; ?>">In Review</a>
        </div>

        <div class="articles-container">
            <?php if (count($articles) > 0): ?>
                <div class="article-list">
                    <?php foreach ($articles as $article): ?>
                        <div class="article-card">
                            <?php if ($article['featured_image']): ?>
                                <img src="<?php echo htmlspecialchars($article['featured_image']); ?>" alt="Article image">
                            <?php else: ?>
                                <div class="no-image" style="height: 150px; background-color: #f5f5f5; display: flex; align-items: center; justify-content: center;">
                                    <span>No Image</span>
                                </div>
                            <?php endif; ?>

                            <h3><?php echo htmlspecialchars($article['titlu']); ?></h3>
                            
                            <p><strong>Author:</strong> <?php echo htmlspecialchars($article['username']); ?></p>
                            
                            <div class="article-status status-<?php echo $article['status']; ?>">
                                <?php
                                switch ($article['status']) {
                                    case 'trimis': echo 'New Submission'; break;
                                    case 'aprobat': echo 'In Review'; break;
                                    default: echo ucfirst($article['status']);
                                }
                                ?>
                            </div>

                            <div class="article-date">
                                Submitted: <?php echo date('M j, Y', strtotime($article['data_creare'])); ?>
                            </div>
                            
                            <div class="article-content">
                                <?php echo substr(strip_tags($article['continut']), 0, 150) . '...'; ?>
                            </div>

                            <div class="article-actions">
                                <a href="view-article.php?id=<?php echo $article['id_articol']; ?>&back=editor" class="btn btn-primary">View Full Article</a>
                                <button class="btn btn-info provide-feedback" data-id="<?php echo $article['id_articol']; ?>" data-title="<?php echo htmlspecialchars($article['titlu']); ?>">Provide Feedback</button>
                                <?php if ($article['status'] == 'trimis'): ?>
                                    <a href="editor-articles.php?approve=<?php echo $article['id_articol']; ?>" class="btn btn-success" onclick="return confirm('Are you sure you want to approve this article for publishing?')">Approve</a>
                                    <a href="editor-articles.php?reject=<?php echo $article['id_articol']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to reject this article?')">Reject</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>No articles to display for the selected filter.</p>
            <?php endif; ?>
        </div>
        
        <div class="navigation-links">
            <a href="index.php" class="btn btn-secondary">Back to Home</a>
        </div>
    </div>

    <div id="provideFeedbackModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Provide Feedback</h2>
            <h3 id="feedback-article-title"></h3>
            
            <form id="feedback-form" method="post" action="editor-articles.php">
                <input type="hidden" name="article_id" id="feedback-article-id">
                <div class="form-group">
                    <label for="feedback">Your Feedback:</label>
                    <textarea name="feedback" id="feedback" rows="6" style="width: 100%; padding: 10px;" required></textarea>
                </div>
                
                <div class="form-actions" style="margin-top: 15px;">
                    <button type="submit" name="submit_feedback" class="btn btn-primary">Submit Feedback</button>
                </div>
            </form>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="js/editor-articles.js"></script>

</body>
</html>