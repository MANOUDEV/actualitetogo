
@extends('layouts.base')

@section('title', 'Rechercher une publication | Togo Actualité')
@section('meta_description', 'Recherchez rapidement les actualités, articles et publications de Togo Actualité par titre, catégorie, tag ou auteur.')
@section('meta_keywords', 'recherche actualité Togo, rechercher publication, articles Togo, Togo Actualité')

@section('og_title', 'Rechercher une publication | Togo Actualité')
@section('og_description', 'Retrouvez facilement les publications de Togo Actualité grâce à notre moteur de recherche.')
@section('og_image', asset('assets/images/logo-togoactualite.png'))
@section('og_image_alt', 'Logo Togo Actualité')
@section('og_type', 'website')

@section('twitter_title', 'Rechercher une publication | Togo Actualité')
@section('twitter_description', 'Recherchez les actualités et publications de Togo Actualité.')
@section('twitter_image', asset('assets/images/logo-togoactualite.png'))
@section('twitter_image_alt', 'Logo Togo Actualité')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/includes/oneSlugPage/search-post.css') }}">
@endpush

@section('content')
    @include('includes.header')

    <main class="search-post-page">
        <section class="search-post-hero">
            <div class="search-post-container container">
                <nav class="search-post-breadcrumb" aria-label="Fil d'Ariane">
                    <a href="{{ url('/') }}">Accueil</a>
                    <span>/</span>
                    <span>Recherche</span>
                </nav>

                <div class="search-post-hero-content">
                    <span class="search-post-eyebrow">Toute l'actualité à portée de main</span>
                    <h1>Que recherchez-vous ?</h1>
                    <p>
                        Retrouvez les publications qui vous intéressent parmi toutes nos actualités.
                    </p>

                    <form id="searchPostForm" class="search-post-form" action="{{ url('/search-post') }}" method="GET">
                        <div class="search-post-input-wrapper">
                            <span class="search-post-search-icon" aria-hidden="true">⌕</span>

                            <input
                                type="search"
                                id="searchPostInput"
                                name="search"
                                value="{{ $search }}"
                                placeholder="Rechercher un article, un sujet, un auteur..."
                                maxlength="100"
                                autocomplete="off"
                                aria-label="Rechercher une publication"
                            >

                            <button type="button" id="searchPostClear" aria-label="Effacer la recherche">
                                ×
                            </button>
                        </div>

                        <button type="submit" class="search-post-submit">
                            Rechercher
                        </button>
                    </form>

                    <div class="search-post-search-hint">
                        Recherchez par titre, mot-clé, catégorie, tag ou auteur.
                    </div>
                </div>
            </div>
        </section>

        <section class="search-post-results-section container">
            <div class="search-post-container">
                <div class="search-post-results-heading">
                    <div>
                        <span class="search-post-section-kicker" id="searchPostKicker">
                            {{ $search !== '' ? 'Résultats de recherche' : 'À découvrir' }}
                        </span>

                        <h2 id="searchPostHeading">
                            {{ $search !== '' ? 'Publications trouvées' : 'Les publications à la une' }}
                        </h2>

                        <p id="searchPostDescription">
                            {{ $search !== '' ? 'Les publications correspondant à votre recherche.' : 'Les dix publications les plus récemment publiées.' }}
                        </p>
                    </div>

                    <span class="search-post-result-count" id="searchPostCount">
                        {{ number_format($publications->total(), 0, ',', ' ') }}
                        publication(s)
                    </span>
                </div>

                <div id="searchPostLoading" class="search-post-loading" hidden>
                    <span class="search-post-spinner"></span>
                    <span>Recherche en cours...</span>
                </div>

                <div id="searchPostError" class="search-post-error" hidden></div>

                <div id="searchPostGrid" class="search-post-grid">
                    @foreach($publications as $publication)
                        @php
                            $publicationTitle = $publication->short_title ?: $publication->title;
                            $publicationExcerpt = $publication->excerpt ?: $publication->short_content;
                            $coverUrl = $publication->coverMedia?->file_url;
                        @endphp

                        <article class="search-post-card">
                            <a href="{{ url('/' . $publication->slug) }}" class="search-post-card-image">
                                <img
                                    src="{{ $coverUrl ?: asset('assets/images/logo-togoactualite.png') }}"
                                    alt="{{ $publication->coverMedia?->alt_text ?: $publicationTitle }}"
                                    loading="lazy"
                                    onerror="this.onerror=null;this.src='{{ asset('assets/images/logo-togoactualite.png') }}';"
                                >
                            </a>

                            <div class="search-post-card-content">
                                @if($publication->publicationType?->name)
                                    <span class="search-post-card-type">
                                        {{ $publication->publicationType->name }}
                                    </span>
                                @endif

                                <h3>
                                    <a href="{{ url('/' . $publication->slug) }}">
                                        {{ $publicationTitle }}
                                    </a>
                                </h3>

                                @if($publicationExcerpt)
                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($publicationExcerpt), 145) }}</p>
                                @endif

                                <div class="search-post-card-meta">
                                    <span>
                                        {{ $publication->published_at?->translatedFormat('d M Y') }}
                                    </span>

                                    <a href="{{ url('/' . $publication->slug) }}">
                                        Lire l'article →
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div id="searchPostEmpty" class="search-post-empty" @if($publications->count()) hidden @endif>
                    <div class="search-post-empty-icon">⌕</div>
                    <h3>Aucune publication trouvée</h3>
                    <p>Essayez avec un autre mot-clé ou une autre expression.</p>
                </div>

                <div id="searchPostPagination" class="search-post-pagination">
                    {{ $publications->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </section>
    </main>

    @include('includes.footer')
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('searchPostForm');
    const input = document.getElementById('searchPostInput');
    const clearButton = document.getElementById('searchPostClear');
    const grid = document.getElementById('searchPostGrid');
    const loading = document.getElementById('searchPostLoading');
    const error = document.getElementById('searchPostError');
    const empty = document.getElementById('searchPostEmpty');
    const pagination = document.getElementById('searchPostPagination');
    const count = document.getElementById('searchPostCount');
    const kicker = document.getElementById('searchPostKicker');
    const heading = document.getElementById('searchPostHeading');
    const description = document.getElementById('searchPostDescription');

    if (!form || !input || !grid) {
        return;
    }

    const endpoint = @json(url('/search-post'));
    const fallbackImage = @json(asset('assets/images/logo-togoactualite.png'));
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    let debounceTimer = null;
    let controller = null;
    let currentSearch = input.value.trim();
    let currentPage = 1;

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (character) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[character];
        });
    }

    function renderPublication(publication) {
        const title = escapeHtml(publication.title || 'Publication sans titre');
        const excerpt = escapeHtml(publication.excerpt || '');
        const type = escapeHtml(publication.publication_type || '');
        const author = escapeHtml(publication.author_name || '');
        const date = escapeHtml(publication.published_at || '');
        const url = escapeHtml(publication.url || '#');
        const image = escapeHtml(publication.image_url || fallbackImage);
        const alt = escapeHtml(publication.image_alt || publication.title || '');

        return `
            <article class="search-post-card">
                <a href="${url}" class="search-post-card-image">
                    <img src="${image}" alt="${alt}" loading="lazy"
                        onerror="this.onerror=null;this.src='${escapeHtml(fallbackImage)}';">
                </a>
                <div class="search-post-card-content">
                    ${type ? `<span class="search-post-card-type">${type}</span>` : ''}
                    <h3><a href="${url}">${title}</a></h3>
                    ${excerpt ? `<p>${excerpt.length > 145 ? excerpt.substring(0, 145) + '...' : excerpt}</p>` : ''}
                    <div class="search-post-card-meta">
                        <span>${date}</span>
                        <a href="${url}">Lire l'article →</a>
                    </div>
                    ${author ? `<span class="search-post-card-author">Par ${author}</span>` : ''}
                </div>
            </article>
        `;
    }

    function renderPagination(data) {
        if (!data || data.last_page <= 1) {
            pagination.innerHTML = '';
            return;
        }

        const current = data.current_page;
        const last = data.last_page;
        const pages = new Set([1, last]);

        for (let page = Math.max(1, current - 2); page <= Math.min(last, current + 2); page++) {
            pages.add(page);
        }

        const sortedPages = [...pages].sort((a, b) => a - b);
        let html = '<nav aria-label="Pagination"><ul class="pagination">';

        if (current > 1) {
            html += `<li class="page-item"><button class="page-link" data-page="${current - 1}">Précédent</button></li>`;
        }

        let previous = 0;

        sortedPages.forEach(function (page) {
            if (previous && page - previous > 1) {
                html += '<li class="page-item disabled"><span class="page-link">…</span></li>';
            }

            html += `
                <li class="page-item ${page === current ? 'active' : ''}">
                    <button class="page-link" data-page="${page}" ${page === current ? 'aria-current="page"' : ''}>
                        ${page}
                    </button>
                </li>
            `;

            previous = page;
        });

        if (current < last) {
            html += `<li class="page-item"><button class="page-link" data-page="${current + 1}">Suivant</button></li>`;
        }

        html += '</ul></nav>';
        pagination.innerHTML = html;
    }

    function updateUrl(search, page) {
        const url = new URL(endpoint, window.location.origin);

        if (search) {
            url.searchParams.set('search', search);
        }

        if (page > 1) {
            url.searchParams.set('page', page);
        }

        window.history.replaceState({}, '', url.pathname + url.search);
    }

    function updateHeading(search, total) {
        const hasSearch = search.length > 0;

        kicker.textContent = hasSearch ? 'Résultats de recherche' : 'À découvrir';
        heading.textContent = hasSearch ? 'Publications trouvées' : 'Les publications à la une';
        description.textContent = hasSearch
            ? `Résultats correspondant à : ${search}`
            : 'Les dix publications les plus récemment publiées.';

        count.textContent = `${Number(total || 0).toLocaleString('fr-FR')} publication(s)`;
    }

    async function searchPublications(search, page = 1) {
        if (controller) {
            controller.abort();
        }

        controller = new AbortController();
        currentSearch = search;
        currentPage = page;

        loading.hidden = false;
        error.hidden = true;
        empty.hidden = true;

        const url = new URL(endpoint, window.location.origin);

        if (search) {
            url.searchParams.set('search', search);
        }

        url.searchParams.set('page', page);

        try {
            const response = await fetch(url.toString(), {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    ...(csrfToken ? {'X-CSRF-TOKEN': csrfToken} : {})
                },
                credentials: 'same-origin',
                signal: controller.signal
            });

            const result = await response.json();

            if (!response.ok) {
                if (response.status === 429) {
                    throw new Error(result.message || 'Trop de recherches. Veuillez patienter.');
                }

                throw new Error(result.message || 'Une erreur est survenue pendant la recherche.');
            }

            const publications = Array.isArray(result.data) ? result.data : [];

            grid.innerHTML = publications.map(renderPublication).join('');
            grid.hidden = publications.length === 0;
            empty.hidden = publications.length !== 0;

            updateHeading(search, result.pagination?.total || 0);
            renderPagination(result.pagination);

            updateUrl(search, page);
        } catch (exception) {
            if (exception.name === 'AbortError') {
                return;
            }

            grid.innerHTML = '';
            grid.hidden = true;
            pagination.innerHTML = '';
            empty.hidden = true;

            error.textContent = exception.message || 'Impossible de charger les publications.';
            error.hidden = false;
        } finally {
            loading.hidden = true;
        }
    }

    function scheduleSearch() {
        clearTimeout(debounceTimer);

        const search = input.value.trim();

        if (search.length > 100) {
            return;
        }

        debounceTimer = setTimeout(function () {
            searchPublications(search, 1);
        }, 400);
    }

    input.addEventListener('input', scheduleSearch);

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        clearTimeout(debounceTimer);
        searchPublications(input.value.trim(), 1);
    });

    clearButton.addEventListener('click', function () {
        input.value = '';
        input.focus();
        clearTimeout(debounceTimer);
        searchPublications('', 1);
    });

    pagination.addEventListener('click', function (event) {
        const button = event.target.closest('button[data-page]');

        if (!button) {
            return;
        }

        searchPublications(currentSearch, Number(button.dataset.page));
    });

    window.addEventListener('popstate', function () {
        const params = new URLSearchParams(window.location.search);
        const search = (params.get('search') || '').slice(0, 100);
        const page = Math.max(1, Number(params.get('page') || 1));

        input.value = search;
        searchPublications(search, page);
    });

    if (currentSearch !== '') {
        searchPublications(currentSearch, 1);
    }
});
</script>
@endpush
