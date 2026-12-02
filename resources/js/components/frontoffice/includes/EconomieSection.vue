
<template>
    <section class="economie-section py-5">
        <div class="container">
            <div class="section-header d-flex align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="section-icon">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div>
                        <h2 class="section-title mb-1">Économie</h2>
                        <p class="section-subtitle mb-0">
                            Toute l'actualité économique au Togo et dans le monde.
                        </p>
                    </div>
                </div>
            </div>

            <div v-if="loading" class="economy-grid">
                <div class="featured-skeleton"></div>
                <div class="secondary-list">
                    <div v-for="n in 4" :key="n" class="secondary-skeleton"></div>
                </div>
            </div>

            <div v-else-if="publications.length" class="economy-grid">
                <article
                    v-if="publications[0]"
                    class="featured-publication"
                >
                    <a
                        :href="getPublicationUrl(publications[0])"
                        class="featured-link"
                    >
                        <div class="featured-image">
                            <img
                                v-if="publications[0].cover_media?.file_url"
                                :src="publications[0].cover_media.file_url"
                                :alt="publications[0].cover_media.alt_text || publications[0].title"
                                loading="lazy"
                            >
                            <div v-else class="image-placeholder">
                                <i class="bi bi-image"></i>
                            </div>

                            <span class="featured-label">À LA UNE</span>
                        </div>

                        <div class="featured-content">
                            <h3 class="featured-title">
                                {{ publications[0].title }}
                            </h3>

                            <p class="featured-excerpt">
                                {{ getExcerpt(publications[0], 220) }}
                            </p>

                            <div class="featured-meta">
                                <span>
                                    <i class="bi bi-calendar3"></i>
                                    {{ formatDate(publications[0].published_at) }}
                                </span>

                                <span>
                                    <i class="bi bi-person-circle"></i>
                                    {{
                                        publications[0].author?.author_name ||
                                        publications[0].author?.full_name ||
                                        "Rédaction"
                                    }}
                                </span>
                            </div>
                        </div>
                    </a>
                </article>

                <div v-if="publications.length > 1" class="secondary-list">
                    <article
                        v-for="publication in publications.slice(1, 5)"
                        :key="publication.public_id || publication.slug"
                        class="secondary-publication"
                    >
                        <a
                            :href="getPublicationUrl(publication)"
                            class="secondary-link"
                        >
                            <div class="secondary-image">
                                <img
                                    v-if="publication.cover_media?.file_url"
                                    :src="publication.cover_media.file_url"
                                    :alt="publication.cover_media.alt_text || publication.title"
                                    loading="lazy"
                                >
                                <div v-else class="image-placeholder">
                                    <i class="bi bi-image"></i>
                                </div>
                            </div>

                            <div class="secondary-content">
                                <h3 class="secondary-title">
                                    {{ publication.title }}
                                </h3>

                                <div class="secondary-meta">
                                    <span>
                                        <i class="bi bi-calendar3"></i>
                                        {{ formatDate(publication.published_at) }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    </article>
                </div>
            </div>

            <div v-else-if="error" class="empty-publications">
                {{ error }}
            </div>

            <div v-else class="empty-publications">
                Aucune publication économique disponible pour le moment.
            </div>

            <div class="text-center mt-4">
                <a href="/categorie/economie" class="see-more-btn">
                    Voir plus de publications
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>
</template>

<script setup>
import { computed, onMounted } from "vue";
import { useStore } from "vuex";

const store = useStore();

const publications = computed(() =>
    store.state.home?.economie || []
);

const loading = computed(() =>
    store.getters["home/isHomeLoading"]("economie")
);

const error = computed(() =>
    store.getters["home/getHomeError"]("economie")
);

const getPublicationUrl = (publication) => {
    return `/${publication.slug || publication.public_id}`;
};

const getExcerpt = (publication, limit = 160) => {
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

    return text.length > limit
        ? text.substring(0, limit) + "..."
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

onMounted(() => {
    if (!publications.value.length) {
        store.dispatch("home/fetchEconomie");
    }
});
</script>

<style scoped>
.economie-section {
    background: #fff;
}

.section-header {
    border-bottom: 2px solid #edf0f3;
    padding-bottom: 18px;
    position: relative;
}

.section-header::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 75px;
    height: 3px;
    background: #176b55;
}

.section-icon {
    width: 48px;
    height: 48px;
    background: #176b55;
    color: #fff;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 23px;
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

.economy-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    gap: 22px;
    align-items: stretch;
    height: 470px;
}

.featured-publication {
    min-width: 0;
    min-height: 0;
    height: 100%;
    border: 1px solid #e8ebef;
    border-radius: 8px;
    overflow: hidden;
    transition: all .25s ease;
}

.featured-publication:hover,
.secondary-publication:hover {
    border-color: #176b55;
    box-shadow: 0 7px 22px rgba(0, 0, 0, .06);
}

.featured-link {
    height: 100%;
    display: flex;
    flex-direction: column;
    text-decoration: none;
    color: inherit;
}

.featured-image {
    position: relative;
    height: 58%;
    min-height: 0;
    flex-shrink: 0;
    overflow: hidden;
    background: #f1f2f4;
}

.featured-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform .3s ease;
}

