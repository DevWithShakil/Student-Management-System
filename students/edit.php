<?php
require '../db/db.php';
include '../templates/header.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("UPDATE students SET name=?, email=?, age=? WHERE id=?");
    $stmt->execute([$_POST['name'], $_POST['email'], $_POST['age'], $id]);
    header("Location: index.php");
}
?>

<h3>Edit Student</h3>
<form method="post">
    Name: <input type="text" name="name" value="<?= $student['name'] ?>" required><br><br>
    Email: <input type="email" name="email" value="<?= $student['email'] ?>" required><br><br>
    Age: <input type="number" name="age" value="<?= $student['age'] ?>" required><br><br>
    <button type="submit">Update</button>
</form>

<?php include '../templates/footer.php'; ?>