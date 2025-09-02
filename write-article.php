<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id_utilizator'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id_utilizator'];
$user_role = $_SESSION['rol'];  

$edit_mode = false;
$article_data = null;
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $edit_mode = true;
    $article_id = $_GET['id'];
    
    $stmt = $pdo->prepare("SELECT * FROM articole WHERE id_articol = ? AND id_autor = ?");
    $stmt->execute([$article_id, $user_id]);
    $article_data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$article_data) {
        header("Location: my-articles.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $edit_mode ? 'Edit Article' : 'Write New Article'; ?></title>
    <link rel="stylesheet" href="css/write-article.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   
    <script src="https://cdn.tiny.cloud/1/wz6crz0j7yqmoujjnrb5jznxhod38g1w01yqg5c17hvq4yul/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="article-form-container"> 
            <div class="form-header">
                <h1><i class="fas fa-pen-fancy"></i> <?php echo $edit_mode ? 'Edit Article' : 'Write New Article'; ?></h1>
                <p class="form-subtitle">Create engaging content for your readers</p>
            </div>
            
            <form id="article-form" action="process-article.php" method="post" enctype="multipart/form-data">
                <?php if ($edit_mode): ?>
                    <input type="hidden" name="article_id" value="<?php echo $article_data['id_articol']; ?>">
                <?php endif; ?>
                
                <div class="form-section">
                    <div class="form-group">
                        <label for="article-title"><i class="fas fa-heading"></i> Article Title</label>
                        <input type="text" id="article-title" name="title" required 
                               placeholder="Enter a compelling title..."
                               value="<?php echo $edit_mode ? htmlspecialchars($article_data['titlu']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="article-content"><i class="fas fa-align-left"></i> Content</label>
                        <textarea id="article-content" name="content" placeholder="Write your article content here..."><?php echo $edit_mode ? $article_data['continut'] : ''; ?></textarea>
                    </div>
                </div>

                <div class="form-section">
                    <h3 class="section-title"><i class="fas fa-images"></i> Images</h3>
                    
                    <div class="image-upload-container">
                        <div class="form-group featured-image-group">
                            <label class="image-upload-label">
                                <i class="fas fa-star"></i> Featured Image
                                <span class="image-help-text">This will be the main image for your article</span>
                            </label>
                            
                            <div class="custom-file-upload featured-upload">
                                <input type="file" id="featured-image" name="featured_image" accept="image/*">
                                <label for="featured-image" class="file-upload-btn">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <span>Choose Featured Image</span>
                                </label>
                                <div class="file-info" id="featured-file-info"></div>
                            </div>
                            
                            <?php if ($edit_mode): ?>
                                <?php
                                $stmt = $pdo->prepare("SELECT * FROM imagini_articole WHERE id_articol = ? AND este_principal = 1");
                                $stmt->execute([$article_data['id_articol']]);
                                $image = $stmt->fetch(PDO::FETCH_ASSOC);
                                if ($image) {
                                    echo '<div class="existing-image-preview">';
                                    echo '<img src="' . htmlspecialchars($image['cale_fisier']) . '" alt="Featured image">';
                                    echo '<div class="image-overlay">';
                                    echo '<span class="image-label">Current Featured Image</span>';
                                    echo '</div>';
                                    echo '</div>';
                                }
                                ?>
                            <?php endif; ?>
                            
                            <div id="featured-preview" class="image-preview-container"></div>
                        </div>
                        
                        <div class="form-group additional-images-group">
                            <label class="image-upload-label">
                                <i class="fas fa-image"></i> Additional Images
                                <span class="image-help-text">Upload multiple images to create a gallery</span>
                            </label>
                            
                            <div class="custom-file-upload additional-upload">
                                <input type="file" id="additional-images" name="additional_images[]" accept="image/*" multiple>
                                <label for="additional-images" class="file-upload-btn">
                                    <i class="fas fa-plus-circle"></i>
                                    <span>Add Images to Gallery</span>
                                </label>
                                <div class="file-info" id="additional-file-info"></div>
                            </div>
                            
                            <div id="additional-preview" class="image-preview-grid"></div>
                            
                            <?php if ($edit_mode): ?>
                                <?php
                                $stmt = $pdo->prepare("SELECT * FROM imagini_articole WHERE id_articol = ? AND este_principal = 0 ORDER BY ordine");
                                $stmt->execute([$article_data['id_articol']]);
                                $images = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                if (count($images) > 0) {
                                    echo '<div class="existing-images-grid">';
                                    echo '<h4 class="existing-images-title">Current Gallery Images</h4>';
                                    echo '<div class="image-grid">';
                                    foreach ($images as $image) {
                                        echo '<div class="existing-image-item">';
                                        echo '<img src="' . htmlspecialchars($image['cale_fisier']) . '" alt="Gallery image">';
                                        echo '<div class="image-overlay">';
                                        echo '<span class="image-label">Gallery Image</span>';
                                        echo '</div>';
                                        echo '</div>';
                                    }
                                    echo '</div>';
                                    echo '</div>';
                                }
                                ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" name="save_draft" class="btn btn-secondary">
                        <i class="fas fa-save"></i> Save as Draft
                    </button>
                    <button type="submit" name="submit_article" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Submit Article
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <script src="js/write-article.js"></script>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>