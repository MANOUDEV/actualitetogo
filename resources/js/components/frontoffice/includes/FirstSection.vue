
<template>
    <div class="seven-categories">
        <section
            v-for="section in sections"
            :key="section.key"
            class="category-section"
            :class="`category-${section.key}`"
        >
            <div class="container">
                <template v-if="section.design === 'grid'">
                    <div class="section-header d-flex align-items-center justify-content-between mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="section-icon">
                                <i :class="section.icon"></i>
                            </div>
                            <div>
                                <h2 class="section-title">{{ section.title }}</h2>
                                <p class="section-subtitle">{{ section.subtitle }}</p>
                            </div>
                        </div>
                        <a :href="section.url" class="section-link">
                            Voir tout <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                    <div v-if="isLoading(section.key)" class="row g-4">
                        <div v-for="n in 6" :key="n" class="col-12 col-md-6 col-lg-4">
                            <div class="grid-skeleton"></div>
                        </div>
                    </div>

                    <div v-else-if="getPublications(section.key).length" class="row g-4">
                        <div
                            v-for="publication in getPublications(section.key).slice(0, 6)"
                            :key="publication.public_id"
                            class="col-12 col-md-6 col-lg-4"
                        >
                            <article class="politique-card">
                                <a :href="publicationUrl(publication)" class="card-image-link">
                                    <img
                                        :src="imageUrl(publication)"
                                        :alt="imageAlt(publication)"
                                        class="politique-image"
                                        loading="lazy"
                                    >
                                </a>
                                <div class="politique-content">
                                    <a :href="publicationUrl(publication)" class="politique-title">
                                        {{ publication.title }}
                                    </a>
                                    <p v-if="excerpt(publication)" class="politique-excerpt">
                                        {{ excerpt(publication) }}
                                    </p>
                                    <div class="publication-meta">
                                        <span><i class="bi bi-calendar3"></i> {{ formatDate(publication.published_at) }}</span>
                                        <span v-if="author(publication)">
                                            <i class="bi bi-person"></i> {{ author(publication) }}
                                        </span>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>

                    <div v-else class="empty-publications">
                        {{ errorMessage(section.key) || 'Aucune publication disponible pour le moment.' }}
                    </div>
                </template>

                <template v-else-if="section.design === 'economy'">
                    <div class="section-header d-flex align-items-center justify-content-between mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="section-icon">
                                <i :class="section.icon"></i>
                            </div>
                            <div>
                                <h2 class="section-title">{{ section.title }}</h2>
                                <p class="section-subtitle">{{ section.subtitle }}</p>
                            </div>
                        </div>
                        <a :href="section.url" class="section-link">
                            Voir tout <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                    <div v-if="isLoading(section.key)" class="economy-grid">
                        <div class="economy-skeleton"></div>
                        <div class="economy-side">
                            <div v-for="n in 4" :key="n" class="economy-small-skeleton"></div>
                        </div>
                    </div>

                    <div v-else-if="getPublications(section.key).length" class="economy-grid">
                        <article class="economy-feature">
                            <a :href="publicationUrl(getPublications(section.key)[0])" class="economy-feature-image">
                                <img
                                    :src="imageUrl(getPublications(section.key)[0])"
                                    :alt="imageAlt(getPublications(section.key)[0])"
                                    loading="lazy"
                                >
                                <span class="feature-label">À LA UNE</span>
                            </a>
                            <div class="economy-feature-content">
                                <a :href="publicationUrl(getPublications(section.key)[0])" class="economy-feature-title">
                                    {{ getPublications(section.key)[0].title }}
                                </a>
                                <p v-if="excerpt(getPublications(section.key)[0])" class="economy-excerpt">
                                    {{ excerpt(getPublications(section.key)[0]) }}
                                </p>
                                <div class="publication-meta">
                                    <span><i class="bi bi-calendar3"></i> {{ formatDate(getPublications(section.key)[0].published_at) }}</span>
                                    <span v-if="author(getPublications(section.key)[0])">
                                        <i class="bi bi-person"></i> {{ author(getPublications(section.key)[0]) }}
                                    </span>
                                </div>
                            </div>
                        </article>

                        <div class="economy-side">
                            <article
                                v-for="publication in getPublications(section.key).slice(1, 5)"
                                :key="publication.public_id"
                                class="economy-small-card"
                            >
                                <a :href="publicationUrl(publication)" class="economy-small-image">
                                    <img
                                        :src="imageUrl(publication)"
                                        :alt="imageAlt(publication)"
                                        loading="lazy"
                                    >
                                </a>
                                <div class="economy-small-content">
                                    <a :href="publicationUrl(publication)" class="economy-small-title">
                                        {{ publication.title }}
                                    </a>
                                    <span class="economy-small-date">
                                        <i class="bi bi-calendar3"></i>
                                        {{ formatDate(publication.published_at) }}
                                    </span>
                                </div>
                            </article>
                        </div>
                    </div>

                    <div v-else class="empty-publications">
                        {{ errorMessage(section.key) || 'Aucune publication disponible pour le moment.' }}
                    </div>
                </template>

                <template v-else-if="section.design === 'slider'">
                    <div class="section-header d-flex align-items-center justify-content-between mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="section-icon">
                                <i :class="section.icon"></i>
                            </div>
                            <div>
                                <h2 class="section-title">{{ section.title }}</h2>
                                <p class="section-subtitle">{{ section.subtitle }}</p>
                            </div>
                        </div>
                        <div class="slider-header-controls">
                            <button type="button" class="slider-arrow" :aria-label="`Publication précédente ${section.title}`" @click="previousSlide(section.key)">
                                <i class="bi bi-chevron-left"></i>
                            </button>
                            <button type="button" class="slider-arrow" :aria-label="`Publication suivante ${section.title}`" @click="nextSlide(section.key)">
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>
                    </div>

                    <div v-if="isLoading(section.key)" class="slider-track">
                        <div v-for="n in 3" :key="n" class="slider-skeleton"></div>
                    </div>

                    <div
                        v-else-if="getPublications(section.key).length"
                        class="publication-slider"
                        @mouseenter="pauseSlider(section.key)"
                        @mouseleave="resumeSlider(section.key)"
                    >
                        <div class="slider-viewport">
                            <div
                                class="slider-track"
                                :style="sliderStyle(section.key)"
                            >
                                <article
                                    v-for="(publication, index) in getPublications(section.key).slice(0, 6)"
                                    :key="publication.public_id"
                                    class="slider-card"
                                >
                                    <a :href="publicationUrl(publication)" class="slider-image-link">
                                        <img
                                            :src="imageUrl(publication)"
                                            :alt="imageAlt(publication)"
                                            loading="lazy"
                                        >
                                        <span class="slider-number">{{ String(index + 1).padStart(2, '0') }}</span>
                                        <span v-if="index === 0" class="slider-feature-label">À LA UNE</span>
                                    </a>
                                    <div class="slider-card-content">
                                        <span class="slider-category">{{ section.title }}</span>
                                        <a :href="publicationUrl(publication)" class="slider-title">
                                            {{ publication.title }}
                                        </a>
                                        <p v-if="excerpt(publication)" class="slider-excerpt">
                                            {{ excerpt(publication) }}
                                        </p>
                                        <div class="publication-meta">
                                            <span><i class="bi bi-calendar3"></i> {{ formatDate(publication.published_at) }}</span>
                                            <span v-if="author(publication)">
                                                <i class="bi bi-person"></i> {{ author(publication) }}
                                            </span>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        </div>

                        <div class="slider-footer">
                            <div class="slider-dots">
                                <button
                                    v-for="(_, index) in getPublications(section.key).slice(0, 6)"
                                    :key="index"
                                    type="button"
                                    class="slider-dot"
                                    :class="{ active: sliderIndex(section.key) === index }"
                                    :aria-label="`Aller à la publication ${index + 1}`"
                                    @click="goToSlide(section.key, index)"
                                ></button>
                            </div>
                            <span class="slider-counter">
                                {{ String(sliderIndex(section.key) + 1).padStart(2, '0') }}
                                /
                                {{ String(Math.min(getPublications(section.key).length, 6)).padStart(2, '0') }}
                            </span>
                            <a :href="section.url" class="section-link">
                                Voir tout <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <div v-else class="empty-publications">
                        {{ errorMessage(section.key) || 'Aucune publication disponible pour le moment.' }}
                    </div>
                </template>
            </div>
        </section>
    </div>
