<?php
/**
 * @var db $db
 */

require "settings/init.php";

$jsonPath = __DIR__ . '/data/forside.json';
$events = [];

if (file_exists($jsonPath)) {
    $decodedEvents = json_decode(file_get_contents($jsonPath), true);
    if (is_array($decodedEvents)) {
        $events = array_slice($decodedEvents, 0, 3);
    }
}

$jsonPath2 = __DIR__ . '/data/popup-forside.json';
$eventsPopup = [];

if (file_exists($jsonPath2)) {
    $decodedEventsPopup = json_decode(file_get_contents($jsonPath2), true);
    if (is_array($decodedEventsPopup)) {
        $eventsPopup = array_slice($decodedEventsPopup, 0, 3);
    }
}

$jsonPathKaffe = __DIR__ . '/data/kaffe.json';
$kaffe = [];

if (file_exists($jsonPathKaffe)) {
    $decodedKaffe = json_decode(file_get_contents($jsonPathKaffe), true);
    if (is_array($decodedKaffe)) {
        $kaffe = array_slice($decodedKaffe, 0, 3);
    }
}

$jsonPathKaffePopup = __DIR__ . '/data/popup-kaffe.json';
$kaffePopup = [];

if (file_exists($jsonPathKaffePopup)) {
    $decodedKaffePopup = json_decode(file_get_contents($jsonPathKaffePopup), true);
    if (is_array($decodedKaffePopup)) {
        $kaffePopup = array_slice($decodedKaffePopup, 0, 3);
    }
}

$jsonPathKage = __DIR__ . '/data/kage.json';
$kage = [];

if (file_exists($jsonPathKage)) {
    $decodedKage = json_decode(file_get_contents($jsonPathKage), true);
    if (is_array($decodedKage)) {
        $kage = array_slice($decodedKage, 0, 3);
    }
}

$jsonPathKagePopup = __DIR__ . '/data/popup-kage.json';
$kagePopup = [];

if (file_exists($jsonPathKagePopup)) {
    $decodedKagePopup = json_decode(file_get_contents($jsonPathKagePopup), true);
    if (is_array($decodedKagePopup)) {
        $kagePopup = array_slice($decodedKagePopup, 0, 3);
    }
}
?>
<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="utf-8">
    
    <title>Sigende titel</title>
    
    <meta name="robots" content="All">
    <meta name="author" content="Udgiver">
    <meta name="copyright" content="Information om copyright">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="css/styles.css?v=<?= filemtime(__DIR__ . '/css/styles.css') ?>" rel="stylesheet" type="text/css">
    
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body class="body">
<?php include('components/navbar.php');?>
<img src="img/hero/forside.png" class="hero_img"/>
<div class="d-flex flex-column gap-5 hero_div">
    <div>
        <h1 class="h1_mobile">Velkommen til <br/>KAF Huset</h1>
        <h1 class="h1_desktop">Velkommen til KAF Huset</h1>
        <p class="hero_text">Et hyggeligt sted at mødes</p>
    </div>
    <div class="d-flex flex-row gap-3">
        <button type="button" class="buy_button" data-event-popup-open>Køb billet</button>
        <button type="button" class="buy_button" data-booking-popup-open>Book bord</button>
    </div>
</div>

<section class="events-section mx-lg-5" aria-labelledby="events-title">
    <h2 class="events-section__title" id="events-title">Events</h2>

    <?php $popupSource = 'events'; ?>
    <?php if ($events): ?>
        <div id="eventsCarousel" class="d-lg-none carousel slide events-carousel" aria-label="Events" data-bs-touch="true">
            <div class="carousel-inner">
                <?php foreach ($events as $index => $kort): ?>
                    <div class="carousel-item<?= $index === 0 ? ' active' : '' ?>" role="group" aria-roledescription="slide" aria-label="<?= $index + 1 ?> af <?= count($events) ?>">
                        <?php include __DIR__ . '/components/card.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (count($events) > 1): ?>
                <div class="carousel-indicators events-carousel__indicators">
                    <?php foreach ($events as $index => $kort): ?>
                        <button
                            type="button"
                            data-bs-target="#eventsCarousel"
                            data-bs-slide-to="<?= $index ?>"
                            class="<?= $index === 0 ? 'active' : '' ?>"
                            aria-current="<?= $index === 0 ? 'true' : 'false' ?>"
                            aria-label="Vis event <?= $index + 1 ?>"
                        ></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div id="eventsDesktopCards" class="d-none d-lg-flex flex-row align-items-center justify-content-between gap-4" aria-label="Events">
                <?php foreach ($events as $index => $kort): ?>
            <?php include __DIR__ . '/components/card.php'; ?>
                <?php endforeach; ?>
        </div>
    <?php endif; ?>

