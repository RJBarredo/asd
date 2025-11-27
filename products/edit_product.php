<?php include '../includes/header.php'; ?>
<?php include '../includes/db_connect.php'; ?>

<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$get = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");

if (!$get) {
    die("SQL Error: " . mysqli_error($conn));
}

$data = mysqli_fetch_assoc($get);
if (!$data) {
    echo '<div class="container mt-5 text-center text-danger">Product not found.</div>';
    include '../includes/footer.php';
    exit;
}
?>

<div class="gradient-header text-center mb-4">
    <h4>Edit Product</h4>
    <p class="text-muted mt-1">Update product details below</p>
</div>

<div class="container mt-4">
    <form action="update_product.php?id=<?= $id ?>" method="POST" class="neo-card p-4">

        <label class="fw-semibold">Product Name</label>
        <input type="text" name="product_name" value="<?= htmlspecialchars($data['product_name']); ?>" class="form-control neo-input mb-3" required>

        <label class="fw-semibold">Price</label>
        <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($data['price']); ?>" class="form-control neo-input mb-3" required>

        <label class="fw-semibold">Stock</label>
        <input type="number" name="stock" value="<?= htmlspecialchars($data['stock']); ?>" class="form-control neo-input mb-3" required>

        <label class="fw-semibold">Category</label>
        <input type="text" name="category" value="<?= htmlspecialchars($data['category']); ?>" class="form-control neo-input mb-4">

        <div class="d-flex justify-content-between">
            <a href="../products.php" class="btn btn-outline-secondary px-4">
                <i class="bi bi-arrow-left-circle"></i> Cancel
            </a>
            <button class="btn btn-gradient px-4" type="submit">
                <i class="bi bi-check-circle"></i> Update
            </button>
        </div>

    </form>
</div>

<?php include '../includes/footer.php'; ?>
