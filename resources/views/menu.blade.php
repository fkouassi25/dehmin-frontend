<header class="site-header">
        <div class="top-header-bar">
            <div class="container">
                <div class="row flex-wrap justify-content-center justify-content-lg-between align-items-lg-center">
                    <div class="col-12 col-lg-8 d-none d-md-flex flex-wrap justify-content-center justify-content-lg-start mb-3 mb-lg-0">
                        <div class="header-bar-email">
                            MAIL: <a href="#">contact@dehmin.org</a>
                        </div><!-- .header-bar-email -->

                        <div class="header-bar-text">
                            <p>Tel: <span>+225 22 01 09 32 / 58 14 27 20 / Moov money : 41 06 16 34</span></p>
                        </div><!-- .header-bar-text -->
                    </div><!-- .col -->

                    <div class="col-12 col-lg-4 d-flex flex-wrap justify-content-center justify-content-lg-end align-items-center">
                        <div class="donate-btn">
                            <a href="{{route('donate')}}">Je fais un Don</a>
                        </div><!-- .donate-btn -->
                    </div><!-- .col -->
                </div><!-- .row -->
            </div><!-- .container -->
        </div><!-- .top-header-bar -->

        <div class="nav-bar">
            <div class="container">
                <div class="row">
                    <div class="col-12 d-flex flex-wrap justify-content-between align-items-center">
                        <div class="site-branding d-flex align-items-center">
                           <a class="d-block" href="{{route('home')}}" rel="home"><img style="width: 18rem;" class="d-block" src="{{ asset('images/logo.png') }}" alt="logo"></a>
                        </div><!-- .site-branding -->

                        <nav class="site-navigation d-flex justify-content-end align-items-center">
                            <ul class="d-flex flex-column flex-lg-row justify-content-lg-end align-content-center">
                                <li class="{{ Route::is('home') ? 'current-menu-item' : '' }}"><a href="{{route('home')}}">Accueil</a></li>
                                <li class="{{ Route::is('about') ? 'current-menu-item' : '' }}"><a href="{{route('about')}}">A propos</a></li>
                                <li class="{{ Route::is('prod_serv') ? 'current-menu-item' : '' }}"><a href="{{route('prod_serv')}}">Produits & Services</a></li>
                                <li class="{{ Route::is('cmt_ca_marche') ? 'current-menu-item' : '' }}"><a href="{{route('cmt_ca_marche')}}">Comment ça marche</a></li>
                                <li class="{{ Route::is('contact') ? 'current-menu-item' : '' }}"><a href="{{route('contact')}}">Contacts</a></li>

                                @if(Auth::guard('custom')->check())
                                    <li><a href="{{ url('/dash-donateur') }}"> Espace donateur </a></li>
                                @endif

                                @if(Auth::guard('prestataire')->check())
                                    <li><a href="{{route('presta-dash')}}"> Espace Prestataire </a></li>
                                @endif

                                @if(Auth::guard('custom')->check() || Auth::guard('prestataire')->check())
                                    <li><a href="{{route('logout')}}"> Déconnexion </a></li>
                                @else
                                    <li class="{{ Route::is('login') ? 'current-menu-item' : '' }}"><a href="{{route('login')}}"> Se Connecter </a></li>
                                @endif
                            </ul>
                        </nav><!-- .site-navigation -->

                        <div class="hamburger-menu d-lg-none">
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                        </div><!-- .hamburger-menu -->
                    </div><!-- .col -->
                </div><!-- .row -->
            </div><!-- .container -->
        </div><!-- .nav-bar -->
    </header><!-- .site-header -->
