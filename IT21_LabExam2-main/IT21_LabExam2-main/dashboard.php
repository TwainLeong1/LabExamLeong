<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

session_start();
include("db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
            <title>Dashboard</title>
        <link rel="stylesheet" href="style.css">
    </head>
<body>
<div class="dashboard-container">
    <div class="top-bar">
        <h2>Student Management System</h2>
        <div>
            <span class="welcome">
                Welcome, <strong><?= htmlspecialchars($_SESSION['user']) ?></strong>
            </span>
            <a href="logout.php" class="logout-btn">
                Logout
            </a>
        </div>
    </div>
    <div class="content">
        <a href="add_student.php" class="add-btn">
            + Add Student
        </a>
        <br><br>
        <table>
            <tr>
                <th>ID</th>
                <th>Student ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Action</th>
            </tr>
            <?php
            $sql = "SELECT students.*, courses.course_code
                    FROM students
                    INNER JOIN courses
                    ON students.course_id = courses.id";
            $result = $conn->query($sql);
            if(!$result){
                die($conn->error);
            }
            while($row = $result->fetch_assoc()){
            ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['student_id']) ?></td>
                <td><?= htmlspecialchars($row['fullname']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['course_code']) ?></td>
                <td>
                    <a href="delete_student.php?id=<?= $row['id'] ?>"
                    class="delete-btn"
                    onclick="return confirm('Delete this student?')">
                    Delete
                    </a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
        </div>
    </body>
</html>