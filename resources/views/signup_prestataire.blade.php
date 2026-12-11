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
                    <h1>Inscrivez-vous en tant que Partenaire</h1>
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

                        <!-- <p>Bienvenue, chez theCharity. Merci de nous aider à faire de ce monde un monde meilleur.
                            Nous sommes tous affectés par le covid-19, votre aide est la bienvenue.
                        </p>

                        <ul class="contact-social d-flex flex-wrap align-items-center">
                            <li><a href="#"><i class="fa fa-pinterest-p"></i></a></li>
                            <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                            <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fa fa-dribbble"></i></a></li>
                            <li><a href="#"><i class="fa fa-behance"></i></a></li>
                            <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                        </ul> -->

                        <ul class="contact-info p-0">
                            <li><i class="fa fa-phone"></i><span>TEL: +225 22 01 09 32 / +225 41 06 16 34</span></li>
                            <li><i class="fa fa-envelope"></i><span>contact@dehmin.org</span></li>
                            <li><i class="fa fa-map-marker"></i><span>Map: Derrière la Boulangerie Paul, rue des jardins, Cocody Vallons, Abidjan <b>Côte d’ivoire</b> </span></li>
                        </ul>
                    </div>
                </div><!-- .col -->

                <div class="col-12 col-lg-7">

                    <form id="signupform" class="contact-form">
                        <meta name="csrf-token" content="{{ csrf_token() }}">

                        <input class="field-required" name="nom_magasin" type="text" placeholder="Nom du magasin">
                        <input class="field-required" name="localisation_magasin" type="text" placeholder="Localisation">
                        <input class="field-required" name="nom_prenom_representant" type="text" placeholder="Nom & Prénoms du Représentant">
                        <input name="tel_representant" type="text" placeholder="Téléphone">
                        <input class="field-required" name="mobile" type="text" placeholder="N° Cel">
                        <select id="commune" name="commune" class="field-required custom-select" required>
                            <option value="">Veuillez sélectionner votre commune</option>
                        </select>

                        <input type="email" name="email" placeholder="Email">
                        <input class="field-required" type="password" name="pwd" id="pwd" placeholder="Mot de Passe">
                        <input class="field-required" type="password" name="pwd2" id="pwd2" placeholder="Confirmer le mot de Passe">
                        <p style="font-size:.7em;width:100%"> <span style="color:red;display:inline">(*)</span> Les champs en rouge sont obligatoires.</p>
                        <span>
                            <button id="send" style="cursor:pointer" class="btn gradient-bg">S'inscrire</button>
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
    $(document).ready(function(){

        $.get("/list_communes",
        function(data, status){
            for (let i=0; i < data.length; i++) {
                $('#commune').append(`<option value="${data[i].toLowerCase()}">${data[i]}</option>`)
            }
        });


        $.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}});
        $("#send").click(function(e){
            $('#send').text('Traitement en cours');
            e.preventDefault();
            let form = $("#signupform").serialize();
            let isValid = checkValid(form)
            if(isValid) {
                $.post("/signup_presta", form,
                function(data, status){
                    // console.log("Data: " + data + "\nStatus: " + status);
                    document.getElementById("signupform").reset();
                    alert(`Inscription réussie`);
                    $('#send').text("S'inscrire");
                });
            } else $('#send').text("S'inscrire");
        });

        function checkValid(data) {
            let isValid = true;
            const mandatory = [
                {name:'nom_magasin', pattern: /^\s*$/, errMsg:'Le nom du magasin ne peut pas être vide.'},
                {name:'localisation_magasin', pattern: /^\s*$/, errMsg:'La localisation ne peut pas être vide.'},
                {name:'nom_prenom_representant', pattern: /^\s*$/, errMsg:'Le champs nom & prénom du représentant ne peut pas être vide.'},
                {name:'pwd', pattern: /^\s*$/, errMsg:'Le mot de passe ne peut pas être vide.'},
                {name:'mobile', pattern: /^\s*$/, errMsg:'Le N° Cel ne peut pas être vide.'},
                {name:'commune', pattern: /^\s*$/, errMsg:'La commune ne peut pas être vide.'},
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
            } else {
                if (!checkPwd()) {
                    alert('Les mots de passe ne correspondent pas.')
                    return false
                }
            }
            return isValid
        }

        function checkPwd() {
            const pwd = $('#pwd').val()
            const pwd2 = $('#pwd2').val()
            if (pwd != pwd2) return false
            return true
        }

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
