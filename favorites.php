
<?php
    session_start();
    include "navbar.php";
    include "database.php";
    include "displayportfolio.php";
    if(isset($_SESSION["email"])){
        $email = $_SESSION["email"];
        $sql="select * from favorites where email='$email'";
        $result1 = mysqli_query($conn,$sql);
        while($row1 = mysqli_fetch_assoc($result1)){
            $id=$row1['tableId'];
            $sql1="select * from portfolio where id=$id";
            $result = mysqli_query($conn,$sql1);
            display($result);
        }
    }
    else{
        echo"
            <div style='font-size:2rem; font-weight:bold;display:flex; justify-content:center;padding:50px 0 86px 0;'>Log In to see your favorites</div>
        ";
    }
?>
<?php
    include "footer.php";
    ?>