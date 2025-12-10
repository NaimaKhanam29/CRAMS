<?php
session_start();
require 'dbFiles/database_connection.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request!");
}

$request_id = $_POST['request_id'] ?? null;
$status     = $_POST['status'] ?? null;

if (!$request_id || !$status) {
    $_SESSION['course_error'] = "Invalid request data!";
    header("Location: ../advisor.php");
    exit;
}

$update = $conn->prepare("
    UPDATE student_courses_table 
    SET status = ? 
    WHERE id = ?
");

$update->bind_param("ii", $status, $request_id);

if ($update->execute()) {
    $_SESSION['course_success'] = "Course status updated successfully!";
} else {
    $_SESSION['course_error'] = "Failed to update status!";
}

$update->close();
$conn->close();

// Redirect back to advisor page
header("Location: ../advisor.php");
exit;
?>
