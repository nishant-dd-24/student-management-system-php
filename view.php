<?php
require_once "includes/db.php";
$stmt = $pdo->query("SELECT * FROM students");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include "includes/header.php";?>

<h1>View Students</h1>

<table border="5" cellpadding="8">

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Age</th>
        <th>Course</th>
        <th>Action</th>
    </tr>
    <?php foreach ($students as $student): ?>

        <tr>
            <td><?= htmlspecialchars($student["id"]) ?></td>
            <td><?= htmlspecialchars($student["name"]) ?></td>
            <td><?= htmlspecialchars($student["email"]) ?></td>
            <td><?= htmlspecialchars($student["age"]) ?></td>
            <td><?= htmlspecialchars($student["course"]) ?></td>
            <td><a href="delete.php?id=<?= $student["id"] ?>">Delete</a> | <a href="edit.php?id=<?= $student["id"] ?>">Edit</a></td>
        </tr>

    <?php endforeach; ?>


</table>

<hr>

<a href="index.php">Back to Home</a>

<?php include "includes/footer.php";?>
