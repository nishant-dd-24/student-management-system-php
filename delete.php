<?php
require_once "includes/db.php";
if (!isset($_GET['id'])) {
    header("Location: view.php");
    exit();
}
$id = (int) $_GET['id'];

$sql = "DELETE FROM students WHERE id=:id";

$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

header("Location: view.php");
exit();
