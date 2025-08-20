<?php
    include "database.php";
    session_start();
    $id=$_GET['id'];
    if(isset($_SESSION["email"])){
        $email = $_SESSION["email"];
        $sql="select * from cart where id=$id AND email='$email'";
        $result=mysqli_query($conn,$sql);
        if(mysqli_num_rows($result)> 0){
            
        }
        else{
            $sql1="insert into cart(email,tableId) values('$email',$id)";
            $result1=mysqli_query($conn,$sql1);
        }
    }

    if (isset($_SERVER['HTTP_REFERER'])) {
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    } else {
        header("Location: default_page.php");
    }

?>