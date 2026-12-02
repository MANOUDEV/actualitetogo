
@extends('layouts.base')

@section('title', 'Conditions d’utilisation - Togo Actualité')

@section('meta_description', 'Découvrez les conditions générales d’utilisation de Togo Actualité et les règles qui encadrent la consultation et l’utilisation de notre plateforme.')

@section('meta_keywords', 'Togo Actualité, conditions utilisation, CGU, conditions générales, droits auteur, règles utilisation')

@section('og_title', 'Conditions d’utilisation - Togo Actualité')

@section('og_description', 'Découvrez les règles qui encadrent l’utilisation de Togo Actualité.')

@section('og_image', asset('assets/images/logo-togoactualite.png'))

@section('og_image_alt', 'Togo Actualité')

@section('twitter_title', 'Conditions d’utilisation - Togo Actualité')

@section('twitter_description', 'Consultez les conditions générales d’utilisation de Togo Actualité.')

@section('twitter_image', asset('assets/images/logo-togoactualite.png'))

@section('twitter_image_alt', 'Togo Actualité')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/includes/oneSlugPage/terms-of-use.css') }}">
@endpush

@section('content')

    @include('includes.header')

    <div class="terms-page">

        <section class="terms-hero">

            <div class="terms-container">

                <nav class="terms-breadcrumb" aria-label="Fil d'Ariane">
                    <a href="/">Accueil</a>
                    <i class="fas fa-chevron-right"></i>
                    <span>Conditions d'utilisation</span>
                </nav>

                <div class="terms-hero-grid">

                    <div class="terms-hero-content">

                        <div class="terms-eyebrow">
                            <span></span>
                            Cadre d'utilisation de notre plateforme
                        </div>

                        <h1>
                            Informer avec responsabilité,
                            <span>naviguer en confiance.</span>
                        </h1>

                        <p class="terms-hero-description">
                            Togo Actualité s'engage à proposer une plateforme
                            d'information accessible et responsable. Découvrez
                            les conditions qui encadrent votre utilisation
                            de nos contenus, services et fonctionnalités.
                        </p>

                        <div class="terms-hero-meta">

                            <span>
                                <i class="far fa-calendar-alt"></i>
                                Dernière mise à jour : 27 novembre 2026
                            </span>

                            <span>
                                <i class="fas fa-file-contract"></i>
                                Conditions générales d'utilisation
                            </span>

                        </div>

                    </div>

                    <div class="terms-visual">

                        <div class="terms-visual-main">

                            <div class="terms-document">

                                <div class="terms-document-icon">
                                    <i class="fas fa-file-signature"></i>
                                </div>

                                <div class="terms-document-lines">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>

                            </div>

                        </div>

                        <div class="terms-visual-badge badge-top">
                            <i class="fas fa-check-circle"></i>
                            Règles de bonne conduite
                        </div>

                        <div class="terms-visual-badge badge-bottom">
                            <i class="fas fa-shield-alt"></i>
                            Utilisation responsable
                        </div>

                    </div>

                </div>

            </div>

        </section>
        <br> <br>
        <section class="terms-principles">

            <div class="terms-container">

                <div class="terms-principles-grid">

                    <div class="terms-principle-card">
                        <div class="terms-principle-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <h3>Accès à l'information</h3>
                        <p>
                            Consultez librement nos contenus publics
                            dans le respect des présentes conditions.
                        </p>
                    </div>

                    <div class="terms-principle-card">
                        <div class="terms-principle-icon">
                            <i class="fas fa-copyright"></i>
                        </div>
                        <h3>Respect des contenus</h3>
                        <p>
                            Protégeons ensemble les publications,
                            les créations et les droits d'auteur.
                        </p>
                    </div>

                    <div class="terms-principle-card">
                        <div class="terms-principle-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <h3>Respect mutuel</h3>
                        <p>
                            Favorisons des échanges constructifs
                            et un comportement responsable.
                        </p>
                    </div>

                    <div class="terms-principle-card">
                        <div class="terms-principle-icon">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <h3>Sécurité numérique</h3>
                        <p>
                            Préservons la sécurité et le bon
                            fonctionnement de la plateforme.
                        </p>
                    </div>

                </div>

            </div>

        </section>

        <main class="terms-main">

            <div class="terms-container">

                <div class="terms-heading">

                    <span class="terms-heading-label">
                        Conditions générales
                    </span>

                    <h2>Comprendre les règles de notre plateforme</h2>

                    <p>
                        Les dispositions suivantes définissent les droits,
                        les responsabilités et les règles applicables
                        à toute personne qui consulte ou utilise
                        Togo Actualité.
                    </p>

                </div>

                <nav class="terms-navigation" aria-label="Sommaire des conditions">

                    <div class="terms-navigation-inner">

                        <a href="#objet">Présentation</a>
                        <a href="#acces">Accès</a>
                        <a href="#contenus">Contenus</a>
                        <a href="#propriete">Droits d'auteur</a>
                        <a href="#utilisation">Utilisation</a>
                        <a href="#commentaires">Commentaires</a>
                        <a href="#interdictions">Interdictions</a>
                        <a href="#responsabilite">Responsabilités</a>
                        <a href="#publicite">Publicité</a>
                        <a href="#liens">Liens externes</a>
                        <a href="#donnees">Données</a>
                        <a href="#disponibilite">Disponibilité</a>
                        <a href="#modifications">Modifications</a>
                        <a href="#droit">Droit applicable</a>
                        <a href="#contact">Contact</a>

                    </div>

                </nav>

                <div class="terms-sections">

                    <section class="terms-section" id="objet">

                        <div class="terms-section-index">
                            <strong>01</strong>
                            <span></span>
                        </div>

                        <div class="terms-section-body">

                            <h2>Objet et acceptation des conditions</h2>

                            <p>
                                Les présentes conditions générales d'utilisation
                                définissent les modalités d'accès et d'utilisation
                                du site Togo Actualité, accessible à l'adresse
                                <strong>www.togoactualite.com</strong>.
                            </p>

                            <p>
                                Elles s'appliquent à toute personne qui consulte
                                nos contenus ou utilise les fonctionnalités
                                proposées sur notre plateforme.
                            </p>

                            <p>
                                En accédant au site, vous reconnaissez avoir
                                pris connaissance de ces conditions et acceptez
                                de vous y conformer.
                            </p>

                        </div>

                    </section>

                    <section class="terms-section" id="acces">

                        <div class="terms-section-index">
                            <strong>02</strong>
                            <span></span>
                        </div>

                        <div class="terms-section-body">

                            <h2>Accès au site et aux services</h2>

                            <p>
                                Togo Actualité met à disposition de ses visiteurs
                                une plateforme d'information consacrée notamment
                                à l'actualité togolaise, africaine et internationale.
                            </p>

                            <p>
                                La consultation des contenus publics est accessible
                                gratuitement, sous réserve des fonctionnalités
                                qui pourraient nécessiter une inscription
                                ou des conditions particulières.
                            </p>

                            <p>
                                L'utilisateur est responsable des moyens
                                techniques et de la connexion Internet
                                nécessaires pour accéder au site.
                            </p>

                            <p>
                                Nous pouvons faire évoluer les fonctionnalités
                                proposées afin d'améliorer l'expérience
                                de nos visiteurs.
                            </p>

                        </div>

                    </section>

                    <section class="terms-section" id="contenus">

                        <div class="terms-section-index">
                            <strong>03</strong>
                            <span></span>
                        </div>

                        <div class="terms-section-body">

                            <h2>Nature des contenus éditoriaux</h2>

                            <p>
                                Togo Actualité est une plateforme d'information
                                proposant différents types de contenus :
                            </p>

                            <ul>
                                <li>Articles d'actualité et reportages.</li>
                                <li>Analyses et dossiers thématiques.</li>
                                <li>Informations politiques, économiques, sociales et culturelles.</li>
                                <li>Photographies, illustrations et vidéos.</li>
                                <li>Communiqués et informations provenant de différentes sources.</li>
                            </ul>

                            <p>
                                Nous nous efforçons de publier des informations
                                pertinentes et de veiller à la qualité éditoriale
                                de nos contenus.
                            </p>

                            <p>
                                Les informations publiées ont une vocation
                                informative et ne constituent pas nécessairement
                                des conseils professionnels, juridiques,
                                médicaux ou financiers.
                            </p>

                        </div>

                    </section>

                    <section class="terms-section" id="propriete">

                        <div class="terms-section-index">
                            <strong>04</strong>
                            <span></span>
                        </div>

                        <div class="terms-section-body">

                            <h2>Propriété intellectuelle et droits d'auteur</h2>

                            <p>
                                Sauf indication contraire, les contenus originaux
                                publiés sur Togo Actualité sont protégés
                                par les dispositions applicables en matière
                                de propriété intellectuelle.
                            </p>

                            <p>
                                Cette protection concerne notamment les textes,
                                photographies, illustrations, logos, vidéos,
                                éléments graphiques et autres créations
                                publiées sur notre plateforme.
                            </p>

                            <div class="terms-copyright">

                                <div class="terms-copyright-icon">
                                    <i class="fas fa-copyright"></i>
                                </div>

                                <div>
                                    <h3>Respect des droits d'auteur</h3>
                                    <p>
                                        Toute reproduction, modification,
                                        redistribution ou exploitation
                                        substantielle de contenus protégés
                                        nécessite l'autorisation du titulaire
                                        des droits lorsque celle-ci est requise.
                                    </p>
                                </div>

                            </div>

                            <h3>Partage des publications</h3>

                            <p>
                                Les visiteurs peuvent partager les liens
                                de nos articles sur les réseaux sociaux
                                ou d'autres plateformes, à condition
                                de respecter les droits d'auteur et
                                de ne pas dénaturer les publications.
                            </p>

                            <p>
                                Les contenus appartenant à des tiers
                                restent soumis aux droits de leurs
                                propriétaires respectifs.
                            </p>

                        </div>

                    </section>

                    <section class="terms-section" id="utilisation">

                        <div class="terms-section-index">
                            <strong>05</strong>
                            <span></span>
                        </div>

                        <div class="terms-section-body">

                            <h2>Utilisation autorisée de la plateforme</h2>

                            <p>
                                Chaque visiteur s'engage à utiliser
                                Togo Actualité dans le respect des lois
                                applicables et des présentes conditions.
                            </p>

                            <p>L'utilisation normale comprend notamment :</p>

                            <ul>
                                <li>La consultation des articles et publications.</li>
                                <li>Le partage des liens vers nos contenus.</li>
                                <li>L'utilisation des fonctionnalités de recherche et de navigation.</li>
                                <li>La prise de contact avec notre équipe.</li>
                                <li>La participation aux espaces d'échange lorsqu'ils sont disponibles.</li>
                            </ul>

                        </div>

                    </section>

                    <section class="terms-section" id="commentaires">

                        <div class="terms-section-index">
                            <strong>06</strong>
                            <span></span>
                        </div>

                        <div class="terms-section-body">

                            <h2>Commentaires et contributions des utilisateurs</h2>

                            <p>
                                Lorsque les fonctionnalités de commentaires
                                ou de contribution sont disponibles,
                                les utilisateurs peuvent partager leurs
                                opinions et observations.
                            </p>

                            <p>
                                Chaque contribution doit respecter les
                                principes de courtoisie, de responsabilité
                                et de respect des autres personnes.
                            </p>

                            <p>
                                L'utilisateur demeure responsable des propos
                                et contenus qu'il publie.
                            </p>

                            <p>
                                Togo Actualité peut modérer, masquer
                                ou supprimer les contributions contraires
                                aux présentes conditions ou aux dispositions
                                légales applicables.
                            </p>

                        </div>

                    </section>

                    <section class="terms-section" id="interdictions">

                        <div class="terms-section-index">
                            <strong>07</strong>
                            <span></span>
                        </div>

                        <div class="terms-section-body">

                            <h2>Utilisations interdites</h2>

                            <p>
                                Il est interdit d'utiliser notre plateforme
                                pour réaliser des activités susceptibles
                                de porter atteinte à son fonctionnement,
                                à sa sécurité ou aux droits d'autrui.
                            </p>

                            <p>Sont notamment interdits :</p>

                            <ul>
                                <li>La publication de contenus injurieux, diffamatoires, menaçants ou discriminatoires.</li>
                                <li>La diffusion de contenus frauduleux ou volontairement trompeurs.</li>
                                <li>Les tentatives d'accès non autorisé aux systèmes ou aux données du site.</li>
                                <li>L'utilisation de logiciels malveillants ou de scripts destinés à perturber la plateforme.</li>
                                <li>Le spam et les sollicitations publicitaires abusives.</li>
                                <li>La collecte automatisée et non autorisée de contenus ou de données.</li>
                                <li>La reproduction ou l'exploitation illicite de contenus protégés.</li>
                            </ul>

                            <div class="terms-callout danger">

                                <div class="terms-callout-icon">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>

                                <div class="terms-callout-content">

                                    <h3>Comportements non autorisés</h3>

                                    <p>
                                        Tout comportement susceptible
                                        de compromettre la sécurité
                                        ou le fonctionnement du site
                                        peut entraîner des restrictions
                                        d'accès et, le cas échéant,
                                        les démarches prévues par la loi.
                                    </p>

                                </div>

                            </div>

                        </div>

                    </section>

                    <section class="terms-section" id="responsabilite">

                        <div class="terms-section-index">
                            <strong>08</strong>
                            <span></span>
                        </div>

                        <div class="terms-section-body">

                            <h2>Responsabilités et limites</h2>

                            <h3>Responsabilité de Togo Actualité</h3>

                            <p>
                                Nous mettons en œuvre des efforts raisonnables
                                pour assurer la qualité, la cohérence
                                et l'accessibilité des informations publiées.
                            </p>

                            <p>
                                Toutefois, certaines informations peuvent
                                évoluer, devenir obsolètes ou nécessiter
                                une mise à jour. Nous ne garantissons pas
                                que l'ensemble des contenus soit exempt
                                d'erreurs ou disponible en permanence.
                            </p>

                            <h3>Responsabilité de l'utilisateur</h3>

                            <p>
                                L'utilisateur est responsable de son utilisation
                                de la plateforme, des informations qu'il
                                communique et des décisions qu'il prend
                                sur la base des contenus consultés.
                            </p>

                        </div>

                    </section>

                    <section class="terms-section" id="publicite">

                        <div class="terms-section-index">
                            <strong>09</strong>
                            <span></span>
                        </div>

                        <div class="terms-section-body">

                            <h2>Publicité et partenariats</h2>

                            <p>
                                Afin de contribuer au financement de ses
                                activités, Togo Actualité peut afficher
                                des contenus publicitaires et collaborer
                                avec différents partenaires.
                            </p>

                            <p>
                                Certaines annonces peuvent être diffusées
                                par des prestataires publicitaires tiers.
                                Les interactions avec ces annonces peuvent
                                être soumises aux conditions et politiques
                                propres aux prestataires concernés.
                            </p>

                            <p>
                                La présence d'une publicité sur notre site
                                ne constitue pas nécessairement une
                                recommandation ou une garantie concernant
                                le produit ou le service présenté.
                            </p>

                        </div>

                    </section>

                    <section class="terms-section" id="liens">

                        <div class="terms-section-index">
                            <strong>10</strong>
                            <span></span>
                        </div>

                        <div class="terms-section-body">

                            <h2>Liens vers des sites externes</h2>

                            <p>
                                Notre plateforme peut contenir des liens
                                permettant d'accéder à des sites ou services
                                exploités par des tiers.
                            </p>

                            <p>
                                Ces liens sont proposés à titre informatif
                                ou pratique. Togo Actualité ne contrôle pas
                                nécessairement le contenu, la disponibilité
                                ou les pratiques de ces plateformes externes.
                            </p>

                            <p>
                                L'accès à ces services s'effectue sous
                                la responsabilité de l'utilisateur
                                et conformément à leurs propres conditions.
                            </p>

                        </div>

                    </section>

                    <section class="terms-section" id="donnees">

                        <div class="terms-section-index">
                            <strong>11</strong>
                            <span></span>
                        </div>

                        <div class="terms-section-body">

                            <h2>Données personnelles et confidentialité</h2>

                            <p>
                                Dans le cadre de l'utilisation du site,
                                certaines informations peuvent être collectées
                                et traitées conformément à notre politique
                                de confidentialité.
                            </p>

                            <p>
                                Nous invitons les utilisateurs à consulter
                                cette politique afin de comprendre les modalités
                                de collecte, d'utilisation, de conservation
                                et de protection de leurs données personnelles.
                            </p>

                            <div class="terms-callout">

                                <div class="terms-callout-icon">
                                    <i class="fas fa-user-shield"></i>
                                </div>

                                <div class="terms-callout-content">

                                    <h3>Protéger votre vie privée</h3>

                                    <p>
                                        Découvrez nos engagements concernant
                                        le traitement et la protection
                                        de vos informations personnelles.
                                        <a href="/politique-de-confidentialite">
                                            Consulter notre politique de confidentialité.
                                        </a>
                                    </p>

                                </div>

                            </div>

                        </div>

                    </section>

                    <section class="terms-section" id="disponibilite">

                        <div class="terms-section-index">
                            <strong>12</strong>
                            <span></span>
                        </div>

                        <div class="terms-section-body">

                            <h2>Disponibilité et maintenance du site</h2>

                            <p>
                                Nous faisons notre possible pour maintenir
                                Togo Actualité accessible et opérationnel.
                                Toutefois, des interruptions temporaires
                                peuvent survenir en raison de travaux
                                de maintenance, de mises à jour,
                                d'incidents techniques ou de circonstances
                                indépendantes de notre volonté.
                            </p>

                            <p>
                                Nous pouvons également modifier, suspendre
                                ou interrompre certaines fonctionnalités
                                lorsque cela est nécessaire au bon
                                fonctionnement ou à la sécurité
                                de la plateforme.
                            </p>

                        </div>

                    </section>

                    <section class="terms-section" id="modifications">

                        <div class="terms-section-index">
                            <strong>13</strong>
                            <span></span>
                        </div>

                        <div class="terms-section-body">

                            <h2>Modification des conditions d'utilisation</h2>

                            <p>
                                Togo Actualité peut modifier les présentes
                                conditions afin de tenir compte de l'évolution
                                de ses services, de ses pratiques ou des
                                exigences légales et réglementaires.
                            </p>

                            <p>
                                Les nouvelles dispositions seront publiées
                                sur cette page avec une date de mise à jour.
                            </p>

                            <p>
                                Nous encourageons les utilisateurs à consulter
                                régulièrement cette page afin de prendre
                                connaissance des éventuelles modifications.
                            </p>

                        </div>

                    </section>

                    <section class="terms-section" id="droit">

                        <div class="terms-section-index">
                            <strong>14</strong>
                            <span></span>
                        </div>

                        <div class="terms-section-body">

                            <h2>Droit applicable et règlement des différends</h2>

                            <p>
                                Les présentes conditions sont destinées
                                à être interprétées conformément aux
                                dispositions légales et réglementaires
                                applicables à l'activité de Togo Actualité.
                            </p>

                            <p>
                                En cas de difficulté relative à l'utilisation
                                du site, nous encourageons les utilisateurs
                                à contacter notre équipe afin de rechercher
                                une solution amiable lorsque cela est possible.
                            </p>

                            <p>
                                À défaut de résolution amiable, le différend
                                sera traité par les juridictions compétentes,
                                conformément aux règles applicables.
                            </p>

                        </div>

                    </section>

                    <section class="terms-section" id="contact">

                        <div class="terms-section-index">
                            <strong>15</strong>
                            <span></span>
                        </div>

                        <div class="terms-section-body">

                            <h2>Nous contacter</h2>

                            <p>
                                Pour toute question relative aux présentes
                                conditions d'utilisation, à l'accès au site
                                ou à l'utilisation de nos services,
                                vous pouvez prendre contact avec
                                l'équipe de Togo Actualité.
                            </p>

                            <p>
                                Nous restons disponibles pour examiner
                                vos demandes et vous apporter les
                                informations nécessaires.
                            </p>

                        </div>

                    </section>

                </div>

                <div class="terms-final">

                    <div class="terms-final-content">

                        <span class="terms-final-label">
                            Togo Actualité à votre écoute
                        </span>

                        <h2>Une question sur nos conditions ?</h2>

                        <p>
                            Notre équipe reste disponible pour répondre
                            à vos questions concernant l'utilisation
                            de notre plateforme et les règles qui
                            encadrent nos services.
                        </p>

                    </div>

                    <a href="/contact" class="terms-final-button">
                        <i class="fas fa-envelope"></i>
                        Nous contacter
                        <i class="fas fa-arrow-right"></i>
                    </a>

                </div>

            </div>

        </main>

    </div>

    @include('includes.footer')

@endsection
