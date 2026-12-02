
@extends('layouts.base')

@section('title', 'Toutes les catégories | Togo Actualité')
@section('meta_description', 'Explorez toutes les catégories de Togo Actualité et retrouvez les actualités, annonces, événements et reportages classés par rubrique au Togo et ailleurs.')
@section('meta_keywords', 'catégories Togo Actualité, rubriques actualité Togo, politique, économie, société, sport, culture, informations Togo')

@section('og_title', 'Toutes les catégories | Togo Actualité')
@section('og_description', 'Découvrez toutes les rubriques de Togo Actualité et accédez facilement aux actualités et publications qui vous intéressent.')
@section('og_image', asset('assets/images/logo-togoactualite.png'))
@section('og_image_alt', 'Logo Togo Actualité')
@section('og_type', 'website')

@section('twitter_title', 'Toutes les catégories | Togo Actualité')
@section('twitter_description', 'Explorez les rubriques de Togo Actualité et retrouvez toutes nos publications.')
@section('twitter_image', asset('assets/images/logo-togoactualite.png'))
@section('twitter_image_alt', 'Logo Togo Actualité')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/includes/oneSlugPage/categories.css') }}">
@endpush

@section('content')
@include('includes.header')

<main class="ta-categories-page">
    <section class="ta-categories-hero">
        <div class="container">
            <div class="ta-categories-hero-content">
                <div class="ta-categories-breadcrumb">
                    <a href="{{ url('/') }}">Accueil</a>
                    <i class="fas fa-chevron-right"></i>
                    <span>Catégories</span>
                </div>

                <span class="ta-categories-eyebrow">
                    <span></span>
                    NOS RUBRIQUES
                </span>

                <h1>Toutes les catégories</h1>

                <p>
                    Explorez nos différentes rubriques et retrouvez les informations
                    qui vous intéressent parmi toutes nos publications.
                </p>

                <div class="ta-categories-hero-stats">
                    <div class="ta-categories-stat">
                        <i class="fas fa-layer-group"></i>
                        <div>
                            <strong>{{ number_format($categories->total(), 0, ',', ' ') }}</strong>
                            <span>Catégories</span>
                        </div>
                    </div>

                    <div class="ta-categories-stat-divider"></div>

                    <div class="ta-categories-stat">
                        <i class="fas fa-newspaper"></i>
                        <div>
                            <strong>{{ number_format($categories->sum('publications_count'), 0, ',', ' ') }}</strong>
                            <span>Publications sur cette page</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ta-categories-section">
        <div class="container">
            <div class="ta-categories-section-heading">
                <div>
                    <span class="ta-categories-section-label">EXPLOREZ NOS RUBRIQUES</span>
                    <h2>Découvrez nos catégories</h2>
                    <p>Choisissez une rubrique pour consulter ses dernières actualités.</p>
                </div>
            </div>

            <div class="ta-categories-search-panel">
                <form id="taCategoriesSearchForm"
                      action="{{ url('/all-categories') }}"
                      method="GET"
                      autocomplete="off">
                    <div class="ta-categories-search-icon">
                        <i class="fas fa-search"></i>
                    </div>

                    <div class="ta-categories-search-field">
                        <label for="taCategoriesSearch">Rechercher une catégorie</label>
                        <input
                            type="search"
                            id="taCategoriesSearch"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Nom, slug ou nombre de publications..."
                            maxlength="100"
                            aria-describedby="taCategoriesSearchHint"
                        >
                    </div>

                    <button type="submit" class="ta-categories-search-button">
                        Rechercher
                        <i class="fas fa-arrow-right"></i>
                    </button>

                    <button type="button"
                            id="taCategoriesClear"
                            class="ta-categories-clear-button"
                            aria-label="Effacer la recherche"
                            title="Effacer la recherche">
                        <i class="fas fa-times"></i>
                    </button>
                </form>

                <div class="ta-categories-search-hint" id="taCategoriesSearchHint">
                    <i class="fas fa-info-circle"></i>
                    Vous pouvez rechercher par nom, par slug ou par nombre exact de publications.
                </div>
            </div>

            <div class="ta-categories-results-header">
                <div>
                    <h3>Les rubriques</h3>
                    <span id="taCategoriesResultCount">
                        {{ $categories->total() }} catégorie(s) trouvée(s)
                    </span>
                </div>

                <div class="ta-categories-sort-label">
                    <i class="fas fa-sort-amount-down"></i>
                    Classées par publications
                </div>
            </div>

            <div id="taCategoriesLoading" class="ta-categories-loading" hidden>
                <span class="ta-categories-spinner"></span>
                <span>Recherche des catégories...</span>
            </div>

            <div id="taCategoriesGrid" class="ta-categories-grid" aria-live="polite">
                @forelse($categories as $category)
                    <a href="{{ url('/' . $category->slug) }}" class="ta-category-card">
                        <div class="ta-category-card-top">
                            <span class="ta-category-card-icon">
                                <i class="fas fa-folder-open"></i>
                            </span>
                            <span class="ta-category-card-arrow">
                                <i class="fas fa-arrow-up"></i>
                            </span>
                        </div>

                        <div class="ta-category-card-content">
                            <h3>{{ $category->name }}</h3>

                            @if($category->description)
                                <p>{{ \Illuminate\Support\Str::limit(strip_tags($category->description), 115) }}</p>
                            @else
                                <p>Découvrez toutes les actualités et publications de cette rubrique.</p>
                            @endif
                        </div>

                        <div class="ta-category-card-footer">
                            <span class="ta-category-publication-count">
                                <i class="far fa-newspaper"></i>
                                {{ number_format($category->publications_count, 0, ',', ' ') }}
                                publication(s)
                            </span>
                            <span class="ta-category-card-link">Explorer</span>
                        </div>
                    </a>
                @empty
                    <div class="ta-categories-empty">
                        <div class="ta-categories-empty-icon">
                            <i class="fas fa-folder-open"></i>
                        </div>
                        <h3>Aucune catégorie disponible</h3>
                        <p>Les catégories seront affichées ici dès qu'elles seront disponibles.</p>
                    </div>
                @endforelse
            </div>

            <div id="taCategoriesEmptySearch" class="ta-categories-empty" hidden>
                <div class="ta-categories-empty-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3>Aucun résultat trouvé</h3>
                <p>Nous n'avons trouvé aucune catégorie correspondant à votre recherche.</p>
                <button type="button" id="taCategoriesResetSearch">
                    Voir toutes les catégories
                </button>
            </div>

            <div id="taCategoriesError" class="ta-categories-error" hidden>
                <i class="fas fa-exclamation-circle"></i>
                <span id="taCategoriesErrorMessage">
                    Une erreur est survenue. Veuillez réessayer.
                </span>
                <button type="button" id="taCategoriesRetry">Réessayer</button>
            </div>

            <nav id="taCategoriesPagination"
                 class="ta-categories-pagination"
                 aria-label="Pagination des catégories">
                @if($categories->hasPages())
                    <button type="button"
                            class="ta-pagination-button"
                            data-page="{{ max(1, $categories->currentPage() - 1) }}"
                            {{ $categories->onFirstPage() ? 'disabled' : '' }}
                            aria-label="Page précédente">
                        <i class="fas fa-chevron-left"></i>
                    </button>

                    @for($page = 1; $page <= $categories->lastPage(); $page++)
                        <button type="button"
                                class="ta-pagination-button {{ $page === $categories->currentPage() ? 'active' : '' }}"
                                data-page="{{ $page }}"
                                aria-label="Page {{ $page }}"
                                {{ $page === $categories->currentPage() ? 'aria-current=page' : '' }}>
                            {{ $page }}
                        </button>
                    @endfor

                    <button type="button"
                            class="ta-pagination-button"
                            data-page="{{ min($categories->lastPage(), $categories->currentPage() + 1) }}"
                            {{ !$categories->hasMorePages() ? 'disabled' : '' }}
                            aria-label="Page suivante">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                @endif
            </nav>

            <div class="ta-categories-bottom-note">
                <i class="fas fa-check-circle"></i>
                <span>Les catégories sont classées selon le nombre de publications publiées.</span>
            </div>
        </div>
    </section>
