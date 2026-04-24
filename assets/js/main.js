const menuBtn = document.getElementById('menuBtn');
const siteNav = document.getElementById('siteNav');

if (menuBtn && siteNav) {
    menuBtn.addEventListener('click', () => {
        siteNav.classList.toggle('open');
    });
}

function showToast(message, type = 'success') {
    const container = document.getElementById('toastContainer') || (() => {
        const el = document.createElement('div');
        el.id = 'toastContainer';
        el.className = 'toast-container';
        document.body.appendChild(el);
        return el;
    })();

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    container.appendChild(toast);

    setTimeout(() => {
        toast.classList.add('fade');
        setTimeout(() => toast.remove(), 300);
    }, 2800);
}

window.showToast = showToast;

function setLoading(isLoading) {
    let loader = document.getElementById('globalLoader');
    if (!loader) {
        loader = document.createElement('div');
        loader.id = 'globalLoader';
        loader.className = 'global-loader hidden';
        loader.innerHTML = '<span class="spinner"></span>';
        document.body.appendChild(loader);
    }
    loader.classList.toggle('hidden', !isLoading);
}

window.setLoading = setLoading;
