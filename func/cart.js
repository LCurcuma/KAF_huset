(() => {
    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, (character) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        })[character]);
    }

    function itemMarkup(item) {
        const id = escapeHTML(item.id);
        const title = escapeHTML(item.titel);
        const image = escapeHTML(item.billede);
        const description = escapeHTML(item.tekst);
        const price = escapeHTML(`${item.unit_price} kr.`);
        const quantity = Math.max(1, Number.parseInt(item.antal, 10) || 1);

        return `<article class="cart-item" data-cart-item data-cart-id="${id}">
            <img src="${image}" class="img_kaf cart-item__image" alt="${title}">
            <div class="cart-item__details">
                <div class="cart-item__header">
                    <p class="name_coffee_cart">${title}</p>
                    <p class="name_coffee_cart">${price}</p>
                </div>
                <p class="coffe_cart_text cart-item__description">${description}</p>
                <div class="cart-item__controls">
                    <span class="antal_coffee_cart">Antal:</span>
                    <div class="antal_div cart-quantity">
                        <button type="button" data-cart-action="decrease" aria-label="Reducer antal af ${title}" ${quantity <= 1 ? 'disabled' : ''}>−</button>
                        <span data-cart-quantity>${quantity}</span>
                        <button type="button" data-cart-action="increase" aria-label="Øg antal af ${title}">+</button>
                    </div>
                    <button type="button" class="cart-item__remove" data-cart-action="remove" aria-label="Fjern ${title} fra kurven">
                        <img src="img/ikoner/trash.png" class="img_trash" alt="">
                    </button>
                </div>
            </div>
        </article>`;
    }

    window.updateCartUI = (data) => {
        const markup = data.items.length
            ? data.items.map(itemMarkup).join('')
            : '<p class="cart-empty">Kurven er tom.</p>';

        document.querySelectorAll('.cart-items').forEach((container) => {
            container.innerHTML = markup;
        });
        document.querySelectorAll('.cart-total').forEach((total) => {
            total.textContent = `I alt: ${data.total_display}`;
        });
        document.querySelectorAll('.checkout-total').forEach((total) => {
            total.textContent = data.total_display;
        });
    };

    async function sendCartAction(payload) {
        const response = await fetch('cart_action.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const result = await response.json();
        if (!response.ok) throw new Error(result.error || 'Kunne ikke opdatere kurven.');
        window.updateCartUI(result);
        return result;
    }

    document.addEventListener('click', async (event) => {
        if (event.target.closest('[data-checkout-open]')) {
            document.getElementById('desktopCartView').hidden = true;
            document.getElementById('desktopCheckoutView').hidden = false;
            return;
        }

        if (event.target.closest('[data-checkout-back]')) {
            document.getElementById('desktopCheckoutView').hidden = true;
            document.getElementById('desktopCartView').hidden = false;
            return;
        }

        const button = event.target.closest('[data-cart-action]');
        if (!button) return;

        const item = button.closest('[data-cart-item]');
        if (!item) return;

        const action = button.dataset.cartAction;
        const id = item.dataset.cartId;
        const quantityElement = item.querySelector('[data-cart-quantity]');
        const quantity = Number.parseInt(quantityElement?.textContent || '1', 10);

        let payload;
        if (action === 'remove') {
            payload = { action: 'remove', id };
        } else if (action === 'increase') {
            payload = { action: 'set_quantity', id, quantity: Math.min(99, quantity + 1) };
        } else if (action === 'decrease' && quantity > 1) {
            payload = { action: 'set_quantity', id, quantity: quantity - 1 };
        } else {
            return;
        }

        button.disabled = true;
        try {
            await sendCartAction(payload);
        } catch (error) {
            window.alert(error.message || 'Kunne ikke opdatere kurven.');
            button.disabled = false;
        }
    });
})();
