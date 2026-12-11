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

    <style>
        ul {
            display:flex;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        ul li {
            margin-right: 2rem;
        }

        .sp-h {
            color: #ff4800;
            font-weight: bold;
        }
    </style>
</head>
<body class="single-page contact-page">
    @include('menu')



    <div class="page-header mb-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1>A PROPOS DE NOUS</h1>
                </div><!-- .col -->
            </div><!-- .row -->
        </div><!-- .container -->
    </div><!-- .page-header -->

    <div class="welcome-wrap mb-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-md-12">
                    <div>
                        <!--<img style="width: 100%;height: 300px;" src="{{ asset('images/about.jpg') }}" alt="">-->
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="welcome-content">
                        <header class="entry-header">
                            <h2 class="">Le projet</h2>
                        </header><!-- .entry-header -->

                        <div class="mt-5">
                            <p>
                                Un groupe de donateurs qui a souhaité continuer à faire une aumône utile et ciblée en ces temps de COVID19.
                                Nous avons mis en place une solution technologique moderne, qui respecte la distanciation sociale, et nous la mettons à votre service.
                            </p>

                            <p>
                                Désormais vous pourrez faire un don, qui se transformera en bon électronique et vous vous assurerez que le bénéficiaire l’utilisera à bon escient.
                            </p>
                        </div><!-- .entry-content -->

                        <!-- <div class="entry-footer mt-5">
                            <a href="#" class="btn gradient-bg mr-2">Read More</a>
                        </div> -->
                    </div><!-- .welcome-content -->
                </div><!-- .col -->

                <!--<div class="col-12 col-lg-6 order-1 order-lg-2">-->
                <!--    <img src="{{ asset('images/about-r.jpg') }}" alt="about" style="width: inherit;">-->
                <!--</div>-->

            </div><!-- .row -->

            <div class="row">
                <div class="col-12">
                    <h6 class="sp-h">L'équipe</h6>
                    <p>
                        Mme <b>YOLANDE YACE</b> : Entrepreneur, Fondatrice et DG d’une agence de voyage Altitud, Vice-Présidente de l’APV.
                    </p>
                    <p>
                        M. <b>GILBERT GOBLY</b>:  Entrepreneur, Sciences de Informatique, CEO et Fondateur SuperNet Technologies Africa
                    </p>
                    <p>
                        M. <b>ERIC GROGA</b> :  Juriste, Expertise dans le management ressources Humaines
                    </p>
                    <p>
                       M. <b>PARFAIT KOUA</b> : Entrepreneur, Fondateur et DG d’une Imprimerie, Membre de CARITAS depuis 2002
                    </p>
                    <p>
                        M. <b>YVES MATHIEU KOFFI</b> :  Spécialiste en financements structurés, Fondateur et DG USS Finance.
                    </p>
                    <p>
                        M. <b>JAAFAR TOURE</b> : Multi Entrepreneur, Expertise des réseaux mobiles, Fondateur et DG J.Bat-Group.
                    </p>
                    <p>
                        Mme <b>FANTA BERNATH DE FONT REAULX</b> : Multi-Entrepreneur, Négoce Matières Premières Agricoles,
                        <br> CEO Terrya Merchant Group – Initiatrice du mouvement DEHMIN
                    </p>
                    <h6 class="sp-h">Nos Remerciements à nos mécènes</h6>
                    <ul>
                        <li>Dr S. DOUGROU,</li>
                        <li>M. BONAVENTURE KALOU,</li>

                    </ul>

                    <ul>
                        <li>M. DOSSANHOUA KONE,</li>
                        <li>M. BLAISE KRAFA,</li>
                    </ul>


                    <ul>
                        <li>Dr A. OBROU, </li>
                        <li>M. DAVID PIL,</li>
                        <li>Dr E. ZUNON</li>
                    </ul>
                    <p class="mt-4">
                        <span class="sp-h">Notre reconnaissance à La mairie de Cocody en la personne de</span> <b>M. Jean Marc YACE</b> <span class="sp-h">et au doyenné</span> <b>Père Jacques NOMEL</b>
                        <span class="sp-h">qui ont permis le lancement de l’action DEHMIN covid19.</span>
                    </p>
                </div>
            </div>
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


    <script type='text/javascript' src="{{ asset('js/jquery.js') }}"></script>
    <script type='text/javascript' src="{{ asset('js/jquery.collapsible.min.js') }}"></script>
    <script type='text/javascript' src="{{ asset('js/swiper.min.js') }}"></script>
    <script type='text/javascript' src="{{ asset('js/jquery.countdown.min.js') }}"></script>
    <script type='text/javascript' src="{{ asset('js/circle-progress.min.js') }}"></script>
    <script type='text/javascript' src="{{ asset('js/jquery.countTo.min.js') }}"></script>
    <script type='text/javascript' src="{{ asset('js/jquery.barfiller.js') }}"></script>
    <script type='text/javascript' src="{{ asset('js/custom.js') }}"></script>


</body>
</html>
