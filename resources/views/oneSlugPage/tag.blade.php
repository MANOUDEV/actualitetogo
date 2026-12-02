
@extends('layouts.base')

@section('title', $tag->name . ' | Togo Actualité')
@section('meta_description', $tag->description ? \Illuminate\Support\Str::limit(strip_tags($tag->description), 155) : 'Retrouvez toutes les publications associées au tag ' . $tag->name . ' sur Togo Actualité.')
@section('meta_keywords', $tag->name . ', tag Togo Actualité, actualité Togo, informations Togo, publications')

@section('og_title', $tag->name . ' | Togo Actualité')
@section('og_description', $tag->description ? \Illuminate\Support\Str::limit(strip_tags($tag->description), 155) : 'Découvrez les publications associées au tag ' . $tag->name . ' sur Togo Actualité.')
@section('og_image', asset('assets/images/logo-togoactualite.png'))
@section('og_image_alt', 'Logo Togo Actualité')
@section('og_type', 'website')

@section('twitter_title', $tag->name . ' | Togo Actualité')
@section('twitter_description', $tag->description ? \Illuminate\Support\Str::limit(strip_tags($tag->description), 155) : 'Retrouvez les publications associées au tag ' . $tag->name . ' sur Togo Actualité.')
@section('twitter_image', asset('assets/images/logo-togoactualite.png'))
@section('twitter_image_alt', 'Logo Togo Actualité')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/includes/oneSlugPage/tag.css') }}">
@endpush

@section('content')
    @include('includes.header')

    <main class="tag-page">
        <section class="tag-hero">
            <div class="tag-container container">
                <nav class="tag-breadcrumb" aria-label="Fil d'Ariane">
                    <a href="{{ url('/') }}">Accueil</a>
                    <span>/</span>
                    <span>Tag</span>
                    <span>/</span>
                    <span>{{ $tag->name }}</span>
                </nav>

                <div class="tag-hero-content">
                    <span class="tag-eyebrow">Explorer un sujet</span>
                    <div class="tag-title-line">
                        <span class="tag-hash" aria-hidden="true">#</span>
                        <h1>{{ $tag->name }}</h1>
                    </div>

                    @if($tag->description)
                        <p>{{ strip_tags($tag->description) }}</p>
                    @else
                        <p>Retrouvez toutes les actualités et publications associées à ce sujet sur Togo Actualité.</p>
                    @endif

                    <div class="tag-stat">
                        <span class="tag-stat-number">
                            {{ number_format($tag->publications_count, 0, ',', ' ') }}
                        </span>
                        <span>
                            {{ $tag->publications_count > 1 ? 'publications associées' : 'publication associée' }}
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <section class="tag-publications container">
            <div class="tag-container">
                <div class="tag-section-heading">
                    <div>
                        <span class="tag-section-kicker">Contenus associés</span>
                        <h2>Publications avec ce tag</h2>
                    </div>
                    <span class="tag-total">
                        {{ number_format($publications->total(), 0, ',', ' ') }}
                        résultat(s)
                    </span>
                </div>

                @if($publications->count())
                    <div class="tag-publication-grid">
                        @foreach($publications as $publication)
                            @php
                                $publicationTitle = $publication->short_title ?: $publication->title;
                                $publicationExcerpt = $publication->excerpt ?: $publication->short_content;
                                $coverUrl = $publication->coverMedia?->file_url;
                            @endphp

                            <article class="tag-publication-card">
                                <a
                                    href="{{ url('/' . $publication->slug) }}"
                                    class="tag-publication-image"
                                    aria-label="Lire {{ $publicationTitle }}"
                                >
                                    <img
                                        src="{{ $coverUrl ?: asset('assets/images/logo-togoactualite.png') }}"
                                        alt="{{ $publication->coverMedia?->alt_text ?: $publicationTitle }}"
                                        loading="lazy"
                                        onerror="this.onerror=null;this.src='{{ asset('assets/images/logo-togoactualite.png') }}';"
                                    >
                                </a>

                                <div class="tag-publication-content">
                                    @if($publication->publicationType?->name)
                                        <span class="tag-publication-type">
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

                                    <div class="tag-publication-meta">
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

                    <div class="tag-pagination">
                        {{ $publications->links('pagination::bootstrap-5') }}
                    </div>
                @else
                    <div class="tag-empty">
                        <div class="tag-empty-icon">#</div>
                        <h3>Aucune publication associée</h3>
                        <p>Aucune publication publiée n'est actuellement associée à ce tag.</p>
                        <a href="{{ url('/') }}">Retour à l'accueil</a>
                    </div>
                @endif
            </div>
        </section>
    </main>

    @include('includes.footer')
@endsection
