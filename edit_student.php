<?php
include 'database.php';

$id = intval($_GET['id']);

$result = mysqli_query($conn, "SELECT * FROM students WHERE id = $id");
$student = mysqli_fetch_assoc($result);

if (!$student) {
    die("Student not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Edit Student Details</h1>

    <form action="update_student.php" method="POST">

        <input type="hidden" name="id"
               value="<?php echo $student['id']; ?>">

        <input type="text" name="student_name"
               value="<?php echo htmlspecialchars($student['student_name']); ?>"
               placeholder="Student Name" required>

        <input type="text" name="registration_number"
               value="<?php echo htmlspecialchars($student['registration_number']); ?>"
               placeholder="Registration Number" required>

        <input type="text" name="course"
               value="<?php echo htmlspecialchars($student['course']); ?>"
               placeholder="Course" required>

        <input type="email" name="email"
               value="<?php echo htmlspecialchars($student['email']); ?>"
               placeholder="Email Address">

        <input type="text" name="phone"
               value="<?php echo htmlspecialchars($student['phone']); ?>"
               placeholder="Phone Number">

        <button type="submit">Update Student</button>

    </form>

    <p><a href="index.php">Back to Dashboard</a></p>

</div>

</body>
</html>