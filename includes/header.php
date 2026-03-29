<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$cart_count = 0;
$wishlist_count = 0;

if (isset($_SESSION['cart'])) {
    $cart_count = array_sum($_SESSION['cart']);
}

if (isset($_SESSION['wishlist'])) {
    $wishlist_count = count($_SESSION['wishlist']);
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="height: 80px;">
        <div class="container">
            <a class="navbar-brand fs-2" href="index.php">
                GameHub Store
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fs-5" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Categories
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <h6 class="dropdown-header">Electronics</h6>
                            </li>
                            <li><a class="dropdown-item" href="products.php?category=electronics&sub=mobile">Mobile</a>
                            </li>
                            <li><a class="dropdown-item" href="products.php?category=electronics&sub=tablet">Tablet</a>
                            </li>
                            <li><a class="dropdown-item"
                                    href="products.php?category=electronics&sub=gaming-laptop">Gaming Laptop</a></li>
                            <li>
                                <h6 class="dropdown-header mt-2">Consoles</h6>
                            </li>
                            <li><a class="dropdown-item" href="products.php?category=consoles&sub=ps5">PS5</a></li>
                            <li><a class="dropdown-item" href="products.php?category=consoles&sub=ps4">PS4</a></li>
                            <li><a class="dropdown-item" href="products.php?category=consoles&sub=xbox">Xbox</a></li>
                            <li>
                                <h6 class="dropdown-header mt-2">Games</h6>
                            </li>
                            <li><a class="dropdown-item" href="products.php?category=games&sub=ps5-games">PS5 Games</a>
                            </li>
                            <li><a class="dropdown-item" href="products.php?category=games&sub=ps4-games">PS4 Games</a>
                            </li>
                            <li><a class="dropdown-item" href="products.php?category=games&sub=xbox-games">Xbox
                                    Games</a></li>
                            <li>
                                <h6 class="dropdown-header mt-2">Accessories</h6>
                            </li>
                            <li><a class="dropdown-item" href="products.php?category=accessories&sub=mouse">Mouse</a>
                            </li>
                            <li><a class="dropdown-item"
                                    href="products.php?category=accessories&sub=keyboard">Keyboard</a></li>
                            <li><a class="dropdown-item"
                                    href="products.php?category=accessories&sub=headset">Headset</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-5" href="products.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-5" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-5" href="contact.php">Contact</a>
                    </li>
                </ul>

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a href="cart.php" class="nav-link position-relative fs-5">
                            🛒 Cart
                            <span id="cart-count" class="badge bg-danger"
                                style="display: <?php echo (array_sum($_SESSION['cart'] ?? []) > 0) ? 'inline-block' : 'none'; ?>">
                                <?php echo array_sum($_SESSION['cart'] ?? []); ?>
                            </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="wishlist.php" class="nav-link position-relative fs-5">
                            ❤️ Wishlist
<span id="wishlist-count" class="badge bg-danger" style="display: <?php echo (count($_SESSION['wishlist'] ?? []) > 0) ? 'inline-block' : 'none'; ?>">
    <?php echo count($_SESSION['wishlist'] ?? []); ?>
</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>