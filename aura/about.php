<?php

    session_start();
    //connection to the navbar.php file which includes navbar styles & code
    require_once("navbar.php");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>About Us - AURA FashionStore</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='about.css'>

<!--Google fonts text-->
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
</style>
</head>
<body>

    

    <!-- About Section -->
    <section id="about">
        <div class="about-container">
            <h1 onmouseover="bigpara(this)" onmouseout="normalpara(this)">About AURA Fashion Store</h1>
            <p>Welcome to AURA Fashion Store, your ultimate destination for trendy and affordable fashion. Our mission is to empower individuals to express their personal style through the latest trends, high-quality materials, and an accessible shopping experience. Founded in 2024, AURA has quickly become a trusted name in the world of online fashion.</p>
            <h2 onmouseover="bigpara2(this)" onmouseout="normalpara2(this)">Our Values</h2>
            <ul>
                <li>Quality: We provide only the best, carefully curated clothing and accessories.</li>
                <li>Customer Service: Our customers are at the heart of everything we do.</li>
                <li>Inclusivity: We celebrate fashion for everyone, regardless of size or background.</li>
            </ul>
            <h2 onmouseover="bigpara2(this)" onmouseout="normalpara2(this)">Our Journey</h2>
            <p>Starting with a small collection, we've grown into a community-driven platform, offering fashion for men, women, and everyone in between. We believe fashion is a powerful tool for self-expression, and we strive to bring the latest styles to your wardrobe.</p>
        </div>
    </section>
    <script>
        function bigpara(element) {
            element.style.color = "rgb(44, 62, 80)"; // Change the text color back to black
            element.style.fontSize = "65px"; // Reset font size
        }

        function normalpara(element) {
            element.style.color = "black"; // Change the text color back to black
            element.style.fontSize = "45px"; // Reset font size
        }
        function bigpara2(element) {
            element.style.color = "rgb(44, 62, 80)"; // Change the text color back to black
            element.style.fontSize = "50px"; // Reset font size
        }

        function normalpara2(element) {
            element.style.color = "black"; // Change the text color back to black
            element.style.fontSize = "30px"; // Reset font size
        }
    </script>
    
    <!--footer section code-->
    <?php
        require_once("footer.php");
    ?>

</body>
</html>
