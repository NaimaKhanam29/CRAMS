<?php
header("Content-Type: application/json");
session_start();
require 'dbFiles/database_connection.php';

$course_id  = $_GET['course_id'] ?? null;
$teacher_id = $_SESSION['user_id'] ?? null;

if (!$course_id || !$teacher_id) {
    echo json_encode([]);
    exit;
}

$sql = $conn->prepare("
    SELECT 
        u.userId,
        u.name,
        u.Email,
        c.course_name,
        c.course_code,
        sc.status
    FROM student_courses_table sc
    INNER JOIN users u ON sc.student_id = u.userId
    INNER JOIN courses c ON sc.course_id = c.id
    LEFT JOIN feedback f
        ON f.student_id = sc.student_id
       AND f.course_id = sc.course_id
       AND f.teacher_id = ?
    WHERE sc.course_id = ?
      AND sc.status IN (4,5)
      AND f.id IS NULL
");
$sql->bind_param("ii", $teacher_id, $course_id);
$sql->execute();
$res = $sql->get_result();

$students = [];
while ($row = $res->fetch_assoc()) {
    if ($row['status'] == 4) {
        $row['status_text'] = "Completed";
    } elseif ($row['status'] == 5) {
        $row['status_text'] = "Failed";
    }
    
    $students[] = $row;
}

$sql->close();
$conn->close();

echo json_encode($students, JSON_PRETTY_PRINT);
?>
