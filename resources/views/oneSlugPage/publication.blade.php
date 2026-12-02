@extends('layouts.base')

@section('title', $publication->title . ' | Togo Actualité')
@section('meta_description', $publication->excerpt ?: $publication->short_content ?: \Illuminate\Support\Str::limit(strip_tags($publication->content), 160))
@section('meta_keywords', $publication->tags->pluck('name')->implode(', '))

@section('og_title', $publication->title . ' | Togo Actualité')
@section('og_description', $publication->excerpt ?: $publication->short_content ?: \Illuminate\Support\Str::limit(strip_tags($publication->content), 160))
@section('og_image', $publication->coverMedia?->file_url ? (\Illuminate\Support\Str::startsWith($publication->coverMedia->file_url, ['http://', 'https://']) ? $publication->coverMedia->file_url : asset(ltrim($publication->coverMedia->file_url, '/'))) : asset('assets/images/logo-togoactualite.png'))
@section('og_image_alt', $publication->coverMedia?->alt_text ?: $publication->title)

@section('twitter_title', $publication->title . ' | Togo Actualité')
@section('twitter_description', $publication->excerpt ?: $publication->short_content ?: \Illuminate\Support\Str::limit(strip_tags($publication->content), 160))
@section('twitter_image', $publication->coverMedia?->file_url ? (\Illuminate\Support\Str::startsWith($publication->coverMedia->file_url, ['http://', 'https://']) ? $publication->coverMedia->file_url : asset(ltrim($publication->coverMedia->file_url, '/'))) : asset('assets/images/logo-togoactualite.png'))
@section('twitter_image_alt', $publication->coverMedia?->alt_text ?: $publication->title)

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/includes/oneSlugPage/publication.css') }}">
@endpush

