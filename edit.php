<?php
    require_once "includes/db.php";
    if (!isset($_GET['id'])) {
        header("Location: view.php");
        exit();
    }
    $id = (int) $_GET['id'];

    $sql = "SELECT * FROM students WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$student) {
        header("Location: view.php");
        exit();
    }
    $name = $student["name"];
    $age = $student["age"];
    $email = $student["email"];
    $course = $student["course"];
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $name = trim($_POST["name"]);
        $age = $_POST["age"];
        $email = trim($_POST["email"]);
        $course = trim($_POST["course"]);
        include "includes/validation.php";
        if(empty($errors)){
            $sql = "UPDATE students SET name = :name, age = :age, email = :email, course = :course WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':age', $age);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':course', $course);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            header("Location: view.php");
            exit();
        }
    }
    ?>

<?php include "includes/header.php";?>
<?php include "includes/student_form.php";?>
<?php include "includes/footer.php";?>
