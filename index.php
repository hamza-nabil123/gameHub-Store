<?php include 'includes/header.php'; ?>
<section class="hero">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 mb-5">
                <h1>Welcome to GameHub Store</h1>
                <a href="products.php" class="btn btn-lg btn-shop fw-bold">Shop Now</a>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center fs-1">Featured Products</h2>
        <div class="row g-4">
            <?php
            $products_json = file_get_contents('data/products.json');
            $products = json_decode($products_json, true) ?: [];
            $featured = array_slice($products, 0, 4);
            
            foreach ($featured as $product) {
                ?>
                <div class="col-lg-3 col-md-6">
                    <div class="card product-card h-100 text-center p-3">
                        <img class="product-card-img" src="<?php echo htmlspecialchars($product['image'] ?? 'images/placeholder.jpg'); ?>"
                            class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="card-text fw-bold text-success fs-4">
                                $<?php echo number_format($product['price'], 0); ?></p>
                            <div class="stars mb-3">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <span class="star <?php echo $i <= ($product['rating'] ?? 0) ? 'filled' : ''; ?>">★</span>
                                <?php endfor; ?>
                            </div>
                            <a href="product.php?id=<?php echo $product['id']; ?>"
                                class="btn btn-outline-dark mt-auto">View Details</a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

<section class="py-5 bg-dark">
    <div class="container">
        <h2 class="section-title">Shop by Category</h2>
        <div class="row g-4">
            <?php
            $categories = [
                ['name' => 'Electronics', 'icon' => '💻', 'link' => 'products.php?category=Electronics', 'desc' => 'Mobiles, Tablets, Laptops'],
                ['name' => 'Consoles', 'icon' => '🎮', 'link' => 'products.php?category=Consoles', 'desc' => 'PS5, PS4, Xbox'],
                ['name' => 'Games', 'icon' => '🕹️', 'link' => 'products.php?category=Games', 'desc' => 'PS5, PS4, Xbox Games'],
                ['name' => 'Accessories', 'icon' => '⌨️', 'link' => 'products.php?category=Accessories', 'desc' => 'Mouse, Keyboard, Headset']
            ];
            foreach ($categories as $cat) {
                ?>
                <div class="col-lg-3 col-md-6">
                    <a href="<?php echo $cat['link']; ?>" class="text-decoration-none">
                        <div class="card category-card h-100 text-center p-4">
                            <div class="category-icon mb-3"><?php echo $cat['icon']; ?></div>
                            <h4 class="card-title"><?php echo $cat['name']; ?></h4>
                            <p class="card-text"><?php echo $cat['desc']; ?></p>
                        </div>
                    </a>
                </div>
            <?php } ?>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>