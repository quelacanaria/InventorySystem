<?php
    session_start();
    date_default_timezone_set('Asia/Manila');
  if(!isset($_SESSION['user'])) header('location:screen.php');
   $_SESSION['redirect_to'] = 'view-users.php';
  $_SESSION['table'] = 'users';
   $users = include('DATABASENILAJIM/show.php');


?>
<!DOCTYPE html>
<html>
<head>
    <?php include('partial/header.php');?>
    <link rel="stylesheet" href="css/view-products.css">
    <title>EDIT PRODUCTS</title>
</head>
<body>
    <?php include('partial/sidebar.php'); ?>
    <div class="title">
        <section class="dashboard">
             <?php 
                        if (isset($_SESSION['response'])) {
                            $response_message = $_SESSION['response']['message'];
                            $is_success = $_SESSION['response']['success'];
                        ?>
                        <div class="responseMessage">
                            <p class="responseMessage <?= $is_success ? 'responseMessage_success' : 'responseMessage_error' ?>">
                                <?= $response_message ?>
                            </p>
                        </div>
                        <?php 
                        unset($_SESSION['response']);
                        } 
                        ?>
            <h1>
                <div class="title">
                    <i class="uil uil-user"></i>
                    <span></span>
                    <span class="text">Users Management</span>
                </div>
            </h1>
            <div class="dash-content">
                <h2><i class="uil uil-user"></i>View Users</h2>
                <?php foreach($users as $index => $user){ 
                         if ($user['ARCHIVED'] == 1) {
                        continue; // Skip non-archived products
                    }
                 ?>
                <div class="overview" style="display: inline-block;">
                    <div class="container-users">
                        <h2><i class="uil uil-user"></i>User<?= $index + 1 ?></h2>
                        <img width="100%" src="user/<?= $user['user_pic'] ?>" >    
                        <label style="text-weight:bold;">Position</label>
                        <span><?=$user['position']?></span>
                       <label style="text-weight:bold;">First Name:</label>
                        <span><?=$user['first_name']?></span>
                        <label style="text-weight:bold;">Last Name:</label>
                        <span><?=$user['last_name']?></span>
                        <label style="text-weight:bold;">Username:</label>
                        <span><?=$user['email']?></span>
                        <label style="text-weight:bold;">Password:</label>
                        <span><?=$user['password']?></span>
                        <div class="menu-items">
        <ul class="nav-links">
            <li class="dropdown4">
                <a href="#" onclick="toggleDropdownMenu(event)">
                    <i class="uil uil-bullseye"></i>
                    <span class="link-name">Action</span>
                </a>
                <div class="dropdown-menu4" style="display: none;">
                    <?php if ($user['ARCHIVED'] == 0) { ?>
                        <a href="archiving-user.php?id=<?= $user['id'] ?>"
                            class="archiveProduct"><i class="uil uil-archive"></i>ARCHIVE</a>
                    <?php } else { ?>
                        <a href="unarchiving-user.php?id=<?= $user['id'] ?>"
                            class="unarchiveProduct"><i class="uil uil-archive"></i>UNARCHIVE</a>
                    <?php } ?>
                    <a href="edit-user-pic.php?id=<?= $user['id'] ?>" class="updateUserpic"><i
                        class="uil uil-image"></i>EDIT</a>
                    <a href="edit-user.php?id=<?= $user['id'] ?>" class="updateUser"><i
                        class="uil uil-edit"></i>EDIT</a>
                    <a href="" class="deleteUser" data-fname="<?= $user['first_name'] ?>"
                        data-userid="<?= $user['id'] ?>"><i class="uil uil-trash-alt"></i>DELETE</a>
                </div>
            </li>
        </ul>
    </div>

                    </div>
                </div><?php }?>
            </div>
        </section>
        <script>
function toggleDropdownMenu(event) {
    event.preventDefault();
    const dropdownMenu = event.target.closest('.dropdown4').querySelector('.dropdown-menu4');
    const isDropdownMenuDisplayed = dropdownMenu.style.display === 'block';

    // Close all other open dropdown menus
    const dropdownMenus = document.querySelectorAll('.dropdown-menu4');
    dropdownMenus.forEach(function(menu) {
        menu.style.display = 'none';
    });

    // Toggle the display of the clicked dropdown menu
    dropdownMenu.style.display = isDropdownMenuDisplayed ? 'none' : 'block';
}

document.addEventListener('click', function(event) {
    const targetElement = event.target;
    if (!targetElement.closest('.dropdown4')) {
        const dropdownMenus = document.querySelectorAll('.dropdown-menu4');
        dropdownMenus.forEach(function(dropdownMenu) {
            dropdownMenu.style.display = 'none';
        });
    }
});
</script>
        <script>
            function previewImage(event) {
                var reader = new FileReader();
                reader.onload = function() {
                    var preview = document.getElementById('preview');
                    preview.src = reader.result;
                }
                reader.readAsDataURL(event.target.files[0]);
            }
        </script>
        <script src="JS/delete-user.js"></script>
        <script src="js/index.js"></script>
    </div>
</body>
</html>