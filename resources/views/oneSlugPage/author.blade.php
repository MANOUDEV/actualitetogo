
@extends('layouts.base')

@section('title', ($author->author_name ?: 'Auteur') . ' | Togo Actualité')
@section('meta_description', 'Retrouvez les publications de ' . ($author->author_name ?: 'cet auteur') . ' sur Togo Actualité.')
@section('meta_keywords', ($author->author_name ?: 'auteur') . ', auteur Togo, publications, actualité Togo, Togo Actualité')

@section('og_title', ($author->author_name ?: 'Auteur') . ' | Togo Actualité')
@section('og_description', 'Découvrez les publications de ' . ($author->author_name ?: 'cet auteur') . ' sur Togo Actualité.')
@section('og_image', asset('assets/images/logo-togoactualite.png'))
@section('og_image_alt', 'Logo Togo Actualité')
@section('og_type', 'website')

@section('twitter_title', ($author->author_name ?: 'Auteur') . ' | Togo Actualité')
@section('twitter_description', 'Retrouvez les publications de ' . ($author->author_name ?: 'cet auteur') . ' sur Togo Actualité.')
@section('twitter_image', asset('assets/images/logo-togoactualite.png'))
@section('twitter_image_alt', 'Logo Togo Actualité')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/includes/oneSlugPage/author.css') }}">
@endpush

@section('content')
    @include('includes.header')

    <main class="author-page">
        <section class="author-hero">
            <div class="author-container container">
                <nav class="author-breadcrumb" aria-label="Fil d'Ariane">
                    <a href="{{ url('/') }}">Accueil</a>
                    <span>/</span>
                    <span>Auteur</span>
                    <span>/</span>
                    <span>{{ $author->author_name ?: 'Auteur' }}</span>
                </nav>

                <div class="author-profile">
                    <div class="author-avatar" aria-hidden="true">
                        <span>{{ $author->author_name ? mb_strtoupper(mb_substr($author->author_name, 0, 1)) : 'A' }}</span>
                    </div>

                    <div class="author-profile-content">
                        <span class="author-eyebrow">Nos contributeurs</span>

                        <h1>
                            {{ $author->author_name ?: 'Auteur sans pseudonyme renseigné' }}
                        </h1>

                        <p>
                            Retrouvez les articles et les publications de cet auteur sur Togo Actualité.
                        </p>

                        <div class="author-stat">
                            <span class="author-stat-number">
                                {{ number_format($author->publications_count, 0, ',', ' ') }}
                            </span>
                            <span>
                                {{ $author->publications_count > 1 ? 'publications' : 'publication' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="author-publications container">
            <div class="author-container">
                <div class="author-section-heading">
                    <div>
                        <span class="author-section-kicker">Toutes ses contributions</span>
                        <h2>Publications de l'auteur</h2>
                    </div>
                    <span class="author-total">
                        {{ number_format($publications->total(), 0, ',', ' ') }}
                        résultat(s)
                    </span>
                </div>

                @if($publications->count())
                    <div class="author-publication-grid">
                        @foreach($publications as $publication)
                            @php
                                $publicationTitle = $publication->short_title ?: $publication->title;
                                $publicationExcerpt = $publication->excerpt ?: $publication->short_content;
                                $coverUrl = $publication->coverMedia?->file_url;
                            @endphp

                            <article class="author-publication-card">
                                <a
                                    href="{{ url('/' . $publication->slug) }}"
                                    class="author-publication-image"
                                    aria-label="Lire {{ $publicationTitle }}"
                                >
                                    <img
                                        src="{{ $coverUrl ?: asset('assets/images/logo-togoactualite.png') }}"
                                        alt="{{ $publication->coverMedia?->alt_text ?: $publicationTitle }}"
                                        loading="lazy"
                                        onerror="this.onerror=null;this.src='{{ asset('assets/images/logo-togoactualite.png') }}';"
                                    >
                                </a>

                                <div class="author-publication-content">
                                    @if($publication->publicationType?->name)
                                        <span class="author-publication-type">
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

                                    <div class="author-publication-meta">
                                        @if($publication->published_at)
                                            <span>
                                                {{ $publication->published_at->translatedFormat('d M Y') }}
                                            </span>
                                        @endif

                                        <a href="{{ url('/' . $publication->slug) }}">
                                            Lire l'article
                                            <span aria-hidden="true">→</span>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="author-pagination">
                        {{ $publications->links('pagination::bootstrap-5') }}
                    </div>
                @else
                    <div class="author-empty">
                        <div class="author-empty-icon">📰</div>
                        <h3>Aucune publication pour le moment</h3>
                        <p>Cet auteur n'a pas encore de publication disponible.</p>
                        <a href="{{ url('/') }}">Retour à l'accueil</a>
                    </div>
                @endif
            </div>
        </section>
    </main>

    @include('includes.footer')
@endsection
