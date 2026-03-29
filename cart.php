<?php
session_start();

if ($_POST) {

    if (isset($_POST['update'])) {

        foreach ($_POST['qty'] as $id => $quantity) {

            if ($quantity > 0) {
                $_SESSION['cart'][$id] = intval($quantity);
            } else {
                unset($_SESSION['cart'][$id]);
            }

        }

    } elseif (isset($_POST['remove_id'])) {

        $remove_id = intval($_POST['remove_id']);
        unset($_SESSION['cart'][$remove_id]);

    }
    header("Location: ./cart.php");
    exit;

}
include 'includes/header.php';

$products_json = file_get_contents('data/products.json');
$products = json_decode($products_json, true) ?: [];
$cart_items = [];
$total = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $id => $qty) {
        $product = null;
        foreach ($products as $p) {
            if (intval($p['id']) === intval($id)) {
                $product = $p;
                break;
            }
        }
        if ($product) {
            $subtotal = $product['price'] * $qty;
            $cart_items[] = [
                'id' => $id,
                'product' => $product,
                'qty' => $qty,
                'subtotal' => $subtotal
            ];
            $total += $subtotal;
        }
    }
}
?>

<div class="container my-5">
    <h1 class="text-center mb-5" style="color: var(--gaming-accent);">Shopping Cart</h1>

    <?php if (empty($cart_items)): ?>
        <div class="empty-cart">
            <h3>Your cart is empty</h3>
            <p>Add some awesome gaming gear to get started!</p>
            <a href="products.php" class="btn btn-outline-light btn-lg">Continue Shopping</a>
        </div>
    <?php else: ?>
<div id="cart-content">
        <form method="POST">
            <div class="table-responsive">
                <table class="table table-dark cart-table mb-4">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $item): ?>
                            <tr class="cart-item" id="cart-item-<?php echo $item['id']; ?>">
                                <td>
                                    <img src="<?php echo htmlspecialchars($item['product']['image'] ?? 'images/placeholder.jpg'); ?>"
                                        alt="<?php echo htmlspecialchars($item['product']['name']); ?>" class="cart-image">
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($item['product']['name']); ?></strong><br>
                                    <small>ID: <?php echo $item['id']; ?></small>
                                </td>
                                <td>$<?php echo number_format($item['product']['price'], 0); ?></td>
                                <td>
                                    <input type="number" value="<?php echo $item['qty']; ?>" min="1" class="qty-input"
                                        data-id="<?php echo $item['id']; ?>"
                                        data-price="<?php echo $item['product']['price']; ?>">
                                </td>
                                <td class="subtotal" id="subtotal-<?php echo $item['id']; ?>">
                                    $<?php echo number_format($item['subtotal'], 0); ?>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-remove"
                                        onclick="removeFromCart(<?php echo $item['id']; ?>)">
                                        🗑️ Remove
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="row justify-content-between">
                <div class="col-md-6">
                    <a href="products.php" class="btn btn-outline-light">Continue Shopping</a>
                </div>
                <div class="col-md-6 text-end">
                    <div class="total-price p-3 rounded mb-3 d-inline-block">
                        Total: $<span id="cart-total"><?php echo number_format($total, 0); ?></span>
                    </div>
                    <br>
                    <a href="checkout.php" class="btn btn-checkout btn-lg">Proceed to Checkout</a>
                </div>
            </div>
        </form>
        </div>
    <?php endif; ?>
</div>
<script src="js/cart.js"></script>
<?php include 'includes/footer.php'; ?>