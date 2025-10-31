<?php
session_start();
date_default_timezone_set('Asia/Manila');
$NAME = $_POST['NAME'];
$TYPE = $_POST['TYPE'];
$QUANTITY = $_POST['QUANTITY'];
$MFG = $_POST['MFG'];
$EXP = $_POST['EXP'];
$UNIT = $_POST['UNIT'];

$pid = $_POST['pid'];


    
       //update the product record
try {
	$sql = "UPDATE products SET NAME=?, TYPE=?, QUANTITY=?, UNIT=?, MFG=?, EXP=?, updated_at=? WHERE id=? ";
	include('connect.php');

	// Get the existing data before the update
    $selectQuery = "SELECT * FROM products WHERE id=?";
    $selectStmt = $conn->prepare($selectQuery);
    $selectStmt->execute([$pid]);
    $existingProduct = $selectStmt->fetch(PDO::FETCH_ASSOC);

	$stmt = $conn->prepare($sql);
	$stmt->execute([$product_name, $TYPE, $QUANTITY, $UNIT, $MFG, $EXP, date('Y-m-d h:i:s'), $pid]);

	// Create log message with the old and new data
    $log_message = 'UPDATED Product Name "'.$NAME.'" at "'.date('Y-m-d H:i:s').'". OLD DATA: '.json_encode($existingProduct).' NEW DATA: '.json_encode($_POST);

 // Insert log into the database
    $insertQuery = 'INSERT INTO activitylogs (user_id, action_made, created_at) VALUES (:user_id, :action_made, :created_at)';
    $insertStmt = $conn->prepare($insertQuery);
    $insertStmt->bindValue(':user_id', $_SESSION['user']['id']);
    $insertStmt->bindValue(':action_made', $log_message);
    $insertStmt->bindValue(':created_at', date('Y-m-d H:i:s'));
    $insertStmt->execute();

    $response=[
        'success' => true,
        'message' => 'Successfully updated.'
    ];
} catch (PDOException $e) {
    $response = [
        'success' => false,
        'message' => 'Error processing your request!'
    ];
}

$_SESSION['response'] = $response;
header('Location: ../view-products.php');
header('location: ../' . $_SESSION['redirect_to']);
exit;
?>