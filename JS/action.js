<script>
function handleActionChange(selectElement) {
    var value = selectElement.value;
    if (value === 'archive') {
        window.location.href = 'archive-product.php?id=<?= $product['id'] ?>';
    } else if (value === 'unarchive') {
        window.location.href = 'unarchive-product.php?id=<?= $product['id'] ?>';
    } else if (value === 'edit-product-pic') {
        window.location.href = 'edit-product-pic.php?id=<?= $product['id'] ?>';
    } else if (value === 'edit-item') {
        window.location.href = 'edit-item.php?id=<?= $product['id'] ?>';
    } else if (value === 'delete') {
        var confirmDelete = confirm('Are you sure you want to delete this product?');
        if (confirmDelete) {
            // Perform delete action
        }
    }
}
</script>