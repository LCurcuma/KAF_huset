<article class="review-card" aria-label="Anmeldelse fra <?= htmlspecialchars($anmeldelse['navn'], ENT_QUOTES, 'UTF-8') ?>">
    <img src="img/anmeldelse.png" class="review-card__paper" alt="">
    <div class="review-card__content">
        <h3><?= htmlspecialchars($anmeldelse['titel'], ENT_QUOTES, 'UTF-8') ?></h3>
        <p><?= htmlspecialchars($anmeldelse['tekst'], ENT_QUOTES, 'UTF-8') ?></p>
        <p class="review-card__author">- <?= htmlspecialchars($anmeldelse['navn'], ENT_QUOTES, 'UTF-8') ?></p>
    </div>
</article>
