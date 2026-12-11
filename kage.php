<?php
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

    <link href="css/styles.css" rel="stylesheet" type="text/css">

    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body class="body">
<?php include('components/navbar.php');?>

<!-- Hero -->
<div class="kage-hero">
    <img src="img/hero/kage.png" alt="Kage" class="kage-hero-img">
    <h1>Kage</h1>
</div>

<!-- Søgefelt -->
<div class="kage-search">
    <label for="kage-search-input" class="visually-hidden">Søg efter kage</label>
    <div class="kage-search__box">
        <i class="bi bi-search kage-search__icon" aria-hidden="true"></i>
        <input id="kage-search-input" type="search" class="kage-search__input" placeholder="Søg" autocomplete="off">
    </div>
</div>

<!-- Produktkort -->
<?php
$jsonPath = __DIR__ . '/data/kage.json';
$kager = [];

if (file_exists($jsonPath)) {
    $jsonData = file_get_contents($jsonPath);
    $decoded = json_decode($jsonData, true);
    if (is_array($decoded)) {
        $kager = $decoded;
    }
}
?>

<section class="kage-cards" aria-label="Udvalg af kager">
    <?php foreach ($kager as $index => $kage): ?>
        <article class="kage-card" data-index="<?= (int) $index ?>">
            <div class="kage-card__img-wrap">
                <img
                        src="<?= htmlspecialchars($kage['billede'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($kage['titel'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        class="kage-card__img"
                >
            </div>
            <div class="kage-card__content">
                <div class="kage-card__header">
                    <h2 class="kage-card__title"><?= htmlspecialchars($kage['titel'] ?? '', ENT_QUOTES, 'UTF-8') ?></h2>
                    <span class="kage-card__price"><?= htmlspecialchars($kage['pris'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <p class="kage-card__text"><?= htmlspecialchars($kage['tekst'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                <button type="button" class="kage-card__btn">Mere</button>
            </div>

            <?php if (!empty($kage['maanedens_kage'])): ?>
                <span class="kage-card__badge">Månedens<br>kage</span>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</section>

<?php include __DIR__ . '/components/footer.php';?>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

