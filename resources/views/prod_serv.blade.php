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
                    <h1>PRODUITS ET SERVICES</h1>
                </div><!-- .col -->
            </div><!-- .row -->
        </div><!-- .container -->
    </div><!-- .page-header -->

    <div class="welcome-wrap mb-5">
        <div class="container">
            <!-- <div class="row mb-5">
                <div class="col-md-12">
                    <div>
                        <img style="width: 100%;height: 300px;" src="{{ asset('images/about.jpg') }}" alt="">
                    </div>
                </div>
            </div> -->

            <div class="row">
                <div class="col-12">
                    <h6 class="sp-h">Types de Bons :</h6>
                    <p><b>BONS ALIMENTAIRES – </b></p>
                    <p>
                        <b><i>225 FCFA /UNITE</i></b> ou <b><i>500 FCFA /UNITE</i></b> : bons pour un repas modeste mais précieux. S’utilise uniquement dans un commerce alimentaire,
                    </p>

                    <p><b>BONS DE SANTE – </b></p>
                    <p>
                        <b><i>225 FCFA /UNITE</i></b> ou <b><i>500 FCFA /UNITE</i></b> : bons pour un médicament vendu au détail à la pharmacie
                    </p>

                    <p>
                        <b>Quelque soit la rubrique dans laquelle vous vous procurez les bons suivants : </b>
                    </p>

                    <p>
                        <b>BONS – 2500 FCFA/UNITE</b> : bons à usage mixtes pour repas et/ou médicaments adressés aux familles précarisées par la situation sanitaire
                    </p>

                    <p>
                        <b>BONS – 6000 FCFA/MOIS</b> : parrainage par dons de bons à usage mixtes, abonnement 1 an payable en une fois (6000 x 12 = 72000) minimum ou par mensualités (6000x1) au minimum, qui permet à une personne en projet ex orphelin scolarisé de manger et se soigner de façon suivie pendant une année.
                    </p>

                    <p class="mt-5">
                        *Les bénéficiaires de vos dons reçoivent le montant versé moins les frais de traitement des transferts et les SMS qui assurent la transparence des opérations soit 25fcfa par bon de 250FCFA soit 225 FCFA
                    </p>

                </div>

                <div class="col-12">
                    <h6 class="sp-h">Traçabilité</h6>
                    <p>
                        <b>
                            Tous les dons effectués ainsi que leur remise au(x) bénéficiaire(s) sont confirmés par SMS au donateur et au bénéficiaire. <br>
                            La plateforme DEHMIN donne également un état du compte de chaque donateur ou prestataire, <br> accessible en interrogeant votre compte sur
                        </b>
                    </p>
                    <p style="text-align:center">
                        <b>www.dehmin.org</b>
                    </p>

                    <p style="text-align:center">
                        <b>ou l'application</b> <img style="width: 100px;margin-left: 10px;" src="{{ asset('images/logo.png') }}" width="50px" alt="">
                    </p>

                    <p class="mt-5">
                        *DEHMIN est une organisation à but non lucratif et à ce titre nous redistribuons en dons, tous les excédents issus de remises éventuelles.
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

    <script type='text/javascript'>
    var $=jQuery.noConflict();
    $(document).ready(function(){

        // $.get("/list_communes",
        // function(data, status){
        //     for (let i=0; i < data.length; i++) {
        //         $('#commune').append(`<option value="${data[i].toLowerCase()}">${data[i]}</option>`)
        //     }
        // });


        // $.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}});
        // $("#send").click(function(e){
        //     e.preventDefault();
        //     let form = $("#signupform").serialize();
        //     let isValid = checkValid(form)
        //     if(isValid) {
        //         $.post("/signup_presta", form,
        //         function(data, status){
        //             // console.log("Data: " + data + "\nStatus: " + status);
        //             document.getElementById("signupform").reset();
        //             alert(`Inscription réussie`);
        //         });
        //     }
        // });

        // function checkValid(data) {
        //     let isValid = true;
        //     const mandatory = [
        //         {name:'nom_magasin', pattern: /^\s*$/, errMsg:'Le nom du magasin ne peut pas être vide.'},
        //         {name:'localisation_magasin', pattern: /^\s*$/, errMsg:'La localisation ne peut pas être vide.'},
        //         {name:'nom_prenom_representant', pattern: /^\s*$/, errMsg:'Le champs nom & prénom du représentant ne peut pas être vide.'},
        //         {name:'pwd', pattern: /^\s*$/, errMsg:'Le mot de passe ne peut pas être vide.'},
        //         {name:'mobile', pattern: /^\s*$/, errMsg:'Le N° Cel ne peut pas être vide.'},
        //         {name:'commune', pattern: /^\s*$/, errMsg:'La commune ne peut pas être vide.'},
        //     ];
        //     let dt = data.split("&")
        //     let sol = []
        //     let msgErr = '';
        //     for (let i=0; i < dt.length; i++) {
        //         let item = dt[i].split('=');
        //         let itemFound = mandatory.find(e => e.name === item[0]);
        //         if (itemFound != undefined) {
        //             // trouvé, on test
        //             const re = new RegExp(itemFound.pattern)
        //             if (re.test(item[1])) msgErr += itemFound.errMsg + ' ';
        //         }
        //     }
        //     if (msgErr.length != 0) {
        //         isValid = false
        //         alert(msgErr)
        //     } else {
        //         if (!checkPwd()) {
        //             alert('Les mots de passe ne correspondent pas.')
        //             return false
        //         }
        //     }
        //     return isValid
        // }

        // function checkPwd() {
        //     const pwd = $('#pwd').val()
        //     const pwd2 = $('#pwd2').val()
        //     if (pwd != pwd2) return false
        //     return true
        // }

        // function showFieldPP(opts) {
        //     if (opts == 'changeSelectedValue') $('#choixp').val('pp')
        //     $('.pp_field').show()
        //     $('.pm_field').hide()
        // }

        // function hideFieldP(opts) {
        //     $('#choixp').val('pp')
        //     $('.pp_field').hide()
        //     $('.pm_field').hide()
        // }
    });
    </script>

</body>
</html>
