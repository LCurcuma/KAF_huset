<?php
$titel = htmlspecialchars($kort['titel'] ?? '', ENT_QUOTES, 'UTF-8');
$pris = htmlspecialchars($kort['pris'] ?? '', ENT_QUOTES, 'UTF-8');
$tekst = htmlspecialchars($kort['tekst'] ?? '', ENT_QUOTES, 'UTF-8');
$billede = htmlspecialchars($kort['billede'] ?? '', ENT_QUOTES, 'UTF-8');
$visMaanedens = !empty($kort['maanedens_kage']);
$kortIndex = isset($index) ? (int) $index : 0;
$popupSource = htmlspecialchars($popupSource ?? 'default', ENT_QUOTES, 'UTF-8');

$erMaanedensKage = !empty($kort['maanedens_kage']);
$erMaanedensKaffe = !empty($kort['maanedens_kaffe']);
$visMaanedens = $erMaanedensKage || $erMaanedensKaffe;
$badgeTekst = $erMaanedensKaffe ? 'Månedens<br>kaffe' : 'Månedens<br>kage';
?>

<article class="produkt-kort" data-index="<?= $kortIndex ?>">
    <div class="produkt-kort__img-wrap">
        <img
            src="<?= $billede ?>"
            alt="<?= $titel ?>"
            class="produkt-kort__img"
        >
    </div>

    <div class="produkt-kort__content">
        <div class="produkt-kort__header">
            <h2 class="produkt-kort__title"><?= $titel ?></h2>
            <span class="produkt-kort__price"><?= $pris ?></span>
        </div>
        <p class="produkt-kort__text"><?= $tekst ?></p>
        <button type="button" class="produkt-kort__btn" data-popup-open data-popup-source="<?= $popupSource ?>" data-index="<?= $kortIndex ?>">Mere</button>
    </div>

    <?php if ($visMaanedens): ?>
        <span class="produkt-kort__badge"><?= $badgeTekst ?></span>
    <?php endif; ?>
</article>
