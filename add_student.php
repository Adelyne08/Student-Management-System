<?php
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['student_name'];
    $reg = $_POST['registration_number'];
    $course = $_POST['course'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO students
    (student_name, registration_number, course, email, phone)
    VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $name,
        $reg,
        $course,
        $email,
        $phone
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error registering student.";
    }
}
?>