</template>

<script setup>
import { computed, onMounted, onUnmounted, reactive } from "vue";
import { useStore } from "vuex";

const store = useStore();

const sections = [
    {
        key: "international",
        title: "International",
        subtitle: "L'actualité internationale en continu",
        icon: "bi bi-globe2",
        url: "/categorie/international",
        design: "grid",
        action: "home/fetchInternational",
    },
    {
        key: "afrique",
        title: "Afrique",
        subtitle: "Toute l'actualité du continent africain",
        icon: "bi bi-globe-africa",
        url: "/categorie/afrique",
        design: "economy",
        action: "home/fetchAfrique",
    },
    {
        key: "important",
        title: "Important",
        subtitle: "Les informations à ne pas manquer",
        icon: "bi bi-bookmark-star-fill",
        url: "/categorie/important",
        design: "slider",
        action: "home/fetchImportant",
    },
    {
        key: "societe",
        title: "Société",
        subtitle: "Les faits qui marquent la vie quotidienne",
        icon: "bi bi-people-fill",
        url: "/categorie/societe",
        design: "grid",
        action: "home/fetchSociete",
    },
    {
        key: "sport",
        title: "Sport",
        subtitle: "Toute l'actualité sportive",
        icon: "bi bi-trophy-fill",
        url: "/categorie/sport",
        design: "economy",
        action: "home/fetchSport",
    },
    {
        key: "culture",
        title: "Culture",
        subtitle: "Arts, culture et événements",
        icon: "bi bi-palette-fill",
        url: "/categorie/culture",
        design: "slider",
        action: "home/fetchCulture",
    },
    {
        key: "necrologie",
        title: "Nécrologie",
        subtitle: "Hommages et avis de décès",
        icon: "bi bi-flower1",
        url: "/categorie/necrologie",
        design: "grid",
        action: "home/fetchNecrologie",
    },
    {
        key: "opinion",
        title: "Opinion",
        subtitle: "Analyses, points de vue et tribunes",
        icon: "bi bi-chat-square-text-fill",
        url: "/categorie/opinion",
        design: "economy",
        action: "home/fetchOpinion",
    },
    {
        key: "faitsDivers",
        title: "Faits divers",
        subtitle: "Les faits marquants et insolites",
        icon: "bi bi-exclamation-triangle-fill",
        url: "/categorie/faits-divers",
        design: "slider",
        action: "home/fetchFaitsDivers",
    },
    {
        key: "education",
        title: "Éducation",
        subtitle: "Écoles, universités et enseignement",
        icon: "bi bi-mortarboard-fill",
        url: "/categorie/education",
        design: "grid",
        action: "home/fetchEducation",
    },
    {
        key: "chronique",
        title: "Chronique",
        subtitle: "Décryptages et chroniques de l'actualité",
        icon: "bi bi-journal-text",
        url: "/categorie/chronique",
        design: "economy",
        action: "home/fetchChronique",
    },
    {
        key: "conseilDesMinistres",
        title: "Conseil des ministres",
        subtitle: "Les décisions et comptes rendus du gouvernement",
        icon: "bi bi-bank2",
        url: "/categorie/conseil-des-ministres",
        design: "slider",
        action: "home/fetchConseilDesMinistres",
    },
    {
        key: "media",
        title: "Média",
        subtitle: "Actualités des médias et de la communication",
        icon: "bi bi-camera-video-fill",
        url: "/categorie/media",
        design: "grid",
        action: "home/fetchMedia",
    },
];


