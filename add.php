<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $conn->prepare(
        "INSERT INTO students (name, email, course) VALUES (?, ?, ?)"
    );
    $stmt->execute([$_POST['name'], $_POST['email'], $_POST['course']]);
    header("Location: index.php");
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
<h3>Add Student</h3>

<form method="post">
    Name:
    <input type="text" name="name" required>

    Email:
    <input type="email" name="email" required>

    Course:
    <input type="text" name="course" required>

    <button type="submit">Save</button>
</form>
</div>
