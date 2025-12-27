<?php
require "db.php";

$id = $_GET["id"];

$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $conn->prepare(
        "UPDATE students SET name=?, email=?, course=? WHERE id=?"
    );
    $stmt->execute([
        $_POST['name'],
        $_POST['email'],
        $_POST['course'],
        $id
    ]);
    header("Location: index.php");
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
<h3>Edit Student</h3>

<form method="post">
    Name:
    <input type="text" name="name" value="<?= $student['name'] ?>" required>

    Email:
    <input type="email" name="email" value="<?= $student['email'] ?>" required>

    Course:
    <input type="text" name="course" value="<?= $student['course'] ?>" required>

    <button type="submit">Update</button>
</form>
</div>
