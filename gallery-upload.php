<?php
    session_start();

    include("config.php");
    include("function.php");

    $user_data = check_login($connection);

    //userprofile button
    $id = $_SESSION["user_id"];
    $userresult = mysqli_query($connection, "SELECT * FROM users WHERE user_id = $id");
    $userrow = mysqli_fetch_assoc($userresult);
    $email = $userrow["email"];
    $userid = $userrow["user_id"];
    $username = $userrow["username"]; // Retrieve the username from $userrow

        // Get event place by user id
        $eventplace = mysqli_query($connection, "SELECT booking.user_id, booking.emailadd, birthday.user_id, birthday.venue, birthday.guest_number, birthday.cuisine, birthday.style, birthday.theme_design, birthday.extra_services FROM booking LEFT JOIN birthday ON booking.user_id = birthday.user_id WHERE booking.user_id = '$userid' AND booking.emailadd = '$email'");
        $place = mysqli_fetch_assoc($eventplace);
        $bookingid = isset($place['user_id']) ? $place['user_id'] : '';
        $event_venue = isset($place['venue']) ? $place['venue'] : '';
        $event_guestno = isset($place['guest_number']) ? $place['guest_number'] : '';
        $event_cuisine = isset($place['cuisine']) ? $place['cuisine'] : '';
        $event_style = isset($place['style']) ? $place['style'] : '';
        $event_theme = isset($place['theme_design']) ? $place['theme_design'] : '';
        $event_extra = isset($place['extra_services']) ? $place['extra_services'] : '';
    
        // Get booking event
        $bookings = mysqli_query($connection, "SELECT * FROM booking WHERE status = 'confirmed' AND emailadd = '$email'"); // AND email 
        $bookstat = mysqli_fetch_assoc($bookings);
        $b_status = isset($bookstat['status']) ? $bookstat['status'] : ''; // to avoid warning
        $typeofevent = isset($bookstat['event']) ? $bookstat['event'] : '';
        
        // Get event place by type of event
        $eventaddress = mysqli_query($connection, "SELECT booking.event, venues.venuetype, venues.venueaddress FROM booking LEFT JOIN venues ON booking.event = venues.venuetype WHERE booking.user_id = '$userid' AND booking.emailadd = '$email'");
        $placeaddress = mysqli_fetch_assoc($eventaddress);
        $venueaddress = isset($placeaddress['venueaddress']) ? $placeaddress['venueaddress']: '';

        // Get billing review status
        $review = mysqli_query($connection, "SELECT * FROM billing WHERE  review = '1' AND user_id = '$userid'"); // AND email 
        $reviewstat = mysqli_fetch_assoc($review);
        $reviewvalue = isset($reviewstat["review"]) ? $reviewstat["review"] : '';


    if(isset($_POST['upload_feedback'])){

        // upload image
        $uploadsDir = "CSS/Pictures/gallery/";
        $allowedFileType = array('jpg','png','jpeg');
        $dest_paths = array();

        // Check if more than 3 files are being uploaded
        if(count($_FILES['files']['tmp_name']) > 3) {
            echo "<script>alert('You can only upload up to 3 files.');</script>";
            header("Location: gallery.php"); // Redirect back to the upload page
            exit; // Stop the script
        }
    
        // Loop through each file in files[] array
        foreach ($_FILES['files']['tmp_name'] as $key => $tmp_name) {
            $fileTmpPath = $_FILES['files']['tmp_name'][$key];
            $fileName = $_FILES['files']['name'][$key];
            $fileSize = $_FILES['files']['size'][$key];
            $fileType = $_FILES['files']['type'][$key];
            $fileNameCmps = explode(".", $fileName);
            $fileExtension = strtolower(end($fileNameCmps));
    
            // check if file type is allowed
            if(in_array($fileExtension, $allowedFileType)){
                // upload file
                $dest_path = $uploadsDir . $fileName;
    
                if(move_uploaded_file($fileTmpPath, $dest_path)) {
                    $dest_paths[] = $dest_path; // Add the path to the array
                }
            }
        }
    
        // Convert the paths array to a string
        $dest_paths_str = implode(", ", $dest_paths);
    
        
        // Get the rating and comment from the form
        $rating = $_POST["rating"];
        $comment = $_POST['comment'];
        // Get the current date and time
        $date_now = date('Y-m-d H:i:s');
        
        // Insert the rating, comment, and picture into the database
        $insert_query = mysqli_query($connection, "INSERT INTO `gallery`(user_id, uploader_name, date_upload, comment, rate, typeofevent, venue, venueloc, no_guest, cuisine, style, theme, otherservice, picture) VALUES('$userid', '$username', '$date_now', '$comment', '$rating', '$typeofevent', '$event_venue', '$venueaddress', '$event_guestno', '$event_cuisine', '$event_style', '$event_theme', '$event_extra', '$dest_paths_str')") or die('query failed');

        if($insert_query) {
            echo "<script>alert('Comment and rating saved successfully.');</script>";
        } else {
            die('Query failed: ' . mysqli_error($connection));
        }
    }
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
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.0/css/bootstrap.min.css" integrity="sha384-SI27wrMjH3ZZ89r4o+fGIJtnzkAnFs3E4qz9DIYioCQ5l9Rd/7UAa8DHcaL8jkWt" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.css">
    <link rel="stylesheet" href="CSS/homestyle.css">
    <link rel="stylesheet" href="CSS/gallery-upload.css">
    <!--icons-->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.0.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <!--fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Judson&family=Poppins&family=Quicksand:wght@300&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">

