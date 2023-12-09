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
    <link rel="stylesheet" href="CSS/gallery-events.css">
    <link rel="stylesheet" href="CSS/homestyle.css">
    <!--icons-->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.0.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <!--fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Judson&family=Poppins&family=Quicksand:wght@300&display=swap" rel="stylesheet">
    <!-- new icons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body id="wedding-body">
    <!--header design-->
    <header>
        <a href="home.php" class="logo"><img src="CSS/Pictures/glamour-logo-white.png"></a>

        <div class="navbar" >
        <ul>
            <li><a href="home-logged.php" style="font-size: .8em">HOME</a></li>
            <li><a href="about-logged.php" style="font-size: .8em">ABOUT</a></li>
            <li><a href="gallery-home-logged.php" class="active" style="font-size: .8em">GALLERY</a></li>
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

    <div class="review-body">
        <section class="events-overview">
            <section class="venuesec" id="events">

        
        <div class="row-header"> 
            <div class="column-header"> 
                <div class="event-type-title">
                    <h1 class="title-head">BIRTHDAY REVIEWS</h1>
                </div>
            </div>
                <div class="column-header"> 
    
                    <div class="drp-container" > 
                    <div class="dropdown-rating">
                            <button class="dropbtn"><i class="fa-solid fa-bars"></i></button>
                            <div class="content">
                                <a href="gallery-wedding-logged.php">Wedding </a>
                                <a href="gallery-birthday-logged.php">Birthday </a>
                                <a href="gallery-christening-logged.php">Christening </a>
                                <a href="gallery-anniversary-logged.php">Anniversary </a>
                                <a href="gallery-corporate-logged.php">Corporate </a>
                            </div>
                    </div>
                    </div>

                </div>
           </div>

                <button class="pre-btn"><i class="ri-arrow-right-s-line"></i></button>
                <button class="nxt-btn"><i class="ri-arrow-right-s-line"></i></button>
                <div class="review-rate-container">
                <?php
                        $sql = "SELECT * FROM gallery WHERE typeofevent = 'Birthday'";
                        $res = mysqli_query($connection, $sql);
                    
                        if (mysqli_num_rows($res) > 0){
                            while ($pic = mysqli_fetch_array($res)) { ?>
                    
                        <div class="review-rate-card">
                            <div class="review-rate-image">
                                <a href="gallery-customer-review-logged.php?id=<?=$pic['id']?>" target="_blank">
                                    <img src="<?=$pic['picture']?>" class="review-rate-thumb">
                                </a>
                            </div>
                            <div class="review-rate-info">
                                <h2 class="review-rate-brand"><?=$pic['venue']?></h2>
                                <div class="descrip"><p class="review-rate-short-description"><?=$pic['rate']?></p> </div> 
                                <div class="descrip"><p class="review-rate-short-description"><?=$pic['date_upload']?></p> </div> 
                            </div>
                        </div>
                        <?php  }
                        }else{echo 'No reviews yet';}
                    ?>
                </div>

            </section>
    </section>

    <section class="top-rated">
            <section class="events-overview">
            <section class="venuesec" id="top-rated-events">

                
                    <div class="row-header"> 
                        <div class="column-header"> 
                            <div class="top-rated-events-title">
                            <h1 class="title-head"> TOP RATED EVENTS</h1>
                            </div>
                        </div>
                            
                        <div class="column-header"> 
                        <div class="dropctn-topr" > 
                                <div class="drop-topr">
                                        <button class="dropbtn-topr"><p></p><i class="fa-solid fa-bars" id="icon"></i></button>
                                        <div class="content">
                                            <a href=""> TOP RATED </a>
                                            <a href=""> LOWEST RATED </a>
                                            <a href=""> ASCENDING (Alphabetical) </a>
                                            <a href=""> DESCENDING (Alphabetical)  </a>
                                        </div>
                                </div>
                                </div>
                        </div>

                    </div>


                
                <button class="pre-btn"><i class="ri-arrow-right-s-line"></i></button>
                <button class="nxt-btn"><i class="ri-arrow-right-s-line"></i></button>
                <div class="review-rate-container">
                <?php
                        $sql = "SELECT * FROM gallery WHERE typeofevent = 'Birthday'";
                        $res = mysqli_query($connection, $sql);
                    
                        if (mysqli_num_rows($res) > 0){
                            while ($pic = mysqli_fetch_array($res)) { ?>
                    
                        <div class="review-rate-card">
                            <div class="review-rate-image">
                                <a href="gallery-customer-review-logged.php?id=<?=$pic['id']?>" target="_blank">
                                    <img src="<?=$pic['picture']?>" class="review-rate-thumb">
                                </a>
                            </div>
                            <div class="review-rate-info">
                                <h2 class="review-rate-brand"><?=$pic['venue']?></h2>
                                <div class="descrip"><p class="review-rate-short-description"><?=$pic['rate']?></p> </div> 
                                <div class="descrip"><p class="review-rate-short-description"><?=$pic['date_upload']?></p> </div> 
                            </div>
                        </div>
                        <?php  }
                        }else{echo 'No reviews yet';}
                    ?>
                </div>


            </section>
        </section>
    </div>

    <div class="icons-select-section">

        <div class="row-events-icon"> 
            <div class="column-events-icon">
                <div class="icon-design"> 
                    <a href="gallery-wedding-logged.php"> <i class="fa-solid fa-dove"></i> </a>
                </div>
            </div>
            <div class="column-events-icon">
                <div class="icon-design"> 
                    <a  href="gallery-birthday-logged.php"> <i class="fa-solid fa-cake-candles"></i> </a> 
                </div>
            </div>
            <div class="column-events-icon">
               <div class="icon-design">
                 <a  href="gallery-christening-logged.php"> <i class="fa-solid fa-baby"></i> </a>
               </div>
            </div>
            <div class="column-events-icon">
              <div class="icon-design"> 
                 <a  href="gallery-anniversary-logged.php"> <i class="fa-solid fa-hand-holding-heart"></i> </a>
              </div>
            </div>
            <div class="column-events-icon">
              <div class="icon-design"> 
                  <a  href="gallery-corporate-logged.php"> <i class="fa-solid fa-building-user"></i> </a>
              </div>
            </div>
        </div>
                        
    </div>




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