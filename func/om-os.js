document.addEventListener('DOMContentLoaded', () => {
    const storyBox = document.querySelector('.om-os-story');
    const storyBtn = document.getElementById('omOsStoryBtn');

    if (storyBox && storyBtn) {
        storyBtn.addEventListener('click', () => {
            const isOpen = storyBox.classList.toggle('is-open');
            storyBtn.setAttribute('aria-expanded', isOpen);
        });
    }
});

const galleryTrack = document.getElementById('omOsGalleryTrack');
const prevBtn = document.getElementById('omOsPrevBtn');
const nextBtn = document.getElementById('omOsNextBtn');

if (galleryTrack && prevBtn && nextBtn) {
    const originalSlides = Array.from(galleryTrack.children);
    const totalSlides = originalSlides.length;

    // Klon første billede og læg det til sidst for glat loop fremad
    const firstClone = originalSlides[0].cloneNode(true);
    galleryTrack.appendChild(firstClone);

    let currentIndex = 0;
    let isMoving = false;
    const transitionValue = 'transform 0.35s ease';

    galleryTrack.style.transition = transitionValue;

    const goToSlide = (index, withTransition = true) => {
        galleryTrack.style.transition = withTransition ? transitionValue : 'none';
        galleryTrack.style.transform = `translateX(-${index * 100}%)`;
        currentIndex = index;
    };

    nextBtn.addEventListener('click', () => {
        if (isMoving) return;

        if (currentIndex < totalSlides) {
            isMoving = true;
            goToSlide(currentIndex + 1, true);
        }
    });

    prevBtn.addEventListener('click', () => {
        if (isMoving) return;

        if (currentIndex === 0) {
            // Hop lynhurtigt til klonen (billede 1) og glid baglæns til billede 6
            isMoving = true;
            goToSlide(totalSlides, false);
            galleryTrack.getBoundingClientRect(); // tvinger browseren til at registrere hoppet
            goToSlide(totalSlides - 1, true);
        } else {
            isMoving = true;
            goToSlide(currentIndex - 1, true);
        }
    });

    galleryTrack.addEventListener('transitionend', () => {
        // Når vi er landet på klonen efter billede 6, nulstil usynligt til rigtigt billede 1
        if (currentIndex === totalSlides) {
            goToSlide(0, false);
        }
        isMoving = false;
    });
}