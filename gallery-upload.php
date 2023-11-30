<?php
session_start();

    include("config.php");
    include("function.php");

    $user_data = check_login($connection);

    //userprofile button
    $id = $_SESSION["user_id"];
    $userresult = mysqli_query($connection, "SELECT * FROM users WHERE user_id = $id");
    $userrow = mysqli_fetch_assoc($userresult);


    if(isset($_POST['upload_feedback'])){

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
                    $username = $userrow["username"]; // Retrieve the username from $userrow
                    $date = date('Y-m-d'); // Get the current date
                    $insert_query = mysqli_query($connection, "INSERT INTO `gallery`(uploader_name, date_upload, picture) VALUES('$username', '$date', '$dest_path')") or die('query failed');
                }
            }
        }




        // insert query
        
    // $insert_query = mysqli_query($connection, "INSERT INTO `gallery`(uploader_name, date_upload, picture) 
    // VALUES('$u_name', '$u_date','$u_image_one')") or die('query failed');



    // if($insert_query){
    //     move_uploaded_file($u_image_one_tmp_name, $u_image_two_tmp_name, $u_image_three_tmp_name, $u_image_four_tmp_name, 
    //     $u_image_one_folder, $u_image_two_folder, $u_image_three_folder, $u_image_four_folder);
    //     $message[] = 'Image upload succesfull';
    // }else{
    //     $message[] = 'Image upload unsuccesfull';
    // }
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
    <!--icons-->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.0.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <!--fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Judson&family=Poppins&family=Quicksand:wght@300&display=swap" rel="stylesheet">
</head>

<div class="account-logged">
            <a href="user-profile.php? editid='.$id.' " class="fullname">
                <?php echo $userrow["firstname"] . ' ' . $userrow["lastname"]; ?>
            </a>
            <a href="user-profile.php? editid='.$id.' " class="pic">
                <img src="CSS/Pictures/uploads/adminpfp.png" alt="Profile Picture">
            </a>
            <div class="bx bx-menu" id="menu-icon"></div>
        </div>
<section>

    <form action="" method="post" class="" enctype="multipart/form-data">
        <h3>ADD A POST</h3>
        <br>
        <?php echo $userrow["username"]; ?><br>
        <?php echo $date = date('Y-m-d'); ?><br>
        <br>
        <br>
        <input type="file" name="files[]" multiple>
        <input type="submit" value="add the product" name="upload_feedback" class="btn">
    </form>

    <!-- // Fetch and display images -->
    <?php
    $query = mysqli_query($connection, "SELECT picture FROM `gallery` WHERE uploader_name = '$username'");
    while($row = mysqli_fetch_assoc($query)){
        $imagePath = $row['picture'];
        echo "<img src='$imagePath' alt='Image'>";
    }
?>

</section>

<!-- 
    <section class="display-product-table">



        <thead>
            <th>PRODUCT IMAGE</th>
            <th>PRODUCT NAME</th>
            <th>PRODUCT PRICE</th>
            <th>PRODUCT DESCRIPTION</th>
            <th>ACTION</th>
        </thead>

        <tbody style="border-style: solid;">
            <?php
            
                $select_products = mysqli_query($conn, "SELECT * FROM `products`");
                if(mysqli_num_rows($select_products) > 0){
                while($row = mysqli_fetch_assoc($select_products)){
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
                };    
                }else{
                echo "<div class='empty'>no product added</div>";
                };
            ?>
        </tbody>


    </section>

    <section class="edit-form-container">

    <?php
    
    if(isset($_GET['edit'])){
        $edit_id = $_GET['edit'];
        $edit_query = mysqli_query($conn, "SELECT * FROM `products` WHERE id = $edit_id");
        if(mysqli_num_rows($edit_query) > 0){
            while($fetch_edit = mysqli_fetch_assoc($edit_query)){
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
                };
            };
            echo "<script>document.querySelector('.edit-form-container').style.display = 'flex';</script>";
        };
    ?>

    </section> -->








    <!-- custom js file link  -->
    <script>
        document.querySelector('#close-edit').onclick = () =>{
        document.querySelector('.edit-form-container').style.display = 'none';
        window.location.href = 'admin.php';
    };
    </script>

    </body>
    </html>