const sliderPositions = reactive({});
const sliderTimers = {};
const sliderPaused = reactive({});
const viewportWidth = reactive({ value: typeof window !== "undefined" ? window.innerWidth : 1200 });

const getPublications = (key) => store.state.home?.[key] || [];
const isLoading = (key) => store.getters["home/isHomeLoading"]?.(key) || false;
const errorMessage = (key) => store.getters["home/getHomeError"]?.(key) || null;

const publicationUrl = (publication) => {
    if (!publication) return "#";
    return `/${publication.slug || publication.public_id}`;
};

const imageUrl = (publication) => {
    return publication?.cover_media?.file_url || "/images/publication-placeholder.jpg";
};

const imageAlt = (publication) => {
    return publication?.cover_media?.alt_text || publication?.title || "Image de publication";
};

const author = (publication) => {
    return publication?.author?.author_name || publication?.author?.full_name || "";
};

const excerpt = (publication) => {
    const content = publication?.excerpt || publication?.short_content || publication?.content || "";
    const plainText = String(content)
        .replace(/<[^>]*>/g, " ")
        .replace(/&nbsp;/gi, " ")
        .replace(/&amp;/gi, "&")
        .replace(/&#039;/g, "'")
        .replace(/&quot;/gi, '"')
        .replace(/\s+/g, " ")
        .trim();

    return plainText.length > 145 ? `${plainText.slice(0, 145)}...` : plainText;
};

const formatDate = (date) => {
    if (!date) return "";
    const parsedDate = new Date(date);
    if (Number.isNaN(parsedDate.getTime())) return "";

    return new Intl.DateTimeFormat("fr-FR", {
        day: "2-digit",
        month: "short",
        year: "numeric",
    }).format(parsedDate);
};

const sliderIndex = (key) => sliderPositions[key] || 0;

const visibleSlides = computed(() => {
    if (viewportWidth.value <= 576) return 1;
    if (viewportWidth.value <= 991) return 2;
    return 3;
});

const sliderStyle = (key) => {
    const publications = getPublications(key).slice(0, 6);
    const maxIndex = Math.max(0, publications.length - visibleSlides.value);
    const index = Math.min(sliderIndex(key), maxIndex);

    return {
        transform: `translateX(calc(${index} * (-(100% - ${(visibleSlides.value - 1) * 18}px) / ${visibleSlides.value} - 18px))`,
    };
};

const goToSlide = (key, index) => {
    const maxIndex = Math.max(0, Math.min(5, getPublications(key).length - visibleSlides.value));
    sliderPositions[key] = Math.max(0, Math.min(index, maxIndex));
};

const nextSlide = (key) => {
    const maxIndex = Math.max(0, Math.min(5, getPublications(key).length - visibleSlides.value));
    sliderPositions[key] = sliderIndex(key) >= maxIndex ? 0 : sliderIndex(key) + 1;
};

const previousSlide = (key) => {
    const maxIndex = Math.max(0, Math.min(5, getPublications(key).length - visibleSlides.value));
    sliderPositions[key] = sliderIndex(key) <= 0 ? maxIndex : sliderIndex(key) - 1;
};

const pauseSlider = (key) => {
    sliderPaused[key] = true;
};

const resumeSlider = (key) => {
    sliderPaused[key] = false;
};

const startSlider = (key) => {
    stopSlider(key);
    sliderTimers[key] = setInterval(() => {
        if (!sliderPaused[key] && getPublications(key).length > visibleSlides.value) {
            nextSlide(key);
        }
    }, 4500);
};

const stopSlider = (key) => {
    if (sliderTimers[key]) {
        clearInterval(sliderTimers[key]);
        delete sliderTimers[key];
    }
};

const handleResize = () => {
    viewportWidth.value = window.innerWidth;
    sections.filter((section) => section.design === "slider").forEach((section) => {
        const maxIndex = Math.max(0, getPublications(section.key).length - visibleSlides.value);
        sliderPositions[section.key] = Math.min(sliderIndex(section.key), maxIndex);
    });
};

onMounted(async () => {
    window.addEventListener("resize", handleResize);

    await Promise.allSettled(
        sections.map((section) => store.dispatch(section.action))
    );

    sections.filter((section) => section.design === "slider").forEach((section) => {
        startSlider(section.key);
    });
});

onUnmounted(() => {
    window.removeEventListener("resize", handleResize);
    Object.keys(sliderTimers).forEach(stopSlider);
});
</script>

<style scoped>
.seven-categories {
    width: 100%;
}

.category-section {
    padding: 48px 0;
    --category-accent: #bd2026;
}

.category-section:nth-child(even) {
    background: #f8f8f6;
}

.category-international,
.category-societe,
.category-necrologie {
    --category-accent: #bd2026;
}

.category-afrique,
.category-sport {
    --category-accent: #176b55;
}

.category-important,
.category-culture {
    --category-accent: #d58a22;
}

.section-header {
    min-height: 58px;
}

.section-icon {
    width: 48px;
    height: 48px;
    flex: 0 0 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--category-accent);
    color: #fff;
    border-radius: 8px;
    font-size: 22px;
}

