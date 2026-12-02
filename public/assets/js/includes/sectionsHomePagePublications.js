document.addEventListener('DOMContentLoaded', function () {

    const carousel = document.querySelector('.hero-carousel');

    if (!carousel) {
        return;
    }

    const slides = carousel.querySelectorAll('.hero-slide');
    const dots = carousel.querySelectorAll('.hero-carousel-dots button');
    const previousButton = carousel.querySelector('.hero-carousel-prev');
    const nextButton = carousel.querySelector('.hero-carousel-next');

    let currentSlide = 0;
    let autoSlide;

    function showSlide(index) {
        slides[currentSlide].classList.remove('active');
        dots[currentSlide].classList.remove('active');

        currentSlide = (index + slides.length) % slides.length;

        slides[currentSlide].classList.add('active');
        dots[currentSlide].classList.add('active');
    }

    function nextSlide() {
        showSlide(currentSlide + 1);
    }

    function previousSlide() {
        showSlide(currentSlide - 1);
    }

    function startAutoSlide() {
        clearInterval(autoSlide);

        autoSlide = setInterval(function () {
            nextSlide();
        }, 3000);
    }

    function resetAutoSlide() {
        startAutoSlide();
    }

    nextButton.addEventListener('click', function () {
        nextSlide();
        resetAutoSlide();
    });

    previousButton.addEventListener('click', function () {
        previousSlide();
        resetAutoSlide();
    });

    dots.forEach(function (dot, index) {
        dot.addEventListener('click', function () {
            showSlide(index);
            resetAutoSlide();
        });
    });

    carousel.addEventListener('mouseenter', function () {
        clearInterval(autoSlide);
    });

    carousel.addEventListener('mouseleave', function () {
        startAutoSlide();
    });

    startAutoSlide();

}); 


document.addEventListener('DOMContentLoaded', function () {

    const carousel = document.querySelector('.all-news-carousel');

    if (!carousel) {
        return;
    }

    const track = carousel.querySelector('.all-news-carousel-track');
    const cards = carousel.querySelectorAll('.all-news-card');
    const previousButton = carousel.querySelector('.all-news-carousel-prev');
    const nextButton = carousel.querySelector('.all-news-carousel-next');

    let currentIndex = 0;
    let autoplay;

    function getVisibleCards() {
        if (window.innerWidth <= 600) {
            return 1;
        }

        if (window.innerWidth <= 900) {
            return 2;
        }

        return 3;
    }

    function updateCarousel() {

        if (!cards.length) {
            return;
        }

        const visibleCards = getVisibleCards();
        const maxIndex = Math.max(0, cards.length - visibleCards);

        if (currentIndex > maxIndex) {
            currentIndex = 0;
        }

        const cardWidth = cards[0].offsetWidth;
        const gap = parseFloat(getComputedStyle(track).gap) || 0;

        const offset = currentIndex * (cardWidth + gap);

        track.style.transform = `translateX(-${offset}px)`;

        previousButton.disabled = currentIndex === 0;
        nextButton.disabled = currentIndex >= maxIndex;
    }

    function nextSlide() {

        const visibleCards = getVisibleCards();
        const maxIndex = Math.max(0, cards.length - visibleCards);

        if (currentIndex < maxIndex) {
            currentIndex++;
        } else {
            currentIndex = 0;
        }

        updateCarousel();
    }

    function previousSlide() {

        const visibleCards = getVisibleCards();
        const maxIndex = Math.max(0, cards.length - visibleCards);

        if (currentIndex > 0) {
            currentIndex--;
        } else {
            currentIndex = maxIndex;
        }

        updateCarousel();
    }

    function startAutoplay() {

        clearInterval(autoplay);

        autoplay = setInterval(function () {
            nextSlide();
        }, 3000);
    }

    function stopAutoplay() {
        clearInterval(autoplay);
    }

    nextButton.addEventListener('click', function () {
        nextSlide();
        startAutoplay();
    });

    previousButton.addEventListener('click', function () {
        previousSlide();
        startAutoplay();
    });

    carousel.addEventListener('mouseenter', stopAutoplay);
    carousel.addEventListener('mouseleave', startAutoplay);

    window.addEventListener('resize', function () {
        updateCarousel();
    });

    updateCarousel();
    startAutoplay();

}); 