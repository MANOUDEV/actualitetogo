
@extends('layouts.base')

@section('title', $category->name . ' | Togo Actualité')
@section('meta_description', $category->description ? \Illuminate\Support\Str::limit(strip_tags($category->description), 155) : 'Retrouvez toutes les actualités, annonces, événements et publications de la rubrique ' . $category->name . ' sur Togo Actualité.')
@section('meta_keywords', $category->name . ', actualité Togo, informations Togo, Togo Actualité, publications ' . $category->name)

@section('og_title', $category->name . ' | Togo Actualité')
@section('og_description', $category->description ? \Illuminate\Support\Str::limit(strip_tags($category->description), 155) : 'Découvrez toutes les actualités et publications de la rubrique ' . $category->name . ' sur Togo Actualité.')
@section('og_image', asset('assets/images/logo-togoactualite.png'))
@section('og_image_alt', 'Logo Togo Actualité')
@section('og_type', 'website')

@section('twitter_title', $category->name . ' | Togo Actualité')
@section('twitter_description', $category->description ? \Illuminate\Support\Str::limit(strip_tags($category->description), 155) : 'Retrouvez les dernières publications de la rubrique ' . $category->name . ' sur Togo Actualité.')
@section('twitter_image', asset('assets/images/logo-togoactualite.png'))
@section('twitter_image_alt', 'Logo Togo Actualité')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/includes/oneSlugPage/category.css') }}">
@endpush

@section('content')
@include('includes.header')

<main class="ta-category-page">
    <section class="ta-category-hero">
        <div class="container">
            <div class="ta-category-breadcrumb">
                <a href="{{ url('/') }}">Accueil</a>
                <i class="fas fa-chevron-right"></i>
                <a href="{{ url('/all-categories') }}">Catégories</a>
                <i class="fas fa-chevron-right"></i>
                <span>{{ $category->name }}</span>
            </div>

            <div class="ta-category-hero-content">
                <div class="ta-category-hero-icon">
                    <i class="fas fa-folder-open"></i>
                </div>

                <div class="ta-category-hero-text">
                    <span class="ta-category-eyebrow">RUBRIQUE TOGO ACTUALITÉ</span>
                    <h1>{{ $category->name }}</h1>

                    @if($category->description)
                        <p>{{ strip_tags($category->description) }}</p>
                    @else
                        <p>Retrouvez ici toutes les actualités et les informations publiées dans cette rubrique.</p>
                    @endif

                    <div class="ta-category-hero-meta">
                        <span>
                            <i class="far fa-newspaper"></i>
                            {{ number_format($category->publications_count, 0, ',', ' ') }}
                            publication(s)
                        </span>
                        <span>
                            <i class="fas fa-check-circle"></i>
                            Actualités publiées
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ta-category-publications-section">
        <div class="container">
            <div class="ta-category-section-heading">
                <div>
                    <span class="ta-category-section-label">À LA UNE DE CETTE RUBRIQUE</span>
                    <h2>Dernières publications</h2>
                    <p>Découvrez les dernières informations de la rubrique {{ $category->name }}.</p>
                </div>

                <a href="{{ url('/all-categories') }}" class="ta-category-back-link">
                    <i class="fas fa-th-large"></i>
                    Toutes les catégories
                </a>
            </div>

            @if($publications->count() > 0)
                <div class="ta-publications-grid">
                    @foreach($publications as $publication)
                        @php
                            $publicationTitle = $publication->short_title ?: $publication->title;
                            $publicationExcerpt = $publication->excerpt ?: $publication->short_content;
                            $coverUrl = $publication->coverMedia?->file_url;
                            $authorName = $publication->author?->name;
                        @endphp

                        <article class="ta-publication-card">
                            <a href="{{ url('/' . $publication->slug) }}"
                               class="ta-publication-image-link"
                               aria-label="Lire {{ $publicationTitle }}">
                                <div class="ta-publication-image">
                                    <img
                                        src="{{ $coverUrl ?: asset('images/default-publication.jpg') }}"
                                        alt="{{ $publication->coverMedia?->alt_text ?: $publicationTitle }}"
                                        loading="lazy"
                                        onerror="this.onerror=null;this.src='{{ asset('images/default-publication.jpg') }}';"
                                    >

                                    @if($publication->publicationType?->name)
                                        <span class="ta-publication-type">
                                            {{ $publication->publicationType->name }}
                                        </span>
                                    @endif
                                </div>
                            </a>

                            <div class="ta-publication-content">
                                <div class="ta-publication-meta">
                                    @if($publication->published_at)
                                        <span>
                                            <i class="far fa-calendar-alt"></i>
                                            {{ $publication->published_at->translatedFormat('d M Y') }}
                                        </span>
                                    @endif

                                    @if($authorName)
                                        <span>
                                            <i class="far fa-user"></i>
                                            {{ $authorName }}
                                        </span>
                                    @endif
                                </div>

                                <h3>
                                    <a href="{{ url('/' . $publication->slug) }}">
                                        {{ $publicationTitle }}
                                    </a>
                                </h3>

                                @if($publicationExcerpt)
                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($publicationExcerpt), 145) }}</p>
                                @else
                                    <p>Consultez cette publication pour découvrir tous les détails de cette actualité.</p>
                                @endif

                                <div class="ta-publication-card-footer">
                                    <a href="{{ url('/' . $publication->slug) }}" class="ta-publication-read-more">
                                        Lire l'article
                                        <i class="fas fa-arrow-right"></i>
                                    </a>

                                    <span class="ta-publication-views">
                                        <i class="far fa-eye"></i>
                                        {{ number_format($publication->views_count ?? 0, 0, ',', ' ') }}
                                    </span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if($publications->hasPages())
                    <nav class="ta-category-pagination" aria-label="Pagination des publications">
                        {{ $publications->links('pagination::bootstrap-5') }}
                    </nav>
                @endif
            @else
                <div class="ta-category-empty">
                    <div class="ta-category-empty-icon">
                        <i class="far fa-newspaper"></i>
                    </div>
                    <h3>Aucune publication pour le moment</h3>
                    <p>
                        Cette rubrique ne contient pas encore de publication.
                        Revenez prochainement pour découvrir nos nouvelles actualités.
                    </p>
                    <a href="{{ url('/all-categories') }}">
                        <i class="fas fa-arrow-left"></i>
                        Découvrir les autres catégories
                    </a>
                </div>
            @endif
        </div>
    </section>
</main>

@include('includes.footer')
@endsection
