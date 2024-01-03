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

        //LATESTTTTT
        $query = "SELECT venuename FROM venues";
        $queryres = mysqli_query($connection, $query);



    if(isset($_POST['upload_feedback'])){

        $venue = $_POST["venue"];
        $booking_id = $_POST["booking_id"];

        if(isset($_POST["venue"])) {
            $venue = $_POST["venue"];
        } else {
            // Handle the case where venue is not set
            echo "Venue is not set in the POST array.";
            exit;
        }

        if(isset($_POST["booking_id"])) {
            $booking_id = $_POST["booking_id"];
        } else {
            echo "booking_id is not set in the POST array.";
            exit;
        }

        if (strpos($booking_id, 'WED') === 0) {
            $eventtype = 'Wedding';
        } elseif (strpos($booking_id, 'BDAY') === 0) {
            $eventtype = 'Birthday';
        } elseif (strpos($booking_id, 'CORP') === 0){
            $eventtype = 'Corporate';
        } elseif (strpos($booking_id, 'ANNIV') === 0){
            $eventtype = 'Anniversary';
        } elseif (strpos($booking_id, 'CHRIS') === 0){
            $eventtype = 'Christening';
        }

        // upload image
        $uploadsDir = "CSS/Pictures/gallery/";
        $allowedFileType = array('jpg','png','jpeg');
        $dest_paths = array();

        // Check if more than 3 files are being uploaded
        if(count($_FILES['files']['tmp_name']) > 1) {
            echo "<script>alert('You can only upload 1 file.');</script>";
            header("Location: gallery-upload.php"); // Redirect back to the upload page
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
        $insert_query = mysqli_query($connection, "INSERT INTO `gallery`(user_id, booking_id, uploader_name, date_upload, comment, rate, typeofevent, venue, picture) VALUES('$userid', '$booking_id', '$username', '$date_now', '$comment', '$rating', '$eventtype',  '$venue', '$dest_paths_str')") or die('query failed');
        $last_id = mysqli_insert_id($connection);
        $updateRevStat = "UPDATE billing SET review = 2 WHERE booking_id = '$booking_id'";
        mysqli_query($connection, $updateRevStat);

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
            <li><a href="home-logged.php" style="font-size: .8em">HOME</a></li>
            <li><a href="about-logged.php" style="font-size: .8em">ABOUT</a></li>
            <li><a href="gallery-home-logged.php" style="font-size: .8em">GALLERY</a></li>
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

    <section class="review" id="review">
    
        <div class="review-container">

            <a href="user-profile.php"><button class="go-back">GO BACK</button></a>
        
            <div class="review-header"> 
                <h2> CUSTOMER REVIEW </h2> 
                <p> Rate your Glam Experience </p>
            </div>
            

            <?php echo 'Username:&nbsp', $userrow["username"]; ?><br>
            <?php echo 'Date Today:&nbsp', $date = date('Y-m-d'); ?><br>

            <div class="review-container-body">

                <?php
                    $sql = "SELECT * FROM billing WHERE user_id = $id AND review = 1";
                    $res = mysqli_query($connection, $sql);

                
                    if (mysqli_num_rows($res) > 0){
                        while ($rows = mysqli_fetch_array($res)) { ?>

                    <div class="list-rev">
                        
                        <div class="titles">
                            <a href="javascript:void(0);" onclick="$('#reviewForm<?= $rows['booking_id'] ?>').toggle()">   
                                <div class="history">
                                    <h2 style="text-transform: uppercase; color: #fff;"><?=$rows['booking_id']?><div class="dates"><?=$rows['date']?></div></h2>
                                </div>
                            </a>
                        </div>

                    <form action="" method="post" class="" enctype="multipart/form-data" id="reviewForm<?= $rows['booking_id'] ?>" style="display: none;">

                    <select class="venue" id="venue" name="venue">
                        <option value="" disabled selected >VENUE</option>
                        <?php
                            while ($queryrow = mysqli_fetch_array($queryres)) {
                                $venuename = $queryrow['venuename'];
                                if ($venuename == "None") {
                                    echo '<option value="' . $venuename . '" style="color: #999;">' . $venuename . '</option>';
                                } else {
                                    echo '<option value="' . $venuename . '">' . $venuename . '</option>';
                                }
                            }
                            ?>
                    </select>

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
                            <textarea class="comment-box" name="comment" placeholder="Leave a comment" class="comment-box" id="userreview"  required></textarea>

                        <div class="upload-photo-cont">
                            <h3> UPLOAD PHOTO </h3>
                            <h6>1 Photo per upload </h6>
                                <div>
                                    <input type="file" class="custom-file-upload" name="files[]" multiple onchange="previewImages(this)" required><br>
                                </div>
                        </div>

                        <div class = "image-input">
                        <div id="image-preview<?= $rows['booking_id'] ?>" class="preview-image">
                                <script>
                                    function previewImages(input, bookingId) {
                                        var imagePreview = document.getElementById('image-preview' + bookingId);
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
                        </div>
<br>
                        <div class="remember-forgot">
                    <input type="checkbox" id="click"  onclick="enable()" required>
                    I Agree to
                    <label for="click" class="hyperlink">Customer Review Rules and Regulations</label>
                </div>
                <div class="modal">
                    <div class="modal-content">
                        <h1 class="titleterms">TERMS AND CONDITIONS</h1>
                        <p class="paragraph">
                    

Welcome to Glamour! The following terms and conditions outline the rules and regulations for 
    the use of the Glamour website. By accessing or using our website, you agree 
    to be bound by these terms and conditions. Please read them carefully before using our website.<br><br><br>


<span style="color: black; font-weight: bolder; font-family: Poppins; background: #FED586; 
padding: 3px 10px 3px; border-radius: 15px;">Uploading Reviews</span><br><br>
Glamour promotes a safe space for its clients and customers alike. Customer reviews represents the image of the company and will be received with utmost transparency and respect. 
Customers that have a completed transaction will be applicable to write a review and must abide to the platform's rules and regulations about composing a review: <br><br>
•	Profanity and Vulgar words are not encouraged in the platform. Reviews with such words will be censored.<br>
•	Be original. Write your own review and avoid copying content from other sources.<br>
•	Images of the event shown must be truthful and does not include suggestive or disrespectful content.<br>
•	Be truthful. Provide an honest and unbiased review of the service. Avoid exaggerating or misrepresenting the service's features or benefits.<br><br>
Failure to abide to said rules and regulations will be moderated.<br><br>
                        </p>
                        <div class="line"></div>
                        <div class="clear"></div>
                        <label class="close-btn">I AGREE TO TERMS AND CONDITIONS</label>
                    </div>
                    
                </div>


                <script>
        function enable(){
        var check = document.getElementById("click");
        var btn = document.getElementById("btn");
            
        if(check.checked)
        {
            btn.removeAttribute("disabled");
        } else {
            btn.disabled = "true";
        }
    }
    </script>
                        <input type="hidden" name="booking_id" value="<?= $rows['booking_id'] ?>">

                        <input type="submit" value="Submit Review" name="upload_feedback" class="submit-btn" id="submitreview"  onclick="return confirm('Are you sure you want to submit?')">

                    </form>
                                            
                    </div>

                <?php  }
                    }else{echo "<div class='notice'>Nothing to review</div>";}
            ?>

            <script>
                $(document).ready(function(){
                    $("a").click(function(){
                        // Hide all forms
                        $("form[id^='reviewForm']").hide();
                        // Show the form associated with the clicked button
                        var id = $(this).attr('data-id');
                        $("#reviewForm" + id).show();
                    });
                });
            </script>

        </div>

            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
            <script>
                $(document).ready(function(){
                    $("a").click(function(){
                        $("#reviewForm").show();
                    });
                });
            </script>

            <script src="word-censor.js"></script>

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

    <!--Linked-->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    <script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>
    <script src="modal.js"></script>


    </body>
    </html>
