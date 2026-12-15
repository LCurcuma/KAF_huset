<?php
$jsonPath = __DIR__ . '/data/kaffe.json';
$kaffe = [];

if (file_exists($jsonPath)) {
    $jsonData = file_get_contents($jsonPath);
    $decoded = json_decode($jsonData, true);
    if (is_array($decoded)) {
        $kaffe = $decoded;
    }
}

$popupJsonPath = __DIR__ . '/data/popup-kaffe.json';
$popupItems = [];

if (file_exists($popupJsonPath)) {
    $popupRaw = file_get_contents($popupJsonPath);
    $popupDecoded = json_decode($popupRaw, true);
    if (is_array($popupDecoded)) {
        $popupItems = $popupDecoded;
    }
}
?>
<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="utf-8">

    <title>Kaffe</title>

    <meta name="robots" content="All">
    <meta name="author" content="Udgiver">
    <meta name="copyright" content="Information om copyright">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="css/styles.css?v=<?= filemtime(__DIR__ . '/css/styles.css') ?>" rel="stylesheet" type="text/css">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>

<body class="body">
<?php include('components/navbar.php');?>
<?php $popupSource = 'kaffe'; ?>

<div class="d-none d-md-block kage-hero">
    <img src="img/hero/kaffe_desktop.png" alt="Kaffe" class="kage-hero-img">
    <h1>Kaffe</h1>
</div>

<div class="d-block d-md-none kage-hero">
    <img src="img/hero/kaffe.png" alt="Kaffe" class="kage-hero-img">
    <h1>Kaffe</h1>
</div>

<!--
<section class="coffee-hero d-block d-md-none" aria-label="Kaffe">
    <img src="img/hero/kaffe.png" class="hero_img" alt="Kaffekop med latte art">
    <div class="d-flex flex-column gap-5 hero_div">
       <div>
            <h1 class="h1_mobile">Kaffe</h1>
            <h1 class="h1_desktop">Kaffe</h1>
        </div>
    </div>
</section>

<section class="coffee-hero d-none d-md-block" aria-label="Kaffe">
    <img src="img/hero/kaffe_desktop.png" class="hero_img" alt="Kaffekop med latte art">
    <div class="d-flex flex-column gap-5 hero_div">
        <div>
             <h1 class="h1_mobile">Kaffe</h1>
             <h1 class="h1_desktop">Kaffe</h1>
         </div>
    </div>
</section>
-->

<!-- intro-kage -->
<div class="kage-intro">
    <p class="kage-intro__text">
        Tag en pause fra hverdagen med en god kop kaffe.<br> Hos KAF Huset finder du alt fra klassiske kaffefavoritter til cremede specialiteter – brygget med kærlighed og serveret med hygge i hver eneste kop.    </p>
    <div class="kage-intro__heart" aria-hidden="true">♡</div>
</div>

<!-- Søgefelt -->
<div class="kage-search">
    <label for="kage-search-input" class="visually-hidden">Søg efter kaffe</label>
    <div class="kage-search__box">
        <i class="bi bi-search kage-search__icon" aria-hidden="true"></i>
        <input id="kage-search-input" type="search" class="kage-search__input" placeholder="Søg" autocomplete="off">
    </div>
</div>

<!-- Mobil kort -->
<section class="kage-cards d-lg-none" aria-label="Udvalg af kaffe">
    <?php foreach ($kaffe as $index => $kort): ?>
        <?php include __DIR__ . '/components/card.php'; ?>
    <?php endforeach; ?>
</section>

<!-- Desktop kort -->
<section class="produkt-grid d-none d-lg-grid" aria-label="Udvalg af kaffe på desktop">
    <?php foreach ($kaffe as $index => $kort): ?>
        <?php include __DIR__ . '/components/card-desktop.php'; ?>
    <?php endforeach; ?>
</section>

<?php include __DIR__ . '/components/popup.php'; ?>

<?php include __DIR__ . '/components/footer.php';?>

<script>
    window.POPUP_ITEMS = <?= json_encode($popupItems, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    window.POPUP_ITEMS_KAFFE = window.POPUP_ITEMS;
</script>
<script src="func/kage-kaffe-popup.js"></script>
<script src="func/product-search.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/lenis@1.3.30/dist/lenis.min.js"></script>
<script>new Lenis({ autoRaf: true, autoToggle: true, anchors: true, allowNestedScroll: true, naiveDimensions: true, stopInertiaOnNavigate: true })</script>
</body>
</html>

