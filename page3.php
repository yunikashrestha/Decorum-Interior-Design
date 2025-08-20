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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
        integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.5.1/css/all.css">
    <style>
        .slider {
            position: relative;
            overflow: hidden;
            width: 100%;
            max-width: 1000px;
            height: auto;
            margin: 50px auto;
        }

        .slides {
            display: flex;
            transition: transform 0.5s ease-in-out;
            width: calc(100% * 4);
        }

        .slides img {
            width: 100%;
            max-width: 1000px;
            height: 400px;
            flex-shrink: 0;
            object-fit: cover;
        }
    </style>
</head>

<body>
    <?php
    session_start();
    include "navbar.php";
    ?>
    <div style="display:flex;
    justify-content: center;
    gap:100px; padding-top: 30px;">

        <div class="living" align="center" style="color:white;background-color: black;">Living room </div>
        <div class="living" align="center"><a href="page4.php">Bedroom</a></div>
        <div class="living" align="center"><a href="page5.php">Dining room</a></div>

    </div>

    <div class="slider">
        <div class="slides">
            <img src="images/living-room-by-top-interior-design-website-Decorilla-2048x1148.webp" alt="Living Room" height=300px width=800px>
            <img src="images/Classy-Transitional-Home-Office-Design.webp" alt="Home Office" height=300px width=1000px>
            <img src="images/Custom-Combined-Living-Room-and-Dining-Room-Design.webp" alt="Living and Dining Room" height=300px width=800px>
            <img src="images/white living room.jpg" alt="White Living Room" height=300px width=800px>
        </div>
    </div>

    <div class="page3">
        <?php
        include "database.php";
        $sql = "SELECT * FROM portfolio WHERE category='Living Room'";
        $result = mysqli_query($conn, $sql);
        include "displayPortfolio.php";
        display($result);
        ?>
    </div>

    <?php
    include "footer.php";
    ?>

    <script>
        const slider = document.querySelector('.slides');
        const images = document.querySelectorAll('.slides img');

        let currentIndex = 0;
        const totalImages = images.length;
        const intervalTime = 1500;

        function showNextSlide() {
            currentIndex++;
            if (currentIndex >= totalImages) {
                currentIndex = 0;
            }
            updateSliderPosition();
        }

        function updateSliderPosition() {
            const offset = -currentIndex * 100 / totalImages;
            slider.style.transform = `translateX(${offset}%)`;
        }

        let sliderInterval = setInterval(showNextSlide, intervalTime);

        // Ensure the slider width calculation works on page load
        window.addEventListener('resize', () => {
            updateSliderPosition();
        });
    </script>
</body>

</html>
