<?php
require "session_check.php";
require "db.php";

$stmt = $pdo->query("SELECT * FROM books ORDER BY id DESC");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<table border='1' cellpadding='10'>";
echo "<tr>
<th>ID</th>
<th>Title</th>
<th>Author</th>
<th>Qty</th>
<th>Action</th>
</tr>";

foreach($data as $row){
    echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['title']}</td>
    <td>{$row['author']}</td>
    <td>{$row['quantity']}</td>
    <td>
    <button onclick='editBook(".json_encode($row).")'>Edit</button>
    <button onclick='deleteBook({$row['id']})'>Delete</button>
    </td>
    </tr>";
}

echo "</table>";
?>
