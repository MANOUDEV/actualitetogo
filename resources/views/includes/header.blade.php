<!-- Offcanvas START -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasMenu">
    <div class="offcanvas-header justify-content-end">
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column pt-0">
        <div>
            <a class="navbar-brand" href="/">
                <img class="navbar-brand-item light-mode-item" src="/assets/images/logo-togoactualite.png" style="height: 85px; width: 150px; object-fit: cover;" alt="logo togoactualite">
            </a> <br>
            <!-- Nav START -->
            <ul class="nav d-block flex-column my-4">
                <li class="nav-item h5">
                    <a class="nav-link" href="/">Accueil</a>
                </li>
                <li class="nav-item h5">
                    <a class="nav-link" href="/about">Qui Sommes nous</a>
                </li>
                <li class="nav-item h5">
                    <a class="nav-link" href="/privacy">Politique de confidentialité</a>
                </li>
                <li class="nav-item h5">
                    <a class="nav-link" href="/terms">Conditions d'utilisations</a>
                </li>
                <li class="nav-item h5">
                    <a class="nav-link" href="/contact">Contactez Nous</a>
                </li>
            </ul>
            <!-- Nav END -->
        </div>
        <div class="mt-auto pb-3">
            <!-- Address -->
            <p class="text-body mb-2 fw-bold">Nous sommes Togo Actualité, l’information en temps réel sur le Togo et l’Afrique.</p>
            <p>Email: <a href="mailto:contact@togoactualite.com" class="text-reset"><u>contact@togoactualite.com</u></a></p>
            <p>Heures de services:
                Lundi à Vendredi de 9:30 à 18h30
                <br>
            </p>
        </div>
    </div>
</div>
<!-- Offcanvas END -->

