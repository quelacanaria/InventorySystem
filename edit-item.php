<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('location: screen.php');
    exit;
}

date_default_timezone_set('Asia/Manila');

// Check if product ID is provided
if (!isset($_GET['id'])) {
    header('Location: view-products.php');
    exit;
}

include('DATABASENILAJIM/connect.php');

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id=:id");
$stmt->execute(['id' => $id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    header('Location: view-products.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $NAME = $_POST['NAME'];
    $DESCRIPTION = $_POST['DESCRIPTION'];
    $QUANTITY = $_POST['QUANTITY'];
    $MFG = $_POST['MFG'];
    $EXP = $_POST['EXP'];
    $UNIT = $_POST['UNIT'];

    try {
        // Update the product record
        $sql = "UPDATE products SET NAME=?, DESCRIPTION=?, QUANTITY=?, UNIT=?, MFG=?, EXP=?, updated_at=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$NAME, $DESCRIPTION, $QUANTITY, $UNIT, $MFG, $EXP, date('Y-m-d H:i:s'), $id]);

        // Create log message with the old and new data
        $log_message = 'UPDATED User Name "'.$first_name.'" at "'.date('Y-m-d H:i:s').'". OLD DATA: '.json_encode($row).' NEW DATA: '.json_encode(array_intersect_key($_POST, $row));

        $log_message = str_replace(['NAME', 'QUANTITY', 'UNIT'], ['name', 'quantity', 'unit'], $log_message);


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
            'message' => 'Error processing your request!'
        ];
    }

    $_SESSION['response'] = $response;
    header('Location: ' .$_SESSION['redirect_to']);
    exit;
}
?>

<!-- Rest of your HTML and PHP code... -->


<!DOCTYPE html>
<html>
<head>
    <?php include('partial/header.php');?>
    <title>EDIT PRODUCTS</title>
</head>
<body>
    <?php include('partial/sidebar.php'); ?>
    <div class="title">
        <section class="dashboard">
            <h1>
                <div class="title">
                    <i class="uil uil-shopping-bag"></i>
                    <span></span>
                    <span class="text">Beauty Products Management</span>
                </div>
            </h1>
            <div class="dash-content">
                <div class="overview">
                    <div class="container">
                        <h2><i class="uil uil-edit"></i>Edit Product</h2>
                        <form action="edit-item.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">

                            <label for="NAME">Product Name:</label>
                            <input type="text" id="name" name="NAME" value="<?= $row['NAME'] ?>" required>

                            <label for="DESCRIPTION">Description:</label>
                            <textarea id="description" name="DESCRIPTION" required><?= $row['DESCRIPTION'] ?></textarea>

                            <div class="quan">
                                <label for="QUANTITY">Quantity:</label>
                                <input type="number" id="quantity" name="QUANTITY" step="0.01" value="<?= $row['QUANTITY'] ?>" required>
                            </div>

                            <div class="unit">
                                <label for="UNIT">Unit:</label>
                                <input type="text" id="unit" name="UNIT" value="<?= $row['UNIT'] ?>" required>
                            </div>

                            <div class="MFG">
                                <label for="MFG">MFG:</label>
                                <input type="date" id="mfg" name="MFG" value="<?= $row['MFG'] ?>" required>
                            </div>

                            <div class="EXP">
                                <label for="EXP">EXP:</label>
                                <input type="date" id="exp" name="EXP" value="<?= $row['EXP'] ?>" required>
                            </div>


                            <!-- Add other form fields here -->

                            <button type="submit">Update Product</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
        <script src="js/index.js"></script>
    </div>
</body>
</html>
