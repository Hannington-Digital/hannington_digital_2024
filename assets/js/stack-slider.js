document.addEventListener('DOMContentLoaded', function() {
    
    // Check if the slider exists on this page before running
    const wrapper = document.getElementById('iso-stack-wrapper');
    if (!wrapper) return;

    class IsoStackSlider {
        constructor() {
            this.wrapper = wrapper;
            this.cards = Array.from(this.wrapper.querySelectorAll('.iso-card'));
            this.dotsContainer = document.getElementById('iso-dots-container');
            this.activeIndex = 0;
            this.isDragging = false;
            this.startX = 0;
            this.currentX = 0;
            
            this.init();
        }

        init() {
            // Generate Dots
            this.dotsContainer.innerHTML = '';
            this.cards.forEach((_, index) => {
                const dot = document.createElement('div');
                dot.className = 'iso-dot';
                if (index === 0) dot.classList.add('iso-active');
                
                // Bind click with closure
                dot.addEventListener('click', () => {
                    this.update(index);
                });
                this.dotsContainer.appendChild(dot);
            });

            // Initial Render
            this.update(0);

            // Event Listeners
            this.wrapper.addEventListener('mousedown', (e) => this.startDrag(e.clientX));
            window.addEventListener('mousemove', (e) => this.drag(e.clientX));
            window.addEventListener('mouseup', () => this.endDrag());

            // Touch Events (Passive for better scroll performance)
            this.wrapper.addEventListener('touchstart', (e) => this.startDrag(e.touches[0].clientX), {passive: true});
            this.wrapper.addEventListener('touchmove', (e) => this.drag(e.touches[0].clientX), {passive: true});
            this.wrapper.addEventListener('touchend', () => this.endDrag());

            // Card Clicks
            this.cards.forEach((card, index) => {
                card.addEventListener('click', () => {
                    if (this.activeIndex !== index) {
                        this.update(index);
                    }
                });
            });

            // Keyboard Nav
            document.addEventListener('keydown', (e) => {
                const rect = this.wrapper.getBoundingClientRect();
                const isInView = (rect.top < window.innerHeight && rect.bottom >= 0);
                
                if (isInView) {
                    if (e.key === 'ArrowLeft') this.prev();
                    if (e.key === 'ArrowRight') this.next();
                }
            });
        }

        startDrag(x) {
            this.isDragging = true;
            this.startX = x;
        }

        drag(x) {
            if (!this.isDragging) return;
            this.currentX = x;
        }

        endDrag() {
            if (!this.isDragging) return;
            this.isDragging = false;
            
            const diff = this.startX - this.currentX;
            // If currentX is 0, it was just a click, not a drag
            if (this.currentX === 0) return;

            if (diff > 50) {
                this.next();
            } else if (diff < -50) {
                this.prev();
            }
            
            this.startX = 0;
            this.currentX = 0;
        }

        next() {
            let nextIndex = this.activeIndex + 1;
            if (nextIndex >= this.cards.length) nextIndex = 0;
            this.update(nextIndex);
        }

        prev() {
            let prevIndex = this.activeIndex - 1;
            if (prevIndex < 0) prevIndex = this.cards.length - 1;
            this.update(prevIndex);
        }

        update(newIndex) {
            this.activeIndex = newIndex;
            
            // Update Dots
            const dots = Array.from(this.dotsContainer.children);
            dots.forEach((d, i) => {
                if (i === newIndex) d.classList.add('iso-active');
                else d.classList.remove('iso-active');
            });

            // Update Cards
            this.cards.forEach((card, index) => {
                card.classList.remove('iso-active', 'iso-prev', 'iso-next', 'iso-unknown');
                
                const total = this.cards.length;
                const prevIndex = (this.activeIndex - 1 + total) % total;
                const nextIndex = (this.activeIndex + 1) % total;

                if (index === this.activeIndex) {
                    card.classList.add('iso-active');
                } else if (index === prevIndex) {
                    card.classList.add('iso-prev');
                } else if (index === nextIndex) {
                    card.classList.add('iso-next');
                } else {
                    card.classList.add('iso-unknown');
                }
            });
        }
    }

    // Initialize
    new IsoStackSlider();
});