<?php include 'includes/header.php'; ?>
<?php include 'includes/db_connect.php'; ?>

<!-- Header -->
<div class="gradient-header text-center">
    <h3 class="fw-bold mb-0">Products</h3>
    <p class="mt-1" style="opacity: .85;">Manage your product inventory</p>
</div>

<div class="container mt-4">

    <!-- Buttons -->
    <div class="d-flex justify-content-between mb-3">
        <!-- Back to Dashboard -->
        <a href="index.php" class="btn btn-outline-secondary px-4">
            <i class="bi bi-arrow-left-circle"></i> Back
        </a>

        <!-- Add Product -->
        <a href="products/add_product.php" class="btn btn-gradient px-4">
            <i class="bi bi-plus-circle"></i> Add Product
        </a>
    </div>

    <!-- Table Container -->
    <div class="neo-card p-3">

        <?php
        // Execute query
        $query = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");

        // Debug: check for SQL errors
        if (!$query) {
            die("SQL Error: " . mysqli_error($conn));
        }

        // Debug: number of rows returned
        echo "<p class='text-muted'>Rows found: " . mysqli_num_rows($query) . "</p>";
        ?>

        <table class="table table-borderless align-middle">
            <thead>
                <tr class="fw-semibold text-secondary">
                    <td>Product</td>
                    <td>Price</td>
                    <td>Stock</td>
                    <td class="text-end">Actions</td>
                </tr>
            </thead>

            <tbody>
            <?php
            if(mysqli_num_rows($query) > 0):
                while($row = mysqli_fetch_assoc($query)):
            ?>
                <tr class="border-bottom">
                    <td class="fw-bold"><?= htmlspecialchars($row['product_name']); ?></td>
                    <td>₱<?= number_format($row['price'], 2); ?></td>
                    <td>
                        <?php if ($row['stock'] <= 10): ?>
                            <span class="badge bg-danger">Low: <?= $row['stock']; ?></span>
                        <?php else: ?>
                            <span class="badge bg-success"><?= $row['stock']; ?></span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <a href="products/edit_product.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-primary me-1">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <a href="products/delete_product.php?id=<?= $row['id']; ?>" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Are you sure you want to delete this product?')">
                           <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endwhile; else: ?>
                <tr>
                    <td colspan="4" class="text-center py-4 text-muted">
                        No products found.
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>

        </table>

    </div>
</div>

<?php include 'includes/footer.php'; ?>
