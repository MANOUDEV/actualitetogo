document.addEventListener("DOMContentLoaded", () => {
    initPublicationGallery();
    initFeaturedSlider();
    initRelatedSlider();
    initCopyLink();
});

function initPublicationGallery() {
    const gallery = document.querySelector(".publication-gallery");

    if (!gallery) {
        return;
    }

    const slides = Array.from(gallery.querySelectorAll("[data-gallery-slide]"));
    const thumbnails = Array.from(
        gallery.querySelectorAll("[data-gallery-thumbnail]"),
    );
    const previousButton = gallery.querySelector("[data-gallery-prev]");
    const nextButton = gallery.querySelector("[data-gallery-next]");
    const currentCounter = gallery.querySelector("[data-gallery-current]");
    const captionContainer = gallery.querySelector("[data-gallery-caption]");

    if (!slides.length) {
        return;
    }

    let currentIndex = 0;

    const showSlide = (index) => {
        currentIndex = (index + slides.length) % slides.length;

        slides.forEach((slide, slideIndex) => {
            const isActive = slideIndex === currentIndex;

            slide.classList.toggle("is-active", isActive);
            slide.setAttribute("aria-hidden", isActive ? "false" : "true");

            const video = slide.querySelector("video");

            if (video && !isActive) {
                video.pause();
            }
        });

        thumbnails.forEach((thumbnail, thumbnailIndex) => {
            const isActive = thumbnailIndex === currentIndex;

            thumbnail.classList.toggle("is-active", isActive);
            thumbnail.setAttribute("aria-pressed", isActive ? "true" : "false");
        });

        if (currentCounter) {
            currentCounter.textContent = currentIndex + 1;
        }

        if (captionContainer) {
            const caption = slides[currentIndex].dataset.caption || "";
            captionContainer.innerHTML = "";

            if (caption.trim()) {
                const paragraph = document.createElement("p");
                paragraph.textContent = caption;
                captionContainer.appendChild(paragraph);
            }
        }
    };

    previousButton?.addEventListener("click", () => {
        showSlide(currentIndex - 1);
    });

    nextButton?.addEventListener("click", () => {
        showSlide(currentIndex + 1);
    });

    thumbnails.forEach((thumbnail) => {
        thumbnail.addEventListener("click", () => {
            showSlide(Number(thumbnail.dataset.galleryThumbnail));
        });
    });

    gallery.addEventListener("keydown", (event) => {
        if (event.key === "ArrowLeft") {
            showSlide(currentIndex - 1);
        }

        if (event.key === "ArrowRight") {
            showSlide(currentIndex + 1);
        }
    });

    showSlide(0);
}

function initFeaturedSlider() {
    const slider = document.querySelector("[data-featured-slider]");

    if (!slider) {
        return;
    }

    const track = slider.querySelector("[data-featured-track]");
    const slides = Array.from(
        track.querySelectorAll(".publication-featured-card"),
    );
    const previousButton = document.querySelector("[data-featured-prev]");
    const nextButton = document.querySelector("[data-featured-next]");
    const dotsContainer = document.querySelector("[data-featured-dots]");

    if (slides.length <= 1) {
        return;
    }

    let currentIndex = 0;
    let autoplay = null;
    let isPaused = false;

    if (dotsContainer) {
        slides.forEach((slide, index) => {
            const dot = document.createElement("button");

            dot.type = "button";
            dot.className = "publication-slider-dot";
            dot.setAttribute(
                "aria-label",
                `Afficher la publication ${index + 1}`,
            );

            dot.addEventListener("click", () => {
                goToSlide(index);
                restartAutoplay();
            });

            dotsContainer.appendChild(dot);
        });
    }

    const dots = dotsContainer
        ? Array.from(dotsContainer.querySelectorAll(".publication-slider-dot"))
        : [];

    const updateSlider = () => {
        track.style.transform = `translateX(-${currentIndex * 100}%)`;

        dots.forEach((dot, index) => {
            dot.classList.toggle("is-active", index === currentIndex);
        });
    };

    const goToSlide = (index) => {
        currentIndex = (index + slides.length) % slides.length;
        updateSlider();
    };

    const next = () => goToSlide(currentIndex + 1);
    const previous = () => goToSlide(currentIndex - 1);

    const stopAutoplay = () => {
        if (autoplay) {
            clearInterval(autoplay);
            autoplay = null;
        }
    };

    const startAutoplay = () => {
        stopAutoplay();

        if (isPaused || document.hidden) {
            return;
        }

        autoplay = setInterval(next, 5500);
    };

    const restartAutoplay = () => {
        startAutoplay();
    };

    previousButton?.addEventListener("click", () => {
        previous();
        restartAutoplay();
    });

    nextButton?.addEventListener("click", () => {
        next();
        restartAutoplay();
    });

    slider.addEventListener("mouseenter", () => {
        isPaused = true;
        stopAutoplay();
    });

    slider.addEventListener("mouseleave", () => {
        isPaused = false;
        startAutoplay();
    });

    slider.addEventListener("focusin", () => {
        isPaused = true;
        stopAutoplay();
    });

    slider.addEventListener("focusout", (event) => {
        if (!slider.contains(event.relatedTarget)) {
            isPaused = false;
            startAutoplay();
        }
    });

    document.addEventListener("visibilitychange", () => {
        if (document.hidden) {
            stopAutoplay();
        } else {
            startAutoplay();
        }
    });

    updateSlider();
    startAutoplay();
}

