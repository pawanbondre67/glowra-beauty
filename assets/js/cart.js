async function cartRequest(payload) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    window.setLoading?.(true);
    try {
        const res = await fetch('/glowra-beauty/api/cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ ...payload, csrf_token: csrfToken }),
        });
        return res.json();
    } finally {
        window.setLoading?.(false);
    }
}

function setCartBadge(count) {
    const badge = document.querySelector('.cart-badge');
    if (badge) {
        badge.textContent = String(count);
    }
}

document.querySelectorAll('.js-add-cart').forEach((btn) => {
    btn.addEventListener('click', async () => {
        const productId = Number(btn.dataset.productId);
        const data = await cartRequest({ action: 'add', product_id: productId, quantity: 1 });
        if (data.success) {
            setCartBadge(data.cart_count);
            window.showToast?.('Added to cart', 'success');
        } else {
            window.showToast?.(data.message || 'Failed to add cart item', 'error');
        }
    });
});

const productAddBtn = document.querySelector('.js-product-add-cart');
if (productAddBtn) {
    productAddBtn.addEventListener('click', async () => {
        const productId = Number(productAddBtn.dataset.productId);
        const qty = Number(document.getElementById('qty')?.value || 1);
        const data = await cartRequest({ action: 'add', product_id: productId, quantity: qty });
        if (data.success) {
            setCartBadge(data.cart_count);
            window.showToast?.('Added to cart', 'success');
        } else {
            window.showToast?.(data.message || 'Failed to add cart item', 'error');
        }
    });
}

document.querySelectorAll('.js-cart-qty').forEach((input) => {
    input.addEventListener('change', async () => {
        const productId = Number(input.dataset.productId);
        const quantity = Math.max(1, Number(input.value || 1));
        const data = await cartRequest({ action: 'update', product_id: productId, quantity });
        if (data.success) {
            setCartBadge(data.cart_count);
            window.location.reload();
        } else {
            window.showToast?.(data.message || 'Could not update quantity', 'error');
        }
    });
});

document.querySelectorAll('.js-cart-remove').forEach((btn) => {
    btn.addEventListener('click', async () => {
        const productId = Number(btn.dataset.productId);
        const data = await cartRequest({ action: 'remove', product_id: productId });
        if (data.success) {
            setCartBadge(data.cart_count);
            window.location.reload();
        } else {
            window.showToast?.(data.message || 'Could not remove item', 'error');
        }
    });
});
