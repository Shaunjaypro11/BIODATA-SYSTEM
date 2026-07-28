<?php

require_once 'db_connection.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    
    $stmt = $conn->prepare("SELECT photo FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($row) {
        
        $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

       
        if (!empty($row['photo'])) {
            $photo_path = __DIR__ . '/assets/uploads/' . $row['photo'];
            if (file_exists($photo_path)) {
                @unlink($photo_path);
            }
        }
    }
}

$conn->close();
header('Location: view.php?deleted=1');
exit;
?>