</main>

@include('includes.footer')
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('taCategoriesSearchForm');
    const input = document.getElementById('taCategoriesSearch');
    const clearButton = document.getElementById('taCategoriesClear');
    const resetButton = document.getElementById('taCategoriesResetSearch');
    const grid = document.getElementById('taCategoriesGrid');
    const pagination = document.getElementById('taCategoriesPagination');
    const loading = document.getElementById('taCategoriesLoading');
    const emptySearch = document.getElementById('taCategoriesEmptySearch');
    const errorBox = document.getElementById('taCategoriesError');
    const errorMessage = document.getElementById('taCategoriesErrorMessage');
    const retryButton = document.getElementById('taCategoriesRetry');
    const resultCount = document.getElementById('taCategoriesResultCount');

    if (!form || !input || !grid || !pagination) return;

    let debounceTimer = null;
    let activeController = null;
    let currentSearch = input.value.trim();
    let currentPage = {{ $categories->currentPage() }};
    let requestNumber = 0;

    function createElement(tag, className, text) {
        const element = document.createElement(tag);
        if (className) element.className = className;
        if (text !== undefined) element.textContent = text;
        return element;
    }

    function createIcon(className) {
        const icon = document.createElement('i');
        icon.className = className;
        return icon;
    }

    function renderCategories(categories) {
        grid.replaceChildren();

        categories.forEach(function (category) {
            const card = createElement('a', 'ta-category-card');
            card.href = category.url;

            const top = createElement('div', 'ta-category-card-top');
            const iconContainer = createElement('span', 'ta-category-card-icon');
            iconContainer.appendChild(createIcon('fas fa-folder-open'));

            const arrow = createElement('span', 'ta-category-card-arrow');
            arrow.appendChild(createIcon('fas fa-arrow-up'));

            top.append(iconContainer, arrow);

            const content = createElement('div', 'ta-category-card-content');
            content.appendChild(createElement('h3', '', category.name));

            const description = category.description
                ? category.description.replace(/<[^>]*>/g, '').trim()
                : 'Découvrez toutes les actualités et publications de cette rubrique.';

            const paragraph = createElement('p', '', description);
            content.appendChild(paragraph);

            const footer = createElement('div', 'ta-category-card-footer');
            const count = createElement('span', 'ta-category-publication-count');
            count.appendChild(createIcon('far fa-newspaper'));
            count.appendChild(document.createTextNode(
                ' ' + Number(category.publications_count).toLocaleString('fr-FR') + ' publication(s)'
            ));

            const explore = createElement('span', 'ta-category-card-link', 'Explorer');
            footer.append(count, explore);

            card.append(top, content, footer);
            grid.appendChild(card);
        });
    }

    function renderPagination(data) {
        pagination.replaceChildren();

        if (!data || data.last_page <= 1) return;

        function addButton(page, label, iconClass, disabled, active) {
            const button = createElement('button', 'ta-pagination-button' + (active ? ' active' : ''));
            button.type = 'button';
            button.dataset.page = page;
            button.disabled = disabled;
            button.setAttribute('aria-label', label);

            if (iconClass) {
                button.appendChild(createIcon(iconClass));
            } else {
                button.textContent = page;
            }

            if (active) button.setAttribute('aria-current', 'page');
            pagination.appendChild(button);
        }

        addButton(
            Math.max(1, data.current_page - 1),
            'Page précédente',
            'fas fa-chevron-left',
            data.current_page <= 1,
            false
        );

        let start = Math.max(1, data.current_page - 2);
        let end = Math.min(data.last_page, data.current_page + 2);

        if (start > 1) {
            addButton(1, 'Page 1', null, false, data.current_page === 1);
            if (start > 2) {
                const dots = createElement('span', 'ta-pagination-dots', '…');
                pagination.appendChild(dots);
            }
        }

        for (let page = start; page <= end; page++) {
            addButton(page, 'Page ' + page, null, false, page === data.current_page);
        }

        if (end < data.last_page) {
            if (end < data.last_page - 1) {
                const dots = createElement('span', 'ta-pagination-dots', '…');
                pagination.appendChild(dots);
            }
            addButton(data.last_page, 'Page ' + data.last_page, null, false, data.current_page === data.last_page);
        }

        addButton(
            Math.min(data.last_page, data.current_page + 1),
            'Page suivante',
            'fas fa-chevron-right',
            data.current_page >= data.last_page,
            false
        );
    }

    function updateUrl(search, page) {
        const url = new URL(window.location.href);

        if (search) url.searchParams.set('search', search);
        else url.searchParams.delete('search');

        if (page > 1) url.searchParams.set('page', page);
        else url.searchParams.delete('page');

        window.history.replaceState({}, '', url);
    }

    async function loadCategories(search, page = 1) {
        if (activeController) activeController.abort();

        activeController = new AbortController();
        const controller = activeController;
        const thisRequest = ++requestNumber;

        loading.hidden = false;
        errorBox.hidden = true;
        emptySearch.hidden = true;
        pagination.hidden = true;

        grid.classList.add('is-loading');

        const url = new URL(form.action, window.location.origin);
        if (search) url.searchParams.set('search', search);
        url.searchParams.set('page', page);

        try {
            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: controller.signal,
                credentials: 'same-origin'
            });

            const result = await response.json();

            if (thisRequest !== requestNumber) return;

            if (response.status === 429) {
                const wait = Number(result.retry_after || 60);
                throw new Error('Trop de recherches. Veuillez patienter ' + wait + ' seconde(s) avant de réessayer.');
            }

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Impossible de charger les catégories.');
            }

            currentSearch = search;
            currentPage = result.pagination.current_page;

            renderCategories(result.data);
            renderPagination(result.pagination);

            resultCount.textContent =
                result.pagination.total.toLocaleString('fr-FR') + ' catégorie(s) trouvée(s)';

            grid.hidden = result.data.length === 0;
            emptySearch.hidden = result.data.length !== 0;
            pagination.hidden = result.pagination.last_page <= 1;

            updateUrl(search, currentPage);
        } catch (error) {
            if (error.name === 'AbortError') return;

            errorMessage.textContent = error.message || 'Une erreur est survenue. Veuillez réessayer.';
            errorBox.hidden = false;
            grid.hidden = true;
        } finally {
            if (thisRequest === requestNumber) {
                loading.hidden = true;
                grid.classList.remove('is-loading');
            }
        }
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        clearTimeout(debounceTimer);
        loadCategories(input.value.trim(), 1);
    });

    input.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        const search = input.value.trim();

        debounceTimer = setTimeout(function () {
            loadCategories(search, 1);
        }, 400);
    });

    clearButton.addEventListener('click', function () {
        input.value = '';
        clearTimeout(debounceTimer);
        loadCategories('', 1);
        input.focus();
    });

    resetButton.addEventListener('click', function () {
        input.value = '';
        loadCategories('', 1);
    });

    retryButton.addEventListener('click', function () {
        loadCategories(currentSearch, currentPage);
    });

    pagination.addEventListener('click', function (event) {
        const button = event.target.closest('[data-page]');
        if (!button || button.disabled) return;

        loadCategories(currentSearch, Number(button.dataset.page));
    });

    window.addEventListener('popstate', function () {
        const url = new URL(window.location.href);
        const search = url.searchParams.get('search') || '';
        const page = Math.max(1, Number(url.searchParams.get('page') || 1));

        input.value = search;
        loadCategories(search, page);
    });
});
</script>
@endpush
