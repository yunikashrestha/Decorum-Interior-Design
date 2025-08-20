<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cedarville+Cursive&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
        integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.5.1/css/all.css">
</head>

<?php
include "database.php";
session_start();
include "navbar.php";
$count=0;
$totalPrice=0;
if (isset($_SESSION["email"])) {
    $email = $_SESSION["email"];
    $sql = "select * from cart where email='$email'";
    $result = mysqli_query($conn, $sql);
    echo "<div style='display:grid;grid-template-columns:70% 30%; gap:20px;'>
        <div style='display:grid;grid-template-columns:1fr 1fr 1fr;'>";
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['tableId'];
        $sql1 = "select * from shop where id=$id";
        $result1 = mysqli_query($conn, $sql1);
        
        while ($row1 = mysqli_fetch_assoc($result1)) {
            $name = $row1['name'];
            $image = $row1['image'];
            $price = $row1['price'];
            $count++;
            $totalPrice+=$price;
            include "displayCart.php";
        }
    }
    echo "</div>
    <div style='border-left:1px solid grey;'>   
        <img src='images/logo.png'>
        <p style='padding:20px 50px;font-weight:bold;font-size:1.3rem;'>Receipt</p>
    ";
    $sql = "select * from cart where email='$email'";
    $result = mysqli_query($conn, $sql);
    echo "<div style='display:grid;gap:10px;'>";
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['tableId'];
        $sql1 = "select * from shop where id=$id";
        $result1 = mysqli_query($conn, $sql1);
        while ($row1 = mysqli_fetch_assoc($result1)) {
            $name = htmlspecialchars($row1['name']); // Escape for security
    $price = htmlspecialchars($row1['price']); // Escape for security
    echo "
        <div class='item'>
            <div class='name'>$name</div>
            <div class='quantity'>
                <button class='dec'>-</button>
                <input type='number' value='1' class='noOfItems no-spinner' min='1' style='width:30px;text-align:center;border:1px solid black;'>
                <button class='inc'>+</button>
            </div>
            <div class='price' data-unit-price='$price' style='font-weight:bold;'>
                $price
            </div>
        </div>
    ";
        }
    }
    echo"
    </div>
    <div style='margin:20px 50px;border-top:1px solid black;padding-top:20px;display:grid;gap:10px;'>
        <div style='display:grid;grid-template-columns:84% 16%;'>
            <div>Total Items</div>
            <div style='font-weight:bold;'>$count</div>
        </div>
        <div style='display:grid;grid-template-columns:84% 16%;'>
            <div>Total Price</div>
            <div class='total' style='font-weight:bold;'></div>
        </div>
        <div style='display:grid;grid-template-columns:84% 16%;'>
            <div>Tax</div>
            <div class='tax'>13%</div>
        </div>
        <div style='display:grid;grid-template-columns:84% 16%;'>
            <div>Delivery Charge</div>
            <div class='delivery'>1000</div>
        </div>
        <div style='display:grid;grid-template-columns:84% 16%;'>
            <div>Final Price</div>
            <div class='finalPrice' style='font-weight:bold;'></div>
        </div>
        
    </div>
</div>
</div>";
}
include "footer.php";

?>
<script src="cart.js">
    
</script>