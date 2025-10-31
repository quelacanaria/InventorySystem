<?php
session_start();
date_default_timezone_set('Asia/Manila');

if (!isset($_SESSION['user'])) {
    header('location: screen.php');
    exit();
}

require_once 'DATABASENILAJIM/connect.php'; // Assuming you have a separate file for database connection

// Check if product ID is provided
if (!isset($_GET['id'])) {
    $_SESSION['response'] = [
        'success' => false,
        'message' => 'Invalid product ID.'
    ];
    header('location: view-products.php');
    exit();
}

$product_id = $_GET['id'];

try {
    // Get the current product data before updating
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = :product_id");
    $stmt->bindParam(':product_id', $product_id);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        $_SESSION['response'] = [
            'success' => false,
            'message' => 'Product not found.'
        ];
        header('location: view-products.php');
        exit();
    }

    // Get the old and new values of ARCHIVED
    $old_archived = $row['ARCHIVED'];
    $new_archived = $_POST['ARCHIVED'];

    // Update the product record
    $stmt = $conn->prepare("UPDATE products SET ARCHIVED = 1 WHERE id = :product_id");
    $stmt->bindParam(':product_id', $product_id);
    $stmt->execute();

    // Create log message with the old and new values
    $log_message = 'UPDATED PRODUCT ARCHIVING "'.$row['NAME'].'" at "'.date('Y-m-d H:i:s').'". FROM UNARCHIVED: '.$old_archived.' TO ARCHIVED: '.$new_archived.'1';

    // Insert log into the database
    $insertQuery = 'INSERT INTO activitylogs (user_id, action_made, created_at) VALUES (:user_id, :action_made, :created_at)';
    $insertStmt = $conn->prepare($insertQuery);
    $insertStmt->bindValue(':user_id', $_SESSION['user']['id']);
    $insertStmt->bindValue(':action_made', $log_message);
    $insertStmt->bindValue(':created_at', date('Y-m-d H:i:s'));
    $insertStmt->execute();

    $response = [
        'success' => true,
        'message' => 'Archived Successfully'
    ];
} catch (PDOException $e) {
    $response= [
        'success' => false,
        'message' => 'Error archiving'
    ];
}

// Redirect back to the view-products.php page
$_SESSION['response'] = $response;
header('location: ' . $_SESSION['redirect_to']);
exit;
?>
