@extends('layouts.base')

@section('title', 'Infos pratiques | Togo Actualité')
@section('meta_description', 'Retrouvez les coordonnées utiles des commissariats de police, ambassades, consulats et lieux de culte au Togo.')
@section('meta_keywords', 'infos pratiques Togo, commissariats, ambassades, consulats, lieux de culte, numéros utiles')

@section('og_title', 'Infos pratiques | Togo Actualité')
@section('og_description', 'Les contacts et adresses utiles au Togo réunis dans un seul espace.')
@section('og_image', asset('assets/images/logo-togoactualite.png'))
@section('og_image_alt', 'Logo Togo Actualité')

@section('twitter_title', 'Infos pratiques | Togo Actualité')
@section('twitter_description', 'Les contacts et adresses utiles au Togo réunis dans un seul espace.')
@section('twitter_image', asset('assets/images/logo-togoactualite.png'))
@section('twitter_image_alt', 'Logo Togo Actualité')

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/includes/oneSlugPage/infos-pratiques.css') }}">
@endpush

@section('content')
    @include('includes.header')

    @php
        $practicalSections = [
            [
                'id' => 'commissariats',
                'title' => 'Commissariats de police',
                'subtitle' => 'Les contacts des commissariats recensés dans le document source.',
                'icon' => 'fa-shield-halved',
                'items' => [
                    ['name' => 'Commissariat central de Lomé', 'phone' => '+228 22 21 28 71', 'address' => 'Av. de la Libération, Carrefour de la Fontaine Lumineuse', 'city' => 'Lomé – Togo'],
                    ['name' => 'Commissariat de Djidjolé (3e arrondissement)', 'phone' => '+228 22 25 46 07', 'address' => '1805, Avenue de Pya, 352', 'city' => 'Lomé – Togo'],
                    ['name' => 'Commissariat de police d’Atakpamé (Région des Plateaux)', 'phone' => '+228 24 40 01 02', 'address' => 'En face de la Nle n°5, à côté de l’Abattoir, à 80 m de l’agence CEET s/c 352 Lomé', 'city' => 'Atakpamé – Togo'],
                    ['name' => 'Commissariat de police de Bafilo (Région de la Kara)', 'phone' => '115', 'address' => 'Non loin de l’ancien hôtel Mazasso', 'city' => 'Bafilo – Togo'],
                    ['name' => 'Commissariat de police de Bassar (Région de la Kara)', 'phone' => '+228 26 63 00 16', 'address' => 'En face de la station Transport Routier', 'city' => 'Bassar – Togo'],
                    ['name' => 'Commissariat de police de Guérin-Kouka (Région de la Kara)', 'phone' => '+228 26 62 00 05', 'address' => 'Guérin-Kouka – Togo', 'city' => 'Guérin-Kouka – Togo'],
                    ['name' => 'Commissariat de police de Kantè (Région de la Kara)', 'phone' => '+228 26 67 00 10', 'address' => 'Kantè – Togo', 'city' => 'Kantè – Togo'],
                    ['name' => 'Commissariat de police de Kara (Région de la Kara)', 'phone' => '+228 26 60 60 52', 'address' => 'Rond-point BCEAO, Diamond Bank et Commissariat; s/c BP 352 Lomé', 'city' => 'Kara – Togo'],
                    ['name' => 'Commissariat de police de Kévé (Région Maritime)', 'phone' => '+228 23 37 10 41', 'address' => 'Kévé – Togo', 'city' => 'Kévé – Togo'],
                    ['name' => 'Commissariat de police de Kpalimé (Région des Plateaux)', 'phone' => '+228 24 41 00 53', 'address' => 'À côté de la 2ème station d’essence de Kpalimé, face au bar BENJAGO', 'city' => 'Kpalimé – Togo'],
                    ['name' => 'Commissariat de police de Mandouri (Région des Savanes)', 'phone' => '+228 27 74 00 03', 'address' => 'Mandouri – Togo', 'city' => 'Mandouri – Togo'],
                    ['name' => 'Commissariat de police de Notsè (Région des Plateaux)', 'phone' => '+228 24 42 00 17', 'address' => 'Notsè – Togo', 'city' => 'Notsè – Togo'],
                    ['name' => 'Commissariat de police de Sokodé (Région Centrale)', 'phone' => '+228 25 50 00 62', 'address' => 'Nationale n°1, après le grand marché, 2ème station d’essence, à 20 m de la station', 'city' => 'Sokodé – Togo'],
                    ['name' => 'Commissariat de police de Sotouboua (Région Centrale)', 'phone' => '+228 25 53 00 78', 'address' => 'Sotouboua – Togo', 'city' => 'Sotouboua – Togo'],
                    ['name' => 'Commissariat de police de Tchamba (Région Centrale)', 'phone' => '+228 25 52 00 34', 'address' => 'Tchamba – Togo', 'city' => 'Tchamba – Togo'],
                    ['name' => 'Commissariat de police de Tohoun (Région des Plateaux)', 'phone' => '+228 24 48 50 12', 'address' => 'Tohoun – Togo', 'city' => 'Tohoun – Togo'],
                    ['name' => 'Commissariat de police de Tsévié (Région Maritime)', 'phone' => '+228 23 30 40 24', 'address' => 'Tsévié – Togo', 'city' => 'Tsévié – Togo'],
                    ['name' => 'Commissariat de police de Vogan (Région Maritime)', 'phone' => '+228 23 33 10 22', 'address' => 'Vogan – Togo', 'city' => 'Vogan – Togo'],
                    ['name' => 'Commissariat de police Sanssané-Mango (Région des Savanes)', 'phone' => '115 / +228 27 71 70 08', 'address' => '115 (N° vert) – +228 27 71 70 08 (standard); s/c BP 352 Lomé', 'city' => 'Mango – Togo'],
                ],
            ],
            [
                'id' => 'ambassades-consulats',
                'title' => 'Ambassades et consulats au Togo',
                'subtitle' => 'Coordonnées des représentations diplomatiques et consulaires figurant dans le document source.',
                'icon' => 'fa-landmark',
                'items' => [
                    ['name' => 'Ambassade d’Angola', 'phone' => '+228 22 20 96 58', 'address' => 'Kodjoviakopé – BP 701', 'city' => 'Lomé – Togo'],
                    ['name' => 'Ambassade d’Égypte au Togo', 'phone' => '+228 22 26 24 43', 'address' => 'Cité OUA – 01 BP 512; Rue 168, Villa N°512', 'city' => 'Lomé – Togo'],
                    ['name' => 'Ambassade de Chine au Togo', 'phone' => '+228 22 61 40 88', 'address' => 'Cité OUA – BP 2690; derrière l’Ambassade des USA', 'city' => 'Lomé – Togo'],
                    ['name' => 'Ambassade de France', 'phone' => '+228 22 23 46 00', 'address' => 'Quartier Administratif – BP 337; 13, Av. Mama Fousséni', 'city' => 'Lomé – Togo'],
                    ['name' => 'Ambassade de l’Ordre souverain militaire de Malte', 'phone' => '+228 22 21 58 11', 'address' => 'Tokoin SOTED – BP 10054; Bd. des Armées, vers la petite porte du Camp', 'city' => 'Lomé – Togo'],
                    ['name' => 'Ambassade de la République fédérale d’Allemagne', 'phone' => '+228 22 23 32 32', 'address' => 'Kodjoviakopé – 01 BP 1175; Bd. de la République', 'city' => 'Lomé – Togo'],
                    ['name' => 'Ambassade de Libye au Togo', 'phone' => '+228 22 61 47 09', 'address' => 'Cité OUA – BP 4872; 1er bâtiment à gauche à l’entrée de la Primature', 'city' => 'Lomé – Togo'],
                    ['name' => 'Ambassade de la RDC', 'phone' => '+228 22 21 42 33', 'address' => 'Tokoin Hôpital – BP 1102; 311, rue Nagbeni, non loin de l’Hôtel Plateau', 'city' => 'Lomé – Togo'],
                    ['name' => 'Ambassade de Tunisie', 'phone' => '+228 22 21 26 37', 'address' => 'Adresse non précisée dans le document source', 'city' => 'Lomé – Togo'],
                    ['name' => 'Ambassade des États-Unis d’Amérique au Togo', 'phone' => '+228 22 61 54 70', 'address' => 'Cité OUA – BP 852; 4332, Bd. Eyadéma', 'city' => 'Lomé – Togo'],
                    ['name' => 'Ambassade du Brésil', 'phone' => '+228 22 61 56 58', 'address' => 'BP 916; 1356, Rue de la Présidence de la République Annexe, Bd. Eyadéma, Cité OUA', 'city' => 'Lomé – Togo'],
                    ['name' => 'Ambassade du Canada au Togo', 'phone' => '+233 03 02 21 15 21', 'address' => 'P.O. Box 1639 Accra, Ghana; 42 Independence Avenue Accra, Sankara Interchange, Ako Adjei Overpass. Le Haut-Commissariat du Canada au Ghana a également la responsabilité pour le Togo et la Sierra Leone.', 'city' => 'Lomé – Togo'],
                    ['name' => 'Ambassade du Gabon', 'phone' => '+228 22 26 75 63', 'address' => 'Hédzranawoé – BP 12025; Bd. Jean-Paul II', 'city' => 'Lomé – Togo'],
                    ['name' => 'Ambassade du Ghana', 'phone' => '+228 22 21 31 94', 'address' => 'Tokoin Ouest – BP 9118; 8, Rue Paulin Eklou, 500 m après le Marché de Kodomé', 'city' => 'Lomé – Togo'],
                    ['name' => 'Ambassade du Niger au Togo', 'phone' => '+228 22 26 47 15', 'address' => 'Tokoin Tamé – 14 BP 141; 412, rue Agnangna, TKT 205, non loin de SOS village d’enfants', 'city' => 'Lomé – Togo'],
                    ['name' => 'Ambassade du Nigeria au Togo', 'phone' => '+228 22 21 34 55', 'address' => 'Tokoin Soted – BP 1189; 109, Av. des Hydrocarbures, à côté de CFAO Motors', 'city' => 'Lomé – Togo'],
                    ['name' => 'Ambassade du Sénégal', 'phone' => '+228 22 22 98 35', 'address' => 'Adéwi – BP 9272; 1391, Bd. de la Kara', 'city' => 'Lomé – Togo'],
                    ['name' => 'Consulat d’Autriche', 'phone' => '+228 22 20 89 35', 'address' => 'Agbadahonou – BP 212; angle Rue Thompson et Komoré, rue en face de Ramco', 'city' => 'Lomé – Togo'],
                    ['name' => 'Consulat d’Espagne au Togo', 'phone' => '+228 23 81 33 09', 'address' => 'Rue 23, Akodésséwa', 'city' => 'Lomé – Togo'],
                    ['name' => 'Consulat d’Islande', 'phone' => '+228 22 25 06 08', 'address' => 'Bè Klikamé; von face à l’ancienne Église catholique, après celle du Dr Tchangai', 'city' => 'Lomé – Togo'],
                    ['name' => 'Consulat de Belgique', 'phone' => '+228 22 21 03 23', 'address' => 'BP 24; Imm. RAMCO, Assivito', 'city' => 'Lomé – Togo'],
                    ['name' => 'Consulat de France', 'phone' => '+228 22 23 46 40', 'address' => 'Quartier Administratif – BP 337; Rue de la Marina', 'city' => 'Lomé – Togo'],
                    ['name' => 'Consulat de Grande-Bretagne', 'phone' => '+228 22 22 20 94', 'address' => 'Bè Château – BP 13956; Rue des Canaris', 'city' => 'Lomé – Togo'],
                    ['name' => 'Consulat de l’Inde', 'phone' => '+228 22 22 30 04', 'address' => 'Bd. du Mono, enceinte de l’Hôtel KRIMAS, BP 1003', 'city' => 'Lomé – Togo'],
                    ['name' => 'Consulat de la Centrafrique', 'phone' => '+228 23 36 95 45', 'address' => 'Hanoukopé; ancienne maison de Edem Kodjo', 'city' => 'Lomé – Togo'],
                    ['name' => 'Consulat de la République d’Indonésie', 'phone' => '+228 22 61 22 47', 'address' => '418, Rue des Jumeaux, derrière LCF; 03 BP 30036', 'city' => 'Lomé – Togo'],
                    ['name' => 'Consulat de la République de Côte d’Ivoire', 'phone' => '+228 22 22 24 40', 'address' => '58, Av. de Duisburg, Kodjoviakopé; BP 7701', 'city' => 'Lomé – Togo'],
                    ['name' => 'Consulat de la République de Guinée Conakry au Togo', 'phone' => '+228 22 21 13 01', 'address' => '30, Rue de la Gare, immeuble face à CITIMART, 1er étage; Assivito', 'city' => 'Lomé – Togo'],
                    ['name' => 'Consulat de la République de Turquie', 'phone' => '+228 22 20 31 06', 'address' => '09, Rue Litimé, derrière Station Service Total, OCAM; Bè – BP 30386', 'city' => 'Lomé – Togo'],
                    ['name' => 'Consulat de la République islamique de Mauritanie', 'phone' => '+228 22 26 10 90', 'address' => '255, Rue des Noyers; Hédzranawoé – 01 BP 374', 'city' => 'Lomé – Togo'],
                    ['name' => 'Consulat de la Roumanie', 'phone' => '+228 22 21 79 31', 'address' => 'BP 1025', 'city' => 'Lomé – Togo'],
                    ['name' => 'Consulat de Norvège au Togo', 'phone' => '+228 22 27 08 59', 'address' => '01 BP 1687', 'city' => 'Lomé – Togo'],
                    ['name' => 'Consulat de Pologne', 'phone' => '+228 22 22 33 88', 'address' => 'Adresse non précisée dans le document source', 'city' => 'Lomé – Togo'],
                    ['name' => 'Consulat de Serbie-Monténégro', 'phone' => '+228 22 21 15 65', 'address' => 'Adresse non précisée dans le document source', 'city' => 'Lomé – Togo'],
                    ['name' => 'Consulat de Suisse au Togo', 'phone' => '+228 22 20 50 60', 'address' => '1, Bd. de la République, Imm. Taba, Hotel Palm Beach; Grand Marché – Assigamé', 'city' => 'Lomé – Togo'],
                    ['name' => 'Consulat du Bénin', 'phone' => '+228 91 97 61 67', 'address' => 'Rue de l’Entente, ex Rue de l’Ocam, Imm. Ogar Assurance', 'city' => 'Lomé – Togo'],
                    ['name' => 'Consulat du Luxembourg au Togo', 'phone' => '+228 22 21 46 38', 'address' => 'BP 941', 'city' => 'Lomé – Togo'],
                    ['name' => 'Consulat du Niger', 'phone' => '+228 22 21 63 73', 'address' => 'Adresse non précisée dans le document source', 'city' => 'Lomé – Togo'],
                    ['name' => 'Consulat du Pakistan', 'phone' => '+228 22 61 33 57', 'address' => 'Derrière la maison du ministre Koffi Panou, Kégué', 'city' => 'Lomé – Togo'],
                    ['name' => 'Consulat général du Burkina Faso', 'phone' => '+228 22 26 66 00', 'address' => 'Hédzranawoé – 03 BP 31257 Lomé-Wuiti; Rue 174, en face de BEC.Co Ltd', 'city' => 'Lomé – Togo'],
                ],
            ],
            [
                'id' => 'lieux-de-culte',
                'title' => 'Religions et lieux de culte',
                'subtitle' => 'Contacts des structures et lieux de culte recensés dans le document source.',
                'icon' => 'fa-place-of-worship',
                'items' => [
                    ['name' => 'Ambassade du Saint-Siège – Nonciature apostolique', 'phone' => '+228 22 26 03 06', 'address' => 'Bd. du Haho, Hédzranawoè; 02 BP 20790 Lomé 02', 'city' => 'Lomé – Togo'],
                    ['name' => 'Archevêché de Lomé', 'phone' => '+228 22 21 22 72', 'address' => '561, Rue de l’Église; Grand Marché – Assigamé', 'city' => 'Lomé – Togo'],
                    ['name' => 'Centre audiovisuel Saint Augustin pour la catéchèse', 'phone' => '+228 22 40 17 97', 'address' => 'Av. de la Libération, Adawlato', 'city' => 'Lomé – Togo'],
                    ['name' => 'CET (Conférence épiscopale du Togo)', 'phone' => '+228 22 61 36 29', 'phone_note' => 'Siège des Évêques', 'address' => 'Hédzranawoé; BP 348', 'city' => 'Lomé – Togo'],
                    ['name' => 'Service du social', 'phone' => '+228 22 40 37 07', 'address' => '03 BP 31020 Lomé 03', 'city' => 'Lomé – Togo'],
                    ['name' => 'La Verticale', 'phone' => '+228 90 94 21 25', 'phone_note' => 'Boutique spirituelle', 'address' => 'Adresse non précisée dans le document source', 'city' => 'Lomé – Togo'],
                    ['name' => 'MEPS (Ministère Évangélisation Perfectionnement des Saints)', 'phone' => '+228 99 95 35 08', 'address' => 'Derrière Togo 2000', 'city' => 'Lomé – Togo'],
                    ['name' => 'Ministère de la Voie au Togo', 'phone' => '+228 22 21 97 98', 'address' => '51, Rue 35 Saint Joseph, Quartier Saint Joseph; 08 BP 8563 Lomé 08', 'city' => 'Lomé – Togo'],
                    ['name' => 'Mission Évangélique de Vie', 'phone' => '+228 90 10 45 84', 'address' => '51, Rue 35 Saint Joseph, Quartier Saint Joseph', 'city' => 'Lomé – Togo'],
                    ['name' => 'Power of Knowledge', 'phone' => '+228 92 10 24 79', 'address' => 'Adidogomé', 'city' => 'Lomé – Togo'],
                    ['name' => 'Symphonie d’Adoration', 'phone' => '+228 22 34 54 25', 'address' => '9, Rue Koketi, Assivito', 'city' => 'Lomé – Togo'],
                ],
            ],
        ];
    @endphp

    <main class="practical-page">
        <div class="practical-container">
            <header class="practical-hero">
                <div class="practical-hero-content">
                    <span class="practical-kicker"><i class="fa-solid fa-compass"></i> Votre guide au quotidien</span>
                    <h1>Informations <span>pratiques</span></h1>
                    <p>Les contacts et adresses utiles pour retrouver plus facilement les services, représentations et structures répertoriés au Togo.</p>
                    <div class="practical-hero-meta">
                        <span><i class="fa-solid fa-list-check"></i> {{ count($practicalSections) }} rubriques</span>
                        <span><i class="fa-solid fa-address-book"></i> {{ collect($practicalSections)->sum(fn($section) => count($section['items'])) }} contacts répertoriés</span>
                    </div>
                </div>
                <div class="practical-hero-art" aria-hidden="true">
                    <div class="practical-art-circle practical-art-circle-one"></div>
                    <div class="practical-art-circle practical-art-circle-two"></div>
                    <div class="practical-art-card">
                        <i class="fa-solid fa-map-location-dot"></i>
                        <strong>Le Togo</strong>
                        <span>Les informations utiles, réunies au même endroit.</span>
                    </div>
                    <span class="practical-art-pin"><i class="fa-solid fa-location-dot"></i></span>
                </div>
            </header>

            <div class="practical-ad-slot">
                @include('adsense.google-ads.ads-sections-home-page')
            </div>

            <nav class="practical-category-nav" aria-label="Rubriques des informations pratiques">
                @foreach($practicalSections as $section)
                    <a href="#{{ $section['id'] }}" class="practical-category-link">
                        <span class="practical-category-icon"><i class="fa-solid {{ $section['icon'] }}"></i></span>
                        <span>{{ $section['title'] }}</span>
                        <span class="practical-category-count">{{ count($section['items']) }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="practical-notice">
                <i class="fa-solid fa-circle-info"></i>
                <p>Ces coordonnées sont reprises du répertoire fourni. Pensez à vérifier leur exactitude et leur disponibilité avant tout déplacement ou démarche urgente.</p>
            </div>

            @foreach($practicalSections as $sectionIndex => $section)
                <section class="practical-section" id="{{ $section['id'] }}">
                    <div class="practical-section-heading">
                        <div class="practical-section-heading-main">
                            <span class="practical-section-icon"><i class="fa-solid {{ $section['icon'] }}"></i></span>
                            <div>
                                <span class="practical-overline">Répertoire pratique</span>
                                <h2>{{ $section['title'] }}</h2>
                                <p>{{ $section['subtitle'] }}</p>
                            </div>
                        </div>
                        <span class="practical-total">{{ count($section['items']) }} entrées</span>
                    </div>

                    <div class="practical-grid">
                        @foreach($section['items'] as $item)
                            <article class="practical-card">
                                <div class="practical-card-top">
                                    <span class="practical-card-mark"><i class="fa-solid {{ $section['icon'] }}"></i></span>
                                    <span class="practical-card-type">{{ $section['title'] }}</span>
                                </div>
                                <h3>{{ $item['name'] }}</h3>
                                <div class="practical-card-details">
                                    @if(!empty($item['phone']))
                                        <a class="practical-detail practical-phone" href="tel:{{ preg_replace('/[^0-9+]/', '', $item['phone']) }}">
                                            <i class="fa-solid fa-phone"></i>
                                            <span>{{ $item['phone'] }}</span>
                                        </a>
                                        @if(!empty($item['phone_note']))
                                            <span class="practical-detail-note">{{ $item['phone_note'] }}</span>
                                        @endif
                                    @endif
                                    @if(!empty($item['address']))
                                        <div class="practical-detail">
                                            <i class="fa-solid fa-location-dot"></i>
                                            <span>{{ $item['address'] }}</span>
                                        </div>
                                    @endif
                                    @if(!empty($item['city']))
                                        <div class="practical-detail practical-city">
                                            <i class="fa-solid fa-map-pin"></i>
                                            <span>{{ $item['city'] }}</span>
                                        </div>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>

                @if($sectionIndex < count($practicalSections) - 1)
                    <div class="practical-ad-slot">
                        @include('adsense.google-ads.ads-sections-home-page')
                    </div>
                @endif
            @endforeach

            <div class="practical-bottom-note">
                <div class="practical-bottom-icon"><i class="fa-solid fa-circle-exclamation"></i></div>
                <div>
                    <h2>Une information à corriger ou à compléter ?</h2>
                    <p>Si vous constatez une erreur dans une adresse ou un numéro, contactez notre équipe afin que le répertoire puisse être actualisé.</p>
                </div>
                <a href="/contact" class="practical-contact-link">Nous contacter <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </main>

    @include('includes.footer')
@endsection
