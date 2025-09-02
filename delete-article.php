<?php
session_start();
require 'db.php';

header('Content-Type: application/json');

// Verifică dacă utilizatorul este autentificat
if (!isset($_SESSION['id_utilizator'])) {
    echo json_encode(['status' => 'error', 'message' => 'Neautentificat']);
    exit();
}

// Verifică dacă metoda cererii este POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Metodă invalidă']);
    exit();
}

$user_id = $_SESSION['id_utilizator'];
$article_id = $_POST['article_id'] ?? null;

// Verifică dacă a fost trimis un ID de articol
if (!$article_id) {
    echo json_encode(['status' => 'error', 'message' => 'ID-ul articolului este necesar']);
    exit();
}

try {
    // Începe tranzacția
    $pdo->beginTransaction();
    
    // Verifică dacă articolul aparține utilizatorului curent
    $stmt = $pdo->prepare("SELECT id_articol FROM articole WHERE id_articol = ? AND id_autor = ?");
    $stmt->execute([$article_id, $user_id]);
    
    if ($stmt->rowCount() === 0) {
        $pdo->rollBack();
        echo json_encode(['status' => 'error', 'message' => 'Articolul nu a fost găsit sau acces interzis']);
        exit();
    }
    
    // Selectează imaginile asociate articolului
    $stmt = $pdo->prepare("SELECT cale_fisier FROM imagini_articole WHERE id_articol = ?");
    $stmt->execute([$article_id]);
    $images = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Șterge fișierele imagine de pe disc
    foreach ($images as $image) {
        if (file_exists($image['cale_fisier'])) {
            unlink($image['cale_fisier']);
        }
    }
    
    // Șterge înregistrările imaginilor din baza de date
    $stmt = $pdo->prepare("DELETE FROM imagini_articole WHERE id_articol = ?");
    $stmt->execute([$article_id]);
    
    // Șterge articolul
    $stmt = $pdo->prepare("DELETE FROM articole WHERE id_articol = ? AND id_autor = ?");
    $stmt->execute([$article_id, $user_id]);
    
    // Încearcă să șteargă folderul articolului dacă este gol
    $upload_dir = "uploads/articles/{$article_id}/";
    if (is_dir($upload_dir)) {
        @rmdir($upload_dir);
    }
    
    // Confirmă tranzacția
    $pdo->commit();
    
    echo json_encode(['status' => 'success', 'message' => 'Articol șters cu succes']);
    
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['status' => 'error', 'message' => 'Ștergerea articolului a eșuat']);
}
?>
