<?php
 session_start();
  if(!isset($_SESSION['user'])) header('location:screen.php');
  $_SESSION['table'] = 'products';
   $products = include('DATABASENILAJIM/show.php');
include("DATABASENILAJIM/connect.php");



if (isset($_POST['input'])) {
    $input = $_POST['input'];

    $query = "SELECT * FROM products WHERE NAME LIKE '{$input}%' OR DESCRIPTION LIKE '{$input}%'  OR QUANTITY LIKE '{$input}%'  OR UNIT LIKE '{$input}%' OR IMAGES LIKE '{$input}%' OR created_by LIKE '{$input}%' OR created_at LIKE '{$input}%' OR updated_at LIKE '{$input}%'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th class="HIDEPIC" width="5%">IMG</th>
                    <th>PRODUCT NAME</th>
                    <th>DESCRIPTION</th>
                    <th>QUANTITY</th>
                    <th class="HIDECA">CREATED BY</th>
                    <th width="15%">MFG & EXP DATE</th>
                    <th width="20%">CREATED AT & UPDATE AT</th>
                    <th class="HIDE" width="8%">ACTION</th>
                </tr>
                </thead>
            <tbody id="showdata">
            <?php
            $index = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                 $id = $row['id'];
                $NAME = $row['NAME'];
                $DESCRIPTION = $row['DESCRIPTION'];
                $QUANTITY = $row['QUANTITY'];
                $MFG = $row['MFG'];
                $IMAGES = $row['IMAGES'];
                $EXP = $row['EXP'];
                $created_by = $row['created_by'];
                $created_at = $row['created_at'];
                $updated_at = $row['updated_at'];
                $UNIT = $row['UNIT'];
                $cssClass = ($row['QUANTITY'] <= 2) ? 'low-stock' : '';

                $currentDate = date('Y-m-d');
                    $daysUntilExpiration = floor((strtotime($EXP) - strtotime($currentDate)) / (60 * 60 * 24));

                    // Determine CSS class for highlighting
                    $css = '';
                    if ($daysUntilExpiration <= 30 && $daysUntilExpiration >= 0) {
                        $css = 'expiring';
                    } elseif ($daysUntilExpiration < 0) {
                        $css = 'expired';
                    }
            ?>
                <tr>
                    <td class="<?=$css?>"><?= $index + 1 ?></td>
                    <td class="firstName <?=$css?>">
                        <img class="productImages" src="users/<?= $IMAGES ?>" alt="" />
                    </td>
                    <td class="lastName <?=$css?>"><?= $NAME ?> </td>
                    <td class="lastName <?=$css?>"><?= $DESCRIPTION ?> </td>
                    <td class="<?=$cssClass?> lastName"><?= $QUANTITY ?><?= $UNIT ?> </td>
                    <td class="lastName <?=$css?>"><span id="mfg1">MANUFACTURE @: <span id="mfg2"><?= date('M d, Y', strtotime( $MFG))?></span></span><span id="exp1"> EXPIRATION @: <span id="exp2"><?= date('M d, Y', strtotime( $EXP))?></span></td> 
                    <td class="lastName <?=$css?>">
                        <?php
                        $stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
                        $stmt->execute([$created_by]);
                        $row = $stmt->fetch(PDO::FETCH_ASSOC);

                        $created_by_name = $row['first_name'] . ' ' . $row['last_name'];
                        echo $created_by_name;
                        ?>
                    </td>
                    <td class="lastName <?=$css?>"><span id="date">CREATED BY: <span id="date0"><?= date('M d, Y @ h:i:s A', strtotime($created_at))?></span></span><span id="date1">UPDATED AT: <span id="date2"><?= date('M d, Y @ h:i:s A', strtotime($updated_at))?></span></span></td>
                    <td class="lastName <?=$css?>">
                        <a href="" class="updateProduct" data-pid="<?= $id ?>"><i class="fa fa-pencil"></i>EDIT</a>
                        <a href="" class="deleteProduct" data-name="<?= $NAME ?>" data-pid="<?= $id ?>"><i class="fa fa-trash"></i>DELETE</a>
                    </td>
                </tr>
            <?php
                $index++;
            }
            ?>
            </tbody>
        </table>
        <p class="userCount"><?= mysqli_num_rows($result) ?> products</p>
        <?php
    } else {
        echo "<h6 class='text-danger text-center mt-3'>No data found</h6>";
    }
}
?>
<script src="js/expiration.js"></script>
