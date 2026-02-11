<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    echo "error:Unauthorized";
    exit();
}

require "db.php";

header('Content-Type: text/plain');

try {
    $action = $_REQUEST['action'] ?? '';

    switch ($action) {
        case 'add':
            $title = $_POST['title'] ?? '';
            $author = $_POST['author'] ?? '';
            $quantity = $_POST['quantity'] ?? 0;

            if (empty($title) || empty($author)) {
                echo "error:Title and author are required";
                exit();
            }

            $stmt = $pdo->prepare("INSERT INTO books (title, author, quantity) VALUES (?, ?, ?)");
            $stmt->execute([$title, $author, $quantity]);
            
            $id = $pdo->lastInsertId();
            
            echo "success:Book added successfully|id:$id|title:$title|author:$author|quantity:$quantity";
            break;

        case 'update':
            $id = $_POST['id'] ?? 0;
            $title = $_POST['title'] ?? '';
            $author = $_POST['author'] ?? '';
            $quantity = $_POST['quantity'] ?? 0;

            if (empty($id) || empty($title) || empty($author)) {
                echo "error:All fields are required";
                exit();
            }

            $stmt = $pdo->prepare("UPDATE books SET title=?, author=?, quantity=? WHERE id=?");
            $stmt->execute([$title, $author, $quantity, $id]);
            
            echo "success:Book updated successfully";
            break;

        case 'delete':
            $id = $_POST['id'] ?? 0;

            if (empty($id)) {
                echo "error:Book ID is required";
                exit();
            }

            $stmt = $pdo->prepare("DELETE FROM books WHERE id=?");
            $stmt->execute([$id]);
            
            echo "success:Book deleted successfully";
            break;

        case 'statistics':
            $totalBooks = $pdo->query("SELECT COUNT(*) as total FROM books")->fetch()['total'];
            $totalQuantity = $pdo->query("SELECT SUM(quantity) as total FROM books")->fetch()['total'] ?: 0;
            $lowStock = $pdo->query("SELECT COUNT(*) as total FROM books WHERE quantity <= 5")->fetch()['total'];
            $recentBooks = $pdo->query("SELECT COUNT(*) as total FROM books WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetch()['total'];
            
            echo "success:Statistics retrieved|totalBooks:$totalBooks|totalQuantity:$totalQuantity|lowStock:$lowStock|recentBooks:$recentBooks";
            break;

            

        default:
            echo "error:Invalid action";
            break;
    }
} catch (PDOException $e) {
    echo "error:Database error: " . $e->getMessage();
}