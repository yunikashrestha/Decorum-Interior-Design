<?php
    include "database.php";
    session_start();
        if(isset($_SESSION['email'])){
        $email = $_SESSION['email'];
        $id=$_GET['id'];
        $sql="select * from favorites where tableId=$id AND email='$email'";
        $result=mysqli_query($conn,$sql);
        if(mysqli_num_rows($result)> 0){
            $sql="delete from favorites where tableId=$id AND email='$email'";
            $result=mysqli_query($conn,$sql);
        }
        else{
        $sql="insert into favorites(email,tableId) values('$email',$id)";
        $result=mysqli_query($conn,$sql);
        }
    }
    else{
        $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'default_page.php';
    header("Location: " . $referer . "?login_required=true");
    exit;

    }
    if (isset($_SERVER['HTTP_REFERER'])) {
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    } else {
        header("Location: default_page.php");
    }
    
?>