.section-title {
    margin: 0;
    color: #202020;
    font-size: 25px;
    font-weight: 700;
}

.section-subtitle {
    margin: 4px 0 0;
    color: #777;
    font-size: 13px;
}

.section-link {
    color: var(--category-accent);
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    white-space: nowrap;
}

.section-link i {
    margin-left: 5px;
}

.politique-card {
    height: 100%;
    overflow: hidden;
    background: #fff;
    border: 1px solid #e9e9e9;
    border-radius: 8px;
    transition: transform .25s ease, box-shadow .25s ease;
}

.politique-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, .09);
}

.card-image-link {
    display: block;
    overflow: hidden;
}

.politique-image {
    display: block;
    width: 100%;
    height: 190px;
    object-fit: cover;
    transition: transform .35s ease;
}

.politique-card:hover .politique-image {
    transform: scale(1.04);
}

.politique-content {
    padding: 17px;
}

.politique-title {
    display: -webkit-box;
    overflow: hidden;
    color: #222;
    font-size: 17px;
    font-weight: 700;
    line-height: 1.4;
    text-decoration: none;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.politique-title:hover,
.economy-feature-title:hover,
.economy-small-title:hover,
.slider-title:hover {
    color: var(--category-accent);
}

.politique-excerpt {
    display: -webkit-box;
    overflow: hidden;
    margin: 10px 0 15px;
    color: #777;
    font-size: 13px;
    line-height: 1.6;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.publication-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 8px 15px;
    color: #888;
    font-size: 11px;
}

.publication-meta i {
    margin-right: 4px;
}

.grid-skeleton,
.economy-skeleton,
.economy-small-skeleton,
.slider-skeleton {
    background: linear-gradient(90deg, #eeeeee 25%, #f7f7f7 50%, #eeeeee 75%);
    background-size: 200% 100%;
    animation: skeleton-loading 1.4s infinite;
    border-radius: 8px;
}

.grid-skeleton {
    height: 330px;
}

@keyframes skeleton-loading {
    to {
        background-position: -200% 0;
    }
}

.economy-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    gap: 22px;
    height: 470px;
}

.economy-feature {
    min-width: 0;
    height: 100%;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    background: #fff;
    border: 1px solid #e9e9e9;
    border-radius: 8px;
}

.economy-feature-image {
    position: relative;
    display: block;
    height: 58%;
    min-height: 0;
    overflow: hidden;
}

.economy-feature-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .35s ease;
}

