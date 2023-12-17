<?php
session_start();


    include("config.php");
    include("function.php");


    $user_data = check_login($connection);


    //sa pagdisplay ng username
    $id = $_SESSION["user_id"];
    $result = mysqli_query($connection, "SELECT * FROM users WHERE user_id = $id");
    $row = mysqli_fetch_assoc($result);

?>


<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Admin</title>
    <link rel="shortcut icon" type="image/png" href="CSS/Pictures/favicon.png">


    <!--css link-->
    <link rel="stylesheet" href="CSS/review.css">
  
    <!--icons-->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.0.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <!--fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Judson&family=Poppins&family=Quicksand:wght@300&display=swap" rel="stylesheet">
</head>


<body style="background: var(--bg-color);">
<header>
        <ul class="left-nav">
            <!-- Profile Section -->
            <li class="profile-section">
                <img src="CSS/Pictures/uploads/adminpfp.png" alt="Profile Picture">
                <h4 style="color: #fff; font-weight: bolder; margin-bottom: 0px;"><?php echo $row["username"]; ?></h4>
                <p style="color: #fff;">Administrator</p>
            </li>
            <!-- Left Nav Bar -->
            <li class="sidebar"><a href="admin-dashboard.php" style="text-decoration: none;"><i class="ri-dashboard-line"></i> Dashboard</a></li>
            <li class="sidebar"><a href="admin-bookinglist.php" style="text-decoration: none;"><i class="ri-file-list-line"></i> Event Book List</a></li>
            <li class="sidebar"><a href="admin-calendar.php" style="text-decoration: none;"><i class="ri-calendar-line"></i> Event Calendar</a></li>
            <li class="sidebar"><a href="admin-coordinators.php" style="text-decoration: none;"><i class="ri-file-user-line"></i> Coordinators</a></li>
            <li class="sidebar"><a href="admin-billing.php" style="text-decoration: none;"><i class="ri-wallet-2-line"></i> Billing Report</a></li>
            <li class="sidebar"><a href="admin-sales.php" style="text-decoration: none;"><i class="ri-folder-chart-line"></i> Sales Report</a></li>
            <li class="sidebar"><a href="admin-review.php" class="active" style="text-decoration: none;"><i class="ri-gallery-line"></i> Review </a></li>
            <!-- Logout Button -->
		    <li class="logout-button">
			    <a href="logout.php" style="text-decoration: none;"><i class="ri-logout-box-line"></i> Logout</a>
		    </li>
        </ul>
    </header>
    <main>

    <div class="top-content">
    <h2>Review</h2>
    <a href="admin-bookinglist.php"><img src="CSS/Pictures/glamour-logo.png" alt="Logo"></a>
    </div>

    
        

        <?php
// Check if the delete parameter is set in the URL
if (isset($_GET['delete'])) {
    // Sanitize the input to prevent SQL injection
    $id_to_delete = intval($_GET['delete']);

    // Execute the SQL DELETE query
    $delete_sql = "DELETE FROM gallery WHERE id = $id_to_delete";
    if (mysqli_query($connection, $delete_sql)) {
        echo "<script>alert('Record deleted successfully');</script>";
    } else {
        echo "Error deleting record: " . mysqli_error($connection);
    }
}

$sql = "SELECT * FROM gallery ORDER BY id DESC";
$res = mysqli_query($connection, $sql);
?>

<div class="content">
<table class="table1">
    
    <thead class="cell1">
        <tr >
            <th >Venue</th>
            <th >Comment</th>
            <th >Rating</th>
            <th >Action</th>
        </tr>
    </thead>
    <tbody class="cell2">
        <?php
        if(mysqli_num_rows($res) > 0) {
            while($getrows = mysqli_fetch_assoc($res)) {
                $id = $getrows['id'];
                $user_id = $getrows['user_id'];
                $firstname = $getrows['uploader_name'];
                $dateup = $getrows['date_upload'];
                $comment = $getrows['comment'];
                $rate = $getrows['rate'];
                $typeofevent = $getrows['typeofevent'];
                $venue = $getrows['venue'];
                $picture = $getrows['picture'];
                
                // Corrected delete link
                $delete_link = htmlspecialchars("admin-review.php?delete=" . $id);
                echo '
                <tr>
                    <td style="text-align: left;"> 
                    <a href="gallery-customer-review-logged.php?id=' . $id . '">
                    <img src="'.htmlspecialchars($picture).'" alt="Image" style="width: 100px; height: auto;">
                    </a><br>
                    <a href="#">
                    <b style="color: #FED586;">'.htmlspecialchars($venue).'</b>
                    </a><br>
                    <a style="font-size: 11px;">'.htmlspecialchars($dateup).'
                    <i>'.htmlspecialchars($typeofevent).'</i>
                    </a><br>
                
                    </td>
                    <td style="text-align: justify; width: 100%; height: auto; color: #b6b6b6;">
                     <b style="text-align: left; margin-bottom: 20px; color: #fff;">'.htmlspecialchars($firstname).'</b><br>
                    '.htmlspecialchars($comment).'</td>
                    <td style="text-align: left;">'.htmlspecialchars($rate).'<b style = "color: #FED586;"> &#9733; </b></td>
                    
                    <td style="text-align: center;">
                        <a href="'.$delete_link.'" onclick="return confirm(\'Are you sure you want to delete this review?\')">
                        <button class="delete-btn"><i class="ri-delete-bin-line"></i></button></a>
                    </td>
                </tr>
                ';
            }
        } else {
            echo '<tr><td colspan="7" style="text-align: center;">No reviews yet</td></tr>';
        }
        ?>
    </tbody>
</table>


    </div>
    </main>
<body>



