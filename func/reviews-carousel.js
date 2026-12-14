document.querySelectorAll('[data-reviews-carousel]').forEach((carousel) => {
    const track = carousel.querySelector('.reviews-carousel__track');
    const slides = Array.from(track.children);
    const indicators = carousel.querySelector('.reviews-carousel__indicators');
    let stops = [];

    const visibleCount = () => window.matchMedia('(min-width: 768px)').matches ? 4 : 1;

    const setActive = (index) => {
        indicators.querySelectorAll('button').forEach((button, buttonIndex) => {
            const active = buttonIndex === index;
            button.classList.toggle('active', active);
            button.setAttribute('aria-current', active ? 'true' : 'false');
        });
    };

    const updateStops = () => {
        const lastStart = Math.max(0, slides.length - visibleCount());
        stops = Array.from({ length: lastStart + 1 }, (_, index) => index);
        indicators.replaceChildren(...stops.map((slideIndex, index) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.setAttribute('aria-label', `Vis anmeldelser fra ${slideIndex + 1}`);
            button.setAttribute('aria-current', index === 0 ? 'true' : 'false');
            if (index === 0) button.classList.add('active');
            button.addEventListener('click', () => {
                track.scrollTo({ left: slides[slideIndex].offsetLeft - slides[0].offsetLeft, behavior: 'smooth' });
                setActive(index);
            });
            return button;
        }));
    };

    let scrollTimer;
    track.addEventListener('scroll', () => {
        window.clearTimeout(scrollTimer);
        scrollTimer = window.setTimeout(() => {
            const left = track.scrollLeft;
            const closest = stops.reduce((best, slideIndex, index) => {
                const distance = Math.abs((slides[slideIndex].offsetLeft - slides[0].offsetLeft) - left);
                return distance < best.distance ? { index, distance } : best;
            }, { index: 0, distance: Infinity });
            setActive(closest.index);
        }, 60);
    }, { passive: true });

    updateStops();
    window.addEventListener('resize', updateStops);
});
