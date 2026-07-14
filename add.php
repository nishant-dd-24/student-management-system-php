<?php
require_once "includes/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $age = $_POST["age"];
    $email = trim($_POST["email"]);
    $course = trim($_POST["course"]);
?>

<?php include "includes/validation.php"; ?>
<?php

    if (empty($errors)) {
        $sql = "INSERT INTO students (name, age, email, course) VALUES (:name, :age, :email, :course)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':age' => $age,
            ':email' => $email,
            ':course' => $course
        ]);

        header("Location: add.php?success=1");
        exit();
    }
}
?>


<?php include "includes/header.php";?>

<h1>Add Student</h1>
<?php

if ($_SERVER["REQUEST_METHOD"]=="GET" && isset($_GET["success"])) {
    echo "<p>Student added successfully!</p>";
}

?>

<?php include "includes/student_form.php";?>

<hr>

<a href="index.php">Back to Home</a>
<br><br>
<a href="view.php">View Students</a>
<?php include "includes/footer.php";?>