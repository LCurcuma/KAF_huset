document.addEventListener('DOMContentLoaded', () => {
    const popup = document.getElementById('produktPopup');
    if (!popup) return;

    const popupImg = document.getElementById('produktPopupImg');
    const popupTitle = document.getElementById('produktPopupTitle');
    const popupPrice = document.getElementById('produktPopupPrice');
    const popupText = document.getElementById('produktPopupText');
    const popupAntal = document.getElementById('produktPopupAntal');
    const popupForm = document.getElementById('produktPopupForm');
    const itemsBySource = {
        default: Array.isArray(window.POPUP_ITEMS) ? window.POPUP_ITEMS : [],
        events: Array.isArray(window.POPUP_ITEMS) ? window.POPUP_ITEMS : [],
        kaffe: Array.isArray(window.POPUP_ITEMS_KAFFE) ? window.POPUP_ITEMS_KAFFE : [],
        kage: Array.isArray(window.POPUP_ITEMS_KAGE) ? window.POPUP_ITEMS_KAGE : []
    };

    function setPopupText(tekst) {
        if (!popupText) return;
        popupText.innerHTML = '';

        if (Array.isArray(tekst)) {
            tekst.forEach((afsnit) => {
                if (typeof afsnit === 'string' && afsnit.trim() !== '') {
                    const p = document.createElement('p');
                    p.textContent = afsnit;
                    popupText.appendChild(p);
                }
            });
        } else if (typeof tekst === 'string' && tekst.trim() !== '') {
            const p = document.createElement('p');
            p.textContent = tekst;
            popupText.appendChild(p);
        }
    }

    function openPopup(index, source) {
        const items = itemsBySource[source] || itemsBySource.default;
        const item = items[index] || {};
        const titel = item.titel || '';
        const pris = item.pris || '';
        const billede = item.billede || '';
        const tekst = item.popup_tekst || item.tekst || '';

        popup.dataset.index = String(index);

        if (popupImg) {
            popupImg.src = billede;
            popupImg.alt = titel;
        }
        if (popupTitle) popupTitle.textContent = titel;
        if (popupPrice) popupPrice.textContent = pris;
        setPopupText(tekst);

        if (popupAntal) {
            const basePlaceholder = popupAntal.dataset.basePlaceholder || 'Antal af produkt';
            popupAntal.placeholder = titel ? `Antal af ${titel}` : basePlaceholder;
            popupAntal.value = '';
        }

        popup.classList.add('is-open');
        popup.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closePopup() {
        popup.classList.remove('is-open');
        popup.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    document.addEventListener('click', (event) => {
        const openBtn = event.target.closest('[data-popup-open]');
        if (openBtn) {
            const card = openBtn.closest('[data-index]');
            const rawIndex = openBtn.dataset.index ?? card?.dataset.index ?? '0';
            const index = Number.parseInt(rawIndex, 10);
            const source = openBtn.dataset.popupSource || 'default';
            openPopup(Number.isNaN(index) ? 0 : index, source);
            return;
        }

        if (event.target.closest('[data-popup-close]')) {
            closePopup();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && popup.classList.contains('is-open')) {
            closePopup();
        }
    });

    if (popupForm) {
        popupForm.addEventListener('submit', (event) => {
            event.preventDefault();
        });
    }
});
