<?php
session_start();
date_default_timezone_set('Asia/Manila');

if (!isset($_SESSION['user'])) {
    header('location: screen.php');
}

$_SESSION['redirect_to'] = 'login_logs.php';
$_SESSION['table'] = 'loginlogs';
$loginlogs = include('DATABASENILAJIM/show.php');

$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';

// Filter products based on the search term
$filteredloginlogs = array_filter($loginlogs, function($loginlog) use ($searchTerm) {
    return stripos($loginlog['user_id'], $searchTerm) !== false
        || stripos($loginlog['login_logout'], $searchTerm) !== false
        || stripos($loginlog['created_at'], $searchTerm) !== false;

});

?>
<!DOCTYPE html>
<html>
<head>
  <?php include('partial/header.php'); ?>
    <link rel="stylesheet" href="css/view-products.css">
    <title>View Products</title>
</head>
<body>
<?php include('partial/sidebar.php'); ?>
<section class="dashboard">
    <?php 
    if(isset($_SESSION['response'])){

        $response_message = $_SESSION['response']['message'];
        $is_success = $_SESSION['response']['success'];
?>
    <div class="responseMessage">
        <p class="responseMessage <?= $is_success ? 'reponseMessage_success' : 'reponseMessage_error' ?>">
            <?= $response_message ?>
        </p>
    </div>
<?php unset($_SESSION['response']);} ?>
    <h1>
        <div class="title">
            <i class="uil uil-shopping-bag"></i>
            <span></span>
            <span class="text">Logs Management</span>
        </div>
    </h1>
    <div class="dash-content">
        <h2><i class="uil uil-clipboard"></i>View Login Logs</h2>
        <div class="overview">
            <div id="searchresult"></div>
            <table id="customers">
                <tr>
                    <th>#</th>
                    <th width="15%">Login User</th>
                    <th>Action</th>
                    <th>Date</th>
                </tr>
                <?php
                foreach ($filteredloginlogs as $index => $loginlog) {
                    ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td>
                             <?php
                            $lid = $loginlog['user_id'];
                            $stmt = $conn->prepare("SELECT * FROM users WHERE id=$lid");
                            $stmt->execute();
                            $row = $stmt->fetch(PDO::FETCH_ASSOC);
                            $created_by_name = $row['first_name'] . ' ' . $row['last_name'];
                            echo $created_by_name;
                            ?>
                        </td>
                        <td><?= $loginlog['login_logout'] ?></td>
                        <td><?= date('M d, Y @ h:i:s A', strtotime($loginlog['created_at'])) ?></td>
                       </tr>
<?php } ?>
</table>
</div>
</div>
</section>
</body>
</html>
