<?php
require_once __DIR__ . '/classes/CartStorage.php';
$cartItems = CartStorage::read();
$cartTotal = CartStorage::total($cartItems);
?>
<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Betaling – KAF Huset</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="css/styles.css?v=<?= filemtime(__DIR__ . '/css/styles.css') ?>" rel="stylesheet" type="text/css">
</head>
<body class="body">
<?php include __DIR__ . '/components/navbar.php'; ?>

<main class="checkout-page d-lg-none">
    <h1 class="visually-hidden">Betaling</h1>
    <?php $checkoutPrefix = 'mobile-checkout'; include __DIR__ . '/components/checkout_content.php'; unset($checkoutPrefix); ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/lenis@1.3.30/dist/lenis.min.js"></script>
<script>new Lenis({ autoRaf: true, autoToggle: true, anchors: true, allowNestedScroll: true, naiveDimensions: true, stopInertiaOnNavigate: true })</script>
</body>
</html>
