<?php
session_start();
include 'db.php';

// Verifică dacă cererea este AJAX
$is_ajax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

if (!isset($_SESSION['id_utilizator'])) {
    if ($is_ajax) {
        echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
        exit();
    }
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id_utilizator'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];
    
    $status = isset($_POST['save_draft']) ? 'draft' : 'trimis';
    
    if (isset($_POST['article_id']) && !empty($_POST['article_id'])) {
        // Actualizează articol existent
        $article_id = $_POST['article_id'];
        
        $stmt = $pdo->prepare("UPDATE articole SET titlu = ?, continut = ?, status = ? WHERE id_articol = ? AND id_autor = ?");
        $stmt->execute([$title, $content, $status, $article_id, $user_id]);
    } else {
        // Creează articol nou
        $stmt = $pdo->prepare("INSERT INTO articole (titlu, continut, data_creare, id_autor, status) VALUES (?, ?, NOW(), ?, ?)");
        $stmt->execute([$title, $content, $user_id, $status]);
        $article_id = $pdo->lastInsertId();
    }
    
    // Încărcare imagine principală
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = "uploads/articles/{$article_id}/";
        
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $file_name = time() . '_' . basename($_FILES['featured_image']['name']);
        $target_file = $upload_dir . $file_name;
        
        if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $target_file)) {
            $stmt = $pdo->prepare("SELECT id_imagine FROM imagini_articole WHERE id_articol = ? AND este_principal = 1");
            $stmt->execute([$article_id]);
            
            if ($stmt->rowCount() > 0) {
                // Actualizează imaginea principală existentă
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                $stmt = $pdo->prepare("UPDATE imagini_articole SET cale_fisier = ? WHERE id_imagine = ?");
                $stmt->execute([$target_file, $row['id_imagine']]);
            } else {
                // Salvează imagine principală nouă
                $stmt = $pdo->prepare("INSERT INTO imagini_articole (id_articol, cale_fisier, este_principal, data_incarcare) VALUES (?, ?, 1, NOW())");
                $stmt->execute([$article_id, $target_file]);
            }
        }
    }
    
      // Încărcare imagini suplimentare
    if (isset($_FILES['additional_images']) && !empty($_FILES['additional_images']['name'][0])) {
        $upload_dir = "uploads/articles/{$article_id}/";
        
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        // Obține următoarea ordine pentru imaginile suplimentare
        $stmt = $pdo->prepare("SELECT MAX(ordine) as max_order FROM imagini_articole WHERE id_articol = ? AND este_principal = 0");
        $stmt->execute([$article_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $next_order = ($row['max_order'] !== null) ? $row['max_order'] + 1 : 1;
        
        $total_files = count($_FILES['additional_images']['name']);
        for ($i = 0; $i < $total_files; $i++) {
            if ($_FILES['additional_images']['error'][$i] === UPLOAD_ERR_OK) {
                $file_name = time() . '_' . $i . '_' . basename($_FILES['additional_images']['name'][$i]);
                $target_file = $upload_dir . $file_name;
                
                if (move_uploaded_file($_FILES['additional_images']['tmp_name'][$i], $target_file)) {
                    $stmt = $pdo->prepare("INSERT INTO imagini_articole (id_articol, cale_fisier,este_principal, ordine, data_incarcare) VALUES (?, ?, 0, ?, NOW())");
                    $stmt->execute([$article_id, $target_file, $next_order]);
                    $next_order++;
                }
            }
        }
    }
 
    // Răspuns pentru AJAX
    if ($is_ajax) {
            if (isset($_POST['save_draft'])) {
                echo json_encode(['status' => 'success', 'message' => 'Draft saved', 'article_id' => $article_id]);
            } else {
                echo json_encode(['status' => 'success', 'message' => 'Article submitted', 'redirect' => 'my-articles.php']);
            }
            exit();
        } else {
            if (isset($_POST['save_draft'])) {
        header("Location: my-articles.php");
    } else {
        header("Location: my-articles.php?submitted=1");
    }
            exit();
        }
}

// Răspuns pentru cerere non-POST invalidă
if ($is_ajax) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
} else {
    header("Location: index.php");
}
exit();
?>