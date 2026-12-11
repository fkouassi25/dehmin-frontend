<!DOCTYPE html>
<html lang="en">
<head>
    <title>DEHMIN</title>

    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <!-- FontAwesome CSS -->
    <link rel="stylesheet" href="css/font-awesome.min.css">

    <!-- ElegantFonts CSS -->
    <link rel="stylesheet" href="css/elegant-fonts.css">

    <!-- themify-icons CSS -->
    <link rel="stylesheet" href="css/themify-icons.css">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="css/swiper.min.css">

    <!-- Styles -->
    <link rel="stylesheet" href="style.css">
</head>
<body class="single-page causes-page">
  
@include('menu')


    <div class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1>Confirmer votre commande</h1>
                </div><!-- .col -->
            </div><!-- .row -->
        </div><!-- .container -->
    </div><!-- .page-header -->

    <div class="container" style="margin-top:20px">
        <div class="row">
            <div class="col-12">
                <div class="section-heading">
                    <h2 class="entry-title mb-4">Détails de votre commande</h2>
                </div><!-- .section-heading -->
                <div>
                    <table class="table table-bordered">
                        <thead style="background-color: blanchedalmond;">
                            <tr>
                                <th scope="col">Désignation</th>
                                <th scope="col">Qté</th>
                                <th scope="col">Prix unitaire</th>
                                <th scope="col">Montant </th>
                            </tr>
                        </thead>
                        <tbody>

                        <!-- Pour l'instant j'utilise un formulaire
                            pour stocker les données sur les différents bons.
                         -->

                            @php
                                $total = 0
                            @endphp

                            <form id="commandform">
                                <meta name="csrf-token" content="{{ csrf_token() }}">
                            
                            @isset($ba_250)
                                <tr>
                                    <td> Bon alimentaire 250 FCFA</td>
                                    <td> {{ $ba_250 }} </td>
                                    <td> 250 </td>
                                    <td> {{ number_format(250 * $ba_250,0,'.',' ') }} 
                                        <input type="hidden" value='{{$ba_250}}' name='ba_250'> 
                                    </td>
    
                                    @php
                                        $total += 250 * $ba_250
                                    @endphp
                                </tr>
                            @endisset
                            
                            @isset($ba_500)
                                <tr>
                                    <td> Bon alimentaire 500 FCFA</td>
                                    <td> {{ $ba_500 }} </td>
                                    <td> 500 </td>
                                    <td> {{ number_format(500 * $ba_500,0,'.',' ') }}
                                        <input type="hidden" value='{{$ba_500}}' name='ba_500'>
                                    </td>
                                    
                                    @php
                                        $total += 500 * $ba_500
                                    @endphp
                                </tr>
                            @endisset
                            
                            @isset($ba_2500)
                                <tr>
                                    <td> Bon alimentaire 2 500 FCFA</td>
                                    <td> {{ $ba_2500 }} </td>
                                    <td> 2 500 </td>
                                    <td> {{ number_format(2500 * $ba_2500,0,'.',' ') }}
                                        <input type="hidden" value='{{$ba_2500}}' name='ba_2500'> 
                                    </td>
                                    @php
                                        $total += 2500 * $ba_2500
                                    @endphp
                                </tr>
                            @endisset
                            
                            @isset($ba_6000)
                                <tr>
                                    <td> Bon alimentaire 6 000 FCFA</td>
                                    <td> {{ $ba_6000 }} </td>
                                    <td> 6 000 </td>
                                    <td> {{ number_format(6000 * $ba_6000,0,'.',' ') }}
                                        <input type="hidden" value='{{$ba_6000}}' name='ba_6000'> 
                                    </td>
                                    @php
                                        $total += 6000 * $ba_6000
                                    @endphp
                                </tr>
                            @endisset
                            
                            @isset($bs_250)
                                <tr>
                                    <td> Bon santé 250 FCFA</td>
                                    <td> {{ $bs_250 }} </td>
                                    <td> 250 </td>
                                    <td> {{ number_format(250 * $bs_250,0,'.',' ') }} 
                                        <input type="hidden" value='{{$bs_250}}' name='bs_250'> 
                                    </td>
                                    @php
                                        $total += 250 * $bs_250
                                    @endphp
                                </tr>
                            @endisset
                            
                            @isset($bs_500)
                                <tr>
                                    <td> Bon santé 500 FCFA</td>
                                    <td> {{ $bs_500 }} </td>
                                    <td> 500 </td>
                                    <td> {{ number_format(500 * $bs_500,0,'.',' ') }} 
                                        <input type="hidden" value='{{$bs_500}}' name='bs_500'> 
                                    </td>
                                    @php
                                        $total += 500 * $bs_500
                                    @endphp
                                </tr>
                            @endisset
                            
                            @isset($bs_2500)
                                <tr>
                                    <td> Bon santé 2 500 FCFA</td>
                                    <td> {{ $bs_2500 }} </td>
                                    <td> 2 500 </td>
                                    <td> {{ number_format(2500 * $bs_2500,0,'.',' ') }} 
                                        <input type="hidden" value='{{$bs_2500}}' name='bs_2500'> 
                                    </td>
                                    @php
                                        $total += 2500 * $bs_2500
                                    @endphp
                                </tr>
                            @endisset
                            
                            @isset($bs_6000)
                                <tr>
                                    <td> Bon santé 6 000 FCFA</td>
                                    <td> {{ $bs_6000 }} </td>
                                    <td> 6 000 </td>
                                    <td> {{ number_format(6000 * $bs_6000,0,'.',' ') }} 
                                        <input type="hidden" value='{{$bs_6000}}' name='bs_6000'> 
                                    </td>
                                    @php
                                        $total += 6000 * $bs_6000
                                    @endphp
                                </tr>
                            @endisset
                            </form>
                            
                            <tr>
                                <td colspan="3"> <b> Total</b> </td>
                                <td> <b> {{ number_format($total,0,'.',' ') }} </b> </td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <div>
                        <p style="color:#ff5a00">
                            <b><u>NB:</u> Après validation de votre commande, Merci d'effectuer le règlement par Moov Money au +225 41 06 16 34.</b>
                        </p>
                    </div>

                    <div class="mb-4">
                        <button id="command" class="mr-4" style="width:auto;background-color: #004085;">Télécharger</button>
                        <button id="command" class="send" style="width:auto">Valider la commande</button>
                    </div>
                    
                </div>
            </div><!-- .col -->
        </div><!-- .row -->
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

    <script type='text/javascript' src='js/jquery.js'></script>
    <script type='text/javascript' src='js/jquery.collapsible.min.js'></script>
    <script type='text/javascript' src='js/swiper.min.js'></script>
    <script type='text/javascript' src='js/jquery.countdown.min.js'></script>
    <script type='text/javascript' src='js/circle-progress.min.js'></script>
    <script type='text/javascript' src='js/jquery.countTo.min.js'></script>
    <script type='text/javascript' src='js/jquery.barfiller.js'></script>
    <script type='text/javascript' src='js/custom.js'></script>

    <script>
        var $=jQuery.noConflict();
        $(document).ready(function(){
            $.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}});
            $(".send").click(function(e){
                e.preventDefault();
                let form = $("#commandform").serialize();
                
                $.post("/confirm_command", form,
                    function(data, status){
                        if (data == 'success') {
                            alert(`Votre commande a été prise en compte avec succès. Merci d'effectuer votre règlement par Moov Money au N° suivant +225 41 06 16 34. Nous vous remercions pour votre Don !`);
                            document.location.href = '/donate';
                        }
                        else alert(`Oups! Une erreur s'est produite lors de l'enregistrement.`);
                        // console.log("Data: " + data + "\nStatus: " + status);
                        // alert(`Inscription réussie`)
                });
            });
    });
    </script>

</body>
</html>