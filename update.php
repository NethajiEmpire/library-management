<?php
require "session_check.php";
require "db.php";

$id = $_POST['id'];
$title = $_POST['title'];
$author = $_POST['author'];
$quantity = $_POST['quantity'];

$stmt = $pdo->prepare("UPDATE books SET title=?,author=?,quantity=? WHERE id=?");
$stmt->execute([$title,$author,$quantity,$id]);

echo "Updated";
?>