</head>

<body>

<header>
        <a href="home-logged.php" class="logo"><img src="CSS/Pictures/glamour-logo-white.png"></a>

        <div class="navbar">
        <ul>
            <li><a href="home-logged.php" class="active" style="font-size: .8em">HOME</a></li>
            <li><a href="about-logged.php" style="font-size: .8em">ABOUT</a></li>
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
            <li><a href="gallery-upload.php" style="font-size: .8em">GALLERY</a></li>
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


    <a href="user-profile.php"><button class="back-button">GO BACK</button></a>


<section>

    <div class="review-container">
        <div class="review-header"> 
            <h2> CUSTOMER REVIEW </h2> 
            <p> Rate your Glam Experience </p>
        </div>

        <?php echo 'Username:&nbsp', $userrow["username"]; ?><br>
        <?php echo 'Date Today:&nbsp', $date = date('Y-m-d'); ?><br>

        <div class="review-container-body">
        
        <div class="event-container">
            <h3> EVENT TO REVIEW </h3>

        <?php
<<<<<<< HEAD
            if($reviewvalue == '1') { ?>
                <div class="event-to-review-container">
                <div class="event-title">
                    <?php
                        echo $typeofevent, '&nbspat the ', $event_venue;
                        echo '<br>', $venueaddress;
                        echo '<br>', $event_guestno, ' | ', $event_style, ' | ', $event_theme, ' | ', $event_extra;
                    ?>
                </div>
                </div>
            <?php }else { echo 'Nothing to review'; }?>


        <!-- <?php
            if(isset($typeofevent) && isset($event_venue) && isset($venueaddress) && isset($event_guestno) && isset($event_style) && isset($event_theme) && isset($event_extra)) {
            echo 'Nothing to review';
            }else { ?>
=======
            if(isset($typeofevent) && isset($event_venue) && isset($venueaddress) && isset($event_guestno) && isset($event_style) && isset($event_theme) && isset($event_extra)) {
            echo 'Nothing to review';
        }else { ?>
>>>>>>> 5fda99426516998cdd2f46ea3236952e557b211e
            <div class="event-to-review-container">
            <div class="event-title">
                <?php
                    echo $typeofevent, '&nbspat the ', $event_venue;
                    echo '<br>', $venueaddress;
                    echo '<br>', $event_guestno, ' | ', $event_style, ' | ', $event_theme, ' | ', $event_extra;
                ?>
            </div>
        </div>
<<<<<<< HEAD
        <?php }  ?> -->
=======
        <?php }  ?>
>>>>>>> 5fda99426516998cdd2f46ea3236952e557b211e
        

        </div>


        <form action="" method="post" class="" enctype="multipart/form-data">

        <!-- star rating -->
        <h3> RATING </h3>
        <div class="rating">
                <div class="rateyo" id= "rating"
                    data-rateyo-rating="1"
                    data-rateyo-num-stars="5"
                    data-rateyo-score="3">
                </div>
        
                <span class='result'>0</span>
                <input type="hidden" name="rating" required>
        </div>

        <h3> COMMENT </h3>
        <textarea class="comment-box" name="comment" placeholder="Leave a comment" class="comment-box" required></textarea>

        <div class="upload-photo-cont">
            <h3> UPLOAD PHOTOS </h3>
                <div>
                    <input type="file" class="custom-file-upload" name="files[]" multiple onchange="previewImages(this)" required><br>
                </div>
        </div>

        <div id="image-preview" class="preview-image">
        <script>
            function previewImages(input) {
        var imagePreview = document.getElementById('image-preview');
        imagePreview.innerHTML = ''; // Clear the preview
        var files = input.files;
        for (var i = 0; i < files.length; i++) {
            var file = files[i];
            var img = document.createElement("img");
            img.classList.add("obj");
            img.file = file;
            imagePreview.appendChild(img); // Assuming that "preview" is the div output where the content will be displayed.
            var reader = new FileReader();
            reader.onload = (function(aImg) { return function(e) { aImg.src = e.target.result; }; })(img);
            reader.readAsDataURL(file);
        }
    }
        </script>
    </div>

        <input type="submit" value="Submit Review" name="upload_feedback" class="submit-btn">
    </form>

    <!-- js for star rating -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.js"></script>

    <script>

    $(function () {
        $(".rateyo").rateYo().on("rateyo.change", function (e, data) {
            var rating = data.rating;
            $(this).parent().find('.score').text('score :'+ $(this).attr('data-rateyo-score'));
            $(this).parent().find('.result').text('rating :'+ rating);
            $(this).parent().find('input[name=rating]').val(rating); //add rating value to input field
        });
    });

    </script>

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
                    <li><a href="wedding-logged.php">Wedding</a></li>
                    <li><a href="birthday-logged.php">Birthday</a></li>
                    <li><a href="christening-logged.php">Christening</a></li>
                    <li><a href="anniversary-logged.php">Anniversary</a></li>
                    <li><a href="corporate-logged.php">Corporate</a></li>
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

    <!-- custom js file link  -->
    <script>

        
        document.querySelector('#close-edit').onclick = () =>{
        document.querySelector('.edit-form-container').style.display = 'none';
        window.location.href = 'admin.php';
    };
    </script>

    


    </body>
    </html>