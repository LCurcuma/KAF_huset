<?php
$titel = htmlspecialchars($kort['titel'] ?? '', ENT_QUOTES, 'UTF-8');
$pris = htmlspecialchars($kort['pris'] ?? '', ENT_QUOTES, 'UTF-8');
$tekst = htmlspecialchars($kort['tekst'] ?? '', ENT_QUOTES, 'UTF-8');
$billede = htmlspecialchars($kort['billede'] ?? '', ENT_QUOTES, 'UTF-8');
$visMaanedens = !empty($kort['maanedens_kage']) || !empty($kort['maanedens_kaffe']);
$badgeTekst = !empty($kort['maanedens_kaffe']) ? 'Månedens<br>kaffe' : 'Månedens<br>kage';
$kortIndex = isset($index) ? (int) $index : 0;
$popupSource = htmlspecialchars($popupSource ?? 'default', ENT_QUOTES, 'UTF-8');
?>

<article class="produkt-kort-desktop" data-index="<?= $kortIndex ?>">
    <?php if ($visMaanedens): ?>
        <span class="produkt-kort-desktop__badge"><?= $badgeTekst ?></span>
    <?php endif; ?>

    <div class="produkt-kort-desktop__img-wrap">
        <img
            src="<?= $billede ?>"
            alt="<?= $titel ?>"
            class="produkt-kort-desktop__img"
        >
    </div>

    <h2 class="produkt-kort-desktop__title"><?= $titel ?></h2>
    <p class="produkt-kort-desktop__text"><?= $tekst ?></p>
    <span class="produkt-kort-desktop__price"><?= $pris ?></span>
    <button type="button" class="produkt-kort-desktop__btn" data-popup-open data-popup-source="<?= $popupSource ?>" data-index="<?= $kortIndex ?>">Mere</button>
</article>