@section('content')
    @include('includes.header')

    @php
        $publicationUrl = route('pages.show', $publication->slug);
        $publicationTitle = $publication->title;
        $authorName = $publication->author?->author_name ?? $publication->author?->first_name ?? 'Rédaction Togo Actualité';
        $publicationDate = $publication->published_at ?? $publication->created_at;

        $galleryMedia = $publication->mediaFiles
            ->filter(fn($media) => \Illuminate\Support\Str::startsWith($media->mime_type ?? '', ['image/', 'video/']))
            ->values();

        $featuredItems = $featuredPublications ?? collect();
        $relatedItems = $relatedPublications ?? collect();

        $getMediaUrl = function ($media) {
            if (!$media?->file_url) {
                return null;
            }

            return \Illuminate\Support\Str::startsWith($media->file_url, ['http://', 'https://'])
                ? $media->file_url
                : asset(ltrim($media->file_url, '/'));
        };

        $coverUrl = $getMediaUrl($publication->coverMedia);
        $facebookShare = 'https://www.facebook.com/sharer/sharer.php?u=' . urlencode($publicationUrl);
        $xShare = 'https://twitter.com/intent/tweet?url=' . urlencode($publicationUrl) . '&text=' . urlencode($publicationTitle);
        $whatsappShare = 'https://api.whatsapp.com/send?text=' . urlencode($publicationTitle . ' ' . $publicationUrl);
        $linkedinShare = 'https://www.linkedin.com/sharing/share-offsite/?url=' . urlencode($publicationUrl);
    @endphp

    <main class="publication-page">
        <div class="container publication-container">

            @if($galleryMedia->isNotEmpty())
                <section class="publication-gallery" aria-label="Galerie de la publication">
                    <div class="publication-gallery-main">
                        <div class="publication-gallery-track" data-gallery-track>
                            @foreach($galleryMedia as $index => $media)
                                @php
                                    $mediaUrl = $getMediaUrl($media);
                                    $isVideo = \Illuminate\Support\Str::startsWith($media->mime_type ?? '', 'video/');
                                    $mediaDescription = $media->pivot?->caption ?: $media->description ?: $media->caption;
                                @endphp

                                <div class="publication-gallery-slide {{ $index === 0 ? 'is-active' : '' }}"
                                     data-gallery-slide
                                     data-index="{{ $index }}"
                                     aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">
                                    @if($isVideo)
                                        <video controls playsinline preload="metadata"
                                               aria-label="{{ $media->title ?: $publicationTitle }}">
                                            <source src="{{ $mediaUrl }}" type="{{ $media->mime_type }}">
                                            Votre navigateur ne prend pas en charge la lecture vidéo.
                                        </video>
                                    @else
                                        <img src="{{ $mediaUrl }}"
                                             alt="{{ $media->alt_text ?: $media->title ?: $publicationTitle }}"
                                             loading="{{ $index === 0 ? 'eager' : 'lazy' }}">
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        @if($galleryMedia->count() > 1)
                            <button class="publication-gallery-arrow publication-gallery-prev"
                                    type="button" data-gallery-prev aria-label="Média précédent">
                                <i class="fa-solid fa-chevron-left"></i>
                            </button>
                            <button class="publication-gallery-arrow publication-gallery-next"
                                    type="button" data-gallery-next aria-label="Média suivant">
                                <i class="fa-solid fa-chevron-right"></i>
                            </button>

                            <span class="publication-gallery-counter">
                                <span data-gallery-current>1</span> / {{ $galleryMedia->count() }}
                            </span>
                        @endif
                    </div>

                    <div class="publication-gallery-caption" data-gallery-caption>
                        @php
                            $firstMedia = $galleryMedia->first();
                            $firstCaption = $firstMedia?->pivot?->caption ?: $firstMedia?->description ?: $firstMedia?->caption;
                        @endphp
                        <p>{{ $firstCaption }}</p>
                    </div>

                    @if($galleryMedia->count() > 1)
                        <div class="publication-gallery-thumbnails" data-gallery-thumbnails>
                            @foreach($galleryMedia as $index => $media)
                                @php
                                    $mediaUrl = $getMediaUrl($media);
                                    $isVideo = \Illuminate\Support\Str::startsWith($media->mime_type ?? '', 'video/');
                                @endphp

                                <button type="button"
                                        class="publication-gallery-thumbnail {{ $index === 0 ? 'is-active' : '' }}"
                                        data-gallery-thumbnail="{{ $index }}"
                                        aria-label="Afficher le média {{ $index + 1 }}">
                                    @if($isVideo)
                                        <span class="publication-video-thumbnail">
                                            <i class="fa-solid fa-play"></i>
                                        </span>
                                    @else
                                        <img src="{{ $mediaUrl }}"
                                             alt="{{ $media->alt_text ?: 'Miniature ' . ($index + 1) }}"
                                             loading="lazy">
                                    @endif
                                    @if($isVideo)
                                        <span class="publication-thumbnail-video-icon"><i class="fa-solid fa-play"></i></span>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    @endif
                </section>
            @endif

            <header class="publication-header container">
                @if($publication->categories->isNotEmpty())
                    <div class="publication-categories">
                        @foreach($publication->categories as $category)
                            <a href="{{ route('pages.show', $category->slug) }}" class="publication-category">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>
                @endif

                <h1>{{ $publication->title }}</h1>

                @if($publication->short_title && $publication->short_title !== $publication->title)
                    <p class="publication-short-title">{{ $publication->short_title }}</p>
                @endif

                <div class="publication-meta">
                    <span class="publication-meta-item">
                        <span class="publication-meta-icon"><i class="fa-regular fa-calendar-days"></i></span>
                        <span>{{ $publicationDate?->format('d/m/Y à H:i') }}</span>
                    </span>

                    <span class="publication-meta-separator"></span>

                    <a href="{{ $publication->author?->slug ? route('authors.show', $publication->author->slug) : '#' }}"
                       class="publication-meta-item publication-author">
                        <span class="publication-meta-icon"><i class="fa-regular fa-user"></i></span>
                        <span>Par <strong>{{ $authorName }}</strong></span>
                    </a>
                </div>

                @if($publication->tags->isNotEmpty())
                    <div class="publication-tags">
                        <span class="publication-tags-label"><i class="fa-solid fa-tags"></i> Mots-clés :</span>
                        @foreach($publication->tags as $tag)
                            <a href="{{ route('tags.show', $tag->slug) }}" class="publication-tag">
                                {{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </header>

            <div class="publication-layout container">
                <aside class="publication-share-column" aria-label="Partager cette publication">
                    <div class="publication-share-box">
                        <span class="publication-share-title">Partager</span>

                        <a href="{{ $facebookShare }}" target="_blank" rel="noopener noreferrer"
                           class="publication-share-button share-facebook" aria-label="Partager sur Facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>

                        <a href="{{ $xShare }}" target="_blank" rel="noopener noreferrer"
                           class="publication-share-button share-x" aria-label="Partager sur X">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>

                        <a href="{{ $whatsappShare }}" target="_blank" rel="noopener noreferrer"
                           class="publication-share-button share-whatsapp" aria-label="Partager sur WhatsApp">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>

                        <a href="{{ $linkedinShare }}" target="_blank" rel="noopener noreferrer"
                           class="publication-share-button share-linkedin" aria-label="Partager sur LinkedIn">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>

                        <button type="button"
                                class="publication-share-button share-copy"
                                data-copy-link="{{ $publicationUrl }}"
                                aria-label="Copier le lien de la publication">
                            <i class="fa-solid fa-link"></i>
                        </button>

                        <span class="publication-copy-feedback" data-copy-feedback>Copié !</span>
                    </div>
                </aside>

                <article class="publication-content-column">
                    <div class="publication-content">
                        @if(!empty($contentBeforeReadAlso))
                            {!! $contentBeforeReadAlso !!}
                        @else
                            {!! $publication->content !!}
                        @endif

                        @if(!empty($readAlsoPublication) && !empty($contentAfterReadAlso))
                            <a href="{{ route('pages.show', $readAlsoPublication->slug) }}" class="publication-read-also">
                                <span class="publication-read-also-icon"><i class="fa-solid fa-book-open"></i></span>
                                <span class="publication-read-also-content">
                                    <small>À LIRE AUSSI</small>
                                    <strong>{{ $readAlsoPublication->title }}</strong>
                                </span>
                                <span class="publication-read-also-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                            </a>

                            {!! $contentAfterReadAlso !!}
                        @endif
                    </div>

                    <div class="publication-content-end">
                        <span></span>
                        <strong>Fin de la publication</strong>
                        <span></span>
                    </div>
                </article>

                <aside class="publication-sidebar">
                    <section class="publication-featured-section">
                        <div class="publication-sidebar-heading">
                            <div>
                                <span class="publication-section-overline">À ne pas manquer</span>
                                <h2>À la une</h2>
                            </div>
                            <span class="publication-heading-mark"></span>
                        </div>

                        @if($featuredItems->isNotEmpty())
                            <div class="publication-featured-slider" data-featured-slider>
                                <div class="publication-featured-track" data-featured-track>
                                    @foreach($featuredItems as $featured)
                                        @php
                                            $featuredImage = $getMediaUrl($featured->coverMedia);
                                            $featuredAuthor = $featured->author?->name ?? $featured->author?->username ?? 'Rédaction';
                                            $featuredDate = $featured->published_at ?? $featured->created_at;
                                        @endphp

                                        <a href="{{ route('pages.show', $featured->slug) }}" class="publication-featured-card">
                                            @if($featuredImage)
                                                <img src="{{ $featuredImage }}" alt="{{ $featured->title }}" loading="lazy">
                                            @else
                                                <div class="publication-featured-placeholder">
                                                    <i class="fa-regular fa-newspaper"></i>
                                                </div>
                                            @endif

                                            <span class="publication-featured-overlay"></span>

                                            <span class="publication-featured-content">
                                                <span class="publication-featured-label">À LA UNE</span>
                                                <strong>{{ $featured->title }}</strong>
                                                <span class="publication-featured-meta">
                                                    <span><i class="fa-regular fa-calendar"></i> {{ $featuredDate?->format('d/m/Y') }}</span>
                                                    <span><i class="fa-regular fa-user"></i> {{ $featuredAuthor }}</span>
                                                </span>
                                            </span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            @if($featuredItems->count() > 1)
                                <div class="publication-slider-controls">
                                    <button type="button" data-featured-prev aria-label="Publication à la une précédente">
                                        <i class="fa-solid fa-arrow-left"></i>
                                    </button>
                                    <div class="publication-slider-dots" data-featured-dots></div>
                                    <button type="button" data-featured-next aria-label="Publication à la une suivante">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </button>
                                </div>
                            @endif
                        @else
                            <p class="publication-empty-message">Aucune publication à la une pour le moment.</p>
                        @endif
                    </section>

                    <div class="publication-sidebar-note">
                        <span><i class="fa-solid fa-bolt"></i></span>
                        <div>
                            <strong>Restez informé</strong>
                            <p>Retrouvez les dernières informations et actualités sur Togo Actualité.</p>
                        </div>
                    </div>
                </aside>
            </div>

            <section class="publication-navigation container">
                <div class="publication-navigation-heading">
                    <span class="publication-section-overline">Poursuivre la lecture</span>
                    <h2>Explorer les publications</h2>
                </div>

                <div class="publication-navigation-grid">
                    <div class="publication-navigation-card publication-previous">
                        @if($previousPublication)
                            <span class="publication-navigation-label">
                                <i class="fa-solid fa-arrow-left"></i> Publication précédente
                            </span>
                            <a href="{{ route('pages.show', $previousPublication->slug) }}">
                                <strong>{{ $previousPublication->title }}</strong>
                                <span>Lire la publication <i class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        @else
                            <span class="publication-navigation-label">Publication précédente</span>
                            <strong class="publication-navigation-unavailable">Aucune publication précédente</strong>
                        @endif
                    </div>

                    <div class="publication-navigation-card publication-next">
                        @if($nextPublication)
                            <span class="publication-navigation-label">
                                Publication suivante <i class="fa-solid fa-arrow-right"></i>
                            </span>
                            <a href="{{ route('pages.show', $nextPublication->slug) }}">
                                <strong>{{ $nextPublication->title }}</strong>
                                <span>Lire la publication <i class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        @else
                            <span class="publication-navigation-label">Publication suivante</span>
                            <strong class="publication-navigation-unavailable">Aucune publication suivante</strong>
                        @endif
                    </div>
                </div>
            </section>

            @if($relatedItems->isNotEmpty())
                <section class="publication-related-section container">
                    <div class="publication-related-heading">
                        <div>
                            <span class="publication-section-overline">À découvrir également</span>
                            <h2>Publications similaires</h2>
                            <p>Découvrez d'autres publications en lien avec ce sujet.</p>
                        </div>

                        @if($relatedItems->count() > 3)
                            <div class="publication-related-controls">
                                <button type="button" data-related-prev aria-label="Publications précédentes">
                                    <i class="fa-solid fa-chevron-left"></i>
                                </button>
                                <button type="button" data-related-next aria-label="Publications suivantes">
                                    <i class="fa-solid fa-chevron-right"></i>
                                </button>
                            </div>
                        @endif
                    </div>

                    <div class="publication-related-slider" data-related-slider>
                        <div class="publication-related-track" data-related-track>
                            @foreach($relatedItems as $related)
                                @php
                                    $relatedImage = $getMediaUrl($related->coverMedia);
                                    $relatedAuthor = $related->author?->name ?? $related->author?->username ?? 'Rédaction';
                                    $relatedDate = $related->published_at ?? $related->created_at;
                                @endphp

                                <article class="publication-related-card">
                                    <a href="{{ route('pages.show', $related->slug) }}" class="publication-related-image">
                                        @if($relatedImage)
                                            <img src="{{ $relatedImage }}" alt="{{ $related->title }}" loading="lazy">
                                        @else
                                            <span class="publication-related-placeholder"><i class="fa-regular fa-image"></i></span>
                                        @endif
                                    </a>

                                    <div class="publication-related-body">
                                        <div class="publication-related-meta">
                                            <span><i class="fa-regular fa-calendar"></i> {{ $relatedDate?->format('d/m/Y') }}</span>
                                            <span><i class="fa-regular fa-user"></i> {{ $relatedAuthor }}</span>
                                        </div>
                                        <h3>
                                            <a href="{{ route('pages.show', $related->slug) }}">{{ $related->title }}</a>
                                        </h3>
                                        <a href="{{ route('pages.show', $related->slug) }}" class="publication-related-read">
                                            Lire la suite <i class="fa-solid fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>

                    @if($relatedItems->count() > 3)
                        <div class="publication-related-progress">
                            <span data-related-progress></span>
                        </div>
                    @endif
                </section>
            @endif

        </div>
    </main>

    @include('includes.footer')
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/includes/oneSlugPage/publication.js') }}" defer></script>
@endpush