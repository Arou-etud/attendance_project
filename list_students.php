<?php
require_once "db_connect.php";

$query = $conn->query("SELECT * FROM students ORDER BY id DESC");
$students = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Students List</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Matricule</th>
        <th>Group</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($students as $std): ?>
    <tr>
        <td><?= $std['id'] ?></td>
        <td><?= $std['fullname'] ?></td>
        <td><?= $std['matricule'] ?></td>
        <td><?= $std['group_id'] ?></td>
        <td>
            <a href="update_student.php?id=<?= $std['id'] ?>">Edit</a> |
            <a href="delete_student.php?id=<?= $std['id'] ?>">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
