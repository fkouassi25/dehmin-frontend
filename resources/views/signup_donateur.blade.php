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
                    <h1>Inscrivez-vous en tant que Donateur</h1>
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
                            <li><i class="fa fa-envelope"></i><span>contact@dehmin.org</span></li>
                            <li><i class="fa fa-map-marker"></i><span>Map: Derrière la Boulangerie Paul, rue des jardins, Cocody Vallons, Abidjan <b>Côte d’ivoire</b> </span></li>
                        </ul>
                    </div>
                </div><!-- .col -->

                <div class="col-12 col-lg-7">

                    <form id="signupform" class="contact-form">
                        <meta name="csrf-token" content="{{ csrf_token() }}">
                        <select id="choixp" name="typepersonne" class="field-required custom-select">
                            <option selected value="pp">Personne physique</option>
                            <option value="pm">Personne morale</option>
                        </select>
                        <input class="field-required pp_field" name="nom" type="text" placeholder="Nom">
                        <input class="field-required pp_field" name="prenom" type="text" placeholder="Prénoms">
                        <input class="field-required pm_field" name="designation" type="text" placeholder="Désignation">

                        <input name="telephone" type="text" placeholder="N° Tel">
                        <input class="field-required" name="mobile" type="text" placeholder="N° Cel">

                        <input name="bp" type="text" placeholder="BP">
                        <select id="commune" name="commune" class="field-required custom-select" required>
                            <option value="">Veuillez sélectionner votre commune</option>
                        </select>

                        <select id="country" name="country" class="field-required custom-select" required>
                            <option value="">Veuillez sélectionner votre pays</option>
                        </select>

                        <input class="field-required" name="ville" type="text" placeholder="Ville">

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

        $('.pm_field').hide(); //on cache tous les champs de personne morale
        $.get("/list_communes",
        function(data, status){
            for (let i=0; i < data.length; i++) {
                $('#commune').append(`<option value="${data[i][0].toUpperCase()}${data[i].slice(1)}">${data[i]}</option>`)
            }
        });

        $.get("/list_country",
        function(data, status){
            for (const key in data) {
                const item = data[key];
                $('#country').append(`<option value="${item}">${item}</option>`)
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
        $("#send").click(function(e){
            $('#send').text('Traitement en cours');
            e.preventDefault();
            let form = $("#signupform").serialize();
            let isValid = checkValid(form)
            if(isValid) {
                $.post("/signup", form,
                function(data, status){
                    document.getElementById("signupform").reset();
                    if (data.code == "success") alert(`Inscription réussie`);
                    else alert(data.msg);
                    $('#send').text("S'inscrire");
                });
            } else $('#send').text("S'inscrire");
        });

        function checkValid(data) {
            let isValid = true;
            const mandatory = [
                {name:'pwd', pattern: /^\s*$/, errMsg:'Le mot de passe ne peut pas être vide.'},
                {name:'mobile', pattern: /^\s*$/, errMsg:'Le N° Cel ne peut pas être vide.'},
                {name:'commune', pattern: /^\s*$/, errMsg:'La commune ne peut pas être vide.'},
            ];

            const typePers = $('#choixp').val()
            if (typePers == 'pp') {
                mandatory.push({name:'nom', pattern: /^\s*$/, errMsg:'Le nom ne peut pas être vide.'})
                mandatory.push({name:'prenom', pattern: /^\s*$/, errMsg:'Le prénom ne peut pas être vide.'})
            } else {
                mandatory.push({name:'designation', pattern: /^\s*$/, errMsg:'La désignation ne peut pas être vide.'})
            }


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
