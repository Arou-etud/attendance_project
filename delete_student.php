<?php
require_once "db_connect.php";

if (!isset($_GET["id"])) {
    die("ID missing");
}

$id = $_GET["id"];

$query = $conn->prepare("DELETE FROM students WHERE id = ?");
$query->execute([$id]);

echo "🗑️ Student deleted successfully!";

echo "<br><a href='list_students.php'>Back to list</a>";
