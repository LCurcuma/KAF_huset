<div class="cart-items <?= ($cartVariant ?? '') === 'payment' ? 'cart-items--payment' : '' ?>">
    <?php if (empty($cartItems)): ?>
        <p class="cart-empty">Kurven er tom.</p>
    <?php else: ?>
        <?php foreach ($cartItems as $cartItem): ?>
            <?php
            $cartId = htmlspecialchars((string) ($cartItem['id'] ?? ''), ENT_QUOTES, 'UTF-8');
            $cartTitle = htmlspecialchars((string) ($cartItem['titel'] ?? ''), ENT_QUOTES, 'UTF-8');
            $cartImage = htmlspecialchars((string) ($cartItem['billede'] ?? ''), ENT_QUOTES, 'UTF-8');
            $cartText = htmlspecialchars((string) ($cartItem['tekst'] ?? ''), ENT_QUOTES, 'UTF-8');
            $cartPrice = CartStorage::formatPrice($cartItem['unit_price'] ?? 0);
            $cartQuantity = (int) ($cartItem['antal'] ?? 1);
            ?>
            <article class="cart-item" data-cart-item data-cart-id="<?= $cartId ?>">
                <img src="<?= $cartImage ?>" class="img_kaf cart-item__image" alt="<?= $cartTitle ?>">
                <div class="cart-item__details">
                    <div class="cart-item__header">
                        <p class="name_coffee_cart"><?= $cartTitle ?></p>
                        <p class="name_coffee_cart"><?= $cartPrice ?></p>
                    </div>
                    <p class="coffe_cart_text cart-item__description"><?= $cartText ?></p>
                    <div class="cart-item__controls">
                        <span class="antal_coffee_cart">Antal:</span>
                        <div class="antal_div cart-quantity">
                            <button type="button" data-cart-action="decrease" aria-label="Reducer antal af <?= $cartTitle ?>" <?= $cartQuantity <= 1 ? 'disabled' : '' ?>>−</button>
                            <span data-cart-quantity><?= $cartQuantity ?></span>
                            <button type="button" data-cart-action="increase" aria-label="Øg antal af <?= $cartTitle ?>">+</button>
                        </div>
                        <button type="button" class="cart-item__remove" data-cart-action="remove" aria-label="Fjern <?= $cartTitle ?> fra kurven">
                            <img src="img/ikoner/trash.png" class="img_trash" alt="">
                        </button>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
