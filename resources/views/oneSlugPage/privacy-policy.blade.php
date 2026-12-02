
@extends('layouts.base')

@section('title', 'Politique de confidentialité - Togo Actualité')

@section('meta_description', 'Consultez la politique de confidentialité de Togo Actualité pour comprendre comment nous collectons, utilisons, protégeons et traitons vos données personnelles.')

@section('meta_keywords', 'Togo Actualité, politique de confidentialité, données personnelles, protection des données, cookies, vie privée')

@section('og_title', 'Politique de confidentialité - Togo Actualité')

@section('og_description', 'Découvrez comment Togo Actualité protège vos données personnelles et respecte votre vie privée.')

@section('og_image', asset('assets/images/logo-togoactualite.png'))

@section('og_image_alt', 'Togo Actualité - Politique de confidentialité')

@section('twitter_title', 'Politique de confidentialité - Togo Actualité')

@section('twitter_description', 'Découvrez notre politique de confidentialité et nos engagements pour protéger vos données personnelles.')

@section('twitter_image', asset('assets/images/logo-togoactualite.png'))

@section('twitter_image_alt', 'Togo Actualité - Protection de la vie privée')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/includes/oneSlugPage/privacy-policy.css') }}">
@endpush

@section('content')

    @include('includes.header')

    <div class="privacy-page">

        <section class="privacy-hero">
            <div class="privacy-container">
                <div class="privacy-hero-content">

                    <nav class="privacy-breadcrumb" aria-label="Fil d'Ariane">
                        <a href="/">Accueil</a>
                        <i class="fas fa-chevron-right"></i>
                        <span>Politique de confidentialité</span>
                    </nav>

                    <div class="privacy-label">
                        <span></span>
                        Confidentialité et protection des données
                    </div>

                    <h1>
                        Votre vie privée,<br>
                        <span>notre priorité.</span>
                    </h1>

                    <p class="privacy-hero-description">
                        Chez Togo Actualité, nous accordons une importance particulière
                        à la protection de vos informations personnelles. Découvrez
                        comment nous collectons, utilisons et protégeons vos données
                        lorsque vous consultez notre plateforme.
                    </p>

                    <div class="privacy-hero-meta">
                        <span>
                            <i class="far fa-calendar-alt"></i>
                            Dernière mise à jour : 27 novembre 2026
                        </span>
                        <span>
                            <i class="fas fa-shield-alt"></i>
                            Protection de vos données personnelles
                        </span>
                    </div>

                </div>
            </div>
        </section>

        <main class="privacy-main">

            <div class="privacy-container">

                <div class="privacy-intro">

                    <div class="privacy-intro-card">
                        <h2>Bienvenue sur Togo Actualité</h2>

                        <p>
                            Togo Actualité, accessible à l'adresse
                            <strong>www.togoactualite.com</strong>, est une plateforme
                            d'information consacrée à l'actualité togolaise,
                            africaine et internationale. La présente politique
                            explique les pratiques que nous appliquons concernant
                            les informations susceptibles d'être recueillies lors
                            de votre navigation, de votre utilisation de nos
                            services ou de vos interactions avec notre équipe.
                        </p>
                    </div>

                    <div class="privacy-highlight">
                        <div class="privacy-highlight-icon">
                            <i class="fas fa-user-shield"></i>
                        </div>

                        <h3>Vos données vous appartiennent</h3>

                        <p>
                            Nous nous engageons à traiter vos informations de
                            manière responsable, transparente et conformément
                            aux règles applicables en matière de protection
                            des données personnelles.
                        </p>
                    </div>

                </div>

                <div class="privacy-layout">

                    <aside class="privacy-sidebar">
                        <h3>Dans cette politique</h3>

                        <nav aria-label="Sommaire de la politique">

                            <a href="#responsable">1. Responsable du traitement</a>
                            <a href="#collecte">2. Données collectées</a>
                            <a href="#utilisation">3. Utilisation des données</a>
                            <a href="#cookies">4. Cookies et technologies</a>
                            <a href="#publicite">5. Publicité et services tiers</a>
                            <a href="#partage">6. Partage des données</a>
                            <a href="#conservation">7. Conservation</a>
                            <a href="#securite">8. Sécurité</a>
                            <a href="#droits">9. Vos droits</a>
                            <a href="#liens">10. Liens externes</a>
                            <a href="#modifications">11. Modifications</a>
                            <a href="#contact">12. Nous contacter</a>

                        </nav>
                    </aside>

                    <article class="privacy-content">

                        <section class="privacy-section" id="responsable">
                            <div class="privacy-section-heading">
                                <div class="privacy-section-number">01</div>
                                <h2>Responsable du traitement des données</h2>
                            </div>

                            <p>
                                Le site Togo Actualité, accessible à l'adresse
                                www.togoactualite.com, est responsable des traitements
                                de données personnelles réalisés dans le cadre de
                                l'exploitation de sa plateforme.
                            </p>

                            <p>
                                À travers cette politique, nous souhaitons vous
                                informer des catégories d'informations susceptibles
                                d'être traitées, des finalités de ces traitements
                                et des moyens dont vous disposez pour exercer vos
                                droits.
                            </p>
                        </section>

                        <section class="privacy-section" id="collecte">
                            <div class="privacy-section-heading">
                                <div class="privacy-section-number">02</div>
                                <h2>Les données que nous pouvons collecter</h2>
                            </div>

                            <p>
                                Selon votre utilisation du site, certaines
                                informations peuvent être collectées directement
                                auprès de vous ou automatiquement lors de votre
                                navigation.
                            </p>

                            <h3>Informations communiquées volontairement</h3>

                            <ul>
                                <li>Votre nom ou pseudonyme, lorsque vous le renseignez.</li>
                                <li>Votre adresse électronique, notamment lors d'une prise de contact ou d'une inscription à une newsletter.</li>
                                <li>Le contenu des messages que vous nous adressez.</li>
                                <li>Les informations que vous choisissez de communiquer lors de vos interactions avec nos services.</li>
                            </ul>

                            <h3>Informations collectées automatiquement</h3>

                            <ul>
                                <li>Votre adresse IP et certaines informations techniques relatives à votre connexion.</li>
                                <li>Le type de navigateur et le système d'exploitation utilisés.</li>
                                <li>Les pages consultées, les dates et heures de navigation.</li>
                                <li>Des informations relatives à votre appareil et à votre comportement de navigation.</li>
                            </ul>

                            <p>
                                La collecte de ces informations dépend des
                                fonctionnalités utilisées et des paramètres
                                de confidentialité de votre navigateur.
                            </p>
                        </section>

                        <section class="privacy-section" id="utilisation">
                            <div class="privacy-section-heading">
                                <div class="privacy-section-number">03</div>
                                <h2>Comment utilisons-nous vos données ?</h2>
                            </div>

                            <p>
                                Les informations recueillies peuvent être utilisées
                                pour les besoins suivants :
                            </p>

                            <ul>
                                <li>Assurer le fonctionnement et la disponibilité du site.</li>
                                <li>Améliorer la qualité de nos contenus et de l'expérience de navigation.</li>
                                <li>Répondre aux demandes et messages des visiteurs.</li>
                                <li>Gérer les abonnements aux newsletters et les communications auxquelles vous avez consenti.</li>
                                <li>Analyser la fréquentation et les performances de notre plateforme.</li>
                                <li>Prévenir les activités frauduleuses et renforcer la sécurité du site.</li>
                                <li>Respecter nos obligations légales et réglementaires.</li>
                            </ul>

                            <p>
                                Nous veillons à ne traiter les informations
                                personnelles que dans le cadre de finalités
                                déterminées et légitimes.
                            </p>
                        </section>

                        <section class="privacy-section" id="cookies">
                            <div class="privacy-section-heading">
                                <div class="privacy-section-number">04</div>
                                <h2>Cookies et technologies similaires</h2>
                            </div>

                            <p>
                                Notre site peut utiliser des cookies et des
                                technologies similaires afin d'améliorer votre
                                expérience de navigation, de mémoriser certaines
                                préférences et de comprendre comment les visiteurs
                                utilisent nos pages.
                            </p>

                            <h3>Les catégories de cookies susceptibles d'être utilisées</h3>

                            <ul>
                                <li><strong>Cookies essentiels :</strong> nécessaires au fonctionnement et à la sécurité de certaines fonctionnalités du site.</li>
                                <li><strong>Cookies de mesure d'audience :</strong> utilisés pour comprendre la fréquentation et améliorer nos contenus.</li>
                                <li><strong>Cookies publicitaires :</strong> susceptibles d'être utilisés par nos partenaires pour afficher des publicités adaptées à certains critères de navigation.</li>
                                <li><strong>Cookies de préférences :</strong> permettant de mémoriser certains choix de navigation.</li>
                            </ul>

                            <p>
                                Vous pouvez configurer votre navigateur pour
                                accepter, refuser ou supprimer les cookies.
                                Toutefois, la désactivation de certains cookies
                                peut affecter le fonctionnement de certaines
                                fonctionnalités.
                            </p>
                        </section>

                        <section class="privacy-section" id="publicite">
                            <div class="privacy-section-heading">
                                <div class="privacy-section-number">05</div>
                                <h2>Publicité et services tiers</h2>
                            </div>

                            <p>
                                Togo Actualité peut faire appel à des services
                                tiers pour assurer certaines fonctionnalités,
                                notamment la diffusion de publicités, l'analyse
                                de fréquentation ou l'amélioration des performances
                                de son site.
                            </p>

                            <p>
                                Ces prestataires peuvent utiliser des cookies
                                ou d'autres technologies pour recueillir certaines
                                informations conformément à leurs propres politiques
                                de confidentialité.
                            </p>

                            <p>
                                Lorsque des services publicitaires tels que
                                Google AdSense sont utilisés, des partenaires
                                publicitaires peuvent traiter certaines données
                                de navigation afin de proposer des annonces
                                personnalisées ou non personnalisées, selon
                                les paramètres applicables.
                            </p>

                            <p>
                                Nous vous invitons à consulter les politiques
                                de confidentialité des services concernés
                                pour connaître leurs pratiques.
                            </p>
                        </section>

                        <section class="privacy-section" id="partage">
                            <div class="privacy-section-heading">
                                <div class="privacy-section-number">06</div>
                                <h2>Partage et communication des données</h2>
                            </div>

                            <p>
                                Nous ne commercialisons pas vos données
                                personnelles. Certaines informations peuvent
                                toutefois être communiquées lorsque cela est
                                nécessaire :
                            </p>

                            <ul>
                                <li>À nos prestataires techniques chargés de l'hébergement, de la maintenance ou de la sécurité du site.</li>
                                <li>À nos partenaires de mesure d'audience et de diffusion publicitaire, dans les conditions applicables.</li>
                                <li>Aux autorités compétentes lorsque la loi ou une décision légalement applicable l'exige.</li>
                                <li>Lorsque cette communication est nécessaire à la protection de nos droits ou à la sécurité de nos utilisateurs.</li>
                            </ul>

                            <p>
                                Dans tous les cas, nous veillons à limiter les
                                informations communiquées à ce qui est nécessaire
                                au regard de la finalité poursuivie.
                            </p>
                        </section>

                        <section class="privacy-section" id="conservation">
                            <div class="privacy-section-heading">
                                <div class="privacy-section-number">07</div>
                                <h2>Durée de conservation des données</h2>
                            </div>

                            <p>
                                Les données personnelles sont conservées pendant
                                une durée adaptée à leur finalité, à la nature
                                des informations concernées et aux obligations
                                légales éventuellement applicables.
                            </p>

                            <p>
                                Lorsque les informations ne sont plus nécessaires
                                aux finalités pour lesquelles elles ont été
                                collectées, elles peuvent être supprimées,
                                anonymisées ou archivées conformément aux
                                dispositions applicables.
                            </p>
                        </section>

                        <section class="privacy-section" id="securite">
                            <div class="privacy-section-heading">
                                <div class="privacy-section-number">08</div>
                                <h2>Sécurité et protection des informations</h2>
                            </div>

                            <p>
                                Nous accordons une attention particulière à la
                                sécurité des informations traitées sur notre
                                plateforme.
                            </p>

                            <p>
                                Des mesures techniques et organisationnelles
                                appropriées peuvent être mises en œuvre pour
                                limiter les risques d'accès non autorisé,
                                de divulgation, de modification ou de perte
                                des données.
                            </p>

                            <div class="privacy-note">
                                <i class="fas fa-info-circle"></i>
                                <p>
                                    Malgré les précautions mises en place,
                                    aucun système informatique ou mode de
                                    transmission sur Internet ne peut garantir
                                    une sécurité absolue.
                                </p>
                            </div>
                        </section>

                        <section class="privacy-section" id="droits">
                            <div class="privacy-section-heading">
                                <div class="privacy-section-number">09</div>
                                <h2>Vos droits concernant vos données personnelles</h2>
                            </div>

                            <p>
                                Selon la réglementation applicable à votre
                                situation, vous pouvez disposer de différents
                                droits concernant vos informations personnelles.
                            </p>

                            <ul>
                                <li><strong>Droit d'accès :</strong> demander à savoir si des données personnelles vous concernant sont traitées.</li>
                                <li><strong>Droit de rectification :</strong> demander la correction d'informations inexactes ou incomplètes.</li>
                                <li><strong>Droit à l'effacement :</strong> demander la suppression de certaines données lorsque les conditions légales sont réunies.</li>
                                <li><strong>Droit d'opposition :</strong> vous opposer à certains traitements dans les conditions prévues par la réglementation.</li>
                                <li><strong>Droit à la limitation :</strong> demander la restriction de certains traitements lorsque les conditions sont réunies.</li>
                                <li><strong>Droit de retrait du consentement :</strong> retirer votre consentement lorsque le traitement repose sur celui-ci.</li>
                            </ul>

                            <p>
                                Pour exercer vos droits, vous pouvez nous
                                contacter à l'aide des coordonnées indiquées
                                dans la section dédiée.
                            </p>
                        </section>

                        <section class="privacy-section" id="liens">
                            <div class="privacy-section-heading">
                                <div class="privacy-section-number">10</div>
                                <h2>Liens vers des sites externes</h2>
                            </div>

                            <p>
                                Certains articles ou contenus publiés sur
                                Togo Actualité peuvent contenir des liens
                                vers des sites Internet externes.
                            </p>

                            <p>
                                Ces plateformes disposent de leurs propres
                                politiques de confidentialité et pratiques
                                de traitement des données. Nous vous
                                recommandons de les consulter avant de
                                communiquer des informations personnelles.
                            </p>

                            <p>
                                Togo Actualité ne contrôle pas nécessairement
                                les pratiques de confidentialité de ces
                                plateformes externes.
                            </p>
                        </section>

                        <section class="privacy-section" id="modifications">
                            <div class="privacy-section-heading">
                                <div class="privacy-section-number">11</div>
                                <h2>Modification de la présente politique</h2>
                            </div>

                            <p>
                                Nous pouvons mettre à jour cette politique
                                de confidentialité afin de tenir compte
                                de l'évolution de nos services, de nos
                                pratiques ou des dispositions légales
                                et réglementaires applicables.
                            </p>

                            <p>
                                Toute nouvelle version sera publiée sur
                                cette page avec une date de mise à jour
                                actualisée.
                            </p>

                            <p>
                                Nous vous encourageons à consulter
                                régulièrement cette page pour rester
                                informé de nos pratiques en matière
                                de confidentialité.
                            </p>
                        </section>

                        <section class="privacy-section" id="contact">
                            <div class="privacy-section-heading">
                                <div class="privacy-section-number">12</div>
                                <h2>Nous contacter</h2>
                            </div>

                            <p>
                                Pour toute question concernant cette
                                politique de confidentialité, le traitement
                                de vos données personnelles ou l'exercice
                                de vos droits, vous pouvez contacter
                                l'équipe de Togo Actualité.
                            </p>

                            <p>
                                Notre équipe prendra connaissance de votre
                                demande et vous répondra dans les conditions
                                et délais applicables.
                            </p>
                        </section>

                    </article>

                </div>

                <div class="privacy-contact">
                    <h2>Une question sur votre confidentialité ?</h2>

                    <p>
                        Notre équipe reste à votre disposition pour répondre
                        à vos préoccupations concernant la protection de
                        vos informations personnelles et l'utilisation
                        de notre plateforme.
                    </p>

                    <a href="/contact" class="privacy-contact-link">
                        <i class="fas fa-envelope"></i>
                        Contacter notre équipe
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

            </div>

        </main>

    </div>

    @include('includes.footer')

@endsection
