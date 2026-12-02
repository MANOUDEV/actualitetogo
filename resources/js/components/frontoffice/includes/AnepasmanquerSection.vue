
<template>
    <section
        class="a-ne-pas-manquer-section py-5"
        @mouseenter="pauseSlider"
        @mouseleave="resumeSlider"
    >
        <div class="container">
            <div class="section-header d-flex align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="section-icon">
                        <i class="bi bi-bookmark-star-fill"></i>
                    </div>
                    <div>
                        <h2 class="section-title mb-1">
                            À ne pas manquer
                        </h2>
                        <p class="section-subtitle mb-0">
                            Notre sélection des actualités à ne surtout pas manquer.
                        </p>
                    </div>
                </div>

                <div class="slider-controls" v-if="publications.length > visibleCount">
                    <button
                        type="button"
                        class="slider-control"
                        aria-label="Publication précédente"
                        @click="previousSlide"
                    >
                        <i class="bi bi-chevron-left"></i>
                    </button>

                    <button
                        type="button"
                        class="slider-control"
                        aria-label="Publication suivante"
                        @click="nextSlide"
                    >
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>
            </div>

            <div v-if="loading" class="row g-3">
                <div
                    v-for="n in 3"
                    :key="n"
                    class="col-12 col-md-6 col-lg-4"
                >
                    <div class="publication-skeleton"></div>
                </div>
            </div>

            <div v-else-if="publications.length" class="slider-container">
                <div class="slider-viewport">
                    <div
                        class="slider-track"
                        :style="{
                            '--slide-index': currentIndex
                        }"
                    >
                        <article
                            v-for="(publication, index) in publications"
                            :key="publication.public_id || publication.slug || index"
                            class="slider-card"
                        >
                            <a
                                :href="getPublicationUrl(publication)"
                                class="publication-link"
                            >
                                <div class="publication-image">
                                    <img
                                        v-if="publication.cover_media?.file_url"
                                        :src="publication.cover_media.file_url"
                                        :alt="publication.cover_media.alt_text || publication.title"
                                        loading="lazy"
                                    >

                                    <div
                                        v-else
                                        class="image-placeholder"
                                    >
                                        <i class="bi bi-image"></i>
                                    </div>

                                    <span class="publication-number">
                                        {{ String(index + 1).padStart(2, "0") }}
                                    </span>

                                    <span
                                        v-if="index === 0"
                                        class="featured-label"
                                    >
                                        À DÉCOUVRIR
                                    </span>
                                </div>

                                <div class="publication-content">
                                    <div class="publication-category">
                                        <span class="category-dot"></span>
                                        À NE PAS MANQUER
                                    </div>

                                    <h3 class="publication-title">
                                        {{ publication.title }}
                                    </h3>

                                    <p class="publication-excerpt">
                                        {{ getExcerpt(publication) }}
                                    </p>

                                    <div class="publication-meta">
                                        <span>
                                            <i class="bi bi-calendar3"></i>
                                            {{ formatDate(publication.published_at) }}
                                        </span>

                                        <span class="publication-author">
                                            <i class="bi bi-person-circle"></i>
                                            {{
                                                publication.author?.author_name ||
                                                publication.author?.full_name ||
                                                "Rédaction"
                                            }}
                                        </span>
                                    </div>
                                </div>
                            </a>
                        </article>
                    </div>
                </div>

                <div
                    v-if="publications.length > visibleCount"
                    class="slider-footer"
                >
                    <div class="slider-pagination">
                        <button
                            v-for="index in maxIndex + 1"
                            :key="index"
                            type="button"
                            class="pagination-dot"
                            :class="{ active: currentIndex === index - 1 }"
                            :aria-label="`Aller à la position ${index}`"
                            @click="goToSlide(index - 1)"
                        ></button>
                    </div>

                    <div class="slider-counter">
                        <span>{{ currentIndex + 1 }}</span>
                        <span class="counter-separator">/</span>
                        <span>{{ maxIndex + 1 }}</span>
                    </div>
                </div>
            </div>

            <div v-else-if="error" class="empty-publications">
                {{ error }}
            </div>

            <div v-else class="empty-publications">
                Aucune publication disponible dans cette sélection pour le moment.
            </div>

            <div class="text-center mt-4">
                <a
                    href="/categorie/a-ne-pas-manquer"
                    class="see-more-btn"
                >
                    Découvrir toutes les publications
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>
</template>

