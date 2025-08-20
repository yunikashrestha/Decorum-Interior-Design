<?php
    include "database.php";
    session_start();
    $id=$_GET['id'];
    if(isset($_SESSION["email"])){
        $email = $_SESSION["email"];
        
        $sql1="delete from cart where tableId=$id AND email='$email'";
        $result1=mysqli_query($conn,$sql1);
        
    }

    if (isset($_SERVER['HTTP_REFERER'])) {
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    } else {
        header("Location: default_page.php");
    }

?>