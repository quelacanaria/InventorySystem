<?php
    session_start();
  if (!isset($_SESSION['user'])) {
    header('location: screen.php');
    exit;
}

date_default_timezone_set('Asia/Manila');


if (!isset($_GET['id'])) {
    header('Location: view-users.php');
    exit;
}
 include('DATABASENILAJIM/connect.php');
  $id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id=:id");
$stmt->execute(['id' => $id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    header('Location: view-users.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
   $target_dir = "user/";

$file_name_value = NULL;
$file_data = $_FILES['user_pic']; 

if($file_data['tmp_name'] !== ''){



    $file_name = $file_data['name'];
    $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
    $file_name = 'user-' . time() . '.' . $file_ext;

    $check = getimagesize($file_data['tmp_name']);
        
    if($check) {
        if(move_uploaded_file($file_data['tmp_name'], $target_dir . $file_name)) {
            $file_name_value = $file_name;
        }
    } 

}
    try {
        // Update the product record
        $sql = "UPDATE users SET user_pic=?, update_at=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$file_name_value, date('Y-m-d H:i:s'), $id]);


        // Create log message with the old and new data
        $log_message = 'UPDATED USER IMAGE"'.$first_name.'" at "'.date('Y-m-d H:i:s').'".OLD DATA:'.json_encode($row['user_pic']).'NEW DATA:'.json_encode($file_name_value);

        // Insert log into the database
        $insertQuery = 'INSERT INTO activitylogs (user_id, action_made, created_at) VALUES (:user_id, :action_made, :created_at)';
        $insertStmt = $conn->prepare($insertQuery);
        $insertStmt->bindValue(':user_id', $_SESSION['user']['id']);
        $insertStmt->bindValue(':action_made', $log_message);
        $insertStmt->bindValue(':created_at', date('Y-m-d H:i:s'));
        $insertStmt->execute();

        $response = [
            'success' => true,
            'message' => 'Successfully updated.'
        ];
    } catch (PDOException $e) {
        $response = [
            'success' => false,
            'message' => 'Error processing'
        ];
    }

    $_SESSION['response'] = $response;
    header('Location: ' .$_SESSION['redirect_to']);
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <?php include('partial/header.php');?>
    <title>BEAUTY PRODUCTS</title>
    </head>
<body>
<?php include('partial/sidebar.php'); ?>
 <div class="title">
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
    <h1>    <div class="title">
                  <i class="uil uil-user"></i>
                   <span></span>
                    <span class="text">Users Management</span>
                </div></h1>
           <div class="dash-content">
            <div class="overview">
        <div class="container">
         <h2><i class="uil uil-edit"></i>Edit User</h2>
    <form action="edit-user-pic.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">

     <img id="preview" width="100%" src="user/<?= $row['user_pic'] ?>">

    <label for="user_pic">User Image:</label>
    <input onchange="previewImage(event)" type="file" id="name" name="user_pic" required>

    <button type="submit">Update User</button>
    </form>
</div>
</div>
</div>
    </section>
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
     <script src="js/index.js"></script>
</body>
</html>