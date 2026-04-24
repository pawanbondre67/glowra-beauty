async function wishlistRequest(payload) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    window.setLoading?.(true);
    try {
        const res = await fetch('/glowra-beauty/api/wishlist.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ ...payload, csrf_token: csrfToken }),
        });
        return res.json();
    } finally {
        window.setLoading?.(false);
    }
}

function setWishlistBadge(count) {
    const badge = document.querySelector('.wishlist-badge');
    if (badge) {
        badge.textContent = String(count);
    }
}

document.querySelectorAll('.js-add-wishlist').forEach((btn) => {
    btn.addEventListener('click', async () => {
        const productId = Number(btn.dataset.productId);
        const data = await wishlistRequest({ action: 'toggle', product_id: productId });
        if (data.success) {
            setWishlistBadge(data.wishlist_count);
            if (data.state === 'added') {
                btn.classList.add('active');
                btn.textContent = 'Wishlisted';
            } else {
                btn.classList.remove('active');
                btn.textContent = 'Wishlist';
            }
            window.showToast?.(data.message, 'success');
        } else {
            window.showToast?.(data.message || 'Wishlist action failed', 'error');
        }
    });
});

document.querySelectorAll('.js-wishlist-remove').forEach((btn) => {
    btn.addEventListener('click', async () => {
        const productId = Number(btn.dataset.productId);
        const data = await wishlistRequest({ action: 'remove', product_id: productId });
        if (data.success) {
            setWishlistBadge(data.wishlist_count);
            window.location.reload();
        } else {
            window.showToast?.(data.message || 'Could not remove wishlist item', 'error');
        }
    });
});
