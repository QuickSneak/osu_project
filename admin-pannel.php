<?php
require 'db.php';
session_start();

// Verificare de securitate – permite accesul doar administratorilor autentificați
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    die("Acces interzis. Acest instrument este disponibil doar administratorilor.");
}

// Gestionare acțiuni de publicare/depublicare
if (isset($_POST['action']) && isset($_POST['article_id'])) {
    $article_id = $_POST['article_id'];
    $action = $_POST['action'];
    
    if ($action === 'publish') {
        $stmt = $pdo->prepare("UPDATE articole SET status = 'publicat' WHERE id_articol = ?");
        $stmt->execute([$article_id]);
        $success_message = "Articol publicat cu succes!";
    } elseif ($action === 'unpublish') {
        $stmt = $pdo->prepare("UPDATE articole SET status = 'respins' WHERE id_articol = ?");
        $stmt->execute([$article_id]);
        $success_message = "Articol eliminat de pe pagina principală!";
    }
}

// Selectare articole aprobate care pot fi publicate
$approved_stmt = $pdo->prepare("
    SELECT a.id_articol, a.titlu, a.continut, a.data_creare,
           u.username as autor,
           (SELECT cale_fisier FROM imagini_articole 
            WHERE id_articol = a.id_articol AND este_principal = 1 
            LIMIT 1) as featured_image 
    FROM articole a 
    JOIN utilizatori u ON a.id_autor = u.id_utilizator
    WHERE a.status = 'aprobat' 
    ORDER BY a.data_creare DESC
");
$approved_stmt->execute();
$approved_articles = $approved_stmt->fetchAll(PDO::FETCH_ASSOC);

// Selectare articole publicate în prezent
$published_stmt = $pdo->prepare("
    SELECT a.id_articol, a.titlu, a.continut, a.data_creare,
           u.username as autor,
           (SELECT cale_fisier FROM imagini_articole 
            WHERE id_articol = a.id_articol AND este_principal = 1 
            LIMIT 1) as featured_image 
    FROM articole a 
    JOIN utilizatori u ON a.id_autor = u.id_utilizator
    WHERE a.status = 'publicat' 
    ORDER BY a.data_creare DESC
");
$published_stmt->execute();
$published_articles = $published_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panou Admin - Gestionare Articole</title>
    <link rel="stylesheet" href="css/admin-pannel.css">
</head>
<body>
    <div class="header">
        <div class="container">
            <h1>Panou Admin - Gestionare Articole</h1>
            <div class="header-nav">
                <a href="index.php">← Înapoi la site</a>
                <a href="admin_manager.php">Manager Conturi</a>
                <a href="logout.php">Delogare</a>
            </div>
        </div>
    </div>

    <div class="container">
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?= $success_message ?></div>
        <?php endif; ?>

        <!-- Statistici -->
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?= count($approved_articles) ?></div>
                <div class="stat-label">Pregătite pentru publicare</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= count($published_articles) ?></div>
                <div class="stat-label">Publicate în prezent</div>
            </div>
        </div>

        <!-- Secțiune Articole Aprobate -->
        <div class="section">
            <h2>Articole aprobate pregătite pentru publicare</h2>
            <?php if ($approved_articles): ?>
                <div class="article-grid">
                    <?php foreach ($approved_articles as $article): ?>
                        <div class="article-card">
                            <?php if ($article['featured_image']): ?>
                                <img src="<?= htmlspecialchars($article['featured_image']) ?>" 
                                     alt="<?= htmlspecialchars($article['titlu']) ?>" 
                                     class="article-image">
                            <?php else: ?>
                                <div class="no-image">Fără imagine</div>
                            <?php endif; ?>
                            
                            <div class="article-title"><?= htmlspecialchars($article['titlu']) ?></div>
                            <div class="article-meta">
                                Autor: <?= htmlspecialchars($article['autor']) ?> | 
                                <?= date('M j, Y', strtotime($article['data_creare'])) ?>
                            </div>
                            <div class="article-excerpt">
                                <?= htmlspecialchars(substr(strip_tags($article['continut']), 0, 100)) ?>...
                            </div>
                            
                            <div class="article-actions">
                                <form method="post" style="display: inline;">
                                    <input type="hidden" name="article_id" value="<?= $article['id_articol'] ?>">
                                    <input type="hidden" name="action" value="publish">
                                    <button type="submit" class="btn btn-publish" 
                                            onclick="return confirm('Sigur doriți să publicați acest articol?')">
                                        Publică pe pagina principală
                                    </button>
                                </form>
                                <a href="view-article.php?id=<?= $article['id_articol'] ?>&back=admin" class="btn btn-view">Previzualizează</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-articles">
                    <p>Nu există articole aprobate disponibile pentru publicare.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Secțiune Articole Publicate -->
        <div class="section">
            <h2>Articole publicate în prezent</h2>
            <?php if ($published_articles): ?>
                <div class="article-grid">
                    <?php foreach ($published_articles as $article): ?>
                        <div class="article-card">
                            <?php if ($article['featured_image']): ?>
                                <img src="<?= htmlspecialchars($article['featured_image']) ?>" 
                                     alt="<?= htmlspecialchars($article['titlu']) ?>" 
                                     class="article-image">
                            <?php else: ?>
                                <div class="no-image">Fără imagine</div>
                            <?php endif; ?>
                            
                            <div class="article-title"><?= htmlspecialchars($article['titlu']) ?></div>
                            <div class="article-meta">
                                Autor: <?= htmlspecialchars($article['autor']) ?> | 
                                <?= date('M j, Y', strtotime($article['data_creare'])) ?>
                            </div>
                            <div class="article-excerpt">
                                <?= htmlspecialchars(substr(strip_tags($article['continut']), 0, 100)) ?>...
                            </div>
                            
                            <div class="article-actions">
                                <form method="post" style="display: inline;">
                                    <input type="hidden" name="article_id" value="<?= $article['id_articol'] ?>">
                                    <input type="hidden" name="action" value="unpublish">
                                    <button type="submit" class="btn btn-unpublish" 
                                            onclick="return confirm('Sigur doriți să eliminați acest articol de pe pagina principală?')">
                                        Elimină de pe pagina principală
                                    </button>
                                </form>
                                <a href="view-article.php?id=<?= $article['id_articol'] ?>&back=admin" class="btn btn-view">Vizualizează</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-articles">
                    <p>Nu există articole publicate în prezent pe pagina principală.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
