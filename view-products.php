<?php
session_start();
date_default_timezone_set('Asia/Manila');

if (!isset($_SESSION['user'])) {
    header('location: screen.php');
}

$_SESSION['redirect_to'] = 'view-products.php';
$_SESSION['table'] = 'products';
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
            <span class="text">Beauty Products Management</span>
        </div>
    </h1>
    <div class="dash-content">
        <h2><i class="uil uil-clipboard"></i>View Product</h2>
        <div class="overview">
            <div id="searchresult"></div>
            <table id="customers">
                <tr>
                    <th>#</th>
                    <th class="HIDEPIC" width="5%">IMG</th>
                    <th>PRODUCT NAME</th>
                    <th>DESCRIPTION</th>
                    <th>QUANTITY</th>
                    <th class="HIDECA">CREATED BY</th>
                    <th width="18%">MFG & EXP DATE</th>
                    <th width="20%">CREATED AT & UPDATE AT</th>
                    <th class="HIDE" width="8%">ACTION</th>
                </tr>
                <?php
                foreach ($filteredProducts as $index => $product) {
                    $cssClass = ($product['QUANTITY'] <= 2) ? 'low-stock' : '';
                    if ($product['ARCHIVED'] == 1) {
                        continue; // Skip archived products
                    }
                    ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td class="HIDEPIC"><img class="AVONPIC" src="users/<?= $product['IMAGES'] ?>" alt=""/></td>
                        <td><?= $product['NAME'] ?></td>
                        <td><?= $product['DESCRIPTION'] ?></td>
                        <td><?= $product['QUANTITY'] ?><?= $product['UNIT'] ?></td>
                        <td class="HIDECA">
                            <?php
                            $pid = $product['created_by'];
                            $stmt = $conn->prepare("SELECT * FROM users WHERE id=$pid");
                            $stmt->execute();
                            $row = $stmt->fetch(PDO::FETCH_ASSOC);
                            $created_by_name = $row['first_name'] . ' ' . $row['last_name'];
                            echo $created_by_name;
                            ?>
                        </td>
                        <td><span id="mfg1">MANUFACTURE @: <span
                                        id="mfg2"><?= date('M d, Y', strtotime($product['MFG'])) ?></span></span><span
                                    id="exp1"> EXPIRATION @: <span
                                        id="exp2"><?= date('M d, Y', strtotime($product['EXP'])) ?></span></td>
                        <td><span id="date">CREATED AT: <span
                                        id="date0"><?= date('M d, Y @ h:i:s A', strtotime($product["created_at"])) ?></span></span>
                            <span id="date1">UPDATED AT: <span
                                        id="date2"><?= date('M d, Y @ h:i:s A', strtotime($product["updated_at"])) ?></span></span>
                        </td>
                       <td class="HIDE">
    <div class="menu-items">
        <ul class="nav-links">
            <li class="dropdown4">
                <a href="#" onclick="toggleDropdownMenu(event)">
                    <i class="uil uil-bullseye"></i>
                    <span class="link-name">Action</span>
                </a>
                <div class="dropdown-menu4" style="display: none;">
                    <?php if ($product['ARCHIVED'] == 0) { ?>
                        <a href="archive-product.php?id=<?= $product['id'] ?>"
                            class="archiveProduct"><i class="uil uil-archive"></i>ARCHIVE</a>
                    <?php } else { ?>
                        <a href="unarchive-product.php?id=<?= $product['id'] ?>"
                            class="unarchiveProduct"><i class="uil uil-archive"></i>UNARCHIVE</a>
                    <?php } ?>
                    <a href="edit-product-pic.php?id=<?= $product['id'] ?>" class="updateProductpic"><i
                        class="uil uil-image"></i>EDIT</a>
                    <a href="edit-item.php?id=<?= $product['id'] ?>" class="updateProduct"><i
                        class="uil uil-edit"></i>EDIT</a>
                    <a href="" class="deleteProduct" data-pname="<?= $product['NAME'] ?>"
                        data-prodid="<?= $product['id'] ?>"><i class="uil uil-trash-alt"></i>DELETE</a>
                </div>
            </li>
        </ul>
    </div>
</td>
</tr>
<?php } ?>
</table>
</div>
</div>
</section>

<script>
function toggleDropdownMenu(event) {
    event.preventDefault();
    const dropdownMenu = event.target.closest('.dropdown4').querySelector('.dropdown-menu4');
    const isDropdownMenuDisplayed = dropdownMenu.style.display === 'block';

    // Close all other open dropdown menus
    const dropdownMenus = document.querySelectorAll('.dropdown-menu4');
    dropdownMenus.forEach(function(menu) {
        menu.style.display = 'none';
    });

    // Toggle the display of the clicked dropdown menu
    dropdownMenu.style.display = isDropdownMenuDisplayed ? 'none' : 'block';
}

document.addEventListener('click', function(event) {
    const targetElement = event.target;
    if (!targetElement.closest('.dropdown4')) {
        const dropdownMenus = document.querySelectorAll('.dropdown-menu4');
        dropdownMenus.forEach(function(dropdownMenu) {
            dropdownMenu.style.display = 'none';
        });
    }
});
</script>
<script src="js/search-products.js"></script>
<script src="js/view-products.js"></script>
<script src="js/index.js"></script>
</body>
</html>
