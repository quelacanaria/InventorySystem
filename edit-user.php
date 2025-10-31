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
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $position = $_POST['position'];

    try {
        // Update the product record
        $sql = "UPDATE users SET first_name=?, last_name=?, position=?, email=?, password=?, update_at=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$first_name, $last_name, $position, $email, $password, date('Y-m-d H:i:s'), $id]);

        // Create log message with the old and new data
        $log_message = 'UPDATED User Name "'.$first_name.'" at "'.date('Y-m-d H:i:s').'". OLD DATA: '.json_encode($row).' NEW DATA: '.json_encode(array_intersect_key($_POST, $row));
        $log_message = str_replace(['first_name', 'last_name', 'email', 'position'], ['User Name', '', '', ''], $log_message);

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
    <h1>	<div class="title">
                  <i class="uil uil-user"></i>
                   <span></span>
                    <span class="text">Users Management</span>
                </div></h1>
           <div class="dash-content">
            <div class="overview">
        <div class="container">
         <h2><i class="uil uil-edit"></i>Edit User</h2>
    <form action="edit-user.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">

     <label for="position">Position</label>
    <select id="pos" name="position" >
        <option value="<?= $row['position'] ?>">SELECT</option>
        <option value="Admin">ADMIN</option>
        <option value="User">USER</option>
    </select>

      <label for="first_name">First Name:</label>
      <input type="text" id="name" name="first_name" value="<?= $row['first_name'] ?>" required>
      
      <label for="last_name">Last Name:</label>
      <input type="text" id="name" name="last_name" value="<?= $row['last_name'] ?>" required>

      <label for="email">Username:</label>
      <input type="text" name="email" id="name" value="<?= $row['email'] ?>">
      
      <label for="password">Password:</label>
      <input type="password" id="password" name="password" step="0.01" value="<?= $row['password'] ?>" required>

      <button type="submit">Update User</button>
    </form>
</div>
</div>
</div>
    </section>
     <script src="js/index.js"></script>
</body>
</html>