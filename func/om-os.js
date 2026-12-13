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