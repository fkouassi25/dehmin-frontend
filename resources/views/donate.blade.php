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
<body class="single-page causes-page">
@include('menu')

    <div class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1>Acheter des bons de commande</h1>
                </div><!-- .col -->
            </div><!-- .row -->
        </div><!-- .container -->
    </div><!-- .page-header -->


    <form method="POST" action="/command">
        {{ csrf_field() }}

    <div class="container" style="margin-top:20px">
        <div class="row">
            <div class="col-12">
                <div class="section-heading">
                    <div id="bl-command"><button id="command" type="submit">Commander</button></div>
                    <h2 class="entry-title">Offrez des Bons Alimentaires</h2>
                </div><!-- .section-heading -->
            </div><!-- .col -->
        </div><!-- .row -->
    </div>


    <div class="our-causes pt-0">
        <div class="container">
            <div class="row" style="justify-content:center">
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="cause-wrap">

                        <div class="cause-content-wrap alimentaire">
                            <figure class="m-0">
                                <img src="{{ asset('images/food.png') }}" style="width: 45%;margin: 0 auto;" alt="">
                            </figure>
                            <header class="entry-header d-flex flex-wrap align-items-center mb-3">
                                <h3 style="text-align:center" class="entry-title w-100 m-0"><a style="color:#ff5a00" href="#">250 Francs CFA</a></h3>
                            </header><!-- .entry-header -->
                            <div class="custom-control-inline">
                                <label class="checkbox-inline">
                                    <input type="checkbox" style="margin-right: 15px;" name="checkba_250"> Qté <input name="ba_250" style="width: 43%;border-radius: 13px;border: 1px solid #868e96;text-align: center;" value="1" type="number">
                                </label>
                            </div>
                        </div><!-- .cause-content-wrap -->

                    </div><!-- .cause-wrap -->
                </div><!-- .col -->

                <div class="col-12 col-md-6 col-lg-3">
                    <div class="cause-wrap">

                        <div class="cause-content-wrap alimentaire">
                            <figure class="m-0">
                                <img src="{{ asset('images/food.png') }}" style="width: 45%;margin: 0 auto;" alt="">
                            </figure>
                            <header class="entry-header d-flex flex-wrap align-items-center mb-3">
                                <h3 style="text-align:center" class="entry-title w-100 m-0"><a style="color:#ff5a00" href="#">500 Francs CFA</a></h3>
                            </header><!-- .entry-header -->
                            <div class="custom-control-inline">
                                <label class="checkbox-inline">
                                    <input type="checkbox" style="margin-right: 15px;" name="checkba_500"> Qté <input name="ba_500" style="width: 43%;border-radius: 13px;border: 1px solid #868e96;text-align: center;" value="1" type="number">
                                </label>
                            </div>
                        </div><!-- .cause-content-wrap -->

                    </div><!-- .cause-wrap -->
                </div><!-- .col -->

                <div class="col-12 col-md-6 col-lg-3">
                    <div class="cause-wrap">

                        <div class="cause-content-wrap alimentaire">
                            <figure class="m-0">
                                <img src="{{ asset('images/food.png') }}" style="width: 45%;margin: 0 auto;" alt="">
                            </figure>
                            <header class="entry-header d-flex flex-wrap align-items-center mb-3">
                                <h3 style="text-align:center" class="entry-title w-100 m-0"><a style="color:#ff5a00" href="#">2 500 Francs CFA</a></h3>
                            </header><!-- .entry-header -->
                            <div class="custom-control-inline">
                                <label class="checkbox-inline">
                                    <input type="checkbox" style="margin-right: 15px;" name="checkba_2500"> Qté <input name="ba_2500" style="width: 43%;border-radius: 13px;border: 1px solid #868e96;text-align: center;" value="1" type="number">
                                </label>
                            </div>
                        </div><!-- .cause-content-wrap -->

                    </div><!-- .cause-wrap -->
                </div><!-- .col -->

                <div class="col-12 col-md-6 col-lg-3">
                    <div class="cause-wrap">

                        <div class="cause-content-wrap alimentaire">
                            <figure class="m-0">
                                <img src="{{ asset('images/food.png') }}" style="width: 45%;margin: 0 auto;" alt="">
                            </figure>
                            <header class="entry-header d-flex flex-wrap align-items-center mb-3">
                                <h3 style="text-align:center" class="entry-title w-100 m-0"><a style="color:#ff5a00" href="#">6 000 Francs CFA</a></h3>
                            </header><!-- .entry-header -->
                            <div class="custom-control-inline">
                                <label class="checkbox-inline">
                                    <input type="checkbox" style="margin-right: 15px;" name="checkba_6000"> Qté <input name="ba_6000" style="width: 43%;border-radius: 13px;border: 1px solid #868e96;text-align: center;" value="1" type="number">
                                </label>
                            </div>
                        </div><!-- .cause-content-wrap -->

                    </div><!-- .cause-wrap -->
                </div><!-- .col -->



            </div>
        </div><!-- .container -->
    </div>

    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-heading">
                    <h2 class="entry-title">Offrez des Bons de Santé</h2>
                </div><!-- .section-heading -->
            </div><!-- .col -->
        </div><!-- .row -->
    </div>

    <div class="our-causes pt-0">
        <div class="container">
            <div class="row" style="justify-content:center">
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="cause-wrap">
                        <div class="cause-content-wrap sante">
                            <figure class="m-0">
                                <img src="{{ asset('images/health.png') }}" style="width: 45%;margin: 0 auto;" alt="">
                            </figure>
                            <header class="entry-header d-flex flex-wrap align-items-center mb-3">
                                <h3 style="text-align:center" class="entry-title w-100 m-0"><a style="color:#00AF80" href="#">250 Francs CFA</a></h3>
                            </header><!-- .entry-header -->
                            <div class="custom-control-inline">
                                <label class="checkbox-inline">
                                    <input type="checkbox" style="margin-right: 15px;" name="checkbs_250"> Qté <input name="bs_250" style="width: 43%;border-radius: 13px;border: 1px solid #868e96;text-align: center;" value="1" type="number">
                                </label>
                            </div>
                        </div><!-- .cause-content-wrap -->

                    </div><!-- .cause-wrap -->
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <div class="cause-wrap">
                        <div class="cause-content-wrap sante">
                            <figure class="m-0">
                                <img src="{{ asset('images/health.png') }}" style="width: 45%;margin: 0 auto;" alt="">
                            </figure>
                            <header class="entry-header d-flex flex-wrap align-items-center mb-3">
                                <h3 style="text-align:center" class="entry-title w-100 m-0"><a style="color:#00AF80" href="#">500 Francs CFA</a></h3>
                            </header><!-- .entry-header -->
                            <div class="custom-control-inline">
                                <label class="checkbox-inline">
                                    <input type="checkbox" style="margin-right: 15px;" name="checkbs_500"> Qté <input name="bs_500" style="width: 43%;border-radius: 13px;border: 1px solid #868e96;text-align: center;" value="1" type="number">
                                </label>
                            </div>
                        </div><!-- .cause-content-wrap -->

                    </div><!-- .cause-wrap -->
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <div class="cause-wrap">
                        <div class="cause-content-wrap sante">
                            <figure class="m-0">
                                <img src="{{ asset('images/health.png') }}" style="width: 45%;margin: 0 auto;" alt="">
                            </figure>
                            <header class="entry-header d-flex flex-wrap align-items-center mb-3">
                                <h3 style="text-align:center" class="entry-title w-100 m-0"><a style="color:#00AF80" href="#">2 500 Francs CFA</a></h3>
                            </header><!-- .entry-header -->
                            <div class="custom-control-inline">
                                <label class="checkbox-inline">
                                    <input type="checkbox" style="margin-right: 15px;" name="checkbs_2500"> Qté <input name="bs_2500" style="width: 43%;border-radius: 13px;border: 1px solid #868e96;text-align: center;" value="1" type="number">
                                </label>
                            </div>
                        </div><!-- .cause-content-wrap -->

                    </div><!-- .cause-wrap -->
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <div class="cause-wrap">
                        <div class="cause-content-wrap sante">
                            <figure class="m-0">
                                <img src="{{ asset('images/health.png') }}" style="width: 45%;margin: 0 auto;" alt="">
                            </figure>
                            <header class="entry-header d-flex flex-wrap align-items-center mb-3">
                                <h3 style="text-align:center" class="entry-title w-100 m-0"><a style="color:#00AF80" href="#">6 000 Francs CFA</a></h3>
                            </header><!-- .entry-header -->
                            <div class="custom-control-inline">
                                <label class="checkbox-inline">
                                    <input type="checkbox" style="margin-right: 15px;" name="checkbs_6000"> Qté <input name="bs_6000" style="width: 43%;border-radius: 13px;border: 1px solid #868e96;text-align: center;" value="1" type="number">
                                </label>
                            </div>
                        </div><!-- .cause-content-wrap -->

                    </div><!-- .cause-wrap -->
                </div>

            </div>
        </div><!-- .container -->
    </div>

    </form>

    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-heading">
                    <h2 class="entry-title">Offrez des Bons Libres</h2>
                </div><!-- .section-heading -->
            </div><!-- .col -->
        </div><!-- .row -->
    </div>


    <div class="our-causes pt-0">
        <div class="container">
            <div class="row" style="justify-content:center">
                <div class="col-12">
                    <p>
                        Pour tous vos dons libres, Merci de faire un transfert sur notre compte Moov Money +225 41 06 16 34 en précisant votre numéro de téléphone.
                    </p>
                    <p>
                        <button id="dons_libres" type="button" style="border:none;cursor:pointer" class="btn btn-warning">Je souhaite faire un don libre</button>
                    </p>
                </div>

            </div>
        </div><!-- .container -->
    </div>


    <footer class="site-footer"><!-- .footer-widgets -->

        <div class="footer-bar">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <p class="m-0"><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
Copyright &copy;<script>document.write(new Date().getFullYear());</script> Tous droits réservés |  <i class="fa fa-heart-o" aria-hidden="true"></i> by <a href="#" target="_blank">Lignetechnologie</a>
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

    <script>
        var $=jQuery.noConflict();
        $(':checkbox').each(function(i, obj) {
            let el = $(this).parents('.cause-content-wrap:first');
            let cl = '';
            if ($(el).hasClass('alimentaire')) cl = 'choose_bon_alimentaire';
            else cl = 'choose_bon_sante';

            if(this.checked) $(el).addClass(cl);
            else $(el).removeClass(cl);
        });

        $(document).ready(function(){
            $('#dons_libres').click(function() {
                document.location.href = "/dons_libres";
            });

            $(":checkbox").change(function() {
                let el = $(this).parents('.cause-content-wrap:first');
                let cl = '';
                if ($(el).hasClass('alimentaire')) cl = 'choose_bon_alimentaire';
                else cl = 'choose_bon_sante';

                if(this.checked) $(el).addClass(cl);
                else $(el).removeClass(cl);
            });
        });
    </script>

</body>
</html>