.economy-feature:hover .economy-feature-image img {
    transform: scale(1.04);
}

.feature-label,
.slider-feature-label {
    position: absolute;
    top: 14px;
    left: 14px;
    padding: 6px 10px;
    color: #fff;
    background: var(--category-accent);
    border-radius: 3px;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .5px;
}

.economy-feature-content {
    min-height: 0;
    flex: 1;
    padding: 17px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.economy-feature-title {
    display: -webkit-box;
    overflow: hidden;
    color: #222;
    font-size: 20px;
    font-weight: 700;
    line-height: 1.35;
    text-decoration: none;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.economy-excerpt {
    display: -webkit-box;
    overflow: hidden;
    margin: 9px 0 12px;
    color: #777;
    font-size: 13px;
    line-height: 1.5;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.economy-side {
    min-height: 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.economy-small-card {
    min-height: 0;
    flex: 1;
    display: flex;
    overflow: hidden;
    background: #fff;
    border: 1px solid #e9e9e9;
    border-radius: 8px;
}

.economy-small-image {
    width: 34%;
    flex: 0 0 34%;
    overflow: hidden;
}

.economy-small-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .3s ease;
}

.economy-small-card:hover .economy-small-image img {
    transform: scale(1.05);
}

.economy-small-content {
    min-width: 0;
    flex: 1;
    padding: 13px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 10px;
}

.economy-small-title {
    display: -webkit-box;
    overflow: hidden;
    color: #222;
    font-size: 15px;
    font-weight: 700;
    line-height: 1.4;
    text-decoration: none;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
}

.economy-small-date {
    color: #888;
    font-size: 11px;
}

.economy-small-date i {
    margin-right: 4px;
}

.economy-skeleton {
    height: 470px;
}

.economy-small-skeleton {
    flex: 1;
}

.slider-header-controls {
    display: flex;
    gap: 8px;
}

.slider-arrow {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #ddd;
    border-radius: 50%;
    background: #fff;
    color: #333;
    transition: all .2s ease;
}

.slider-arrow:hover {
    background: var(--category-accent);
    border-color: var(--category-accent);
    color: #fff;
}

.publication-slider {
    width: 100%;
}

.slider-viewport {
    overflow: hidden;
}

.slider-track {
    display: flex;
    gap: 18px;
    transition: transform .45s ease;
    will-change: transform;
}

.slider-card {
    min-width: calc((100% - 36px) / 3);
    max-width: calc((100% - 36px) / 3);
    overflow: hidden;
    background: #fff;
    border: 1px solid #e9e9e9;
    border-radius: 8px;
}

.slider-image-link {
    position: relative;
    display: block;
    height: 205px;
    overflow: hidden;
}

.slider-image-link img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .35s ease;
}

.slider-card:hover .slider-image-link img {
    transform: scale(1.05);
}

.slider-number {
    position: absolute;
    right: 12px;
    bottom: 12px;
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--category-accent);
    color: #fff;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 700;
}

.slider-card-content {
    padding: 17px;
}

.slider-category {
    display: inline-block;
    margin-bottom: 9px;
    color: var(--category-accent);
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .5px;
}

.slider-title {
    display: -webkit-box;
    overflow: hidden;
    color: #222;
    font-size: 17px;
    font-weight: 700;
    line-height: 1.4;
    text-decoration: none;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.slider-excerpt {
    display: -webkit-box;
    overflow: hidden;
    margin: 9px 0 13px;
    color: #777;
    font-size: 13px;
    line-height: 1.5;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.slider-footer {
    margin-top: 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.slider-dots {
    display: flex;
    align-items: center;
    gap: 7px;
}

.slider-dot {
    width: 8px;
    height: 8px;
    padding: 0;
    border: 0;
    border-radius: 50%;
    background: #ccc;
    transition: all .2s ease;
}

.slider-dot.active {
    width: 23px;
    border-radius: 5px;
    background: var(--category-accent);
}

.slider-counter {
    color: #777;
    font-size: 12px;
    font-weight: 700;
}

.slider-skeleton {
    min-width: calc((100% - 36px) / 3);
    height: 350px;
}

.empty-publications {
    padding: 30px 15px;
    color: #777;
    text-align: center;
    background: #fff;
    border: 1px solid #eee;
    border-radius: 8px;
}

@media (max-width: 991px) {
    .slider-card {
        min-width: calc((100% - 18px) / 2);
        max-width: calc((100% - 18px) / 2);
    }

    .slider-skeleton {
        min-width: calc((100% - 18px) / 2);
    }

    .economy-grid {
        gap: 15px;
    }

    .economy-feature-title {
        font-size: 17px;
    }

    .economy-small-title {
        font-size: 13px;
    }
}

@media (max-width: 767px) {
    .category-section {
        padding: 35px 0;
    }

    .section-title {
        font-size: 21px;
    }

    .section-subtitle {
        font-size: 12px;
    }

    .section-icon {
        width: 42px;
        height: 42px;
        flex-basis: 42px;
        font-size: 19px;
    }

    .economy-grid {
        height: auto;
        grid-template-columns: 1fr;
    }

    .economy-feature {
        min-height: 420px;
    }

    .economy-feature-image {
        height: 240px;
        flex: 0 0 240px;
    }

    .economy-side {
        gap: 10px;
    }

    .economy-small-card {
        min-height: 105px;
        flex: none;
    }

    .economy-small-image {
        width: 34%;
        flex-basis: 34%;
    }
}

@media (max-width: 576px) {
    .section-header {
        gap: 10px;
    }

    .section-header > .section-link {
        font-size: 11px;
    }

    .section-title {
        font-size: 18px;
    }

    .section-subtitle {
        max-width: 210px;
        font-size: 11px;
    }

    .slider-card {
        min-width: 100%;
        max-width: 100%;
    }

    .slider-skeleton {
        min-width: 100%;
    }

    .slider-image-link {
        height: 210px;
    }

    .slider-footer {
        gap: 10px;
    }

    .slider-counter {
        margin-left: auto;
    }

    .politique-image {
        height: 210px;
    }

    .grid-skeleton {
        height: 300px;
    }

    .slider-arrow {
        width: 33px;
        height: 33px;
    }
}
</style>
