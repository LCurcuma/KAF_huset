<!--popup til book bord-->
<div class="home-popup" id="bookingPopup" role="dialog" aria-modal="true" aria-labelledby="bookingPopupTitle" aria-hidden="true">
    <!--hvis trykke på data-home-popup-close, så popup lukkes-->
    <div class="home-popup__backdrop" data-home-popup-close></div>
    <section class="booking-popup__dialog">
        <!--Luk knap-->
        <button type="button" class="home-popup__close booking-popup__close" data-home-popup-close aria-label="Luk bordbestilling">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
        <div class="booking-popup__content">
            <h2 id="bookingPopupTitle">Book bord</h2>
            <p>Vil du gerne tage dine venner med på café for at opleve en hyggelig aften eller fejre fødselsdag? Så book gerne et bord.</p>
            <form class="home-popup__form">
                <label class="visually-hidden" for="booking-name">Fuldt navn</label>
                <input class="home-popup__input" id="booking-name" type="text" placeholder="Fuldt navn" autocomplete="name" required>
                <label class="visually-hidden" for="booking-email">Email</label>
                <input class="home-popup__input" id="booking-email" type="email" placeholder="Email" autocomplete="email" required>
                <label class="visually-hidden" for="booking-phone">Telefon</label>
                <input class="home-popup__input" id="booking-phone" type="tel" placeholder="Telefon" autocomplete="tel" required>
                <label class="visually-hidden" for="booking-people">Antal personer</label>
                <input class="home-popup__input" id="booking-people" type="number" min="1" placeholder="Antal af personer" required>
                <div class="home-popup__date-time">
                    <label class="visually-hidden" for="booking-date">Dato</label>
                    <input class="home-popup__input" id="booking-date" type="date" aria-label="Dato" required>
                    <label class="visually-hidden" for="booking-time">Tid</label>
                    <input class="home-popup__input" id="booking-time" type="time" aria-label="Tid" required>
                </div>
                <button class="home-popup__submit" type="button" onclick="alert('funktion kommer snart')">Book</button>
            </form>
        </div>
    </section>
</div>
