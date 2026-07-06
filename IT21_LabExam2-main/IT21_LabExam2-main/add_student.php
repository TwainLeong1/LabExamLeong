<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

session_start();
include("db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['add'])){

$student_id=trim($_POST['student_id']);
$fullname=trim($_POST['fullname']);
$email=trim($_POST['email']);
$course_id=$_POST['course_id'];

if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
    die("Invalid Email");
}

$stmt=$conn->prepare("INSERT INTO students(student_id,fullname,email,course_id) VALUES(?,?,?,?)");

$stmt->bind_param("sssi",$student_id,$fullname,$email,$course_id);

if($stmt->execute()){
    header("Location: dashboard.php");
    exit();
}else{
    echo $stmt->error;
}

}
?>

<!DOCTYPE html>
    <html>
     <head>
        <title>Add Student</title>
    </head>
<body>
    <h2>Add Student</h2>
<form method="POST"> Student ID <input type="text" name="student_id" required><br>
    <br> Full Name <input type="text" name="fullname" required><br>
        <br> Email <input type="email" name="email" required><br>
    <br> Course <select name="course_id">
<?php
    $result=$conn->query("SELECT * FROM courses");
        while($course=$result->fetch_assoc()){
?>
    <option value="<?= $course['id'] ?>">
        <?= htmlspecialchars($course['course_code']) ?>
    </option>
<?php
}
?>
    </select>
<br><br> <button name="add">Add Student</button>
        </form>
    </body>
</html>