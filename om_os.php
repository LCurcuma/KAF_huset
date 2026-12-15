<?php
?>
<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="utf-8">

    <title>Om os</title>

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

<!-- Hero -->
<div class="om-os-hero d-block d-md-none">
    <img src="img/hero/om_os.png" alt="KAF Huset" class="om-os-hero__img">

    <div class="om-os-hero__content">
        <h1 class="om-os-hero__title">Om os</h1>
        <p class="om-os-hero__subtitle">Velkommen til KAF Huset</p>

        <div class="om-os-hero__divider" aria-hidden="true">
            <span class="om-os-hero__line"></span>
            <img src="img/ikoner/Heart.png" alt="" class="om-os-hero__heart">
            <span class="om-os-hero__line"></span>
        </div>
    </div>
</div>

<div class="om-os-hero d-none d-md-block">
    <img src="img/hero/om_os_desktop.png" alt="KAF Huset" class="om-os-hero__img">

    <div class="om-os-hero__content">
        <h1 class="om-os-hero__title">Om os</h1>
        <p class="om-os-hero__subtitle">Velkommen til KAF Huset</p>

        <div class="om-os-hero__divider" aria-hidden="true">
            <span class="om-os-hero__line"></span>
            <img src="img/ikoner/Heart.png" alt="" class="om-os-hero__heart">
            <span class="om-os-hero__line"></span>
        </div>
    </div>
</div>

<!-- Historien bag KAF huset -->
<div class="om-os-intro">
    <h2 class="om-os-intro__title">Historien bag KAF huset</h2>
    <p class="om-os-intro__subtitle">Livet er for kort til "hvad nu hvis".</p>
</div>

<!-- Række 1: Portræt billede + Historie -->
<div class="om-os-row om-os-row--top">
    <!-- Portræt billede -->
    <div class="om-os-portrait">
        <div class="om-os-portrait__wrap">
            <img src="img/om_os/clara.png" alt="Clara Daae – stifter af KAF Huset" class="om-os-portrait__img">
        </div>
    </div>

    <!-- Fold-ud historie -->
    <div class="om-os-story">
        <div class="om-os-story__text">
            <p>Bag KAF huset står jeg, Clara Daae – mor, foredragsholder og kaffeelsker med mod på livet.</p>
            <p>Idéen til KAF huset opstod ikke ud af ingenting, men ud af den største sorg og den vigtigste livslektie, jeg nogensinde har fået<span class="om-os-story__dots">...</span><span class="om-os-story__period">.</span></p>

            <div class="om-os-story__more" id="omOsStoryMore">
                <p>Da min far gik bort efter sygdom, blev jeg mindet om, hvor vigtigt det er at følge sine drømme, mens man kan. Han drømte om at åbne sin egen pladebutik, men fik aldrig ført drømmen ud i livet.</p>
                <p>Hans historie fik mig til at tænke: Livet er for kort til at lade frygten holde os tilbage. Derfor tog jeg springet, og i september 2026 åbnede jeg dørene til KAF huset.</p>
                <p>For mig er KAF huset mere end bare kaffe. Det skal være et hyggeligt og rummeligt sted, hvor alle kan føle sig velkomne og være præcis, som de er.</p>
            </div>
        </div>

        <button type="button" class="om-os-story__btn d-lg-none" id="omOsStoryBtn" aria-expanded="false" aria-controls="omOsStoryMore">
            <span class="om-os-story__btn-text">Læs mere om min historie</span>
            <svg class="om-os-story__arrow" aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none">
                <path d="M3.5 6L8 10.5L12.5 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
    </div>
</div>

<!-- Række 2: Billedkarrusel + Velkomstboks -->
<div class="om-os-row om-os-row--mid">
    <!-- Billedkarrusel -->
    <div class="om-os-gallery" aria-label="Billeder fra KAF Huset">
        <div class="om-os-gallery__frame">
            <div class="om-os-gallery__track" id="omOsGalleryTrack">
                <div class="om-os-gallery__slide">
                    <img src="img/om_os/butik1.png" alt="KAF Huset billede 1" class="om-os-gallery__img">
                </div>
                <div class="om-os-gallery__slide">
                    <img src="img/om_os/butik2.png" alt="KAF Huset billede 2" class="om-os-gallery__img">
                </div>
                <div class="om-os-gallery__slide">
                    <img src="img/om_os/butik3.png" alt="KAF Huset billede 3" class="om-os-gallery__img">
                </div>
                <div class="om-os-gallery__slide">
                    <img src="img/om_os/butik4.png" alt="KAF Huset billede 4" class="om-os-gallery__img">
                </div>
                <div class="om-os-gallery__slide">
                    <img src="img/om_os/butik5.png" alt="KAF Huset billede 5" class="om-os-gallery__img">
                </div>
                <div class="om-os-gallery__slide">
                    <img src="img/om_os/butik6.png" alt="KAF Huset billede 6" class="om-os-gallery__img">
                </div>
            </div>

            <button type="button" class="om-os-gallery__btn om-os-gallery__btn--prev" id="omOsPrevBtn" aria-label="Forrige billede">
                <svg width="12" height="20" viewBox="0 0 12 20" fill="none" aria-hidden="true">
                    <path d="M10 2L2 10L10 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>

            <button type="button" class="om-os-gallery__btn om-os-gallery__btn--next" id="omOsNextBtn" aria-label="Næste billede">
                <svg width="12" height="20" viewBox="0 0 12 20" fill="none" aria-hidden="true">
                    <path d="M2 2L10 10L2 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Velkomstboks -->
    <div class="om-os-welcome">
        <div class="om-os-welcome__card">
            <p class="om-os-welcome__text">
                Velkommen indenfor – jeg glæder mig til at byde dig på en kop kaffe og en god snak!
            </p>

            <div class="om-os-welcome__divider" aria-hidden="true">
                <span class="om-os-welcome__line"></span>
                <svg class="om-os-welcome__heart" width="24" height="22" viewBox="0 0 24 22" fill="none">
                    <path d="M12 20.2C12 20.2 2 13.8 2 6.8C2 3.9 4.3 1.6 7.1 1.6C9 1.6 10.8 2.6 12 4.2C13.2 2.6 15 1.6 16.9 1.6C19.7 1.6 22 3.9 22 6.8C22 13.8 12 20.2 12 20.2Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="om-os-welcome__line"></span>
            </div>
        </div>
    </div>
</div>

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

<script src="func/om-os.js" defer></script>
<script src="https://unpkg.com/lenis@1.3.30/dist/lenis.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>new Lenis({ autoRaf: true, autoToggle: true, anchors: true, allowNestedScroll: true, naiveDimensions: true, stopInertiaOnNavigate: true })</script>
</body>
</html>
