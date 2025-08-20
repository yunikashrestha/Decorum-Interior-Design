
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
        integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.5.1/css/all.css">
</head>
<?php
// session_start();
function display($result){
while($row=mysqli_fetch_assoc($result)){
    include "database.php";
    $id=$row['id'];
    $name=$row['name'];
    $photo=$row['photo'];
    $buttonClass='save-btn';
    $buttonText='Save';
    if(isset($_SESSION['email'])){
    $email=$_SESSION['email'];
    $sql="select * from favorites where email='$email' AND tableID=$id";
    $result1=mysqli_query($conn,$sql);
    if(mysqli_num_rows($result1)> 0){
        $buttonClass='saved';
        $buttonText='Saved';
    }}
    echo"
        <div style='border:1px solid black;margin: 30px 140px 0 140px;padding-bottom:20px; '>
            <div style='display: grid;grid-template-columns:87% 13%;padding-top: 40px;padding-left:50px;align-items: center;'>
                <div style='font-size: 40px;font-family:'Dancing Script', cursive;' >$name</div>
                <div><a href='favfunc.php?id=$id' class='$buttonClass'><i class='fa-light fa-heart'></i>$buttonText</a></div>
            </div>
            <div style='display: flex;justify-content: center;padding-top: 50px;'>
                <img src='images/$photo' height='400px'width=800px>
            </div>
    </div>
    
    ";
}}
?>
<script>
  
    const params = new URLSearchParams(window.location.search);
    if (params.has('login_required')) {
        
        window.addEventListener('load', () => {
            setTimeout(() => {
                alert('Please log in to add to favorites.');
                
                params.delete('login_required');
                history.replaceState(null, '', window.location.pathname);
            }, 100); 
        });
    }
</script>