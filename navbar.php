<?php
    include "database.php";
    $cartCSS='';
    if (isset($_SESSION["email"])) {
        $email = $_SESSION["email"];
        $sql="select * from cart where email='$email'";
        $result = mysqli_query($conn, $sql);
        $number=mysqli_num_rows($result);
    }
    else{
        $cartCSS='display:none;';
    }
?>
<div class="nav">
        <div>
            <img src="images/logo.png" alt="logo" height="70px" width="150px">
        </div>
        <div class="nav1">
            <div><a href="web.php">Home</a></div>
            <div><a href="page3.php"> Portfolio</a></div>
            <div><a href="page6.php">Shop Products</a></div>
            <div>Help</div>
            <div>About Us</div>
        </div>
        <div style="display:flex; gap:20px;align-items:center;">
        <a href='cart.php' style="position:relative;">
            <div style="position:absolute;left:20px;bottom:20px;display:flex;align-items:center;justify-content:center;height:20px;width:20px;border-radius:50%;background-color:red;color:white;<?php echo $cartCSS?>"><?php echo $number?></div>
            <i class='fa-light fa-cart-shopping' style="font-size:1.5rem"></i></a>
        <a href="favorites.php"><i class="fa-light fa-heart" style="font-size:1.5rem"></i></a>
        <?php
        if (isset($_SESSION["photo"])) {
            $photo = $_SESSION['photo'];
            echo "
            <div>
            <div style='position:relative;width:60px'>
                <div style='height: 40px; width: 40px; border-radius: 50%; overflow:hidden;background-color: grey;border:1px black solid;' class='profile'>
                    <img src='$photo' alt='Profile' style='height: 100%; width: 100%; object-fit: cover;'>
                    </div>
                <div class='logout'><a href='logout.php' style=''>Log Out</a></div>
            </div>
            </div>    

            ";
        } else {
            echo "
        <div class='nav2'><a href='loginpage.php' style='color:white;text-decoration: none;'>Get started</a></div>";
        }
        ?>
        </div>
    </div>