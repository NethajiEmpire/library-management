<?php
require "session_check.php";
require "db.php";

$title = $_POST['title'];
$author = $_POST['author'];
$quantity = $_POST['quantity'];

$stmt = $pdo->prepare("INSERT INTO books(title,author,quantity) VALUES(?,?,?)");
$stmt->execute([$title,$author,$quantity]);

echo "Saved";
?>
