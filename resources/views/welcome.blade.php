<!DOCTYPE html>
<html lang="en">
<head>
    <title>DEHMIN</title>

    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">

    <!-- FontAwesome CSS -->
    <link rel="stylesheet" href="{{ asset('css/font-awesome.min.css') }}">

    <!-- ElegantFonts CSS -->
    <link rel="stylesheet" href="{{ asset('css/elegant-fonts.css') }}">

    <!-- themify-icons CSS -->
    <link rel="stylesheet" href="{{ asset('css/themify-icons.css') }}">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="{{ asset('css/swiper.min.css') }}">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    @include('menu')

    <div class="swiper-container hero-slider">
        <div class="swiper-wrapper">
            <div class="swiper-slide hero-content-wrap">
                <img src="{{ asset('images/hero.jpg') }}" alt="">

                <div class="hero-content-overlay position-absolute w-100 h-100">
                    <div class="container h-100">
                        <div class="row h-100">
                            <div class="col-12 col-lg-8 d-flex flex-column justify-content-center align-items-start">
                                <header class="entry-header">
                                    <h1>DEHMIN</h1>
                                    <h4>Des mains pour donner du pain et du soin</h4>
                                </header><!-- .entry-header -->

                                <footer class="entry-footer d-flex flex-wrap align-items-center mt-5">
                                    <a href="{{route('donate')}}" class="btn gradient-bg mr-2">Je fais un Don</a>
                                    <a href="{{route('about')}}" class="btn orange-border">A propos de nous</a>
                                </footer><!-- .entry-footer -->
                            </div><!-- .col -->
                        </div><!-- .row -->
                    </div><!-- .container -->
                </div><!-- .hero-content-overlay -->
            </div><!-- .hero-content-wrap -->

      </div><!-- .swiper-wrapper -->

        <div class="pagination-wrap position-absolute w-100">
            <div class="container">
                <div class="swiper-pagination"></div>
            </div><!-- .container -->
        </div><!-- .pagination-wrap -->


    </div><!-- .hero-slider -->

    <div class="home-page-icon-boxes">
        <div class="container">
            <div class="row">


                <div class="col-12 col-md-6 col-lg-4 mt-4 mt-lg-0">
                    <a href="{{route('signup_donateur')}}" class="ablock">
                        <div class="icon-box active">
                            <figure class="d-flex justify-content-center">
                                <img src="{{ asset('images/donation-gray.png') }}" alt="">
                                <img src="{{ asset('images/donation-white.png') }}" alt="">
                            </figure>

                            <header class="entry-header">
                                <h3 class="entry-title">S'inscrire en tant que Donateur</h3>
                            </header>

                            <div class="entry-content">
                                <p>Bienfaiteur effectuant des dons qui profiteront à dautres ... </p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-12 col-md-6 col-lg-4 mt-4 mt-lg-0">
                    <a href="{{route('signup_prestataire')}}" class="ablock">
                        <div class="icon-box">
                            <figure class="d-flex justify-content-center">
                                <img src="{{ asset('images/hands-gray.png') }}" alt="">
                                <img src="{{ asset('images/hands-white.png') }}" alt="">
                            </figure>

                            <header class="entry-header">
                                <h3 class="entry-title">S'inscrire en tant que partenaire</h3>
                            </header>

                            <div class="entry-content">
                                <p>Faites partie de notre vaste réseau de distribution. </p>
                            </div>
                        </div>
                    </a>
                </div>
               <div class="col-12 col-md-6 col-lg-4 mt-4 mt-lg-0">
                    <a href="{{route('signup_benef')}}" class="ablock">
                        <div class="icon-box ">
                            <figure class="d-flex justify-content-center">
                            <img src="{{ asset('images/charity-gray.png') }}" alt="">
                                <img src="{{ asset('images/charity-white.png') }}" alt="">

                        </figure>

                            <header class="entry-header">
                                <h3 class="entry-title">Inscrire des bénéficiaires</h3>
                            </header>

                            <div class="entry-content">
                                <p>personnes à qui profitent les dons effectués par les Donateurs... </p>
                            </div>
                        </div>
                    </a>
                </div>

            </div><!-- .row -->
        </div><!-- .container -->
    </div><!-- .home-page-icon-boxes -->


    <footer class="site-footer"><!-- .footer-widgets -->

        <div class="footer-bar">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <p class="m-0"><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
Copyright &copy;<script>document.write(new Date().getFullYear());</script> 2020 Tous droits réservés |  <i class="fa fa-heart-o" aria-hidden="true"></i> by <a href="#" target="_blank">Lignetechnologie</a>
<!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></p>
                    </div><!-- .col-12 -->
                </div><!-- .row -->
            </div><!-- .container -->
        </div><!-- .footer-bar -->
    </footer><!-- .site-footer -->

    <script type='text/javascript' src="{{ asset('js/jquery.js') }}""></script>
    <script type='text/javascript' src="{{ asset('js/jquery.collapsible.min.js') }}""></script>
    <script type='text/javascript' src="{{ asset('js/swiper.min.js') }}""></script>
    <script type='text/javascript' src="{{ asset('js/jquery.countdown.min.js') }}""></script>
    <script type='text/javascript' src="{{ asset('js/circle-progress.min.js') }}""></script>
    <script type='text/javascript' src="{{ asset('js/jquery.countTo.min.js') }}""></script>
    <script type='text/javascript' src="{{ asset('js/jquery.barfiller.js') }}""></script>
    <script type='text/javascript' src="{{ asset('js/custom.js') }}""></script>

</body>
</html>
