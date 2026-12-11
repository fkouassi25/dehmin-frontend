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
                    <h1>Contact</h1>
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
                        <ul class="contact-info p-0">
                            <li><i class="fa fa-phone"></i><span>TEL: +225 22 01 09 32 / +225 41 06 16 34</span></li>
                            <li><i class="fa fa-envelope"></i><span>Mail: <u style="color:blue">contact@dehmin.org</u>
                            </li>
                            <li> <i class="fa fa-link"></i>  <span>Web: <a style="color:blue;text-decoration:underline;" href="https://www.dehmin.org">www.dehmin.org</a> ou <a style="color:blue;text-decoration:underline;" href="https://www.dehmin.com">www.dehmin.com</a> </span></li>
                            <li><i class="fa fa-map-marker"></i><span>Map: Derrière la Boulangerie Paul, rue des jardins, Cocody Vallons, Abidjan <b>Côte d’ivoire</b> </span></li>
                        </ul>
                        <div style="width:100%;">
                            <img style="width:inherit;" src="{{ asset('images/location.png') }}" alt="">
                        </div>
                    </div>
                </div><!-- .col -->

                <div class="col-12 col-lg-7">

                    <form id="signupform" class="contact-form">
                        <meta name="csrf-token" content="{{ csrf_token() }}">

                        <input required type="text" name="nom" placeholder="Nom">
                        <input required type="email" name="email" placeholder="Email">
                        <textarea required rows="15" name="msg" cols="6" placeholder="Message"></textarea>
                        <span>
                            <button id="send" style="cursor:pointer" class="btn gradient-bg">Envoyer</button>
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

    <script type='text/javascript'>
    var $=jQuery.noConflict();
    $(document).ready(function() {

        $.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}});
        $("#send").click(function(e) {
            $('#send').text('Traitement en cours');
            e.preventDefault();
            let form = $("#signupform").serialize();
            let isValid = checkValid(form)
            if(isValid) {
                $.post("/mail_contact", form,
                function(data, status) {
                    document.getElementById("signupform").reset();
                    if (data.code == "success") alert(`Votre mail a bien été envoyé`);
                    else alert(`Oups! Une erreur s'est produite.`);
                    $('#send').text('Envoyer');
                });
            } else $('#send').text('Envoyer');
        });

        function checkValid(data) {
            let isValid = true;
            const mandatory = [
                {name:'nom', pattern: /^\s*$/, errMsg:'Le nom ne peut pas être vide.'},
                {name:'email', pattern: /^\s*$/, errMsg:'Email ne peut pas être vide.'},
                {name:'msg', pattern: /^\s*$/, errMsg:'Le message ne peut pas être vide.'},
            ];

            let dt = data.split("&")
            let sol = []
            let msgErr = '';
            for (let i=0; i < dt.length; i++) {
                let item = dt[i].split('=');
                let itemFound = mandatory.find(e => e.name === item[0]);
                if (itemFound != undefined) {
                    // trouvé, on test
                    const re = new RegExp(itemFound.pattern)
                    if (re.test(item[1])) msgErr += itemFound.errMsg + ' ';
                }
            }
            if (msgErr.length != 0) {
                isValid = false
                alert(msgErr)
            }
            return isValid;
        }

    });
    </script>

</body>
</html>