<header class="bg-transparent">

    <div class="topbar d-flex">
        <div class="container topbar-inner">
            <div class="top-links"> 
                <a href="/about">À propos</a> 
                <span>

                </span> 
                <a href="/contact">Contact</a> 
                <span>

                </span> 
                <a href="/privacy-policy">Confidentialité</a> 
                <span>

                </span> 
            </div>
            <div class="top-date"> 
                <span class="calendar-icon"> 
                    <i class="far fa-calendar-alt"></i> 
                </span> 
                <span>{{ \Carbon\Carbon::now()->locale('fr')->translatedFormat('l d F Y') }}</span> 
            </div>
            <div class="social-links"> 
                <a href="https://www.facebook.com/Togoactualite-148480121847124" target="_blank" aria-label="Facebook"> 
                    <i class="fab fa-facebook-f"></i> 
                </a> 
                <a href="https://twitter.com/Togoactualite" target="_blank" aria-label="X"> 
                    <i class="fab fa-twitter"></i> 
                </a> 
                <a href="https://www.youtube.com" target="_blank" aria-label="YouTube"> 
                    <i class="fab fa-youtube"></i> 
                </a> 
                <a href="https://fr.linkedin.com/in/togoactualite-togo-actualit%C3%A9-3a076648" target="_blank" aria-label="LinkedIn"> 
                    <i class="fab fa-linkedin-in"></i> 
                </a> 
                <a href="https://wa.link/qf0v9s" aria-label="WhatsApp" target="_blank"> 
                    <i class="fab fa-whatsapp" style="font-size: 16px;"></i>
                </a> 
            </div>
        </div>
    </div>


    <div class="container">  
        <div class="row g-4 mt-2">
            <div class="d-sm-flex justify-content-sm-between align-items-sm-center my-2">
                <!-- Logo START -->
                <a class="navbar-brand d-block" href="/">
                    <img class="navbar-brand-item light-mode-item" src="/assets/images/logo-togoactualite.png" alt="logo togoactualite" style="height: 105px; width: 195px; object-fit: cover;">

                </a>
            </div>
			 
		</div>
	</div> 
    <!-- Navbar START -->
    <div class="navbar-sticky header-static">
        <nav class="navbar navbar-light navbar-expand-lg">
            <div class="container">
                <div class="w-100 bg-light d-flex news-navbar">

                    <!-- Responsive navbar toggler -->
                    <button class="navbar-toggler me-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="text-muted h6 ps-3">MENU</span>
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <!-- Main navbar START -->
                    <div class="collapse navbar-collapse" id="navbarCollapse">
                        <ul class="navbar-nav navbar-nav-scroll navbar-lh-sm news-main-menu">

                            <li class="nav-item">
                                <a class="nav-link" href="/" id="homeMenu">ACCUEIL</a>
                            </li>

                            <li class="nav-item dropdown dropdown-fullwidth">
                                <a class="nav-link dropdown-toggle" href="#" id="megaMenu" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    TOGO ACTUALITE
                                </a>
                                <div class="dropdown-menu" aria-labelledby="megaMenu">
                                    <div>
                                        <togoactualite-header></togoactualite-header>
                                    </div>
                                </div>
                            </li>

                            <li class="nav-item dropdown dropdown-fullwidth">
                                <a class="nav-link dropdown-toggle" href="#" id="megaMenuRubriques" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    RUBRIQUES
                                </a>
                                <div class="dropdown-menu" aria-labelledby="megaMenuRubriques">
                                    <div>
                                        <rubriques-header></rubriques-header>
                                    </div>
                                </div>
                            </li>

                            <li class="nav-item dropdown dropdown-fullwidth">
                                <a class="nav-link dropdown-toggle" href="#" id="megaMenuEconomie" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    ECONOMIE
                                </a>
                                <div class="dropdown-menu" aria-labelledby="megaMenuEconomie">
                                    <div>
                                        <economie-header></economie-header>
                                    </div>
                                </div>
                            </li>

                            <li class="nav-item dropdown dropdown-fullwidth">
                                <a class="nav-link dropdown-toggle" href="#" id="megaMenuDiaspora" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    DIASPORA
                                </a>
                                <div class="dropdown-menu" aria-labelledby="megaMenuDiaspora">
                                    <div>
                                        <diaspora-header></diaspora-header>
                                    </div>
                                </div>
                            </li>

                            <li class="nav-item dropdown dropdown-fullwidth">
                                <a class="nav-link dropdown-toggle" href="#" id="megaMenuInternational" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    INTERNATIONAL
                                </a>
                                <div class="dropdown-menu" aria-labelledby="megaMenuInternational">
                                    <div>
                                        <international-header></international-header>
                                    </div>
                                </div>
                            </li>

                            <li class="nav-item dropdown dropdown-fullwidth">
                                <a class="nav-link dropdown-toggle" href="#" id="megaMenuSport" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    SPORT
                                </a>
                                <div class="dropdown-menu" aria-labelledby="megaMenuSport">
                                    <div>
                                        <sports-header></sports-header>
                                    </div>
                                </div>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="/infos-pratiques">INFOS PRATIQUES</a>
                            </li>

                        </ul>
                    </div>
                    <!-- Main navbar END -->

                    <!-- Nav right START -->
                    <div class="nav flex-nowrap align-items-center me-2 news-nav-right">
                        <!-- Nav Search -->
                        <div class="nav-item dropdown nav-search dropdown-toggle-icon-none">
                            <a class="nav-link text-uppercase dropdown-toggle" role="button" href="/search-posts">
                                <i class="bi bi-search fs-4"></i>
                            </a>
                        </div>

                        <!-- Offcanvas menu toggler -->
                        <div class="nav-item">
                            <a class="nav-link pe-0" data-bs-toggle="offcanvas" href="#offcanvasMenu" role="button" aria-controls="offcanvasMenu">
                                <i class="bi bi-text-right rtl-flip fs-2" data-bs-target="#offcanvasMenu"></i>
                            </a>
                        </div>

                    </div>
                    <!-- Nav right END -->

                </div>
            </div>
        </nav>
    </div>
    <!-- Navbar END -->
</header>
@push('styles')
<link  rel="stylesheet" type="text/css" href="/assets/css/includes/header.css">
@endpush