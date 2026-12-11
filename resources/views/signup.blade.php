<!DOCTYPE html>
<html lang="en">
<head>
    <title>Hello World</title>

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
<header class="site-header">
    <div class="top-header-bar">
        <div class="container">
            <div class="row flex-wrap justify-content-center justify-content-lg-between align-items-lg-center">
                <div class="col-12 col-lg-8 d-none d-md-flex flex-wrap justify-content-center justify-content-lg-start mb-3 mb-lg-0">
                    <div class="header-bar-email">
                        MAIL: <a href="#">contact@ourcharity.com</a>
                    </div><!-- .header-bar-email -->

                    <div class="header-bar-text">
                        <p>PHONE: <span>+24 3772 120 091 / +56452 4567</span></p>
                    </div><!-- .header-bar-text -->
                </div><!-- .col -->

                <div class="col-12 col-lg-4 d-flex flex-wrap justify-content-center justify-content-lg-end align-items-center">
                    <div class="donate-btn">
                        <a href="#">Donate Now</a>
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
                        <a class="d-block" href="index.html" rel="home"><img class="d-block" src="{{ asset('images/logo.png') }}" alt="logo"></a>
                    </div><!-- .site-branding -->

                    <nav class="site-navigation d-flex justify-content-end align-items-center">
                        <ul class="d-flex flex-column flex-lg-row justify-content-lg-end align-content-center">
                            <li class="current-menu-item"><a href="index.html">Home</a></li>
                            <li><a href="about.html">About us</a></li>
                            <li><a href="causes.html">Causes</a></li>
                            <li><a href="portfolio.html">Gallery</a></li>
                            <li><a href="news.html">News</a></li>
                            <li><a href="contact.html">Contact</a></li>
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

    <div class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1>Inscription</h1>
                </div><!-- .col -->
            </div><!-- .row -->
        </div><!-- .container -->
    </div><!-- .page-header -->

    <div class="contact-page-wrap">
        <div class="container">
            <div class="row">
                <div class="col-12 col-lg-5">
                    <div class="entry-content">
                        <h2>Renseignez le formulaire</h2>

                        <p>Bienvenue, chez theCharity. Merci de nous aider à faire de ce monde un monde meilleur.
                            Nous sommes tous affectés par le covid-19, votre aide est la bienvenue.
                        </p>

                        <ul class="contact-social d-flex flex-wrap align-items-center">
                            <li><a href="#"><i class="fa fa-pinterest-p"></i></a></li>
                            <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                            <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fa fa-dribbble"></i></a></li>
                            <li><a href="#"><i class="fa fa-behance"></i></a></li>
                            <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                        </ul>

                        <ul class="contact-info p-0">
                            <li><i class="fa fa-phone"></i><span>+45 677 8993000 223</span></li>
                            <li><i class="fa fa-envelope"></i><span>office@template.com</span></li>
                            <li><i class="fa fa-map-marker"></i><span>Main Str. no 45-46, b3, 56832, Los Angeles, CA</span></li>
                        </ul>
                    </div>
                </div><!-- .col -->

                <div class="col-12 col-lg-7">

                    <form id="signupform" class="contact-form">
                        <meta name="csrf-token" content="{{ csrf_token() }}">
                        <select id="choix_acteur" name="acteur" class="custom-select">
                            <option selected value="donateur">Je souhaite être un donateur</option>
                            <option value="beneficiaire">Je souhaite être un bénéficiaire</option>
                            <option value="prestataire">Je souhaite être un prestataire</option>
                        </select>
                        <select id="choixp" name="typepersonne" class="custom-select">
                            <option selected value="pp">Personne physique</option>
                            <option value="pm">Personne morale</option>
                        </select>
                        <input class="pp_field" name="nom" type="text" placeholder="Nom">
                        <input class="pp_field" name="prenom" type="text" placeholder="Prénoms">
                        <input class="beneficiaire_field" name="cni" type="text" placeholder="N° CNI">
                        <input class="pm_field" name="designation" type="text" placeholder="Désignation">

                        <input class="prestataire_field" name="nom_magasin" type="text" placeholder="Nom du magasin">
                        <input class="prestataire_field" name="localisation_magasin" type="text" placeholder="Localisation">
                        <input class="prestataire_field" name="nom_prenom_representant" type="text" placeholder="Nom & Prénoms du Représentant">
                        <input class="prestataire_field" name="tel_representant" type="text" placeholder="Téléphone">

                        <input class="pp_field" name="mobile" type="text" placeholder="Mobile">
                        <input class="pm_field" name="telephone" type="text" placeholder="Téléphone">

                        <input name="bp" class="donateur_field" type="text" placeholder="BP">
                        <input name="commune" type="text" placeholder="Commune">

                        <input type="email" name="email" placeholder="Email">
                        <input type="password" name="pwd" placeholder="Mot de Passe">
                        <span>
                            <input id="send" class="btn gradient-bg" style="cursor:pointer" value="S'inscrire">
                        </span>
                    </form><!-- .contact-form -->

                </div><!-- .col -->

            </div><!-- .row -->
        </div><!-- .container -->
    </div>

    <footer class="site-footer">
        <div class="footer-widgets">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="foot-about">
                            <h2><a class="foot-logo" href="#"><img src="{{ asset('images/foot-logo.png') }}" alt=""></a></h2>

                            <p>Lorem ipsum dolor sit amet, con sectetur adipiscing elit. Mauris temp us vestib ulum mauris.Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris tempus vestib ulum mauris.Lorem ipsum dolo.</p>

                            <ul class="d-flex flex-wrap align-items-center">
                                <li><a href="#"><i class="fa fa-pinterest-p"></i></a></li>
                                <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                                <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fa fa-dribbble"></i></a></li>
                                <li><a href="#"><i class="fa fa-behance"></i></a></li>
                                <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                            </ul>
                        </div><!-- .foot-about -->
                    </div><!-- .col -->

                    <div class="col-12 col-md-6 col-lg-3 mt-5 mt-md-0">
                        <h2>Useful Links</h2>

                        <ul>
                            <li><a href="#">Privacy Polticy</a></li>
                            <li><a href="#">Become  a Volunteer</a></li>
                            <li><a href="#">Donate</a></li>
                            <li><a href="#">Testimonials</a></li>
                            <li><a href="#">Causes</a></li>
                            <li><a href="#">Portfolio</a></li>
                            <li><a href="#">News</a></li>
                        </ul>
                    </div><!-- .col -->

                    <div class="col-12 col-md-6 col-lg-3 mt-5 mt-md-0">
                        <div class="foot-latest-news">
                            <h2>Latest News</h2>

                            <ul>
                                <li>
                                    <h3><a href="#">A new cause to help</a></h3>
                                    <div class="posted-date">MArch 12, 2018</div>
                                </li>

                                <li>
                                    <h3><a href="#">We love to help people</a></h3>
                                    <div class="posted-date">MArch 12, 2018</div>
                                </li>

                                <li>
                                    <h3><a href="#">The new ideas for helping</a></h3>
                                    <div class="posted-date">MArch 12, 2018</div>
                                </li>
                            </ul>
                        </div><!-- .foot-latest-news -->
                    </div><!-- .col -->

                    <div class="col-12 col-md-6 col-lg-3 mt-5 mt-md-0">
                        <div class="foot-contact">
                            <h2>Contact</h2>

                            <ul>
                                <li><i class="fa fa-phone"></i><span>+45 677 8993000 223</span></li>
                                <li><i class="fa fa-envelope"></i><span>office@template.com</span></li>
                                <li><i class="fa fa-map-marker"></i><span>Main Str. no 45-46, b3, 56832, Los Angeles, CA</span></li>
                            </ul>
                        </div><!-- .foot-contact -->

                        <div class="subscribe-form">
                            <form class="d-flex flex-wrap align-items-center">
                                <input type="email" placeholder="Your email">
                                <input type="submit" value="send">
                            </form><!-- .flex -->
                        </div><!-- .search-widget -->
                    </div><!-- .col -->
                </div><!-- .row -->
            </div><!-- .container -->
        </div><!-- .footer-widgets -->

        <div class="footer-bar">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <p class="m-0"><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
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

    <script type='text/javascript'>
    var $=jQuery.noConflict();
    $(document).ready(function(){

        $('.pm_field').hide(); //on cache tous les champs de personne morale
        $('.beneficiaire_field').hide(); //on cache tous les champs de personne morale
        $('.prestataire_field').hide(); //on cache tous les champs de personne morale

        // listen event: au cas ou il change de type de personne

        $('#choix_acteur').change(function(){
            var selectedA = $(this).children("option:selected").val();

            if (selectedA == 'beneficiaire') {
                $('#choixp').hide()
                showFieldPP('changeSelectedValue')
                $('.beneficiaire_field').show()
                $('.donateur_field').hide()
                $('.prestataire_field').hide()
            }

            if (selectedA == 'donateur') {
                $('#choixp').show()
                showFieldPP('changeSelectedValue')
                $('.donateur_field').show()
                $('.beneficiaire_field').hide()
                $('.prestataire_field').hide()
            }

            if (selectedA == 'prestataire') {
                $('#choixp').hide()
                hideFieldP()
                $('.prestataire_field').show()
                $('.donateur_field').hide()
                $('.beneficiaire_field').hide()
            }

        });

        $('#choixp').change(function(){
            var selectedP = $(this).children("option:selected").val();

            if (selectedP == 'pm') {
                $('.pp_field').hide()
                $('.pm_field').show()
            }
            else {
                showFieldPP('')
            }
        });


        $.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}});
        $("#send").click(function(){
            $.post("/signup", $("#signupform").serialize(),
            function(data, status){
                // console.log("Data: " + data + "\nStatus: " + status);
            });

        });

        function showFieldPP(opts) {
            if (opts == 'changeSelectedValue') $('#choixp').val('pp')
            $('.pp_field').show()
            $('.pm_field').hide()
        }

        function hideFieldP(opts) {
            $('#choixp').val('pp')
            $('.pp_field').hide()
            $('.pm_field').hide()
        }
    });
    </script>

</body>
</html>
