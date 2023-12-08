<?php
session_start();

    include("config.php");
    include("function.php");

    $user_data = check_login($connection);

        //userprofile button
        $id = $_SESSION["user_id"];
        $userresult = mysqli_query($connection, "SELECT * FROM users WHERE user_id = $id");
        $userrow = mysqli_fetch_assoc($userresult);

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Glamour</title>
    <link rel="shortcut icon" type="image/png" href="CSS/Pictures/favicon.png">
    
    <!--css link-->
    <link rel="stylesheet" href="CSS/gallery-review.css">
    <!--icons-->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.0.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <!--fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Judson&family=Poppins&family=Quicksand:wght@300&display=swap" rel="stylesheet">
</head>

<body id="wedding-body">
    <!--header design-->
    <header>
        <a href="home.php" class="logo"><img src="CSS/Pictures/glamour-logo-white.png"></a>

        <div class="navbar" >
        <ul>
            <li><a href="home-logged.php" style="font-size: .8em">HOME</a></li>
            <li><a href="about-logged.php" style="font-size: .8em">ABOUT</a></li>
            <li><a href="gallery-customer-review-logged.php" class="active" style="font-size: .8em">GALLERY</a></li>
            <li>
                <a href="events-logged.php" style="font-size: .8em">EVENTS ▾</a>
                <ul class="dropdown">
                    <li><a href="wedding-logged.php" style="font-size: .7em">Wedding</a></li>
                    <li><a href="birthday-logged.php" style="font-size: .7em">Birthday</a></li>
                    <li><a href="christening-logged.php" style="font-size: .7em">Christening</a></li>
                    <li><a href="anniversary-logged.php" style="font-size: .7em">Anniversary</a></li>
                    <li><a href="corporate-logged.php" style="font-size: .7em">Corporate</a></li>
                </ul>
            </li>
            <li><a href="contact-logged.php" style="font-size: .8em">CONTACT</a></li>
            <li><a href="budget.php" style="font-size: .8em">BUDGET</a></li>
        </ul>
        </div>

        <div class="account-logged">
            <a href="user-profile.php? editid='.$id.' " class="fullname">
                <?php echo $userrow["firstname"] . ' ' . $userrow["lastname"]; ?>
            </a>
            <a href="user-profile.php? editid='.$id.' " class="pic">
                <img src="CSS/Pictures/uploads/adminpfp.png" alt="Profile Picture">
            </a>
            <div class="bx bx-menu" id="menu-icon"></div>
        </div>
        
    </header>

    <!--event description-->
    <section class="review" id="review">
        <a href="gallery-event.php"><button class="go-back"> < GO BACK</button></a>
        
    <div>    
        <h2>Wedding at the Emerald Place</h2>
        <div class = "description-table">
            <div class = "description-row">
                <div class = "wrap1"><p>Antipolo, Rizal, Philippines</p></div>
                <div class = "wrap1"><p> - </p></div>
                <div class = "wrap1"><p>December 1, 2023</p></div> 
            </div>
        </div>
        <div class = "description-table2" >
            <div class = "description-table">
                <div class = "description-row">
                <div class = "rating"> <b>STAR RATING HERE</b></div>
                    <div class = "wrap2"><b>1-50 pax</b></div>
                    <div class = "wrap2"><b> | </b></div>
                    <div class = "wrap2"><b>Basic</b></div>
                    <div class = "wrap2"><b> | </b></div>
                    <div class = "wrap2"><b>Beach</b></div>
                    
                </div>
            </div>
            
        <div>
    </div>

    <div class = "event-photo ">
    <img class = "event-img" src="CSS/Pictures/wedding/polished-wedding.png">
    </div>
    
    </section>

    <!--customer review-->
    <section class="customer-review-section" id="customer-review-section">

    <div class = "customer-review">    
        <div class = "description-table">
            
            <div class = "description-row">
                <div class = "wrap3"><h2>Juan Dela Cruz</h2></div> 
            </div>   

            <div class = "description-row">
                <div class = "wrap3"><p>December 1, 2023</p></div> 
                <div class = "rating"> <b>STAR RATING HERE</b></div>
            </div>
        </div>
    </div>
    <div class = "customer-comments"> <p> Lorem, ipsum dolor sit amet consectetur adipisicing elit.
         Repellendus at quisquam necessitatibus, quasi non soluta explicabo ipsam 
         reiciendis maxime dicta voluptas praesentium eveniet debitis dolor sit tenetu
         r quos, doloremque quam?
        
         Lorem, ipsum dolor sit amet consectetur adipisicing elit.
         Repellendus at quisquam necessitatibus, quasi non soluta explicabo ipsam 
         reiciendis maxime dicta voluptas praesentium eveniet debitis dolor sit tenetu
         r quos, doloremque quam?
        </p>
    </section>
    


    <!--footer section-->
    <footer>
        <div class="container">
            <div class="sec aboutus">
                <h2>About Us</h2>
                <p> We believe that a successful event is 
                    a result of careful planning, attention 
                    to detail, and seamless execution. We 
                    are committed to providing exceptional 
                    service, and making the planning process 
                    enjoyable and stress-free for our clients. 
                    Let us take your event to the next level and 
                    create a truly unforgettable experience for you 
                    and your guests.</p>
                    <ul class="sci">
                    <li><a href="https://www.facebook.com/profile.php?id=100095125500013" target="_blank"><i class="ri-facebook-circle-fill"></i></a></li>
                        <li><a href="https://www.instagram.com/glam_events2023/?igshid=MzNlNGNkZWQ4Mg%3D%3D" target="_blank"><i class="ri-instagram-fill"></i></a></li>
                        <li><a href="https://twitter.com/glam_events2023?t=KZThjURK6V11GqgPpu7sEQ&s=07" target="_blank"><i class="ri-twitter-fill"></i></a></li>
                    </ul>
            </div>
            <div class="sec quicklinks">
                <h2>Event Links</h2>
                <ul>
                    <li><a href="wedding.php">Wedding</a></li>
                    <li><a href="birthday.php">Birthday</a></li>
                    <li><a href="christening.php">Christening</a></li>
                    <li><a href="anniversary.php">Anniversary</a></li>
                    <li><a href="corporate.php">Corporate</a></li>
                </ul>
            </div>
            <div class="sec contact">
                <h2>Contact Info</h2>
                <ul class="info">
                    <li>
                        <span><i class="ri-map-pin-fill"></i></span>
                        <span>Intramuros Manila,<br>Philippines</span>
                    </li>
                    <li>
                        <span><i class="ri-phone-fill"></i></span>
                        <p><a href="tel:09651626236">0965 162 6236</a><br></p>
                    </li>
                    <li>
                        <span><i class="ri-mail-open-fill"></i></span>
                        <p><a href="mailto:glamourevents2023@gmail.com">glamourevents2023@gmail.com</a>
                    </li>
                </ul>
            </div>
        </div>
        
    </footer>
    <div class="copyright">
        <p>&copy; 2023 Glamour Events. All Rights Reserved.</p>
    </div> 


    <!--Linked-->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    <script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>