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
<body class="single-page contact-page">
    @include('menu')



    <div class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1>Dons libres</h1>
                </div><!-- .col -->
            </div><!-- .row -->
        </div><!-- .container -->
    </div><!-- .page-header -->

    <div class="contact-page-wrap">
        <div class="container">
            <div class="row">

                @isset($email_sent)
                    <div class="col-12 mt-4">
                        <div class="alert alert-success" role="alert">
                            Votre commande a bien été envoyé, Merci !
                        </div>
                    </div>
                @endisset

                <div class="col-12 col-lg-5">
                    <div class="entry-content">
                        <h2>Renseignez le formulaire</h2>
                        <ul class="contact-info p-0">
                            <li><i class="fa fa-phone"></i><span>TEL: +225 22 01 09 32</span></li>
                            <li><i class="fa fa-envelope"></i><span>Mail: <u style="color:blue">contact@dehmin.org</u> ou <u style="color:blue">info@dehmin.org</u></span></li>
                            <li> <i class="fa fa-link"></i>  <span>Web: <a style="color:blue;text-decoration:underline;" href="https://www.dehmin.org">www.dehmin.org</a> ou <a style="color:blue;text-decoration:underline;" href="https://www.dehmin.com">www.dehmin.com</a> </span></li>
                            <li><i class="fa fa-map-marker"></i><span>Map: Derrière la Boulangerie Paul, rue des jardins, Cocody Vallons, Abidjan <b>Côte d’ivoire</b></span></li>
                        </ul>
                        <div style="width:100%;">
                            <img style="width:inherit;" src="{{ asset('images/location.png') }}" alt="">
                        </div>
                    </div>
                </div><!-- .col -->

                <div class="col-12 col-lg-7">

                    <form id="signupform" class="contact-form" method="post" action="/mail_dons_libres">
                        @csrf
                        <input required type="text" name="nom" placeholder="Nom">
                        <input required type="email" name="email" placeholder="Email">
                        <input required type="text" name="amount" placeholder="Montant">
                        <span>
                            <button type="submit" id="send" style="cursor:pointer" class="btn gradient-bg">Envoyer</button>
                        </span>
                    </form><!-- .contact-form -->

                </div><!-- .col -->

            </div><!-- .row -->
        </div><!-- .container -->
    </div>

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
