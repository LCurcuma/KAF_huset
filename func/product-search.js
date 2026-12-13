(() => {
    const input = document.querySelector('.kage-search__input');
    if (!input) return;

    const cards = Array.from(document.querySelectorAll(
        '.kage-cards .produkt-kort, .produkt-grid .produkt-kort-desktop'
    ));
    if (!cards.length) return;

    const emptyMessage = document.createElement('p');
    emptyMessage.className = 'search-empty';
    emptyMessage.setAttribute('role', 'status');
    emptyMessage.hidden = true;
    input.closest('.kage-search').after(emptyMessage);

    function normalize(value) {
        return value.toLocaleLowerCase('da-DK').trim();
    }

    function filterCards() {
        const query = normalize(input.value);
        let visibleCount = 0;

        cards.forEach((card) => {
            const matches = normalize(card.textContent).includes(query);
            card.hidden = !matches;
            if (matches) visibleCount += 1;
        });

        emptyMessage.textContent = `Ingen resultater for “${input.value.trim()}”.`;
        emptyMessage.hidden = visibleCount > 0;
    }

    input.addEventListener('input', filterCards);
})();
