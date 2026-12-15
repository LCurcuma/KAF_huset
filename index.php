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
    
    <title>KAF Huset</title>
    
    <meta name="robots" content="All">
    <meta name="author" content="Udgiver">
    <meta name="copyright" content="Information om copyright">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="css/styles.css?v=<?= filemtime(__DIR__ . '/css/styles.css') ?>" rel="stylesheet" type="text/css">
    
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="stylesheet" href="https://unpkg.com/lenis@1.3.30/dist/lenis.css">
</head>

<body class="body">
<?php include('components/navbar.php');?>
<img src="img/hero/forside.png" class="hero_img d-block d-md-none"/>
<img src="img/hero/forside_desktop.png" class="hero_img d-none d-md-block"/>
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
        <div id="eventsCarousel" class="d-xl-none carousel slide events-carousel" aria-label="Events" data-bs-touch="true">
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

        <div id="eventsDesktopCards" class="d-none d-xl-grid home-card-grid" aria-label="Events">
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
        <div id="kaffeCarousel" class="d-xl-none carousel slide events-carousel" aria-label="Kaffe" data-bs-touch="true">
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

        <div id="kaffeDesktopCards" class="d-none d-xl-grid home-card-grid" aria-label="Kaffe">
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
        <div id="kageCarousel" class="d-xl-none carousel slide events-carousel" aria-label="Kage" data-bs-touch="true">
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

        <div id="kageDesktopCards" class="d-none d-xl-grid home-card-grid" aria-label="Kage">
            <?php foreach ($kage as $index => $kort): ?>
                <?php include __DIR__ . '/components/card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</section>

<?php
$anmeldelser = [
    ['titel' => 'Et virkelig hyggeligt sted!', 'tekst' => 'Jeg elsker stemningen hos KAF. Det er altid rart at komme ind, nyde en god kop kaffe og slappe lidt af.', 'navn' => 'Emma'],
    ['titel' => 'Den bedste kaffe i byen', 'tekst' => 'Altid god kaffe, lækre kager og et smilende personale. Jeg glæder mig allerede til mit næste besøg.', 'navn' => 'Sofie'],
    ['titel' => 'Et skønt sted at mødes', 'tekst' => 'Vi havde en rigtig dejlig eftermiddag hos KAF. Her er hyggeligt, roligt og plads til gode samtaler.', 'navn' => 'Maja'],
    ['titel' => 'Varm anbefaling herfra', 'tekst' => 'Både kaffen og kagen var virkelig god. Man føler sig velkommen fra det øjeblik, man træder ind.', 'navn' => 'Laura'],
    ['titel' => 'Min nye yndlingscafé', 'tekst' => 'Dejlig atmosfære og lækker kaffe. KAF er blevet mit faste sted, når jeg trænger til en lille pause.', 'navn' => 'Freja'],
];
?>
<section class="events-section mx-lg-5 reviews-section" aria-labelledby="reviews-title">
    <div class="reviews-section__heading">
        <h2 id="reviews-title">Kundeanmeldelser</h2>
        <p>Hvad siger vores gæster?</p>
    </div>
    <div class="reviews-carousel" data-reviews-carousel aria-label="Kundeanmeldelser">
        <div class="reviews-carousel__track">
            <?php foreach ($anmeldelser as $anmeldelse): ?>
                <div class="reviews-carousel__slide">
                    <?php include __DIR__ . '/components/anmeldelse.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="reviews-carousel__indicators" aria-label="Vælg anmeldelse"></div>
    </div>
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

<!-- Kontakt os -->
<div class="om-os-contact">
    <div class="om-os-contact__inner">
        <div class="om-os-contact__intro">
            <h2 class="om-os-contact__title">Skriv til os!</h2>
            <p class="om-os-contact__subtitle">
                Send os gerne en besked via kontaktformularen eller på claradaae@gmail.com.
            </p>
        </div>

        <form class="om-os-contact__form" id="omOsContactForm">
            <div class="om-os-contact__row">
                <input type="text" name="navn" class="om-os-contact__input" placeholder="Dit navn" aria-label="Navn" required>
                <input type="email" name="email" class="om-os-contact__input" placeholder="E-mail" aria-label="Email" required>
            </div>

            <textarea name="besked" class="om-os-contact__textarea" placeholder="Din besked her." aria-label="Skriv besked her" required></textarea>

            <div class="om-os-contact__actions">
                <button type="submit" class="om-os-contact__btn">SEND</button>
            </div>
        </form>
    </div>
</div>

<!-- Pop-up ved afsendt besked -->
<div class="om-os-popup" id="omOsContactPopup" role="dialog" aria-modal="true" aria-labelledby="omOsPopupTitle" hidden>
    <div class="om-os-popup__box">
        <h3 class="om-os-popup__title" id="omOsPopupTitle">Tak for din besked!</h3>
        <p class="om-os-popup__text">
            Din besked er sendt med succes. Jeg vender tilbage til dig hurtigst muligt.
        </p>
        <button type="button" class="om-os-popup__close" id="omOsPopupCloseBtn">Luk</button>
    </div>
</div>

<?php include __DIR__ . '/components/footer.php';?>
<script>
    window.POPUP_ITEMS = <?= json_encode($eventsPopup, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    window.POPUP_ITEMS_EVENTS = window.POPUP_ITEMS;
    window.POPUP_ITEMS_KAFFE = <?= json_encode($kaffePopup, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    window.POPUP_ITEMS_KAGE = <?= json_encode($kagePopup, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
</script>
<script src="func/kage-kaffe-popup.js"></script>
<script src="func/home-popups.js"></script>
<script src="func/reviews-carousel.js" defer></script>
<script src="https://unpkg.com/lenis@1.3.30/dist/lenis.min.js"></script>
<script>new Lenis({ autoRaf: true, autoToggle: true, anchors: true, allowNestedScroll: true, naiveDimensions: true, stopInertiaOnNavigate: true })</script>
<script src="func/om-os.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
