<?php
    session_start();
  if(!isset($_SESSION['user'])) header('location:screen.php');
  $_SESSION['table'] = 'users';
  $_SESSION['redirect_to'] = 'users-add.php';
  $users = include('DATABASENILAJIM/show.php');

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
         <h2><i class="uil uil-user-plus"></i>Add User</h2>
    <form action="DATABASENILAJIM/insert-items.php" method="POST" enctype="multipart/form-data">
    	<label for="user_pic">User Image:</label>
        <img id="preview" width="100%">
     <input type="file" id="image-input" name="user_pic" onchange="previewImage(event)" accept="image/*">

     <label for="position">Position</label>
    <select id="pos" name="position" >
        <option value="User">SELECT</option>
        <option value="Admin">ADMIN</option>
        <option value="User">USER</option>
    </select>

      <label for="first_name">First Name:</label>
      <input type="text" id="name" name="first_name" required>
      
      <label for="last_name">Last Name:</label>
      <input type="text" id="name" name="last_name" required>

      <label for="email">Username:</label>
      <input type="text" name="email" id="name">
      
      <label for="password">Password:</label>
      <input type="password" id="password" name="password" step="0.01" required>

      <button type="submit">Add User</button>
    </form>
</div>
</div>
</div>
    </section>
    <script>
  function previewImage(event) {
    var input = event.target;
    var preview = document.getElementById('preview');

    if (input.files && input.files[0]) {
      var reader = new FileReader();

      reader.onload = function(e) {
        preview.src = e.target.result;
      };

      reader.readAsDataURL(input.files[0]);
    } else {
      preview.src = '';
    }
  }
</script>
     <script src="js/index.js"></script>
</body>
</html>