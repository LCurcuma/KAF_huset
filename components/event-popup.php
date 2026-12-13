<?php
$eventPopupData = isset($eventPopupData) && is_array($eventPopupData) ? $eventPopupData : [];
$eventPopupTitle = htmlspecialchars($eventPopupData['titel'] ?? '', ENT_QUOTES, 'UTF-8');
$eventPopupDate = htmlspecialchars($eventPopupData['pris'] ?? '', ENT_QUOTES, 'UTF-8');
$eventPopupImage = htmlspecialchars($eventPopupData['billede'] ?? '', ENT_QUOTES, 'UTF-8');
$eventPopupText = $eventPopupData['tekst'] ?? [];
if (!is_array($eventPopupText)) {
    $eventPopupText = [$eventPopupText];
}
?>
<div class="home-popup" id="eventPopup" role="dialog" aria-modal="true" aria-labelledby="eventPopupTitle" aria-hidden="true">
    <div class="home-popup__backdrop" data-home-popup-close></div>
    <section class="event-popup__dialog">
        <button type="button" class="home-popup__close event-popup__close" data-home-popup-close aria-label="Luk eventvindue">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
        <img class="event-popup__image" src="<?= $eventPopupImage ?>" alt="<?= $eventPopupTitle ?>">
        <div class="event-popup__content">
            <div class="event-popup__heading">
                <h2 id="eventPopupTitle"><?= $eventPopupTitle ?></h2>
                <span><?= $eventPopupDate ?></span>
            </div>
            <div class="event-popup__text">
                <?php foreach ($eventPopupText as $paragraph): ?>
                    <?php if (is_string($paragraph) && trim($paragraph) !== ''): ?>
                        <p><?= htmlspecialchars($paragraph, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            <form class="home-popup__form">
                <label class="visually-hidden" for="event-name">Fuldt navn</label>
                <input class="home-popup__input" id="event-name" type="text" placeholder="Fuldt navn" autocomplete="name" required>
                <label class="visually-hidden" for="event-email">Email</label>
                <input class="home-popup__input" id="event-email" type="email" placeholder="Email" autocomplete="email" required>
                <label class="visually-hidden" for="event-phone">Telefon</label>
                <input class="home-popup__input" id="event-phone" type="tel" placeholder="Telefon" autocomplete="tel" required>
                <label class="visually-hidden" for="event-people">Antal personer</label>
                <input class="home-popup__input" id="event-people" type="number" min="1" placeholder="Antal af personer" required>
                <button class="home-popup__submit" type="button" onclick="alert('funktion kommer snart')">Registrer</button>
            </form>
        </div>
    </section>
</div>