<script setup>
import { computed, onMounted, onBeforeUnmount, ref, watch } from "vue";
import { useStore } from "vuex";

const store = useStore();

const currentIndex = ref(0);
const visibleCount = ref(3);
const isPaused = ref(false);

let sliderInterval = null;

const publications = computed(() =>
    (store.state.home?.aNePasManquer || []).slice(0, 6)
);

const loading = computed(() =>
    store.getters["home/isHomeLoading"]("aNePasManquer")
);

const error = computed(() =>
    store.getters["home/getHomeError"]("aNePasManquer")
);

const maxIndex = computed(() =>
    Math.max(0, publications.value.length - visibleCount.value)
);

const getPublicationUrl = (publication) => {
    return `/${publication.slug || publication.public_id}`;
};

const getExcerpt = (publication) => {
    const content =
        publication.excerpt ||
        publication.short_content ||
        publication.content ||
        "";

    const text = String(content)
        .replace(/<[^>]*>/g, "")
        .replace(/&nbsp;/g, " ")
        .replace(/&amp;/g, "&")
        .trim();

    return text.length > 115
        ? text.substring(0, 115) + "..."
        : text;
};

const formatDate = (date) => {
    if (!date) return "";

    const parsedDate = new Date(date);

    if (Number.isNaN(parsedDate.getTime())) return "";

    return new Intl.DateTimeFormat("fr-FR", {
        day: "2-digit",
        month: "long",
        year: "numeric",
    }).format(parsedDate);
};

const updateVisibleCount = () => {
    if (window.innerWidth <= 767) {
        visibleCount.value = 1;
    } else if (window.innerWidth <= 991) {
        visibleCount.value = 2;
    } else {
        visibleCount.value = 3;
    }

    if (currentIndex.value > maxIndex.value) {
        currentIndex.value = 0;
    }

    startSlider();
};

const nextSlide = () => {
    if (currentIndex.value >= maxIndex.value) {
        currentIndex.value = 0;
    } else {
        currentIndex.value++;
    }
};

const previousSlide = () => {
    if (currentIndex.value <= 0) {
        currentIndex.value = maxIndex.value;
    } else {
        currentIndex.value--;
    }
};

const goToSlide = (index) => {
    currentIndex.value = index;
};

const startSlider = () => {
    stopSlider();

    if (publications.value.length <= visibleCount.value) {
        return;
    }

    sliderInterval = setInterval(() => {
        if (!isPaused.value) {
            nextSlide();
        }
    }, 4500);
};

const stopSlider = () => {
    if (sliderInterval) {
        clearInterval(sliderInterval);
        sliderInterval = null;
    }
};

const pauseSlider = () => {
    isPaused.value = true;
};

const resumeSlider = () => {
    isPaused.value = false;
};

watch(
    publications,
    () => {
        currentIndex.value = 0;
        startSlider();
    }
);

onMounted(() => {
    updateVisibleCount();

    window.addEventListener("resize", updateVisibleCount);

    if (!publications.value.length) {
        store.dispatch("home/fetchANePasManquer");
    } else {
        startSlider();
    }
});

onBeforeUnmount(() => {
    stopSlider();
    window.removeEventListener("resize", updateVisibleCount);
});
</script>

<style scoped>
.a-ne-pas-manquer-section {
    background: #f8f8f6;
}

.section-header {
    border-bottom: 2px solid #e9e9e5;
    padding-bottom: 18px;
    position: relative;
}

.section-header::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 85px;
    height: 3px;
    background: #d58a22;
}

.section-icon {
    width: 48px;
    height: 48px;
    background: #d58a22;
    color: #fff;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
}

.section-title {
    font-size: 25px;
    font-weight: 800;
    color: #202630;
}

.section-subtitle {
    font-size: 13px;
    color: #858c97;
}

.slider-controls {
    display: flex;
    gap: 9px;
}

.slider-control {
    width: 39px;
    height: 39px;
    border: 1px solid #e1e2dd;
    border-radius: 50%;
    background: #fff;
    color: #303943;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all .2s ease;
}

.slider-control:hover {
    background: #d58a22;
    color: #fff;
    border-color: #d58a22;
}

.slider-container {
    width: 100%;
}

.slider-viewport {
    width: 100%;
    overflow: hidden;
}

.slider-track {
    display: flex;
    gap: 18px;
    width: 100%;
    transition: transform .65s cubic-bezier(.22, .61, .36, 1);
    transform: translateX(
        calc(
            var(--slide-index) * -1 *
            ((100% + 18px) / 3)
        )
    );
}

