(() => {
    const navToggle = document.querySelector('[data-nav-toggle]');
    const navMenu = document.querySelector('[data-nav-menu]');

    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            navMenu.classList.toggle('is-open');
        });

        navMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => navMenu.classList.remove('is-open'));
        });
    }

    const slides = Array.from(document.querySelectorAll('[data-hero-slide]'));
    const dots = Array.from(document.querySelectorAll('[data-hero-dot]'));
    let currentSlide = 0;
    let sliderTimer = null;

    const setActiveSlide = (index) => {
        slides.forEach((slide, i) => slide.classList.toggle('is-active', i === index));
        dots.forEach((dot, i) => dot.classList.toggle('is-active', i === index));
        currentSlide = index;
    };

    const startSlider = () => {
        if (slides.length <= 1) {
            return;
        }
        if (sliderTimer) {
            window.clearInterval(sliderTimer);
        }
        sliderTimer = window.setInterval(() => {
            const nextIndex = (currentSlide + 1) % slides.length;
            setActiveSlide(nextIndex);
        }, 5000);
    };

    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            const targetIndex = Number.parseInt(dot.getAttribute('data-slide-index') || '0', 10);
            if (!Number.isNaN(targetIndex)) {
                setActiveSlide(targetIndex);
                startSlider();
            }
        });
    });

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            if (sliderTimer) {
                window.clearInterval(sliderTimer);
                sliderTimer = null;
            }
        } else {
            startSlider();
        }
    });

    if (slides.length > 0) {
        setActiveSlide(0);
        startSlider();
    }

    const reveals = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && reveals.length > 0) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.16 }
        );

        reveals.forEach((element) => observer.observe(element));
    } else {
        reveals.forEach((element) => element.classList.add('is-visible'));
    }
})();