function initRelatedSlider() {
    const slider = document.querySelector("[data-related-slider]");

    if (!slider) {
        return;
    }

    const track = slider.querySelector("[data-related-track]");
    const cards = Array.from(
        track.querySelectorAll(".publication-related-card"),
    );
    const previousButton = document.querySelector("[data-related-prev]");
    const nextButton = document.querySelector("[data-related-next]");
    const progress = document.querySelector("[data-related-progress]");

    if (!cards.length) {
        return;
    }

    let currentIndex = 0;
    let autoplay = null;
    let isPaused = false;

    const getVisibleCards = () => {
        if (window.innerWidth <= 650) {
            return 1;
        }

        if (window.innerWidth <= 900) {
            return 2;
        }

        return 3;
    };

    const getMaximumIndex = () => {
        return Math.max(0, cards.length - getVisibleCards());
    };

    const getStep = () => {
        if (!cards.length) {
            return 0;
        }

        const cardWidth = cards[0].getBoundingClientRect().width;
        const styles = window.getComputedStyle(track);
        const gap = parseFloat(styles.columnGap || styles.gap) || 0;

        return cardWidth + gap;
    };

    const updateSlider = () => {
        const maximumIndex = getMaximumIndex();

        currentIndex = Math.min(currentIndex, maximumIndex);

        track.style.transform = `translateX(-${currentIndex * getStep()}px)`;

        if (progress) {
            const totalSteps = maximumIndex + 1;
            const currentStep = currentIndex + 1;

            progress.style.width = `${(currentStep / totalSteps) * 100}%`;
        }

        const canMove = maximumIndex > 0;

        if (previousButton) {
            previousButton.disabled = !canMove;
        }

        if (nextButton) {
            nextButton.disabled = !canMove;
        }
    };

    const next = () => {
        const maximumIndex = getMaximumIndex();

        currentIndex = currentIndex >= maximumIndex ? 0 : currentIndex + 1;
        updateSlider();
    };

    const previous = () => {
        const maximumIndex = getMaximumIndex();

        currentIndex = currentIndex <= 0 ? maximumIndex : currentIndex - 1;
        updateSlider();
    };

    const stopAutoplay = () => {
        if (autoplay) {
            clearInterval(autoplay);
            autoplay = null;
        }
    };

    const startAutoplay = () => {
        stopAutoplay();

        if (isPaused || document.hidden || getMaximumIndex() === 0) {
            return;
        }

        autoplay = setInterval(next, 5000);
    };

    previousButton?.addEventListener("click", () => {
        previous();
        startAutoplay();
    });

    nextButton?.addEventListener("click", () => {
        next();
        startAutoplay();
    });

    slider.addEventListener("mouseenter", () => {
        isPaused = true;
        stopAutoplay();
    });

    slider.addEventListener("mouseleave", () => {
        isPaused = false;
        startAutoplay();
    });

    slider.addEventListener("focusin", () => {
        isPaused = true;
        stopAutoplay();
    });

    slider.addEventListener("focusout", (event) => {
        if (!slider.contains(event.relatedTarget)) {
            isPaused = false;
            startAutoplay();
        }
    });

    document.addEventListener("visibilitychange", () => {
        if (document.hidden) {
            stopAutoplay();
        } else {
            startAutoplay();
        }
    });

    let resizeTimeout;

    window.addEventListener("resize", () => {
        clearTimeout(resizeTimeout);

        resizeTimeout = setTimeout(() => {
            updateSlider();
            startAutoplay();
        }, 150);
    });

    updateSlider();
    startAutoplay();
}

function initCopyLink() {
    const copyButton = document.querySelector("[data-copy-link]");

    if (!copyButton) {
        return;
    }

    const feedback = document.querySelector("[data-copy-feedback]");

    copyButton.addEventListener("click", async () => {
        const url = copyButton.dataset.copyLink;

        if (!url) {
            return;
        }

        try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(url);
            } else {
                const temporaryInput = document.createElement("textarea");

                temporaryInput.value = url;
                temporaryInput.style.position = "fixed";
                temporaryInput.style.opacity = "0";

                document.body.appendChild(temporaryInput);
                temporaryInput.select();

                const copied = document.execCommand("copy");
                temporaryInput.remove();

                if (!copied) {
                    throw new Error("La copie a échoué.");
                }
            }

            if (feedback) {
                feedback.textContent = "Lien copié !";
                feedback.classList.add("is-visible");

                setTimeout(() => {
                    feedback.classList.remove("is-visible");
                }, 2000);
            }
        } catch (error) {
            if (feedback) {
                feedback.textContent = "Copie impossible";
                feedback.classList.add("is-visible");

                setTimeout(() => {
                    feedback.classList.remove("is-visible");
                }, 2500);
            }
        }
    });
}
