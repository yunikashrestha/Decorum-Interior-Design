<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cedarville+Cursive&display=swap" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.5.1/css/all.css">
<body>
    <?php
    session_start();
    include "navbar.php";
    ?>
    <div style="display:flex;
    justify-content: center;
    gap:100px; padding-top: 30px;">

        <div class="living"align="center"><a href="page3.php">Living room</a></div>
        <div class="living"align="center" ><a href="page4.php">Bedroom</a></div>
        <div class="living"align="center"style="color:white;background-color: black;" >Dining room</div>
        
    </div >
    <div style="display: flex;justify-content: center;padding-top: 50px;">
        <img src="images/dining.jpg"height=400px width=1000px;>
    </div>
    <div class="page5">
    <?php
    include "database.php";
    $sql="select * from portfolio where category='Dining Room'";
    $result=mysqli_query($conn,$sql);
    include "displayPortfolio.php";
    display($result);

    ?>
           
    </div>

    <?php
    include "footer.php";
    ?>
        
</body>
</html>