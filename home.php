<?php
  $page_title = 'Home Page';
  require_once('includes/load.php');
  if (!$session->isUserLoggedIn(true)) { redirect('index.php', false);}
?>
<?php include_once('layouts/header.php'); ?>
<!DOCTYPE html>
<html>
    <head>
        <title>IMS Homepage - Inventory Management System</title>

        <link rel="stylesheet" type="text/css" href="css/main.css">
        <script src="https://kit.fontawesome.com/2837693ba6.js" crossorigin="anonymous"></script>

    </head>
    <body>
        <div class="header">  
        </div>
        <div class="banner">
            <div class="homepageContainer">
                <div class="bannerHeader">
                    <h1>IMS</h1>
                    <p>Inventory Management System</p>
                </div>
                <p class="bannerTagline">
                    Track your goods throughout your entrire supply chain, from
                    purchasing to production to end sales.
                </p>
                <div class="bannerIcons">
                    <a href=""><i class="fa fa-apple"></i></a>
                    <a href=""><i class="fa fa-android"></i></a>
                    <a href=""><i class="fa fa-windows"></i></a>
                </div>
            </div>
        </div>
        <div class="homepageContainer">
            <div class="homepageFeatures">
                <div class="homepageFeature">
                    <span class="featureIcon"><i class="fa fa-gear"></i></span>
                    <h3 class="featureTitle">Editable Theme</h3>
                    <p class="featureDescription">Managing inventory can be a challenge! You need to track items, 
                        find things when you need them, send product out on time, and generate reports to make decisions.</p>
                </div>
                <div class="homepageFeature">
                    <span class="featureIcon"><i class="fa fa-star"></i></span>
                    <h3 class="featureTitle">Flat Design</h3>
                    <p class="featureDescription">Inventory Software allows you to track items, assets, products, goods and 
                        services automatically from anywhere in the world at any time of the day using a cloud service instead of 
                        traditional desktop software.</p>
                </div>
                <div class="homepageFeature">
                    <span class="featureIcon"><i class="fa fa-globe"></i></span>
                    <h3 class="featureTitle">Reach Your Audience</h3>
                    <p class="featureDescription">Inventory is perfect for small to mid-sized businesses looking for 
                        an easy to use, web based inventory management system.</p>
                </div>
            </div>  
        </div>

        <div class="homepageNotified">
            <div class="homepageContainer">
                <div class="homepageNotifiedContainer">
                    <div class="emailForm">
                        <h3>Benefits of Inventory Management Software</h3>
                        <p>High-quality software automates your inventory tracking and saves you money! You'll work faster, 
                            with less employees, minimize waste, maximize profits, and get rid of the hassles of paper and spreadsheets. 
                            With solid inventory tracking software it's easy to generate reports, analyze trends and simplify your life.</p>
                        <form action="">
                            <div class="formContainer">
                                <input type="text" placeholder="Email Address" />
                                <button>Notify</button>
                            </div>
                        </form>
                    </div>
                    <div class="video">
                        <iframe src="https://www.youtube.com/embed/48VkVOHYGWw" frameborder="0"></iframe>
                    </div>
                </div> 
            </div> 
        </div>
        <div class="socials">
            <div class="homepageContainer">
                <h3 class="socialHeader">Say Hi & Get In Touch</h3>
                <p class="socialText">Loreum ipsum dolor sit amet, consectetur adipiscing elit 
                suspendisse</p>
                <div class="socialIconsContainer">
                    <a href=""><i class="fa fa-twitter"></i></a>
                    <a href=""><i class="fa fa-facebook"></i></a>
                    <a href=""><i class="fa fa-pinterest"></i></a>
                    <a href=""><i class="fa fa-google-plus"></i></a>
                    <a href=""><i class="fa fa-linkedin"></i></a>
                    <a href=""><i class="fa fa-youtube"></i></a>
                </div>
            </div>
        </div>
        <div class="footer">
            <div class="homepageContainer">
                <a href="">Contact</a>
                <a href="">Download</a>
                <a href="">Press</a>
                <a href="">Email</a>
                <a href="">Support</a>
                <a href="">Privacy Policy</a>

            </div>

        </div>
    </body>
</html>

<?php include_once('layouts/footer.php'); ?>
