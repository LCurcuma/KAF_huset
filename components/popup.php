<?php
// Kan udfyldes fra siden (f.eks. fra popup-kage.json eller popup-kaffe.json) og/eller opdateres med JS
$popup = isset($popupData) && is_array($popupData) ? $popupData : [];

$popupIndex = isset($popup['index']) ? (int) $popup['index'] : 0;
$popupTitel = htmlspecialchars($popup['titel'] ?? '', ENT_QUOTES, 'UTF-8');
$popupPris = htmlspecialchars($popup['pris'] ?? '', ENT_QUOTES, 'UTF-8');
$popupBillede = htmlspecialchars($popup['billede'] ?? '', ENT_QUOTES, 'UTF-8');

// Understøtter enten en samlet tekst eller flere afsnit (f.eks. array af afsnit fra JSON)
$popupTekst = $popup['tekst'] ?? '';
$popupAfsnit = [];
if (is_array($popupTekst)) {
    foreach ($popupTekst as $afsnit) {
        if (is_string($afsnit) && trim($afsnit) !== '') {
            $popupAfsnit[] = htmlspecialchars($afsnit, ENT_QUOTES, 'UTF-8');
        }
    }
} elseif (is_string($popupTekst) && trim($popupTekst) !== '') {
    $popupAfsnit[] = htmlspecialchars($popupTekst, ENT_QUOTES, 'UTF-8');
}

$basisPlaceholder = $popup['antal_placeholder'] ?? 'Antal af produkt';
$aktivPlaceholder = $popupTitel !== ''
    ? 'Antal af ' . htmlspecialchars_decode($popupTitel, ENT_QUOTES)
    : $basisPlaceholder;
$aktivPlaceholderAttr = htmlspecialchars($aktivPlaceholder, ENT_QUOTES, 'UTF-8');
$basisPlaceholderAttr = htmlspecialchars($basisPlaceholder, ENT_QUOTES, 'UTF-8');
?>

<div class="produkt-popup" id="produktPopup" role="dialog" aria-modal="true" aria-labelledby="produktPopupTitle" aria-hidden="true" data-index="<?= $popupIndex ?>">

    <div class="produkt-popup__backdrop" data-popup-close></div>

    <div class="produkt-popup__dialog"><button type="button" class="produkt-popup__close" id="produktPopupClose" aria-label="Luk popup" data-popup-close>
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>

        <div class="produkt-popup__img-wrap">
            <img
                src="<?= $popupBillede ?>"
                alt="<?= $popupTitel ?>"
                class="produkt-popup__img"
                id="produktPopupImg">
        </div>

        <div class="produkt-popup__body">
            <div class="produkt-popup__header">
                <h2 class="produkt-popup__title" id="produktPopupTitle"><?= $popupTitel ?></h2>
                <span class="produkt-popup__price" id="produktPopupPrice"><?= $popupPris ?></span>
            </div>

            <div class="produkt-popup__text" id="produktPopupText">
                <?php foreach ($popupAfsnit as $afsnit): ?>
                    <p><?= $afsnit ?></p>
                <?php endforeach; ?>
            </div>

            <form class="produkt-popup__form" id="produktPopupForm">
                <label for="produktPopupAntal" class="visually-hidden">
                    <?= $aktivPlaceholderAttr ?>
                </label>
                <input type="number" min="1" max="99" step="1" value="1" required class="produkt-popup__input" id="produktPopupAntal" name="antal" placeholder="<?= $aktivPlaceholderAttr ?>" data-base-placeholder="<?= $basisPlaceholderAttr ?>">

                <button type="submit" class="produkt-popup__submit" id="produktPopupSubmit">
                    Tilføj til kurv
                </button>
                <p class="produkt-popup__status" id="produktPopupStatus" role="status" aria-live="polite"></p>
            </form>
        </div>
    </div>
</div>
