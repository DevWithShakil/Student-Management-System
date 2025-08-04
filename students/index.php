<?php
require '../db/db.php';
include '../templates/header.php';

$students = $pdo->query("SELECT * FROM students ORDER BY id DESC")->fetchAll();
?>

<div class="add_stu">
    <a href="add.php">Add New Student</a>
</div>
<br><br>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Age</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($students as $s): ?>
    <tr>
        <td><?= $s['id'] ?></td>
        <td><?= $s['name'] ?></td>
        <td><?= $s['email'] ?></td>
        <td><?= $s['age'] ?></td>
        <td>
            <a href="edit.php?id=<?= $s['id'] ?>">Edit</a> |
            <a href="delete.php?id=<?= $s['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php include '../templates/footer.php'; ?>