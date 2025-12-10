<?php
session_start();
require 'dbFiles/database_connection.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request");
}

$course_id  = $_POST['course_id'] ?? null;
$student_id = $_SESSION['user_id'] ?? null;

if (!$course_id) {
    $_SESSION['course_error'] = "No course selected!";
    header("Location: ../student.php");
    exit;
}

if (!$student_id) {
    $_SESSION['course_error'] = "Student not authenticated!";
    header("Location: ../login.php");
    exit;
}

// Check if already enrolled
$check = $conn->prepare("
    SELECT id 
    FROM student_courses_table 
    WHERE student_id = ? AND course_id = ?
");
$check->bind_param("ii", $student_id, $course_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
    $_SESSION['course_error'] = "You are already enrolled in this course!";
    header("Location: ../student.php");
    exit;
}
$check->close();

// Perform enrollment
$insert = $conn->prepare("
    INSERT INTO student_courses_table (student_id, course_id, status)
    VALUES (?, ?, 1)
");
$insert->bind_param("ii", $student_id, $course_id);

if ($insert->execute()) {
    $_SESSION['course_success'] = "Course enrolled successfully!";
} else {
    $_SESSION['course_error'] = "Failed to enroll course!";
}

$insert->close();
$conn->close();

header("Location: ../student.php");
exit;
?>
