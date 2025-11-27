<?php include '../includes/header.php'; ?>
<?php include '../includes/db_connect.php'; ?>

<div class="gradient-header text-center">
    <h4>Add Product</h4>
</div>

<div class="container mt-4">
    <form action="insert_product.php" method="POST" class="neo-card">

        <label>Product Name</label>
        <input type="text" name="product_name" class="form-control neo-input mb-3" required>

        <label>Price</label>
        <input type="number" step="0.01" name="price" class="form-control neo-input mb-3" required>

        <label>Stock</label>
        <input type="number" name="stock" class="form-control neo-input mb-3" required>

        <label>Category</label>
        <input type="text" name="category" class="form-control neo-input mb-3">

        <button class="btn btn-gradient w-100" type="submit">Save Product</button>

    </form>
</div>

<?php include '../includes/footer.php'; ?>
