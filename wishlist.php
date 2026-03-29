<?php
session_start();
include 'includes/header.php';

$products_json = file_get_contents('data/products.json');
$products = json_decode($products_json, true) ?: [];

$wishlist_items = [];
if (isset($_SESSION['wishlist']) && is_array($_SESSION['wishlist'])) {
    foreach ($_SESSION['wishlist'] as $id) {
        foreach ($products as $product) {
            if (intval($product['id']) === intval($id)) {
                $wishlist_items[] = $product;
                break;
            }
        }
    }
}

$wishlist_count = count($wishlist_items);
?>

<div>
    <h1 class="section-title text-center">Your Wishlist</h1>

    <?php if (empty($wishlist_items)): ?>
        <div class="empty-wishlist">
            <h3>❤️ Your wishlist is empty</h3>
            <p>Discover amazing products and add them to your wishlist!</p>
            <a href="products.php" class="btn btn-outline-light btn-lg">Start Shopping</a>
        </div>
    <?php else: ?>
        <div id="wishlist-content" class="container">
            <div class="row g-4">
                <?php foreach ($wishlist_items as $product): ?>
                    <div class="wishlist-item col-lg-3 col-md-6 col-sm-12" id="wishlist-item-<?php echo $product['id']; ?>">
                        <div class="card wishlist-card h-100 p-3 text-center">
                            <img src="<?php echo htmlspecialchars($product['image'] ?? 'images/placeholder.jpg'); ?>"
                                alt="<?php echo htmlspecialchars($product['name']); ?>"
                                class="wishlist-image mx-auto d-block mb-3">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <div class="price mb-2">$<?php echo number_format($product['price'] ?? 0, 0); ?></div>
                            <div class="stars mb-4">
                                <?php
                                $rating = $product['rating'] ?? 0;
                                for ($i = 1; $i <= 5; $i++):
                                    ?>
                                    <span class="star <?php echo $i <= $rating ? 'filled' : ''; ?>">★</span>
                                <?php endfor; ?>
                            </div>

                            <form class="d-flex gap-2 btn-group btn-group-sm w-100" style="flex-wrap: wrap;"
                                onsubmit="event.preventDefault(); removeFromWishlist(<?php echo $product['id']; ?>)">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <button type="submit" class="btn btn-remove-wishlist">
                                    ❤️ Remove
                                </button>
                                <button type="button" class="btn btn-add-cart"
                                    onclick="addToCart(<?php echo $product['id']; ?>)">
                                    🛒 Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-5">
                <a href="cart.php" class="btn btn-outline-light me-3">View Cart</a>
                <a href="products.php" class="btn btn-outline-light">Continue Shopping</a>
            </div>
        </div>
        </div>
        <?php endif; ?>
        
<script src="js/cart.js"></script>
<script src="js/wishlist.js"></script>
<?php include 'includes/footer.php'; ?>