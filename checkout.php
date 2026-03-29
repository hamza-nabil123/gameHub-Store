<?php
session_start();
include 'includes/header.php';

$cart_total = 0;
if (isset($_SESSION['cart'])) {
    $products_json = file_get_contents('data/products.json');
    $products = json_decode($products_json, true) ?: [];
    foreach ($_SESSION['cart'] as $id => $qty) {
        foreach ($products as $p) {
            if (intval($p['id']) === intval($id)) {
                $cart_total += $p['price'] * $qty;
                break;
            }
        }
    }
}
?>

<div class="container my-5">
    <h1 class="text-center mb-5" style="color: var(--gaming-accent);">Secure Checkout</h1>

    <div class="row g-5">
        <div class="col-lg-8">
            <div class="contact-card p-4 mb-4">
                <h3>📦 Shipping Information</h3>
                <form>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <input type="text" class="form-control" placeholder="First Name">
                        </div>
                        <div class="col-md-6 mb-3">
                            <input type="text" class="form-control" placeholder="Last Name">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <input type="email" class="form-control" placeholder="Email">
                        </div>
                        <div class="col-md-6 mb-3">
                            <input type="tel" class="form-control" placeholder="Phone">
                        </div>
                    </div>
                    <div class="mb-3">
                        <input type="text" class="form-control" placeholder="Address">
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <input type="text" class="form-control" placeholder="City">
                        </div>
                        <div class="col-md-4 mb-3">
                            <input type="text" class="form-control" placeholder="State">
                        </div>
                        <div class="col-md-4 mb-3">
                            <input type="text" class="form-control" placeholder="ZIP Code">
                        </div>
                    </div>
                </form>
            </div>

            <div class="contact-card p-4">
                <h3>💳 Payment Information</h3>
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <input type="text" class="form-control" placeholder="Card Number">
                    </div>
                    <div class="col-md-4 mb-3">
                        <input type="text" class="form-control" placeholder="Expiry MM/YY">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <input type="text" class="form-control" placeholder="CVV">
                    </div>
                    <div class="col-md-6 mb-3">
                        <input type="text" class="form-control" placeholder="Name on Card">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="contact-card p-4 sticky-top" style="top: 100px;">
                <h3>📋 Order Summary</h3>
                <hr class="text-secondary">
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-light">Subtotal:</span>
                    <span class="text-light">$<?php echo number_format($cart_total, 2); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-light">Shipping:</span>
                    <span class="text-secondary">$9.99</span>
                </div>
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold text-light">Total:</span>
                    <span class="subtotal fw-bold">$<?php echo number_format($cart_total + 9.99, 2); ?></span>
                </div>
                <button class="btn btn-checkout w-100 text-light fw-bold">
                    Complete Order
                </button>
                <div class="text-center mt-3">
                    <div class="text-secondary small">
                        🔒 Secure 256-bit SSL Encryption<br>
                        💳 All major cards accepted
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>