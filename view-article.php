<?php
session_start();
require 'db.php';

// Obține ID-ul articolului din URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$article_id = $_GET['id'];

// Obține pagina sursă pentru butonul de întoarcere
$back_to = isset($_GET['back']) ? $_GET['back'] : 'index';

// Preia detalii despre articol
$stmt = $pdo->prepare("
    SELECT a.*, u.username as autor,
           (SELECT cale_fisier FROM imagini_articole 
            WHERE id_articol = a.id_articol AND este_principal = 1 
            LIMIT 1) as featured_image 
    FROM articole a 
    JOIN utilizatori u ON a.id_autor = u.id_utilizator
    WHERE a.id_articol = ?
");
$stmt->execute([$article_id]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {
    header("Location: index.php");
    exit();
}

// Preia imagini suplimentare
$images_stmt = $pdo->prepare("
    SELECT cale_fisier FROM imagini_articole 
    WHERE id_articol = ? AND este_principal = 0 
    ORDER BY ordine ASC
");
$images_stmt->execute([$article_id]);
$additional_images = $images_stmt->fetchAll(PDO::FETCH_ASSOC);

// Determină linkul de întoarcere și titlul paginii în funcție de sursă
$back_link = "index.php#articles";
$back_text = "← Înapoi la pagina principală";

if ($back_to === 'admin') {
    $back_link = "admin-pannel.php";
    $back_text = "← Înapoi la Panoul de Admin";
} elseif ($back_to === 'editor') {
    $back_link = "editor-articles.php";
    $back_text = "← Înapoi la Dashboard-ul Editorului";
}

// Funcție pentru a sanitiza conținutul HTML păstrând formatarea sigură
function sanitizeHtmlContent($content) {
    // Permite tag-uri HTML sigure utilizate frecvent de TinyMCE
    $allowed_tags = '<p><br><strong><b><em><i><u><h1><h2><h3><h4><h5><h6><ul><ol><li><a><img><blockquote><code><pre><span><div>';
    
    // Elimină tag-urile, cu excepția celor permise
    $content = strip_tags($content, $allowed_tags);
    
    return $content;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($article['titlu']) ?></title>
    <link rel="stylesheet" href="css/view-article.css">
</head>
<body>
    <div class="header">
        <div class="container">
            <h1><?= ($back_to === 'admin' || $back_to === 'editor') ? 'Article Preview' : 'Article View' ?></h1>
            <a href="<?= $back_link ?>"><?= $back_text ?></a>
        </div>
    </div>

    <div class="container">
        <?php if ($back_to === 'admin' || $back_to === 'editor'): ?>
            <div class="article-status-info">
                <span class="status-badge status-<?= $article['status'] ?>">
                    Status: <?= ucfirst($article['status']) ?>
                </span>
            </div>
        <?php endif; ?>

        <div class="article-header">
            <h1 class="article-title"><?= htmlspecialchars($article['titlu']) ?></h1>
            <div class="article-meta">
                <span><strong>By:</strong> <?= htmlspecialchars($article['autor']) ?></span>
                <span><strong><?= ($article['status'] === 'publicat') ? 'Published' : 'Created' ?>:</strong> <?= date('F j, Y', strtotime($article['data_creare'])) ?></span>
            </div>
            
            <?php if ($article['featured_image']): ?>
                <img src="<?= htmlspecialchars($article['featured_image']) ?>" 
                     alt="<?= htmlspecialchars($article['titlu']) ?>" 
                     class="featured-image"
                     onclick="openModal(this.src)">
            <?php else: ?>
                <div class="no-featured-image">
                    <span>No Featured Image</span>
                </div>
            <?php endif; ?>
        </div>

        <div class="article-content">
            <?= sanitizeHtmlContent($article['continut']) ?>
        </div>

        <?php if ($additional_images): ?>
            <div class="additional-images">
                <h3>Additional Images</h3>
                <div class="image-gallery">
                    <?php foreach ($additional_images as $image): ?>
                        <img src="<?= htmlspecialchars($image['cale_fisier']) ?>" 
                             alt="Additional image" 
                             class="gallery-image"
                             onclick="openModal(this.src)">
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="back-to-main">
            <a href="<?= $back_link ?>"><?= $back_text ?></a>
        </div>
    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="modal" onclick="closeModal()">
        <span class="close" onclick="closeModal()">&times;</span>
        <img class="modal-content" id="modalImage">
    </div>

    <script>
        function openModal(imageSrc) {
            const modal = document.getElementById('imageModal');
            const modalImg = document.getElementById('modalImage');
            modal.style.display = 'block';
            modalImg.src = imageSrc;
        }

        function closeModal() {
            document.getElementById('imageModal').style.display = 'none';
        }

        // Close modal when pressing Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });
    </script>

</body>
</html>