.featured-publication:hover .featured-image img {
    transform: scale(1.04);
}

.featured-label {
    position: absolute;
    top: 15px;
    left: 15px;
    background: #176b55;
    color: #fff;
    padding: 7px 12px;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .6px;
}

.featured-content {
    flex: 1;
    min-height: 0;
    display: flex;
    flex-direction: column;
    padding: 17px 19px;
}

.featured-title {
    color: #202630;
    font-size: 21px;
    font-weight: 800;
    line-height: 1.4;
    margin-bottom: 10px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.featured-publication:hover .featured-title,
.secondary-publication:hover .secondary-title {
    color: #176b55;
}

.featured-excerpt {
    color: #737d89;
    font-size: 13px;
    line-height: 1.6;
    margin-bottom: 12px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.featured-meta {
    margin-top: auto;
    padding-top: 10px;
    border-top: 1px solid #edf0f3;
    display: flex;
    flex-wrap: wrap;
    gap: 10px 18px;
    color: #858c97;
    font-size: 11px;
}

.featured-meta span,
.secondary-meta span {
    display: flex;
    align-items: center;
    gap: 6px;
}

.secondary-list {
    min-width: 0;
    min-height: 0;
    height: 100%;
    display: grid;
    grid-template-rows: repeat(4, minmax(0, 1fr));
    gap: 12px;
}

.secondary-publication {
    min-width: 0;
    min-height: 0;
    border: 1px solid #e8ebef;
    border-radius: 8px;
    overflow: hidden;
    transition: all .25s ease;
}

.secondary-link {
    display: flex;
    align-items: stretch;
    gap: 13px;
    height: 100%;
    text-decoration: none;
    color: inherit;
    padding: 10px;
}

.secondary-image {
    width: 34%;
    min-width: 34%;
    height: 100%;
    overflow: hidden;
    border-radius: 5px;
    background: #f1f2f4;
}

.secondary-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform .3s ease;
}

.secondary-publication:hover .secondary-image img {
    transform: scale(1.05);
}

.image-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #a0a6af;
    font-size: 35px;
}

.secondary-content {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 10px;
}

.secondary-title {
    color: #202630;
    font-size: 15px;
    font-weight: 750;
    line-height: 1.45;
    margin: 0;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.secondary-meta {
    color: #858c97;
    font-size: 11px;
}

.see-more-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 25px;
    background: #176b55;
    color: #fff;
    border-radius: 5px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    transition: background .2s ease;
}

.see-more-btn:hover {
    background: #10513f;
    color: #fff;
}

.empty-publications {
    text-align: center;
    padding: 35px 15px;
    background: #f8f9fb;
    color: #777;
    border-radius: 8px;
}

.featured-skeleton,
.secondary-skeleton {
    background: #f1f2f4;
    border-radius: 8px;
    animation: pulse 1.3s infinite alternate;
}

.featured-skeleton {
    height: 470px;
}

.secondary-skeleton {
    height: 100%;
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
    .economy-grid {
        height: 430px;
        gap: 15px;
    }

    .featured-title {
        font-size: 18px;
    }

    .secondary-link {
        gap: 9px;
        padding: 8px;
    }

    .secondary-title {
        font-size: 13px;
    }
}

@media (max-width: 767px) {
    .section-title {
        font-size: 21px;
    }

    .economy-grid {
        height: auto;
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .featured-publication {
        height: 430px;
    }

    .featured-image {
        height: 55%;
    }

    .secondary-list {
        height: auto;
        grid-template-rows: none;
        grid-auto-rows: 115px;
        gap: 10px;
    }

    .secondary-publication {
        height: 115px;
    }

    .secondary-image {
        width: 32%;
        min-width: 32%;
    }

    .secondary-title {
        font-size: 14px;
    }

    .featured-title {
        font-size: 19px;
    }

    .featured-excerpt {
        font-size: 12px;
    }

    .featured-skeleton {
        height: 430px;
    }

    .secondary-skeleton {
        height: 115px;
    }
}
</style>
