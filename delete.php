<?php
require "session_check.php";
require "db.php";

$id = $_POST['id'];

$stmt = $pdo->prepare("DELETE FROM books WHERE id=?");
$stmt->execute([$id]);

echo "Deleted";
