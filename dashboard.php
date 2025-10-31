<?php
session_start();
date_default_timezone_set('Asia/Manila');
if (!isset($_SESSION['user'])) {
    header('location: screen.php');
}
 $_SESSION['table'] = 'users';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!----======== CSS ======== -->
    <link rel="stylesheet" href="css/style.css">
     
    <!----===== Iconscout CSS ===== -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">

    <title>Dashboard</title>
</head>
<body>
<?php include('partial/sidebar.php'); ?>
    <section class="dashboard">
        <h1>    <div class="title">
                   <i class="uil uil-estate"></i>
                   <span></span>
                    <span class="text">Dashboard</span>
                </div></h1>

       
    </section>

    <script src="js/index.js"></script>
</body>
</html>