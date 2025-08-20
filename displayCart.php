<?php
echo"
        <div>
            <div style=''>
                <img src='images/$image' height='200px' width='270px' style='margin-left:80px;'>
            </div>
            <div style='display:grid; grid-template-columns:50% 50%;gap:40px;padding-top:10px;'>
                <div style='padding-left:80px;'>$name<br>
                <br>
                    NPR-$price<br>
                </div>
                <a href='removeCart.php?id=$id'>
                <div style='display:flex;gap:10px;background-color:red;color:white;height:30px;width:120px;padding:10px;border-radius:10px;align-items:center;'>
                    <div>Remove from Cart</div>
                    <i class='fa-light fa-cart-shopping'></i>
                </div>
                </a>
            </div>   
        </div>

       ";
?>