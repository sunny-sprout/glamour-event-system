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
    <title>Gallery | Glamour</title>
    <link rel="shortcut icon" type="image/png" href="CSS/Pictures/favicon.png">
    
    <!--css link-->
    <link rel="stylesheet" href="CSS/gallery-homestyle.css">
    <link rel="stylesheet" href="CSS/gallery-review.css">
    <link rel="stylesheet" href="CSS/gallery-events.css">
    <!--icons-->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.0.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <!--fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Judson&family=Poppins&family=Quicksand:wght@300&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rubik+Maps&display=swap" rel="stylesheet">
</head>

<body>

    <!--header design-->
    <header>
        <a href="home.php" class="logo"><img src="CSS/Pictures/glamour-logo-white.png"></a>

        <div class="navbar" >
        <ul>
        <li><a href="home-logged.php"  style="font-size: .8em">HOME</a></li>
            <li><a href="about-logged.php" style="font-size: .8em">ABOUT</a></li>
            <li><a href="gallery-home-logged.php" class="active" style="font-size: .8em">GALLERY</a></li>
            <li>
                <a href="events.php" style="font-size: .8em">EVENTS ▾</a>
                <ul class="dropdown">
                <li><a href="wedding-logged.php" style="font-size: .7em">Wedding</a></li>
                    <li><a href="birthday-logged.php" style="font-size: .7em">Birthday</a></li>
                    <li><a href="christening-logged.php" style="font-size: .7em">Christening</a></li>
                    <li><a href="anniversary-logged.php" style="font-size: .7em">Anniversary</a></li>
                    <li><a href="corporate-logged.php" style="font-size: .7em">Corporate</a></li>
                </ul>
            </li>
            <li><a href="contact-logged.php" style="font-size: .8em">CONTACT</a></li>
            <li><a href="login.php" style="font-size: .8em">BUDGET</a></li>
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


    <!-- highlights section -->
    <section class="highlights">
    <h1>GLAM GALLERY</h1>
    <p>A Gallery with feedbacks of our Glamerous Events</p>
       <div class="description-table">
        <div class = "description-row">
            <div class ="wrap1">
            
            <div class="main" style = "display: table-cell;">
                <div class= "slider"></div>
            </div>
            </div>
            
            <div class ="wrap1">
            <div style = "padding-bottom: 50px;">
            <div class="sub1">
                </a href ="#">
                    <img id ="wedding" src="CSS/Pictures/gallery/weddingEvent.jpg" alt="Display Photo">
                    <div class="h2023">
                        <h2> 2023 HIGHLIGHTS </h2>
                    </div>
                </a>
            </div>
            </div>

            <div class="sub2">
                <a href ="#"><img id ="anniversary" src="CSS/Pictures/gallery/anniversaryEvent.jpg" alt="Display Photo"></a>
                <div class="h2022">
                    <h2> 2022 HIGHLIGHTS </h2>
                </div>
            </div>
            </div>
         </div>
       </div>
    </section>

    <section class="words">
        <div class="words-display">
            <div class="word-cont">
                    <p>"</p>
                    <h2>We don't remember the days, </br> We remember moments</h2>
            </div>
            <div class="show-logo">
                <img src="CSS/Pictures/glamour-logo-white.png" alt="">
            </div>
        </div>
    </section>
    
    <section class="photos">
        <div class="grid">
            <div class="grid-item1"></div>
            <div class="grid-item2"></div>
            <div class="grid-item3"></div>
            <div class="grid-item4"></div>
            <div class="grid-item5"></div>
            <div class="grid-item6"></div>
            <div class="grid-item7"></div>
            <div class="grid-item8"></div>
        </div>
    </section>

    <!-- Glam Events section -->
    
    <section class="events">
        
        <div class="description-table1">
            <h2>GLAM EVENTS</h2>
            <div class="divider" id="divider">
                <img src="CSS/Pictures/lineaccent.png" class="lineaccent">
            </div>
            <div class = "description-row">
                <div class ="wrap1">
                    <a href ="gallery-wedding-logged.php" class="eventpics">
                    <div class="h21">
                    <p> WEDDING</p>
                    </div>
                    <img id ="wedding" src="CSS/Pictures/gallery/Wedding1.jpg" alt="Display Photo">
                    </a>
                    <a href ="gallery-birthday-logged.php" class="eventpics">
                    <div class="h21">
                    <p> BIRTHDAY</p>
                    </div>
                    <img id ="birthday" src="CSS/Pictures/gallery/Birthday2.jpg" alt="Display Photo">
                    </a>
                    <a href ="gallery-christening-logged.php"class="eventpics">
                    <div class="h21">
                    <p> CHRISTENING</p>
                    </div>
                    <img id ="christening" src="CSS/Pictures/gallery/Christening2.jpg" alt="Display Photo">
                    </a>
                </div>
            </div>
            <div class = "description-row">
                <div class ="wrap2">
                    <a href ="gallery-anniversary-logged.php" class="eventpics">
                        <div class="h21">
                        <p> ANNIVERSARY</p>
                        </div>
                        <img id ="anniversary" src="CSS/Pictures/gallery/Anniversary1.jpg" alt="Display Photo">
                        </a>
                        <a href ="gallery-corporate-logged.php" class="eventpics">
                        <div class="h21">
                        <p> CORPORATE</p>
                        </div>
                        <img id ="corporate" src="CSS/Pictures/gallery/Corporate3.jpg" alt="Display Photo">
                        </a>
                        <!-- <a href ="login.php" class="eventpics">
                        <div class="h21">
                        <p> BOOK NOW</p>
                        </div>
                        <img id ="wedding" src="CSS/Pictures/gallery/weddingEvent.jpg" alt="Display Photo">
                        </a> -->
                </div>
            </div>
        </div>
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
