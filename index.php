<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

include 'database.php';
// Count total students
$totalStudentsQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students");
$totalStudents = mysqli_fetch_assoc($totalStudentsQuery)['total'];

// Count unique courses
$totalCoursesQuery = mysqli_query($conn, "SELECT COUNT(DISTINCT course) AS total FROM students");
$totalCourses = mysqli_fetch_assoc($totalCoursesQuery)['total'];
// Count registrations today
$todayQuery = mysqli_query($conn, 
    "SELECT COUNT(*) AS total FROM students 
     WHERE DATE(created_at) = CURDATE()");

$registeredToday = mysqli_fetch_assoc($todayQuery)['total'];

$search = "";

if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

$sql = "SELECT * FROM students
        WHERE student_name LIKE ?
        OR registration_number LIKE ?
        OR course LIKE ?
        ORDER BY id DESC";

$stmt = mysqli_prepare($conn, $sql);

$searchTerm = "%" . $search . "%";

mysqli_stmt_bind_param(
    $stmt,
    "sss",
    $searchTerm,
    $searchTerm,
    $searchTerm
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Student Management System</h1>
    <p>
    Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>
</p>

<a href="logout.php" class="logout-btn">Logout</a>

    <p>Register and manage student records</p>
    <div class="stats">

    <div class="stat-card">
        <h3>Total Students</h3>
        <p><?php echo $totalStudents; ?></p>
    </div>

    <div class="stat-card">
        <h3>Total Courses</h3>
        <p><?php echo $totalCourses; ?></p>
    </div>

    <div class="stat-card">
        <h3>Registered Today</h3>
        <p><?php echo $registeredToday; ?></p>
    </div>

</div>

    <h2>Register Student</h2>

    <form action="add_student.php" method="POST">

        <input type="text" name="student_name"
               placeholder="Student Name" required>

        <input type="text" name="registration_number"
               placeholder="Registration Number" required>

        <input type="text" name="course"
               placeholder="Course" required>

        <input type="email" name="email"
               placeholder="Email Address">

        <input type="text" name="phone"
               placeholder="Phone Number">

        <button type="submit">Register Student</button>

    </form>

   <h2>Registered Students</h2>

<form action="index.php" method="GET" class="search-form">

    <input type="text"
           name="search"
           placeholder="Search name, registration number or course..."
           value="<?php echo htmlspecialchars($search); ?>">

    <button type="submit">Search</button>

    <a href="index.php" class="reset-btn">Reset</a>

</form>

    <table>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Reg No</th>
            <th>Course</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Action</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['student_name']); ?></td>
            <td><?php echo htmlspecialchars($row['registration_number']); ?></td>
            <td><?php echo htmlspecialchars($row['course']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['phone']); ?></td>
        <td>
    <a href="edit_student.php?id=<?php echo $row['id']; ?>">Edit</a> |

    <a href="delete_student.php?id=<?php echo $row['id']; ?>"
       onclick="return confirm('Are you sure you want to delete this student?')">
       Delete
    </a>
</td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>