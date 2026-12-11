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
                    <h1>Proposer un bénéficiaire</h1>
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

                    <form id="signupform" method="post" class="contact-form">
                        @csrf
                        <h5>Infos Parrain</h5>
                        <select id="choixp" name="typepersonne" class="field-required custom-select">
                            <option selected value="Personne physique">Personne physique</option>
                            <option value="Personne morale">Personne morale</option>
                        </select>
                        <input class="field-required" name="parrain_nom" type="text" placeholder="Nom Prénom(s) / Désignation du Parrain ">
                        <input class="field-required" name="parrain_profession" type="text" placeholder="Profession">
                        <input class="field-required" name="parrain_email" type="email" placeholder="Email">
                        <input class="field-required" name="parrain_mobile" type="text" placeholder="N° Cel">

                        <h5>Infos Bénéficiaire</h5>
                        <input class="field-required" name="benef_nom" type="text" placeholder="Nom">
                        <input class="field-required" name="benef_prenom" type="text" placeholder="Prénoms">
                        <input class="field-required pm_field" name="benef_localisation" type="text" placeholder="Localisation">
                        <input class="field-required" name="benef_mobile" type="text" placeholder="N° Cel du Bénéficiaire">
                        <textarea class="field-required" required placeholder="Description de la situation qui justifie l’inscription" name="benef_motivation" cols="30" rows="10"></textarea>
                        <input class="field-required" name="benef_lien_parente" type="text" placeholder="Quel est votre lien de parenté avec ce bénéficaire?">


                        <p style="font-size:.7em;width:100%"> <span style="color:red;display:inline">(*)</span> Les champs en rouge sont obligatoires.</p>
                        <span>
                            <button id="send" type="submit" style="cursor:pointer" class="btn gradient-bg">Soumettre la proposition</button>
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
            $.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}});
            $("#send").click(function(e){
                $('#send').text('Traitement en cours');
                e.preventDefault();
                let form = $("#signupform").serialize();
                let isValid = checkValid(form)
                if(isValid) {
                    $.post("/proposition_benef", form,
                    function(data, status){
                        document.getElementById("signupform").reset();
                        if (data.code == "success") alert(`Votre proposition a bien été envoyée`);
                        else alert(data.msg);
                        $('#send').text('Soumettre la proposition');
                    });
                } else $('#send').text('Soumettre la proposition');
            });

            function checkValid(data) {
            let isValid = true;
            const mandatory = [
                {name:'parrain_nom', pattern: /^\s*$/, errMsg:'Le nom du Parrain ne peut pas être vide.'},
                {name:'parrain_profession', pattern: /^\s*$/, errMsg:'La profession ne peut pas être vide.'},
                {name:'parrain_email', pattern: /^\s*$/, errMsg:'Email ne peut pas être vide.'},
                {name:'parrain_mobile', pattern: /^\s*$/, errMsg:'Le contact du parrain ne peut pas être vide.'},
                {name:'benef_nom', pattern: /^\s*$/, errMsg:'Le nom du Bénef ne peut pas être vide.'},
                {name:'benef_prenom', pattern: /^\s*$/, errMsg:'Le prénom du Bénef ne peut pas être vide.'},
                {name:'benef_localisation', pattern: /^\s*$/, errMsg:'La Localisation du Bénef ne peut pas être vide.'},
                {name:'benef_mobile', pattern: /^\s*$/, errMsg:'Le contact du Bénef ne peut pas être vide.'},
                {name:'benef_motivation', pattern: /^\s*$/, errMsg:'La description ne peut pas être vide.'},
                {name:'benef_lien_parente', pattern: /^\s*$/, errMsg:'Le lien de parenté ne peut pas être vide.'},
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
                isValid = false;
                alert(msgErr);
            }
            return isValid;
        }

    });
    </script>

</body>
</html>
