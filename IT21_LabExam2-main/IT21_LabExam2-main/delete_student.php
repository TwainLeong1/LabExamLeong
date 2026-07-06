<?php
error_reporting(E_ALL);
ini_set('display_errors',1);
session_start();
include("db.php");
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
        }
if(isset($_GET['id'])){
    $id=(int)$_GET['id'];
        $stmt=$conn->prepare("DELETE FROM students WHERE id=?");
    $stmt->bind_param("i",$id);
$stmt->execute();
        }
        header("Location: dashboard.php");
    exit();
?>