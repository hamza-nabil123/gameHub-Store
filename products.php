<?php include 'includes/header.php'; ?>

<div class="container my-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <?php
            $category = $_GET['category'] ?? '';
            $sub = $_GET['sub'] ?? '';
            if ($category) {
                echo '<li class="breadcrumb-item"><a href="products.php">Products</a></li>';
                echo '<li class="breadcrumb-item active" aria-current="page">' . htmlspecialchars(ucfirst($category)) . '</li>';
                if ($sub) {
                    echo '<li class="breadcrumb-item active" aria-current="page">' . htmlspecialchars(ucfirst(str_replace('-', ' ', $sub))) . '</li>';
                }
            } else {
                echo '<li class="breadcrumb-item active" aria-current="page">All Products</li>';
            }
            ?>
        </ol>
    </nav>
    <h1 class="section-title">
        <?php echo $category ? htmlspecialchars(ucfirst($category) . ($sub ? ' - ' . ucfirst(str_replace('-', ' ', $sub)) : '')) : 'All Products'; ?>
    </h1>

    <?php
    $products_json = file_get_contents('data/products.json');
    $all_products = json_decode($products_json, true) ?: [];

    $filtered_products = $all_products;
    if ($category) {
        $filtered_products = array_filter($all_products, function ($p) use ($category) {
            return strtolower($p['category'] ?? '') === strtolower($category);
        });
    }
    if ($sub) {
        $filtered_products = array_filter($filtered_products, function ($p) use ($sub) {
            return strtolower($p['subcategory'] ?? '') === strtolower($sub);
        });
    }

    $filtered_products = array_values($filtered_products);
    
    if (empty($filtered_products)) {
        ?>
        <div class="no-products">
            <h3>No products found for this category/subcategory.</h3>
            <a href="products.php" class="btn btn-outline-light">View All Products</a>
        </div>
    <?php } else { ?>
        <div class="row g-4">
            <?php foreach ($filtered_products as $product) { ?>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="card product-card h-100 text-center p-3">
                        <img class="product-card-img"
                            src="<?php echo htmlspecialchars($product['image'] ?? 'images/placeholder.jpg'); ?>"
                            class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="card-text fw-bold text-success fs-4">
                                $<?php echo number_format($product['price'] ?? 0, 0); ?></p>
                            <div class="stars mb-3">
                                <?php
                                $rating = $product['rating'] ?? 0;
                                for ($i = 1; $i <= 5; $i++):
                                    ?>
                                    <span class="star <?php echo $i <= $rating ? 'filled' : ''; ?>">★</span>
                                <?php endfor; ?>
                            </div>
                            <div class="mt-auto">
                                <a href="product.php?id=<?php echo $product['id']; ?>"
                                    class="btn btn-outline-dark mb-2 w-100">🔍 View Details</a>
                                <button class="btn wishlist-btn w-100" onclick="addToWishlist(<?php echo $product['id']; ?>)">
                                    ❤️ Add to Wishlist
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
</div>

<?php include 'includes/footer.php'; ?>
<script src="js/cart.js"></script>
<script src="js/wishlist.js"></script>