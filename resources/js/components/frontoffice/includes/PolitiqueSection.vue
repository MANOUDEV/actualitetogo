
<template>
    <section class="politique-section py-5">
        <div class="container">
            <div class="section-header d-flex align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="section-icon">
                        <i class="bi bi-bank2"></i>
                    </div>
                    <div>
                        <h2 class="section-title mb-1">Togo Politique</h2>
                        <p class="section-subtitle mb-0">
                            Toute l'actualité politique togolaise.
                        </p>
                    </div>
                </div>
            </div>

            <div v-if="loading" class="row g-4">
                <div v-for="n in 6" :key="n" class="col-12 col-md-6 col-lg-4">
                    <div class="publication-skeleton"></div>
                </div>
            </div>

            <div v-else-if="publications.length" class="row g-4">
                <div
                    v-for="publication in publications.slice(0, 6)"
                    :key="publication.public_id || publication.slug"
                    class="col-12 col-md-6 col-lg-4"
                >
                    <article class="publication-card h-100">
                        <a
                            :href="`/${publication.slug || publication.public_id}`"
                            class="publication-content"
                        >
                            <div class="publication-image">
                                <img
                                    v-if="publication.cover_media?.file_url"
                                    :src="publication.cover_media.file_url"
                                    :alt="publication.cover_media.alt_text || publication.title"
                                    loading="lazy"
                                >
                                <div v-else class="publication-image-placeholder">
                                    <i class="bi bi-image"></i>
                                </div>
                            </div>

                            <div class="publication-body">
                                <h3 class="publication-title">
                                    {{ publication.title }}
                                </h3>

                                <p class="publication-excerpt">
                                    {{ getExcerpt(publication) }}
                                </p>
                            </div>
                        </a>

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
                    </article>
                </div>
            </div>

            <div v-else-if="error" class="empty-publications">
                {{ error }}
            </div>

            <div v-else class="empty-publications">
                Aucune publication politique disponible pour le moment.
            </div>

            <div class="text-center mt-4">
                <a href="/categorie/togo-politique" class="see-more-btn">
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
    store.state.home?.togoPolitique || []
);

const loading = computed(() =>
    store.getters["home/isHomeLoading"]("togoPolitique")
);

const error = computed(() =>
    store.getters["home/getHomeError"]("togoPolitique")
);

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

    return text.length > 160
        ? text.substring(0, 160) + "..."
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
        store.dispatch("home/fetchTogoPolitique");
    }
});
</script>

<style scoped>
.politique-section {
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
    background: #bd2026;
}

.section-icon {
    width: 48px;
    height: 48px;
    background: #bd2026;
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

.publication-card {
    border: 1px solid #e8ebef;
    border-radius: 8px;
    padding: 15px;
    display: flex;
    flex-direction: column;
    min-height: 100%;
    transition: all .25s ease;
}

.publication-card:hover {
    border-color: #bd2026;
    box-shadow: 0 7px 22px rgba(0, 0, 0, .06);
    transform: translateY(-3px);
}

.publication-content {
    text-decoration: none;
    flex: 1;
}

.publication-image {
    width: 100%;
    height: 190px;
    overflow: hidden;
    border-radius: 6px;
    margin-bottom: 16px;
    background: #f1f2f4;
}

.publication-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform .3s ease;
}

.publication-card:hover .publication-image img {
    transform: scale(1.04);
}

.publication-image-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #a0a6af;
    font-size: 40px;
}

.publication-body {
    padding: 0 3px;
}

.publication-title {
    color: #202630;
    font-size: 18px;
    font-weight: 750;
    line-height: 1.45;
    margin-bottom: 13px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.publication-card:hover .publication-title {
    color: #bd2026;
}

.publication-excerpt {
    color: #737d89;
    font-size: 13px;
    line-height: 1.7;
    margin-bottom: 20px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.publication-meta {
    border-top: 1px solid #edf0f3;
    padding: 13px 3px 0;
    display: flex;
    flex-direction: column;
    gap: 9px;
    color: #858c97;
    font-size: 12px;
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

.see-more-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 25px;
    background: #bd2026;
    color: #fff;
    border-radius: 5px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    transition: background .2s ease;
}

.see-more-btn:hover {
    background: #92171c;
    color: #fff;
}

.empty-publications {
    text-align: center;
    padding: 35px 15px;
    background: #f8f9fb;
    color: #777;
    border-radius: 8px;
}

.publication-skeleton {
    height: 390px;
    background: #f1f2f4;
    border-radius: 8px;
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

@media (max-width: 767px) {
    .section-title {
        font-size: 21px;
    }

    .publication-image {
        height: 200px;
    }
}
</style>
