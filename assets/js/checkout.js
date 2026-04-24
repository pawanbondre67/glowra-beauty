const checkoutForm = document.getElementById('checkoutForm');

if (checkoutForm) {
    checkoutForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const formData = new FormData(checkoutForm);
        const payload = Object.fromEntries(formData.entries());

        const requiredFields = ['name', 'address', 'city', 'pin', 'phone'];
        for (const key of requiredFields) {
            if (!String(payload[key] || '').trim()) {
                window.showToast?.(`Please fill ${key}`, 'error');
                return;
            }
        }

        const submitBtn = checkoutForm.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;

        try {
            window.setLoading?.(true);
            const res = await fetch('/glowra-beauty/api/orders.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload),
            });
            const data = await res.json();
            if (data.success) {
                window.location.href = `/glowra-beauty/order-success.php?order_id=${data.order_id}`;
                return;
            }
            window.showToast?.(data.message || 'Order failed', 'error');
        } catch (error) {
            window.showToast?.('Network error while placing order', 'error');
        } finally {
            window.setLoading?.(false);
            if (submitBtn) submitBtn.disabled = false;
        }
    });
}
