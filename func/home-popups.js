document.addEventListener('DOMContentLoaded', () => {
    const eventPopup = document.getElementById('eventPopup');
    const bookingPopup = document.getElementById('bookingPopup');
    const popups = [eventPopup, bookingPopup].filter(Boolean);
    const eventItems = Array.isArray(window.POPUP_ITEMS_EVENTS)
        ? window.POPUP_ITEMS_EVENTS
        : (Array.isArray(window.POPUP_ITEMS) ? window.POPUP_ITEMS : []);

    function openPopup(popup) {
        if (!popup) return;
        popup.classList.add('is-open');
        popup.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closePopup(popup) {
        if (!popup) return;
        popup.classList.remove('is-open');
        popup.setAttribute('aria-hidden', 'true');
        if (!popups.some((item) => item.classList.contains('is-open'))) {
            document.body.style.overflow = '';
        }
    }

    function openEventPopup(index) {
        if (!eventPopup) return;
        const eventItem = eventItems[index] || eventItems[0] || {};
        const image = eventPopup.querySelector('.event-popup__image');
        const title = eventPopup.querySelector('#eventPopupTitle');
        const date = eventPopup.querySelector('.event-popup__heading span');
        const text = eventPopup.querySelector('.event-popup__text');
        const paragraphs = Array.isArray(eventItem.tekst) ? eventItem.tekst : [eventItem.tekst];

        if (image) {
            image.src = eventItem.billede || '';
            image.alt = eventItem.titel || '';
        }
        if (title) title.textContent = eventItem.titel || '';
        if (date) date.textContent = eventItem.pris || '';
        if (text) {
            text.replaceChildren();
            paragraphs.filter((paragraph) => typeof paragraph === 'string' && paragraph.trim())
                .forEach((paragraph) => {
                    const element = document.createElement('p');
                    element.textContent = paragraph;
                    text.appendChild(element);
                });
        }
        openPopup(eventPopup);
    }

    document.addEventListener('click', (event) => {
        const eventCardButton = event.target.closest('[data-popup-open][data-popup-source="events"]');
        if (eventCardButton) {
            const index = Number.parseInt(eventCardButton.dataset.index || '0', 10);
            openEventPopup(Number.isNaN(index) ? 0 : index);
            return;
        }

        if (event.target.closest('[data-event-popup-open]')) {
            openEventPopup(0);
            return;
        }
        if (event.target.closest('[data-booking-popup-open]')) {
            openPopup(bookingPopup);
            return;
        }

        const closeControl = event.target.closest('[data-home-popup-close]');
        if (closeControl) {
            closePopup(closeControl.closest('.home-popup'));
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            popups.forEach((popup) => closePopup(popup));
        }
    });
});
