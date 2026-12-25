import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('heroSlider', (slides) => ({
    slides,
    active: 0,

    get current() {
        return this.slides[this.active];
    },

    next() {
        this.active = (this.active + 1) % this.slides.length;
    },

    prev() {
        this.active = (this.active - 1 + this.slides.length) % this.slides.length;
    },

    goTo(index) {
        this.active = index;
    },
}));

Alpine.start();
