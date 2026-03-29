function updateCartBadge(count) {
    const badge = document.querySelector("#cart-count");
    if (!badge) return;

    if (count > 0) {
        badge.textContent = count;
        badge.style.display = "inline-block";
    } else {
        badge.style.display = "none";
    }
}

document.addEventListener("DOMContentLoaded", () => {
    const badge = document.querySelector("#cart-count");
    if (badge) {
        let count = parseInt(badge.textContent) || 0;
        updateCartBadge(count);
    }
});

function addToCart(id) {
    fetch('cart-action.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=add&id=' + id
    })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                updateCartBadge(data.count);
            }
        })
        .catch(err => console.error(err));
}

function removeFromCart(id) {

    fetch('cart-action.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=remove&id=' + id
    })
        .then(res => res.json())
        .then(data => {

            if (data.success) {

                updateCartBadge(data.count);

                const row = document.getElementById("cart-item-" + id);
                if (row) row.remove();

                updateTotal();

                const remainingRows = document.querySelectorAll("tbody .cart-item");

                if (remainingRows.length === 0) {

                    const cartContent = document.getElementById("cart-content");

                    if (cartContent) {
                        cartContent.innerHTML = `
                            <div class="empty-cart text-center mt-5">
                                <h3>Your cart is empty</h3>
                                <p>Add some awesome gaming gear to get started!</p>
                                <a href="products.php" class="btn btn-outline-light btn-lg">Continue Shopping</a>
                            </div>
                        `;
                    }
                }

            }

        })
        .catch(err => console.error(err));
}

function updateQuantity(id, qty) {

    fetch('cart-action.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=update&id=' + id + '&qty=' + qty
    })
        .then(res => res.json())
        .then(data => {

            if (data.success) {

                updateCartBadge(data.count)

            }

        })

}

function updateTotal() {

    let total = 0

    document.querySelectorAll(".subtotal").forEach(item => {

        let value = item.textContent.replace(/[^0-9.]/g, '')

        total += parseFloat(value)

    })

    const totalElement = document.getElementById("cart-total")

    if (totalElement) {
        totalElement.textContent = total.toLocaleString()
    }

}

document.querySelectorAll(".qty-input").forEach(input => {

    input.addEventListener("change", function () {

        const id = this.dataset.id;
        const price = parseFloat(this.dataset.price);
        const qty = parseInt(this.value);

        if (qty < 1) return;

        const subtotal = price * qty;

        document.getElementById("subtotal-" + id).textContent =
            "$" + subtotal.toLocaleString();

        updateQuantity(id, qty);
        updateTotal();

    });

});