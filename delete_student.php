<?php

include 'database.php';

if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

    $sql = "DELETE FROM students WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);

    mysqli_stmt_execute($stmt);
}

header("Location: index.php");
exit;

?>