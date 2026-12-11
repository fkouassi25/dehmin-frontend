
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Jekyll v3.8.6">
    <title>Dashboard Prestataire - {{ Auth::guard('prestataire')->user()->nom_magasin }}</title>

    <!-- <link rel="canonical" href="https://getbootstrap.com/docs/4.4/examples/dashboard/"> -->

    <!-- Bootstrap core CSS -->
<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/font-awesome.min.css') }}">
    <!-- Favicons -->
<link rel="apple-touch-icon" href="/docs/4.4/assets/img/favicons/apple-touch-icon.png') }}" sizes="180x180">
<link rel="icon" href="/docs/4.4/assets/img/favicons/favicon-32x32.png') }}" sizes="32x32" type="image/png">
<link rel="icon" href="/docs/4.4/assets/img/favicons/favicon-16x16.png') }}" sizes="16x16" type="image/png">
<link rel="mask-icon" href="/docs/4.4/assets/img/favicons/safari-pinned-tab.svg" color="#563d7c">
<link rel="icon" href="/docs/4.4/assets/img/favicons/favicon.ico">
<meta name="msapplication-config" content="/docs/4.4/assets/img/favicons/browserconfig.xml">
<meta name="theme-color" content="#563d7c">


    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }

      .bg {
        background-color: #FF7700 !important;
      }

      .bg-nom {
        background-color: inherit !important;
        box-shadow: none !important;
        color:white;
        font-weight: bold;
      }

      .bg-logout {
        color:white;
      }

      .bg-logout:hover {
        color:white;
        text-decoration:none;
      }

      .active {
        color: #FF7700 !important;
      }
    </style>
    <!-- Custom styles for this template -->
    <link href="css/dash.css" rel="stylesheet">
  </head>
  <body>
  <nav class="navbar fixed-top bg-dark flex-md-nowrap p-0 bg">
      <a class="navbar-brand bg-nom col-sm-3 col-md-2 mr-0" href="#"> {{ Auth::guard('prestataire')->user()->nom_magasin }} </a>
      <ul class="navbar-nav px-3">
        <li class="nav-item text-nowrap">
          <a class="bg-logout" href="{{route('logout')}}"> Déconnexion </a>
        </li>
      </ul>
  </nav>

<div class="container-fluid">
  <div class="row">
    <nav class="col-md-2 d-none d-md-block bg-light sidebar">
      <div class="sidebar-sticky">
        <ul class="nav flex-column">

          <li class="nav-item">
            <a class="nav-link active" href="{{route('presta-valid-bon')}}">
              <i class="fa fa-shopping-cart" title="Edit"></i>
              Valider un Bon
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{route('presta-list-bon')}}">
            <svg class="bi bi-file-earmark" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
              <path d="M4 1h5v1H4a1 1 0 00-1 1v10a1 1 0 001 1h8a1 1 0 001-1V6h1v7a2 2 0 01-2 2H4a2 2 0 01-2-2V3a2 2 0 012-2z"/>
              <path d="M9 4.5V1l5 5h-3.5A1.5 1.5 0 019 4.5z"/>
            </svg>
            Liste des Bons
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{route('presta-dash')}}">
              <svg class="bi bi-compass" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M8 15.016a6.5 6.5 0 100-13 6.5 6.5 0 000 13zm0 1a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" clip-rule="evenodd"/>
                <path d="M6 1a1 1 0 011-1h2a1 1 0 010 2H7a1 1 0 01-1-1zm.94 6.44l4.95-2.83-2.83 4.95-4.95 2.83 2.83-4.95z"/>
              </svg>
              Compte prestataire <span class="sr-only">(current)</span>
            </a>
          </li>

        </ul>

      </div>
    </nav>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">


      <meta name="csrf-token" content="{{ csrf_token() }}">
      <h5 class="mt-5 mb-4" style="text-align:center">Veuillez saisir le numéro du Bon de commande</h5>
      <div class="mb-5" style="width:100%;text-align:center">
        <input id="num_bon" name="num_bon" style="width: 67%;height: 44px;border: 1px solid #868e96;border-radius: 6px;" type="text"> <br>
        <button id="send" type="button" style="width: 20%;border-radius: 6px;" class="mt-4 btn btn-primary">Rechercher</button>
      </div>

      <div id="info" class="row" style="display:none;text-align:center">
        <div class="card" style="width: 18rem;margin: auto;">
          <div class="card-body">
            <h5 class="card-title">Bon valide!</h5>
            <p>Numéro: <b id="numbon">112 258 369</b></p>
            <p class="card-text">Il s'agit d'un bon <b id="typebon">alimentaire</b> d'une valeur de <b id="prixbon">500</b> Francs CFA
            disponible pour le bénéficaire <b id="nombenef">Nom prenom</b> / <b id="celbenef">cel</b>. </p>
            <a id="consommer" style="background-color: #ff5a00;border: #ff5a00;" href="#" class="btn btn-primary">Consommer le bon</a>
          </div>
        </div>
      </div>

    </main>
  </div>
</div>

<script type='text/javascript' src="{{ asset('js/jquery.js') }}"></script>
<script>
  var $=jQuery.noConflict();
  $.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}});
  $(document).ready(function(){
    $("#send").click(function(e){
      e.preventDefault();
      let num_bon = $("#num_bon").val();
      $.post("/validbon", {'num_bon': num_bon},
        function(data, status){
          if (data == 'error') {alert(`Une erreur s'est produite.`); return}
          if (data == 'bon_deja_utilise') {alert(`Ce bon a déjà été consommé.`); return}

          if (data == 'not found') {alert(`Ce numéro de bon n'est pas valable.`); return}
          $('#info').show();
          $('#numbon').html(num_bon);
          $('#typebon').html(data.categorie);
          $('#prixbon').html(data.pu);
          $('#nombenef').html(data.nom);
          $('#celbenef').html(data.cel);
      });
    });

    $("#consommer").click(function(e){
      e.preventDefault();
      let c = confirm(`Voulez-vous vraiment consommer ce bon ?`);
      if (c == true) {
        let num_bon = $("#numbon").text();
        $.post("/consommerbon", {'num_bon': num_bon},
          function(data, status){
          if (data == 'error') {alert(`Une erreur s'est produite.`); return}
          if (data == 'not found') {alert(`Ce numéro de bon n'est pas valable.`); return}

          alert(`Bon consommé avec succès! Merci!`);
          $('#info').hide();
        });
      }
    });


  });
</script>

</body>
</html>
