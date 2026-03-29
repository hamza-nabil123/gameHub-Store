<?php include 'includes/header.php'; ?>

<div class="container my-5">
    <?php
    $product_id = intval($_GET['id'] ?? 0);

    $products_json = file_get_contents('data/products.json');
    $products = json_decode($products_json, true) ?: [];

    $product = null;
    foreach ($products as $p) {
        if (intval($p['id'] ?? 0) === $product_id) {
            $product = $p;
            break;
        }
    }

    if (!$product) {
        ?>
        <div class="not-found">
            <h2>Product Not Found</h2>
            <p>The requested product does not exist.</p>
            <a href="products.php" class="btn btn-outline-light">Browse Products</a>
        </div>
    <?php } else {
        $product_name = $product['name'] ?? 'Unknown Product';
        $category = $product['category'] ?? '';
        $subcategory = str_replace('-', ' ', $product['subcategory'] ?? '');
        ?>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="products.php">Products</a></li>
                <li class="breadcrumb-item"><a
                        href="products.php?category=<?php echo urlencode($category); ?>"><?php echo htmlspecialchars(ucfirst($category)); ?></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    <?php echo htmlspecialchars(ucfirst($subcategory)); ?>
                </li>
            </ol>
        </nav>

        <div class="row g-4">
            <div class="col-lg-5">
                <img src="<?php echo htmlspecialchars($product['image'] ?? 'images/placeholder.jpg'); ?>"
                    alt="<?php echo htmlspecialchars($product_name); ?>" class="img-fluid product-image mx-auto d-block">
            </div>
            <div class="col-lg-7 text-center">
                <div class="product-detail-card p-4 h-100">
                    <h1 class="section-title text-center mb-4"><?php echo htmlspecialchars($product_name); ?></h1>
                    <div class="price mb-3">$<?php echo number_format($product['price'] ?? 0, 0); ?></div>
                    <div class="stars mb-4">
                        <?php
                        $rating = $product['rating'] ?? 0;
                        for ($i = 1; $i <= 5; $i++):
                            ?>
                            <span class="star <?php echo $i <= $rating ? 'filled' : ''; ?>">★</span>
                        <?php endfor; ?>
                        <span class="text-secondary ms-2">(<?php echo $rating; ?>/5)</span>
                    </div>
                    <p class="lead mb-4 text-secondary">
                        <?php echo htmlspecialchars($product['description'] ?? 'Experience the ultimate gaming adventure with this premium product. High-quality build, stunning graphics, and immersive gameplay await!'); ?>
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <button class="btn wishlist-btn m-auto" onclick="addToWishlist(<?php echo $product['id']; ?>)">
                            ❤️ Add to Wishlist
                        </button>
                        <button class="btn btn-cart text-dark m-auto" onclick="addToCart(<?php echo $product_id; ?>)">
                            🛒 Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

<?php include 'includes/footer.php'; ?>
<script src="js/cart.js"></script>
<script src="js/wishlist.js"></script>