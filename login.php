<?php
session_start();
date_default_timezone_set('Asia/Manila');

if (isset($_SESSION['user'])) {
    // User is already logged in, redirect to dashboard
    header('Location: dashboard.php');
    exit;
}

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include('databasenilajim/connect.php');

    $USERNAME = $_POST['USERNAME'];
    $PASSWORD = $_POST['PASSWORD'];

    $query = 'SELECT * FROM users WHERE email=:username AND PASSWORD=:password';
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':username', $USERNAME);
    $stmt->bindParam(':password', $PASSWORD);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Log user login
        $log_message = 'User "'.$user['email'].'" logged in at "'.date('Y-m-d H:i:s').'"';

        // Insert log into the database
        $insertQuery = 'INSERT INTO loginlogs (user_id, login_logout, created_at) VALUES (:user_id, :login_logout, :created_at)';
        $insertStmt = $conn->prepare($insertQuery);
        $insertStmt->bindValue(':user_id', $user['id']);
        $insertStmt->bindValue(':login_logout', $log_message);
        $insertStmt->bindValue(':created_at', date('Y-m-d H:i:s'));
        $insertStmt->execute();

        if ($user['ARCHIVED'] == 1) {
            // User account is archived, display an error message
            $error_message = 'Try Again, try to ask the admin';
        } else {
            $_SESSION['user'] = $user;
            header('Location: screendashboard.php');
            exit;
        }
    } else {
        $error_message = 'Please make sure that the username and password are correct.';
    }
}
?>


<!DOCTYPE html>
<html>
<head>
	<title>AIS Login - Avon Inventory System</title>
	<link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
	<link rel="stylesheet" type="text/css" href="css/login.css">
</head>
<body id="loginBody">
	<?php if(!empty($error_message)) { ?>
    <div id="ERRORDESIGN">
        <strong>ERROR:</strong> </p><?= $error_message ?> </p>
    </div>
    <?php } ?>
    <?php if(!empty($error_message2)) { ?>
    <div id="ERRORDESIGN2">
        <strong>ERROR:</strong> </p><?= $error_message2 ?> </p>
    </div>
    <?php } ?>
	<div class="container">
		<div class="loginHeader">
			<h1>AIS</h1>
			<p>Avon Inventory System</p>
		</div>
		<div class="loginBody">
			<form action="login.php" method="POST" id="form">
				<div class="loginInputContainer">
					<label for="">Username</label>
					<input placeholder="username" type="text" name="USERNAME"  /required>
				</div>
				<div class="loginInputContainer">
					<label for="">Password</label>
					<input placeholder="password" type="password" name="PASSWORD" id="passwordinput"/required>
				</div>
				<div class="loginButtonContainer">
					<button type="submit">Log in</button>
				</div>
			</form>
		</div>
	</div>
	
</body>
</html>