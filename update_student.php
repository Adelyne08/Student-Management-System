<?php
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = intval($_POST['id']);
    $name = $_POST['student_name'];
    $reg = $_POST['registration_number'];
    $course = $_POST['course'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "UPDATE students
            SET student_name = ?,
                registration_number = ?,
                course = ?,
                email = ?,
                phone = ?
            WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssi",
        $name,
        $reg,
        $course,
        $email,
        $phone,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error updating student.";
    }
}
?>