</section>

<section class="events-section mx-lg-5" aria-labelledby="kaffe-title">
    <h2 class="kaffe-section__title" id="kaffe-title">Kaffe</h2>

    <?php $popupSource = 'kaffe'; ?>
    <?php if ($kaffe): ?>
        <div id="kaffeCarousel" class="d-lg-none carousel slide events-carousel" aria-label="Kaffe" data-bs-touch="true">
            <div class="carousel-inner">
                <?php foreach ($kaffe as $index => $kort): ?>
                    <div class="carousel-item<?= $index === 0 ? ' active' : '' ?>" role="group" aria-roledescription="slide" aria-label="<?= $index + 1 ?> af <?= count($kaffe) ?>">
                        <?php include __DIR__ . '/components/card.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (count($kaffe) > 1): ?>
                <div class="carousel-indicators events-carousel__indicators">
                    <?php foreach ($kaffe as $index => $kort): ?>
                        <button
                                type="button"
                                data-bs-target="#kaffeCarousel"
                                data-bs-slide-to="<?= $index ?>"
                                class="<?= $index === 0 ? 'active' : '' ?>"
                                aria-current="<?= $index === 0 ? 'true' : 'false' ?>"
                                aria-label="Vis kaffe <?= $index + 1 ?>"
                        ></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div id="kaffeDesktopCards" class="d-none d-lg-flex flex-row align-items-center justify-content-between gap-4" aria-label="Kaffe">
            <?php foreach ($kaffe as $index => $kort): ?>
                <?php include __DIR__ . '/components/card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</section>

<section class="events-section mx-lg-5" aria-labelledby="kage-title">
    <h2 class="kaffe-section__title" id="kage-title">Kage</h2>

    <?php $popupSource = 'kage'; ?>
    <?php if ($kage): ?>
        <div id="kageCarousel" class="d-lg-none carousel slide events-carousel" aria-label="Kage" data-bs-touch="true">
            <div class="carousel-inner">
                <?php foreach ($kage as $index => $kort): ?>
                    <div class="carousel-item<?= $index === 0 ? ' active' : '' ?>" role="group" aria-roledescription="slide" aria-label="<?= $index + 1 ?> af <?= count($kage) ?>">
                        <?php include __DIR__ . '/components/card.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (count($kage) > 1): ?>
                <div class="carousel-indicators events-carousel__indicators">
                    <?php foreach ($kage as $index => $kort): ?>
                        <button
                                type="button"
                                data-bs-target="#kageCarousel"
                                data-bs-slide-to="<?= $index ?>"
                                class="<?= $index === 0 ? 'active' : '' ?>"
                                aria-current="<?= $index === 0 ? 'true' : 'false' ?>"
                                aria-label="Vis kage <?= $index + 1 ?>"
                        ></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div id="kageDesktopCards" class="d-none d-lg-flex flex-row align-items-center justify-content-between gap-4" aria-label="Kage">
            <?php foreach ($kage as $index => $kort): ?>
                <?php include __DIR__ . '/components/card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</section>

<?php
$popupData = $eventsPopup[0] ?? $kaffePopup[0] ?? $kagePopup[0] ?? [];
if ($popupData) {
    include __DIR__ . '/components/popup.php';
}
unset($popupData);
?>

<?php
$eventPopupData = $eventsPopup[0] ?? [];
if ($eventPopupData) {
    include __DIR__ . '/components/event-popup.php';
}
unset($eventPopupData);
include __DIR__ . '/components/booking-popup.php';
?>

<?php include __DIR__ . '/components/footer.php';?>

<script>
    window.POPUP_ITEMS = <?= json_encode($eventsPopup, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    window.POPUP_ITEMS_EVENTS = window.POPUP_ITEMS;
    window.POPUP_ITEMS_KAFFE = <?= json_encode($kaffePopup, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    window.POPUP_ITEMS_KAGE = <?= json_encode($kagePopup, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
</script>
<script src="func/kage-kaffe-popup.js"></script>
<script src="func/home-popups.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
