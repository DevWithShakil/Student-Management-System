<?php
require '../db/db.php';
include '../templates/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("INSERT INTO students (name, email, age) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['name'], $_POST['email'], $_POST['age']]);
    header("Location: index.php");
}
?>

<h3>Add Student</h3>
<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Age: <input type="number" name="age" required><br><br>
    <button type="submit">Add</button>
</form>

<?php include '../templates/footer.php'; ?>