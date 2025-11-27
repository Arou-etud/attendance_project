<?php
require_once "db_connect.php";

if (!isset($_GET["id"])) {
    die("Student ID is missing.");
}

$id = $_GET["id"];

$query = $conn->prepare("SELECT * FROM students WHERE id = ?");
query->execute([$id]);
$student = $query->fetch();

if (!$student) {
    die("Student not found!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST["fullname"];
    $matricule = $_POST["matricule"];
    $group_id = $_POST["group_id"];

    $update = $conn->prepare("UPDATE students SET fullname=?, matricule=?, group_id=? WHERE id=?");
    $update->execute([$fullname, $matricule, $group_id, $id]);

    echo "✔️ Student updated successfully!";
}
?>

<form method="POST">
    Full Name: <input type="text" name="fullname" value="<?= $student['fullname'] ?>"><br>
    Matricule: <input type="text" name="matricule" value="<?= $student['matricule'] ?>"><br>
    Group: <input type="text" name="group_id" value="<?= $student['group_id'] ?>"><br>
    <button type="submit">Update</button>
</form>
