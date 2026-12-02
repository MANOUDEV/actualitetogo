
@extends('layouts.base')

@section('title', 'Qui sommes-nous ? | Togo Actualité')
@section('meta_description', 'Découvrez Togo Actualité, votre média d’information consacré à l’actualité, aux annonces, aux événements et aux reportages au Togo et ailleurs.')
@section('meta_keywords', 'Togo Actualité, actualité Togo, informations Togo, médias, annonces, événements, reportages')

@section('og_title', 'Qui sommes-nous ? | Togo Actualité')
@section('og_description', 'Togo Actualité, votre source d’information et d’actualité.')
@section('og_image', asset('assets/images/logo-togoactualite.png'))
@section('og_image_alt', 'Logo Togo Actualité')

@section('twitter_title', 'Qui sommes-nous ? | Togo Actualité')
@section('twitter_description', 'Découvrez notre vision, nos objectifs et nos services.')
@section('twitter_image', asset('assets/images/logo-togoactualite.png'))
@section('twitter_image_alt', 'Logo Togo Actualité')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/includes/oneSlugPage/about.css') }}">
@endpush

@section('content')
    @include('includes.header')

    <main class="about-page">

        {{-- HERO --}}
        <section class="about-hero">
            <div class="about-container">
                <div class="about-hero-grid container">
                    <div class="about-hero-content">
                        <div class="about-hero-label">
                            <i class="fas fa-newspaper"></i>
                            Bienvenue sur Togo Actualité
                        </div>

                        <h1>
                            Qui<br>
                            sommes-<span>nous ?</span>
                        </h1>

                        <p class="about-hero-text">
                            <strong>Togo Actualité</strong>, votre regard sur l’essentiel.
                            Nous avons pour ambition de vous informer, de vous rapprocher
                            de l’actualité et de vous permettre de mieux comprendre les
                            événements qui façonnent notre société.
                        </p>

                        <div class="about-hero-actions">
                            <a href="#about-services" class="about-btn about-btn-primary">
                                Découvrir nos services
                                <i class="fas fa-arrow-right"></i>
                            </a>

                            <a href="#about-team" class="about-btn about-btn-outline">
                                Notre communauté
                                <i class="fas fa-users"></i>
                            </a>
                        </div>
                    </div>

                    <div class="about-hero-visual">
                        <div class="about-visual-main">
                            <div class="about-visual-icon">
                                <i class="fas fa-bullhorn"></i>
                            </div>

                            <div class="about-visual-brand">
                                <strong>TOGO ACTUALITÉ</strong>
                                <p>
                                    L’information qui vous rapproche de l’essentiel.
                                    Comprendre, découvrir et rester informé.
                                </p>
                            </div>
                        </div>

                        <div class="about-visual-tag">
                            <i class="fas fa-circle-check"></i>
                            Informer avec engagement
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- PRESENTATION --}}
        <section class="about-section container">
            <div class="about-container">
                <div class="about-intro-grid">
                    <div class="about-intro-mark">
                        <i class="fas fa-quote-left"></i>
                        <h3>L’information au service de tous.</h3>
                        <p>
                            Notre ambition est de rendre l’information accessible,
                            utile et compréhensible pour chacun.
                        </p>
                    </div>

                    <div class="about-intro-content">
                        <div class="about-eyebrow">Notre identité</div>
                        <h2 class="about-section-title">
                            Togo Actualité, un média tourné vers l’information
                        </h2>

                        <p>
                            <strong>Togo Actualité</strong> est une plateforme
                            d’information qui a pour vocation de partager l’actualité
                            et les informations utiles avec le public.
                        </p>

                        <p>
                            À travers nos publications, nous souhaitons mettre en
                            lumière les faits marquants, les initiatives, les
                            opportunités et les événements qui méritent l’attention
                            de nos lecteurs.
                        </p>

                        <p>
                            Notre plateforme se veut également un espace de visibilité
                            et de communication pour les organisations, les entreprises,
                            les annonceurs et les acteurs qui souhaitent faire connaître
                            leurs activités.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- VISION ET OBJECTIFS --}}
        <section class="about-section about-vision-section container">
            <div class="about-container">
                <div class="about-section-heading">
                    <div class="about-eyebrow">Notre engagement</div>
                    <h2 class="about-section-title">Notre vision et nos objectifs</h2>
                    <p class="about-section-description">
                        Nous voulons contribuer à une société mieux informée,
                        connectée à son environnement et attentive aux enjeux
                        qui la concernent.
                    </p>
                </div>

                <div class="about-pillars">
                    <article class="about-pillar">
                        <div class="about-pillar-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h3>Notre vision</h3>
                        <p>
                            Devenir une plateforme d’information de référence,
                            reconnue pour sa proximité avec le public, la pertinence
                            de ses contenus et sa capacité à valoriser les réalités
                            du Togo et de l’Afrique.
                        </p>
                    </article>

                    <article class="about-pillar">
                        <div class="about-pillar-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h3>Notre mission</h3>
                        <p>
                            Informer, sensibiliser et rapprocher les citoyens de
                            l’actualité à travers des articles, des annonces,
                            des alertes, des événements et des productions audiovisuelles.
                        </p>
                    </article>

                    <article class="about-pillar">
                        <div class="about-pillar-icon">
                            <i class="fas fa-flag-checkered"></i>
                        </div>
                        <h3>Nos objectifs</h3>
                        <p>
                            Faciliter l’accès à l’information, promouvoir les initiatives
                            locales, offrir de la visibilité aux acteurs économiques
                            et sociaux et encourager une communauté active et informée.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        {{-- SERVICES --}}
        <section class="about-section about-services-section container" id="about-services">
            <div class="about-container">
                <div class="about-section-heading">
                    <div class="about-eyebrow">Ce que nous proposons</div>
                    <h2 class="about-section-title">Nos services</h2>
                    <p class="about-section-description">
                        Togo Actualité vous propose plusieurs formats de contenus
                        et de communication pour vous informer et vous accompagner
                        au quotidien.
                    </p>
                </div>

                <div class="about-services-track">
                    <article class="about-service-card">
                        <div class="about-service-icon">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <h3>Articles</h3>
                        <p>
                            Retrouvez des articles consacrés à l’actualité,
                            aux faits de société, à l’économie, à la culture
                            et aux sujets qui font l’information.
                        </p>
                    </article>

                    <article class="about-service-card">
                        <div class="about-service-icon">
                            <i class="fas fa-rectangle-ad"></i>
                        </div>
                        <h3>Publicités</h3>
                        <p>
                            Donnez de la visibilité à votre marque, vos produits
                            ou vos activités grâce à des espaces publicitaires
                            adaptés à votre communication.
                        </p>
                    </article>

                    <article class="about-service-card">
                        <div class="about-service-icon">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <h3>Annonces</h3>
                        <p>
                            Faites connaître vos annonces, communiqués,
                            opportunités et informations importantes auprès
                            de notre audience.
                        </p>
                    </article>

                    <article class="about-service-card">
                        <div class="about-service-icon">
                            <i class="fas fa-bell"></i>
                        </div>
                        <h3>Alertes info</h3>
                        <p>
                            Restez attentif aux informations importantes et
                            aux actualités qui nécessitent une attention
                            particulière.
                        </p>
                    </article>

                    <article class="about-service-card">
                        <div class="about-service-icon">
                            <i class="fas fa-calendar-days"></i>
                        </div>
                        <h3>Événements</h3>
                        <p>
                            Découvrez les événements à venir, les rencontres,
                            les activités culturelles et les rendez-vous
                            qui animent notre environnement.
                        </p>
                    </article>

                    <article class="about-service-card">
                        <div class="about-service-icon">
                            <i class="fas fa-video"></i>
                        </div>
                        <h3>Vidéos et reportages</h3>
                        <p>
                            Retrouvez des contenus audiovisuels, des reportages
                            et des images pour vivre l’information autrement.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        {{-- UTILISATEURS --}}
        <section class="about-section about-team-section container" id="about-team">
            <div class="about-container">
                <div class="about-section-heading">
                    <div class="about-eyebrow">Notre communauté</div>
                    <h2 class="about-section-title">Les membres de Togo Actualité</h2>
                    <p class="about-section-description">
                        Découvrez les membres qui participent à la vie et au
                        fonctionnement de notre plateforme.
                    </p>
                </div>

                @if($users->isNotEmpty())
                    <div class="about-team-grid">
                        @foreach($users as $user)
                            @php
                                $displayName = filled($user->username)
                                    ? $user->username
                                    : $user->first_name;

                                $avatarLetter = mb_strtoupper(
                                    mb_substr($displayName ?: 'U', 0, 1)
                                );

                                $roleName = $user->role?->name ?? 'Membre';
                            @endphp

                            <article class="about-team-card">
                                <div class="about-team-avatar">
                                    {{ $avatarLetter }}
                                </div>

                                <h3 class="about-team-name">
                                    {{ $displayName ?: 'Utilisateur' }}
                                </h3>

                                <span class="about-team-role">
                                    {{ $roleName }}
                                </span>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="about-team-empty">
                        <i class="fas fa-users"></i>
                        <h3>Aucun membre à afficher pour le moment</h3>
                        <p>
                            Les profils des membres apparaîtront ici prochainement.
                        </p>
                    </div>
                @endif
            </div>
        </section>

        {{-- HORAIRES --}}
        <section class="about-section about-hours-section container">
            <div class="about-container">
                <div class="about-hours-grid">
                    <div class="about-hours-intro">
                        <div class="about-eyebrow">Disponibilité</div>
                        <h2 class="about-section-title">
                            Nos jours et horaires de travail
                        </h2>
                        <p>
                            Notre équipe travaille du lundi au samedi afin
                            d'assurer le suivi des activités éditoriales,
                            des publications et des différents services
                            proposés sur Togo Actualité.
                        </p>
                        <p>
                            La plateforme reste accessible en ligne à tout
                            moment. Les horaires ci-dessous correspondent
                            aux horaires habituels de travail de notre équipe.
                        </p>
                    </div>

                    <div class="about-hours-card">
                        <div class="about-hours-row">
                            <span class="about-hours-day">Lundi – Vendredi</span>
                            <span class="about-hours-time">08h00 – 18h00</span>
                        </div>

                        <div class="about-hours-row">
                            <span class="about-hours-day">Samedi</span>
                            <span class="about-hours-time">08h00 – 16h00</span>
                        </div>

                        <div class="about-hours-row">
                            <span class="about-hours-day">Dimanche</span>
                            <span class="about-hours-time">Fermé</span>
                        </div>

                        <div class="about-hours-note">
                            <i class="fas fa-circle-info"></i>
                            <span>
                                Le samedi est une journée continue, sans
                                interruption de service pendant les heures
                                de travail indiquées.
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- CTA --}}
        <section class="about-cta">
            <div class="about-container">
                <div class="about-cta-content">
                    <div>
                        <h2>Rejoignez la communauté Togo Actualité</h2>
                        <p>
                            Connectez-vous à votre espace pour profiter des
                            fonctionnalités proposées par notre plateforme
                            et participer à notre communauté.
                        </p>
                    </div>

                    <a href="/login" class="about-btn">
                        Se connecter
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>

    </main>

    @include('includes.footer')
@endsection