.slider-card {
    flex: 0 0 calc((100% - 36px) / 3);
    min-width: 0;
    background: #fff;
    border: 1px solid #e8e9e5;
    border-radius: 9px;
    overflow: hidden;
    transition: box-shadow .25s ease, border-color .25s ease;
}

.slider-card:hover {
    border-color: #d58a22;
    box-shadow: 0 8px 24px rgba(0, 0, 0, .07);
}

.publication-link {
    display: flex;
    flex-direction: column;
    height: 100%;
    color: inherit;
    text-decoration: none;
}

.publication-image {
    height: 215px;
    position: relative;
    overflow: hidden;
    background: #eceeea;
}

.publication-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform .35s ease;
}

.slider-card:hover .publication-image img {
    transform: scale(1.05);
}

.image-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #a0a6af;
    font-size: 42px;
}

.publication-number {
    position: absolute;
    top: 13px;
    left: 13px;
    width: 35px;
    height: 35px;
    border-radius: 5px;
    background: rgba(25, 31, 37, .85);
    color: #fff;
    font-size: 13px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
}

.featured-label {
    position: absolute;
    bottom: 13px;
    left: 13px;
    padding: 7px 11px;
    background: #d58a22;
    color: #fff;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .5px;
}

.publication-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    padding: 17px;
}

.publication-category {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #bd7b1c;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .7px;
    margin-bottom: 11px;
}

.category-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #d58a22;
}

.publication-title {
    color: #202630;
    font-size: 17px;
    font-weight: 800;
    line-height: 1.45;
    margin-bottom: 10px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.slider-card:hover .publication-title {
    color: #bd7b1c;
}

.publication-excerpt {
    color: #737d89;
    font-size: 12px;
    line-height: 1.7;
    margin-bottom: 17px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.publication-meta {
    margin-top: auto;
    border-top: 1px solid #edf0f3;
    padding-top: 12px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    color: #858c97;
    font-size: 11px;
}

.publication-meta span {
    display: flex;
    align-items: center;
    gap: 7px;
}

.publication-author {
    color: #4b5563;
    font-weight: 600;
}

.slider-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 23px;
}

.slider-pagination {
    display: flex;
    align-items: center;
    gap: 7px;
}

.pagination-dot {
    width: 8px;
    height: 8px;
    padding: 0;
    border: none;
    border-radius: 10px;
    background: #d6d7d1;
    cursor: pointer;
    transition: all .25s ease;
}

.pagination-dot.active {
    width: 27px;
    background: #d58a22;
}

.slider-counter {
    display: flex;
    gap: 7px;
    align-items: center;
    color: #202630;
    font-size: 13px;
    font-weight: 800;
}

.counter-separator {
    color: #a0a6af;
    font-weight: 400;
}

.see-more-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 25px;
    background: #d58a22;
    color: #fff;
    border-radius: 5px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    transition: background .2s ease;
}

.see-more-btn:hover {
    background: #a96912;
    color: #fff;
}

.empty-publications {
    text-align: center;
    padding: 35px 15px;
    background: #fff;
    color: #777;
    border-radius: 8px;
}

.publication-skeleton {
    height: 410px;
    background: #eceeea;
    border-radius: 9px;
    animation: pulse 1.3s infinite alternate;
}

@keyframes pulse {
    from {
        opacity: .6;
    }

    to {
        opacity: 1;
    }
}

@media (max-width: 991px) {
    .slider-track {
        transform: translateX(
            calc(
                var(--slide-index) * -1 *
                ((100% + 16px) / 2)
            )
        );
        gap: 16px;
    }

    .slider-card {
        flex-basis: calc((100% - 16px) / 2);
    }

    .publication-image {
        height: 190px;
    }
}

@media (max-width: 767px) {
    .section-title {
        font-size: 21px;
    }

    .section-subtitle {
        font-size: 11px;
    }

    .section-header {
        gap: 10px;
    }

    .slider-control {
        width: 34px;
        height: 34px;
    }

    .slider-track {
        gap: 12px;
        transform: translateX(
            calc(
                var(--slide-index) * -1 *
                (100% + 12px)
            )
        );
    }

    .slider-card {
        flex-basis: 100%;
    }

    .publication-image {
        height: 225px;
    }

    .publication-title {
        font-size: 18px;
    }

    .publication-content {
        padding: 16px;
    }
}
</style>
