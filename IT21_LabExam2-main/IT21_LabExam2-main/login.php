<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

session_start();
include("db.php");

if(isset($_SESSION['user_id'])){
    header("Location: dashboard.php");
    exit();
}
$error = "";
if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s",$username);
    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows==1){
        $user=$result->fetch_assoc();
        if(password_verify($password,$user['password'])){
            session_regenerate_id(true);
            $_SESSION['user_id']=$user['id'];
            $_SESSION['user']=$user['username'];
            header("Location: dashboard.php");
            exit();

        }else{
            $error="Invalid Username or Password";
        }

    }else{
        $error="Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
            <title>Student Management System</title>
        <link rel="stylesheet" href="style.css">
    </head>
<body>
<div class="container">
    <div class="login-box">
        <h1>Student Management System</h1>
        <p>Please login to continue</p>
        <?php
        if($error!=""){
            echo "<div class='error'>$error</div>";
        }
        ?>
        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" placeholder="Enter Username" required>
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter Password" required>
            <button type="submit" name="login">
                Login
            </button>
        </form>
    </div>
        </div>
    </body>
</html>