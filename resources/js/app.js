const formatCurrency = (value) => `$${value.toFixed(2)}`;

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const passwordInput = document.getElementById(button.getAttribute('aria-controls'));

        if (!passwordInput) {
            return;
        }

        const isVisible = passwordInput.type === 'password';

        passwordInput.type = isVisible ? 'text' : 'password';
        button.textContent = isVisible ? 'Hide' : 'Show';
        button.setAttribute('aria-label', `${isVisible ? 'Hide' : 'Show'} password`);
        button.setAttribute('aria-pressed', String(isVisible));
    });
});

const updateCartTotals = () => {
    let total = 0;

    document.querySelectorAll('.cart-quantity').forEach((input) => {
        const quantity = Math.min(99, Math.max(0, Number.parseInt(input.value, 10) || 0));
        const lineTotal = Number.parseFloat(input.dataset.price) * quantity;
        const lineElement = input.closest('[data-cart-item]')?.querySelector('[data-line-total]');

        input.value = quantity;
        if (lineElement) {
            lineElement.textContent = formatCurrency(lineTotal);
        }
        total += lineTotal;
    });

    const totalElement = document.querySelector('[data-cart-total]');
    const subtotalElement = document.querySelector('[data-cart-subtotal]');
    const deliveryCharge = Number.parseFloat(totalElement?.dataset.deliveryCharge || '0');

    if (subtotalElement) {
        subtotalElement.textContent = formatCurrency(total);
    }

    if (totalElement) {
        totalElement.textContent = formatCurrency(total + deliveryCharge);
    }
};

document.addEventListener('input', (event) => {
    if (event.target.matches('.cart-quantity')) {
        updateCartTotals();
    }
});

document.querySelector('[data-close-order-modal]')?.addEventListener('click', () => {
    const modal = document.querySelector('#order-success-modal');
    modal?.remove();
    document.querySelector('#checkout-form input')?.focus();
});

const removeConfirmation = document.querySelector('#remove-cart-confirmation');
let removeButton = null;

document.querySelectorAll('[data-remove-cart-item]').forEach((button) => {
    button.addEventListener('click', (event) => {
        event.preventDefault();
        removeButton = button;
        removeConfirmation?.classList.replace('hidden', 'flex');
    });
});

document.querySelector('[data-cancel-remove]')?.addEventListener('click', () => {
    removeConfirmation?.classList.replace('flex', 'hidden');
    removeButton = null;
});

document.querySelector('[data-confirm-remove]')?.addEventListener('click', () => {
    const form = removeButton?.closest('form');

    if (form) {
        form.requestSubmit(removeButton);
    }
});

const adminSidebar = document.querySelector('#admin-sidebar');
const adminMenuToggle = document.querySelector('[data-admin-menu-toggle]');
const adminMenuBackdrop = document.querySelector('[data-admin-menu-backdrop]');
const adminMenuClose = document.querySelector('[data-admin-menu-close]');

const closeAdminMenu = () => {
    adminSidebar?.classList.add('-translate-x-full');
    adminMenuBackdrop?.classList.add('hidden');
    adminMenuToggle?.setAttribute('aria-expanded', 'false');
};

adminMenuToggle?.addEventListener('click', () => {
    adminSidebar?.classList.remove('-translate-x-full');
    adminMenuBackdrop?.classList.remove('hidden');
    adminMenuToggle.setAttribute('aria-expanded', 'true');
});

adminMenuBackdrop?.addEventListener('click', closeAdminMenu);
adminMenuClose?.addEventListener('click', closeAdminMenu);

const categoryMenuToggle = document.querySelector('[data-category-menu-toggle]');
const categoryNavigationMenu = document.querySelector('#category-navigation-menu');

categoryMenuToggle?.addEventListener('click', () => {
    const isExpanded = categoryMenuToggle.getAttribute('aria-expanded') === 'true';

    categoryMenuToggle.setAttribute('aria-expanded', String(!isExpanded));
    categoryNavigationMenu?.classList.toggle('hidden', isExpanded);
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && adminMenuBackdrop && !adminMenuBackdrop.classList.contains('hidden')) {
        closeAdminMenu();
    }
});
