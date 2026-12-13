<?php $checkoutPrefix = $checkoutPrefix ?? 'checkout'; ?>
<form class="checkout-form">
    <section class="checkout-section" aria-labelledby="<?= $checkoutPrefix ?>-info-title">
        <h2 class="checkout-section__title" id="<?= $checkoutPrefix ?>-info-title">Betalingsinfo</h2>
        <label class="visually-hidden" for="<?= $checkoutPrefix ?>-name">Fuldt navn</label>
        <input id="<?= $checkoutPrefix ?>-name" name="name" type="text" placeholder="Fuldt navn" autocomplete="name" required>

        <label class="visually-hidden" for="<?= $checkoutPrefix ?>-email">Email</label>
        <input id="<?= $checkoutPrefix ?>-email" name="email" type="email" placeholder="Email" autocomplete="email" required>

        <label class="visually-hidden" for="<?= $checkoutPrefix ?>-phone">Telefon</label>
        <input id="<?= $checkoutPrefix ?>-phone" name="phone" type="tel" placeholder="Telefon" autocomplete="tel" required>

        <label class="visually-hidden" for="<?= $checkoutPrefix ?>-people">Antal personer</label>
        <input id="<?= $checkoutPrefix ?>-people" name="people" type="number" min="1" placeholder="Antal personer" required>

        <div class="checkout-date-time">
            <label class="visually-hidden" for="<?= $checkoutPrefix ?>-date">Dato</label>
            <input id="<?= $checkoutPrefix ?>-date" name="date" type="date" aria-label="Dato" required>
            <label class="visually-hidden" for="<?= $checkoutPrefix ?>-time">Tid</label>
            <input id="<?= $checkoutPrefix ?>-time" name="time" type="time" aria-label="Tid" required>
        </div>
    </section>

    <section class="checkout-section" aria-labelledby="<?= $checkoutPrefix ?>-method-title">
        <h2 class="checkout-section__title" id="<?= $checkoutPrefix ?>-method-title">Betalingsmetode</h2>
        <div class="checkout-methods" aria-label="Betalingsmetoder">
            <img src="img/ikoner/visa.svg" alt="Visa">
            <img src="img/ikoner/mastercard.svg" alt="Mastercard">
        </div>
    </section>

    <section class="checkout-section checkout-products" aria-labelledby="<?= $checkoutPrefix ?>-products-title">
        <h2 class="checkout-section__title" id="<?= $checkoutPrefix ?>-products-title">Varer</h2>
        <?php $cartVariant = 'payment'; include __DIR__ . '/card_cart.php'; unset($cartVariant); ?>
        <p class="checkout-total-row">I alt: <strong class="checkout-total"><?= CartStorage::formatPrice($cartTotal) ?></strong></p>
    </section>

    <button class="checkout-pay-button" type="button" onclick="alert('Funktionen kommer snart')">Betal</button>
</form>
