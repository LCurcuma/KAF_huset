<?php
$footer   = 'img/image 5 (2).png';
$logoPath = 'img/logo/logo_lys.png';
$iconPath   = 'img/ikoner/';
$fbIcon     = $iconPath . 'facebook.png';
$igIcon     = $iconPath . 'instagram.png';
$tiktokIcon = $iconPath . 'tiktok.png';
?>

<footer class="kaf-footer">
    <img src="<?= htmlspecialchars($footer, ENT_QUOTES, 'UTF-8') ?>"
         alt="KAF footer"
         class="kaf-footer__img">

    <div class="kaf-footer__content">
        <div class="kaf-footer__info">
            <a href="/index.php" class="kaf-footer__logo-link" aria-label="KAF forside">
                <img src="<?= htmlspecialchars($logoPath, ENT_QUOTES, 'UTF-8') ?>" alt="KAF" class="kaf-footer__logo">
            </a>

            <p class="kaf-footer__company">Kaf Huset ApS</p>

            <div class="kaf-footer__contact">
                <a href="mailto:Claradaae@gmail.com">Claradaae@gmail.com</a>
                <a href="tel:+4593808830">93 80 88 30</a>
            </div>

            <address class="kaf-footer__address">
                Jernbanegade 17A, st.,<br>
                4800 Nykøbing F
            </address>

            <p class="kaf-footer__cvr">CVR-nummer: 46771117</p>
        </div>

        <div class="kaf-footer__hours" aria-label="Åbningstider">
            <h2 class="kaf-footer__heading">Åbningstider</h2>

            <dl class="kaf-footer__hours-list">
                <div class="kaf-footer__hours-row">
                    <dt>Man-tor</dt>
                    <span class="kaf-footer__dots" aria-hidden="true"></span>
                    <dd>10:00 - 17:30</dd>
                </div>

                <div class="kaf-footer__hours-row">
                    <dt>Fre</dt>
                    <span class="kaf-footer__dots" aria-hidden="true"></span>
                    <dd>10:00 - 18:00</dd>
                </div>

                <div class="kaf-footer__hours-row">
                    <dt>Lør-søn</dt>
                    <span class="kaf-footer__dots" aria-hidden="true"></span>
                    <dd>10:00 - 15:00</dd>
                </div>
            </dl>
        </div>

        <div class="kaf-footer__right">
            <nav class="kaf-footer__nav" aria-label="Footer navigation">
                <a href="/index.php">Forside</a>
                <a href="/kaffe.php">Kaffe</a>
                <a href="/kage.php">Kage</a>
                <a href="/om_os.php">Om os</a>
            </nav>

            <nav class="kaf-footer__social" aria-label="Sociale medier">
                <a href="https://www.facebook.com/profile.php?id=61595494290360" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                    <img src="<?= htmlspecialchars($fbIcon, ENT_QUOTES, 'UTF-8') ?>" alt="" class="kaf-footer__social-icon">
                </a>
                <a href="https://www.instagram.com/kafhuset/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                    <img src="<?= htmlspecialchars($igIcon, ENT_QUOTES, 'UTF-8') ?>" alt="" class="kaf-footer__social-icon">
                </a>
                <a href="https://www.tiktok.com/@kaf.huset" target="_blank" rel="noopener noreferrer" aria-label="TikTok">
                    <img src="<?= htmlspecialchars($tiktokIcon, ENT_QUOTES, 'UTF-8') ?>" alt="" class="kaf-footer__social-icon">
                </a>
            </nav>
        </div>
    </div>
</footer>