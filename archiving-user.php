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
        'message' => 'Invalid user ID.'
    ];
    header('location: view-users.php');
    exit();
}

$user_id = $_GET['id'];
try {
// Fetch user information
$stmt = $conn->prepare("SELECT * FROM users WHERE id = :user_id");
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user['position'] === 'Admin') {
    $_SESSION['response'] = [
        'success' => false,
        'message' => 'Failed to archived.'
    ];
    header('location: view-users.php');
    exit();
}

if (!$user) {
        $_SESSION['response'] = [
            'success' => false,
            'message' => 'User not found.'
        ];
        header('location: view-users.php');
        exit();
    }

    // Get the old and new values of ARCHIVED
    $old_archived = $user['ARCHIVED'];
    $new_archived = $_POST['ARCHIVED'];

    $stmt = $conn->prepare("UPDATE users SET ARCHIVED = 1 WHERE id = :user_id");
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();

    // Create log message with the old and new values
    $log_message = 'UPDATED USER ARCHIVING "'.$user['first_name'].'" at "'.date('Y-m-d H:i:s').'". FROM UNARCHIVED: '.$old_archived.' TO ARCHIVED: '.$new_archived.'1';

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
