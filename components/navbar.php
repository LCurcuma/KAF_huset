<?php
require_once __DIR__ . '/../classes/CartStorage.php';
$cartItems = CartStorage::read();
$cartTotal = CartStorage::total($cartItems);
?>

<nav class="d-lg-none navbar mobile-navbar mx-3 pt-3">
    <div class="container-fluid">
        <img src="img/ikoner/cart.png" class="kurv_mobil" alt="kurv ikon" data-bs-toggle="offcanvas" data-bs-target="#kurvDrawer" aria-controls="navbarDrawer" aria-label="Toggle shopping cart"/>
        <div class="offcanvas offcanvas-top kurv_container_mobil" tabindex="1" id="kurvDrawer" aria-labelledby="kurvDrawerLabel">
<div class="offcanvas-header">
    <h2 class="kurv_h2">Kurv</h2>
</div>
            <div class="offcanvas-body mb-5">
                <?php include "card_cart.php"?>
                <p class="alt_tekst cart-total">I alt: <?= CartStorage::formatPrice($cartTotal) ?></p>
                <a href="betaling.php">
                    <div class="betaling_knap">
                        <p class="betaling_tekst">Til betaling</p>
                    </div>
                </a>
            </div>
        </div>
        <a href="index.php">
            <img src="img/logo/logo_morke.png" class="logo_mobil"/>
        </a>
        <img src="img/ikoner/Menu.png" class="burger_mobil" data-bs-toggle="offcanvas" data-bs-target="#burgerDrawer" aria-controls="navbarDrawer" aria-label="Toggle navigation"/>
        <div class="offcanvas offcanvas-end burger_mobil_list" tabindex="1" id="burgerDrawer" aria-labelledby="burgerDrawerLabel">
            <a class="burger_link" href="index.php">Forside</a>
            <a class="burger_link" href="kaffe.php">Kaffe</a>
            <a class="burger_link" href="kage.php">Kage</a>
            <a class="burger_link" href="om_os.php">Om os</a>
        </div>
    </div>
</nav>

<nav class="d-none d-lg-flex align-items-center navbar mobile-navbar mx-5 pt-4">
    <a href="index.php">
        <img src="img/logo/logo_morke.png" class="logo_mobil"/>
    </a>
    <div class="d-flex justify-content-end align-items-center gap-4">
        <a class="nav_link" href="index.php">Forside</a>
        <a class="nav_link" href="kaffe.php">Kaffe</a>
        <a class="nav_link" href="kage.php">Kage</a>
        <a class="nav_link" href="om_os.php">Om os</a>
        <img src="img/ikoner/cart.png" class="kurv_desktop" alt="kurv ikon" data-bs-toggle="offcanvas" data-bs-target="#kurvDrawerDesktop" aria-controls="navbarDrawer" aria-label="Toggle shopping cart"/>
    </div>
    <div class="offcanvas offcanvas-end kurv_container_mobil" tabindex="1" id="kurvDrawerDesktop" aria-labelledby="kurvDrawerDesktopLabel">
        <div class="offcanvas-header">
            <h2 class="kurv_h2">Kurv</h2>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Luk kurven"></button>
        </div>
        <div class="offcanvas-body mb-5" id="desktopCartView">
            <?php include "card_cart.php"?>
            <p class="alt_tekst cart-total">I alt: <?= CartStorage::formatPrice($cartTotal) ?></p>
            <button type="button" class="betaling_knap" data-checkout-open>
                <span class="betaling_tekst">Til betaling</span>
            </button>
        </div>
        <div class="desktop-checkout-view" id="desktopCheckoutView" hidden>
            <div class="desktop-checkout-view__header">
                <button type="button" class="checkout-back-button" data-checkout-back>← Kurv</button>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Luk betaling"></button>
            </div>
            <div class="offcanvas-body">
                <main class="checkout-page checkout-page--desktop">
                    <?php $checkoutPrefix = 'desktop-checkout'; include __DIR__ . '/checkout_content.php'; unset($checkoutPrefix); ?>
                </main>
            </div>
        </div>
    </div>
</nav>
<script src="func/cart.js" defer></script>
