<?php
    session_start();
  if(!isset($_SESSION['user'])) header('location:screen.php');
  $_SESSION['table'] = 'products';
  $_SESSION['redirect_to'] = 'beauty-products.php';
  $products = include('DATABASENILAJIM/show.php');

  // Check if search term is provided
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';

// Filter products based on the search term
$filteredProducts = array_filter($products, function($product) use ($searchTerm) {
    return stripos($product['NAME'], $searchTerm) !== false
        || stripos($product['DESCRIPTION'], $searchTerm) !== false
        || stripos($product['QUANTITY'], $searchTerm) !== false
        || stripos($product['UNIT'], $searchTerm) !== false
        || stripos($product['MFG'], $searchTerm) !== false
        || stripos($product['EXP'], $searchTerm) !== false
        || stripos($product['created_at'], $searchTerm) !== false
        || stripos($product['updated_at'], $searchTerm) !== false;

});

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
                   <i class="uil uil-shopping-bag"></i>
                   <span></span>
                    <span class="text">Beauty Products Management</span>
                </div></h1>
           <div class="dash-content">
            <div class="overview">
        <div class="container">
         <h2><i class="uil uil-plus"></i>Add Product</h2>
    <form action="DATABASENILAJIM/insert-items.php" method="POST" enctype="multipart/form-data">
    	<label for="IMAGES">Product Image:</label>
        <img id="preview" width="100%">
     <input type="file" id="image-input" name="IMAGES" onchange="previewImage(event)" accept="image/*">

      <label for="NAME">Product Name:</label>
      <input type="text" id="name" name="NAME" required>
      
      <label for="DESCRIPTION">Description:</label>
      <textarea id="description" name="DESCRIPTION" required></textarea>

      <div class="quan">
      <label for="QUANTITY">Quantity:</label>
      <input type="number" id="price" name="QUANTITY" step="0.01" required>
</div>
      <div class="unit">
       <label for="UNIT">Unit:</label>
      <input type="text" id="name" name="UNIT" required>
		</div>		
      <div class="MFG">
       <label for="MFG">MFG:</label>
      <input type="date" id="name" name="MFG" required>
  </div>
      <div class="EXP">
       <label for="EXP">EXP:</label>
      <input type="date" id="name" name="EXP" required>
  </div>
      <button type="submit">Add Product</button>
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