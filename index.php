<?php include 'includes/header.php'; ?>
<?php include 'includes/db_connect.php'; ?>

<!-- Gradient Header -->
<div class="gradient-header text-center mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3>Welcome</h3>
            <p>Point Of Sale System</p>
        </div>
        <!-- Products Button -->
        <div>
            <a href="products.php" class="btn btn-gradient px-4">
                <i class="bi bi-box-seam"></i> Products
            </a>
        </div>
    </div>

    <!-- Search -->
    <div class="search-box mt-3">
        <input type="text" class="form-control search-input" placeholder="Search product...">
    </div>
</div>

<div class="container mt-4">

    <!-- Featured Products -->
    <h5 class="section-title">Featured</h5>
    <div class="row mt-3 gy-3">
        <?php
        $featuredQuery = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 4");
        if (!$featuredQuery) {
            die("SQL Error: " . mysqli_error($conn));
        }
        if (mysqli_num_rows($featuredQuery) > 0):
            while ($product = mysqli_fetch_assoc($featuredQuery)):
        ?>
        <div class="col-6">
            <div class="neo-card p-3 text-center">
                <h6 class="fw-bold"><?= htmlspecialchars($product['product_name']); ?></h6>
                <p class="mb-1">₱<?= number_format($product['price'], 2); ?></p>
                <?php if ($product['stock'] <= 10): ?>
                    <span class="badge bg-danger">Low Stock: <?= $product['stock']; ?></span>
                <?php else: ?>
                    <span class="badge bg-success"><?= $product['stock']; ?></span>
                <?php endif; ?>

                <!-- Edit/Delete Buttons -->
                <div class="mt-3 d-flex justify-content-center gap-2">
                    <a href="products/edit_product.php?id=<?= $product['id']; ?>" class="btn btn-sm btn-primary">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <a href="products/delete_product.php?id=<?= $product['id']; ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Are you sure you want to delete this product?')">
                       <i class="bi bi-trash"></i> Delete
                    </a>
                </div>
            </div>
        </div>
        <?php
            endwhile;
        else:
        ?>
        <div class="col-12 text-center text-muted">
            No featured products found.
        </div>
        <?php endif; ?>
    </div>

    <!-- Best Seller Products -->
    <h5 class="section-title mt-4">Best Seller</h5>
    <div class="row mt-3 gy-3">
        <?php
        $bestQuery = mysqli_query($conn, "SELECT * FROM products ORDER BY stock DESC LIMIT 4");
        if (!$bestQuery) {
            die("SQL Error: " . mysqli_error($conn));
        }
        if (mysqli_num_rows($bestQuery) > 0):
            while ($product = mysqli_fetch_assoc($bestQuery)):
        ?>
        <div class="col-6">
            <div class="neo-card p-3 text-center">
                <h6 class="fw-bold"><?= htmlspecialchars($product['product_name']); ?></h6>
                <p class="mb-1">₱<?= number_format($product['price'], 2); ?></p>
                <?php if ($product['stock'] <= 10): ?>
                    <span class="badge bg-danger">Low Stock: <?= $product['stock']; ?></span>
                <?php else: ?>
                    <span class="badge bg-success"><?= $product['stock']; ?></span>
                <?php endif; ?>

                <!-- Edit/Delete Buttons -->
                <div class="mt-3 d-flex justify-content-center gap-2">
                    <a href="products/edit_product.php?id=<?= $product['id']; ?>" class="btn btn-sm btn-primary">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <a href="products/delete_product.php?id=<?= $product['id']; ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Are you sure you want to delete this product?')">
                       <i class="bi bi-trash"></i> Delete
                    </a>
                </div>
            </div>
        </div>
        <?php
            endwhile;
        else:
        ?>
        <div class="col-12 text-center text-muted">
            No best seller products found.
        </div>
        <?php endif; ?>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
