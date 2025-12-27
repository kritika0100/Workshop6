<?php
require "db.php";
$stmt = $conn->query("SELECT * FROM students");
$students = $stmt->fetchAll();
?>

<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Student List</h2>

<a href="add.php" class="btn">Add Student</a><br><br>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Actions</th>
</tr>

<?php foreach ($students as $s): ?>
<tr>
    <td><?= $s['id'] ?></td>
    <td><?= $s['name'] ?></td>
    <td><?= $s['email'] ?></td>
    <td><?= $s['course'] ?></td>
    <td>
        <a href="edit.php?id=<?= $s['id'] ?>" class="btn btn-edit">Edit</a>
        <a href="delete.php?id=<?= $s['id'] ?>" class="btn btn-delete">Delete</a>
    </td>
</tr>
<?php endforeach; ?>

</table>
</div>
