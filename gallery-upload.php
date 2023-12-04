<?php
session_start();

    include("config.php");
    include("function.php");

    $user_data = check_login($connection);

    //userprofile button
    $id = $_SESSION["user_id"];
    $userresult = mysqli_query($connection, "SELECT * FROM users WHERE user_id = $id");
    $userrow = mysqli_fetch_assoc($userresult);
    $username = $userrow["username"]; // Retrieve the username from $userrow

    if(isset($_POST['upload_feedback'])){

        // upload comment
        $comment = $_POST['comment'];

        // upload image

        $uploadsDir = "CSS/Pictures/gallery/";
        $allowedFileType = array('jpg','png','jpeg');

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
                    // Insert into database
                    $date = date('Y-m-d'); // Get the current date
                    $insert_query = mysqli_query($connection, "INSERT INTO `gallery`(uploader_name, date_upload, picture, comment) VALUES('$username', '$date', '$dest_path', '$comment')") or die('query failed');
                }
            }
        }
    };

    

    // if(isset($_GET['delete'])){
    // $delete_id = $_GET['delete'];
    // $delete_query = mysqli_query($conn, "DELETE FROM `products` WHERE id = $delete_id ") or die('query failed');
    // if($delete_query){
    //     header('location:admin.php');
    //     $message[] = 'product has been deleted';
    // }else{
    //     header('location:admin.php');
    //     $message[] = 'product could not be deleted';
    // };
    // };

    // if(isset($_POST['update_product'])){
    // $update_p_id = $_POST['update_p_id'];
    // $update_p_name = $_POST['update_p_name'];
    // $update_p_desc = $_POST['update_p_desc'];
    // $update_p_price = $_POST['update_p_price'];
    // $update_p_image = $_FILES['update_p_image']['name'];
    // $update_p_image_tmp_name = $_FILES['update_p_image']['tmp_name'];
    // $update_p_image_folder = 'uploaded_img/'.$update_p_image;

    // $update_query = mysqli_query($conn, "UPDATE `products` SET name = '$update_p_name', product_desc = '$update_p_desc' ,price = '$update_p_price', image = '$update_p_image' WHERE id = '$update_p_id'");

    // if($update_query){
    //     move_uploaded_file($update_p_image_tmp_name, $update_p_image_folder);
    //     $message[] = 'product updated succesfully';
    //     header('location:admin.php');
    // }else{
    //     $message[] = 'product could not be updated';
    //     header('location:admin.php');
    // }

    // }

    // Get event place by booking id
    $eventplace = mysqli_query($connection, "SELECT booking.booking_id, birthday.booking_id, birthday.venue FROM booking LEFT JOIN birthday ON booking.booking_id = birthday.booking_id");
    $place = mysqli_fetch_assoc($eventplace);
    $bookingid = $place['booking_id'];
    $event_venue = $place['venue'];

    // Get booking status
    $bookings = mysqli_query($connection, "SELECT * FROM booking WHERE status = 'confirmed'");
    $bookstat = mysqli_fetch_assoc($bookings);
    $b_status = $bookstat['status'];
    $typeofevent = $bookstat['event'];


    // Star Rating DB
    $conn = new mysqli('localhost', 'root', '', 'glamour');    

        if (isset($_POST['save'])) {
            $uID = $conn->real_escape_string($_POST['uID']);
            $ratedIndex = $conn->real_escape_string($_POST['ratedIndex']);
            $ratedIndex++;
        
            if (!$uID) { 
                $conn->query(query:"INSERT INTO gallery(ratedIndex) VALUES ('$ratedIndex')");
                $sql = $conn->query(query:"SELECT id FROM gallery ORDER BY id DESC LIMIT 1");
                $uData = $sql->fetch_assoc();
                $uID = $uData['id'];
            } else
                $conn->query(query:"UPDATE gallery SET ratedIndex=$ratedIndex WHERE id='$uID");

            exit(json_encode(array('id' => $uID)));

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

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.8.1/css/all.min.css" integrity="sha512-gMjQeDaELJ0ryCI+FtItusU9MkAifCZcGq789FrzkiM49D8lbDhoaUaIX4ASU187wofMNlgBJ4ckbrXM9sE6Pg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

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

        <div class="review-container-body">
            <div class="event-container">
                <h3> EVENT TO REVIEW </h3>
                <div class="event-to-review-container">
                    <div class="event-title">
                        <?php
                            if ($bookingid) {
                                echo $typeofevent, '&nbspat the ', $event_venue;
                            }
                        ?>
                    </div>
                </div>
            </div>

            <div class="rating-container">
                <h3> RATING </h3>
                <div > 
                <div class="rating">
                    <i class="fa fa-star fa-2x" data-index="0"></i>
                    <i class="fa fa-star fa-2x" data-index="1"></i>
                    <i class="fa fa-star fa-2x" data-index="2"></i>
                    <i class="fa fa-star fa-2x" data-index="3"></i>
                    <i class="fa fa-star fa-2x" data-index="4"></i>
                </div>
                </div>
            </div>

        
    <!-- JS for Star Rating  -->

        <script src="http://code.jquery.com/jquery-3.4.0.min.js" integrity="sha256-BJeo0qm959uMBGb65z40ejJYGSgR7REI4+CW1fNKwOg=" crossorigin="anonymous"></script>

        <script>
            var ratedIndex = -1, uID = 0;

            $(document).ready(function () {
                resetStarColors();

                if(localStorage.getItem('ratedIndex') != null) { 
                    setStars(parseInt(localStorage.getItem('ratedIndex')));
                    uID =localStorage.getItem('uID');
                }

                $('.fa-star').on('click', function () {
                    ratedIndex = parseInt($(this).data('index'));
                    localStorage.setItem('ratedIndex', ratedIndex);
                    saveToTheDB();
                });

                $('.fa-star').mouseover(function (){
                   resetStarColors();
                   var currentIndex = parseInt($(this).data('index'));
                   setStars(currentIndex);
                });

                $('.fa-star').mouseleave(function (){
                    resetStarColors();

                    if(ratedIndex != -1)
                        setStars(ratedIndex);
        
                });
            });


            function saveToTheDB() {
                $.ajax({
                    url:"gallery-upload.php",
                    method:"POST",
                    dataType: 'json',
                    data: {
                        save: 1,
                        uID: uID,
                        ratedIndex: ratedIndex
                    }, success: function (r) {
                           uID = r.id;
                           localStorage.setItem('uID', uID);
                    }
                });
            }

            function setStars(max) {
                for (var i=0; i <= max; i++)
                         $('.fa-star:eq('+i+')').css('color', 'khaki');
            }

            function resetStarColors() {
                $('.fa-star').css('color', 'white')
            }

        </script>

        </div>
    </div>

    <form action="" method="post" class="" enctype="multipart/form-data">
        <br>
        <?php echo 'Username:&nbsp', $userrow["username"]; ?><br>
        <?php echo $date = date('Y-m-d'); ?><br>
        <br>
        <br>
        <div>
            <input type="file" name="files[]" multiple onchange="previewImages(this)"><br>
        </div>
        <input type="text" name="comment" placeholder="Leave a comment" class="box" required><br>
        <input type="submit" value="Submit Review" name="upload_feedback" class="btn">
    </form>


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

</section>

<!-- 
    <section class="display-product-table">

        <tbody style="border-style: solid;">
            <?php
            
                // $select_products = mysqli_query($conn, "SELECT * FROM `products`");
                // if(mysqli_num_rows($select_products) > 0){
                // while($row = mysqli_fetch_assoc($select_products)){
            ?>

            <tr>
                <td><img src="uploaded_img/<?php echo $row['image']; ?>" height="100" alt=""></td>
                <td><?php echo $row['name']; ?></td>
                <td>Php <?php echo $row['price']; ?></td>
                <td><?php echo $row['product_desc']; ?></td>
                <td>
                <a href="admin.php?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this file?');"> <i class="fas fa-trash"></i> delete </a>
                <a href="admin.php?edit=<?php echo $row['id']; ?>" class="option-btn"> <i class="fas fa-edit"></i> update </a>
                </td>
            </tr>

            <?php
                // };    
                // }else{
                // echo "<div class='empty'>no product added</div>";
                // };
            ?>
        </tbody>


    </section>

    <section class="edit-form-container">

    <?php
    
    // if(isset($_GET['edit'])){
    //     $edit_id = $_GET['edit'];
    //     $edit_query = mysqli_query($conn, "SELECT * FROM `products` WHERE id = $edit_id");
    //     if(mysqli_num_rows($edit_query) > 0){
    //         while($fetch_edit = mysqli_fetch_assoc($edit_query)){
    ?>

    <form action="" method="post" enctype="multipart/form-data">
        <img src="uploaded_img/<?php echo $fetch_edit['image']; ?>" height="200" alt="">
        <input type="hidden" name="update_p_id" value="<?php echo $fetch_edit['id']; ?>">
        <input type="text" class="box" required name="update_p_name" value="<?php echo $fetch_edit['name']; ?>">
        <input type="text" class="box" required name="update_p_desc" value="<?php echo $fetch_edit['product_desc']; ?>">
        <input type="number" min="0" class="box" required name="update_p_price" value="<?php echo $fetch_edit['price']; ?>">
        <input type="file" class="box" required name="update_p_image" accept="image/png, image/jpg, image/jpeg">
        <input type="submit" value="update the prodcut" name="update_product" class="btn">
        <a href="admin.php"><button id="close-edit" class="option-btn">CANCEL</a>
    </form>

    <?php
        //         };
        //     };
        //     echo "<script>document.querySelector('.edit-form-container').style.display = 'flex';</script>";
        // };
    ?>

    </section> -->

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