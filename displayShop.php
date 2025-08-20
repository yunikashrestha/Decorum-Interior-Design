
<?php
$sql="select * from categoryinfo where page='$page'";
$result=mysqli_query($conn,$sql);
while($row=mysqli_fetch_array($result)){
    $count=0;
    $category=$row['category'];
    echo "<div style='display:flex;justify-content: center; padding:30px 70px 30px 20px;font-size: 30px;font-weight: 400;'>
$category
</div>
   <div style='display: grid;grid-template-columns: 1fr 1fr 1fr ;'>";
   $sql1="select * from shop where category='$category' AND page='$page'";
    $result1=mysqli_query($conn,$sql1);
    while($row1=mysqli_fetch_assoc($result1)){
        $id=$row1['id'];
        $name=$row1['name'];
        $image=$row1['image'];
        $price=$row1['price'];
        echo "<div>

    <div style='position:relative;'>
        <div
            style='color:white;border: 1px  solid black;background-color: green;width:60px;margin-left: 80px;position: absolute;'>
            SALE</div>
        <img src='images/$image' height='200px' width='270px' style='margin-left:80px;'>
    </div>
    <div style='display:grid; grid-template-columns:50% 50%;align-items:center;'>
        <div style='padding-left:80px;'>$name<br>
        <br>
            NPR-$price<br>
        </div>
        <a href='addCart.php?id=$id'>
        <div style='display:flex;gap:10px;background-color:green;color:white;height:20px;width:110px;padding:10px;border-radius:10px'>
            <div>Add to Cart</div>
            <i class='fa-light fa-cart-shopping'></i>
        </div>
        </a>
     </div>   
</div>";
    }
    echo "</div>";
    
}
?>