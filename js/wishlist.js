function updateWishlistBadge(count) {
    const badge = document.querySelector("#wishlist-count");
    if (!badge) return;

    if (count > 0) {
        badge.textContent = count;
        badge.style.display = "inline-block";
    } else {
        badge.style.display = "none";
    }
}

document.addEventListener("DOMContentLoaded", () => {
    const badge = document.querySelector("#wishlist-count");
    if (badge) {
        let count = parseInt(badge.textContent) || 0;
        updateWishlistBadge(count);
    }
});

function addToWishlist(id) {
    fetch('wishlist-action.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=add&id=' + id
    })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                updateWishlistBadge(data.count);
            }
        });
}

function removeFromWishlist(id) {
    fetch('wishlist-action.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=remove&id=' + id
    })
        .then(res => res.json())
        .then(data => {
            if (data.success) {

                updateWishlistBadge(data.count);

                document.getElementById('wishlist-item-' + id)?.remove();

                const remainingItems = document.querySelectorAll(".wishlist-item");

                if (remainingItems.length === 0) {
                    const wishlistContent = document.getElementById("wishlist-content");

                    if (wishlistContent) {
                        wishlistContent.innerHTML = `
        <div class="empty-wishlist text-center mt-5">
            <h3>❤️ Your wishlist is empty</h3>
            <p>Discover amazing products and add them to your wishlist!</p>
            <a href="products.php" class="btn btn-outline-light btn-lg">Start Shopping</a>
        </div>
    `;
                    }
                }
            }
        });
}