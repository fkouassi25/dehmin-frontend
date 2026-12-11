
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
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/font-awesome.min.css">

<link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css">
   
    <!-- Favicons -->
<link rel="apple-touch-icon" href="/docs/4.4/assets/img/favicons/apple-touch-icon.png" sizes="180x180">
<link rel="icon" href="/docs/4.4/assets/img/favicons/favicon-32x32.png" sizes="32x32" type="image/png">
<link rel="icon" href="/docs/4.4/assets/img/favicons/favicon-16x16.png" sizes="16x16" type="image/png">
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

      #sidebar {
        /* min-height: 100vh; */
        transition: all 0.3s;
      }

      .dropdown-toggle::after {
        display:none !important;
      }


    </style>
    <!-- Custom styles for this template -->
    <link href="css/dash.css" rel="stylesheet">
  </head>
  <body>
  <nav class="navbar fixed-top bg-dark flex-md-nowrap p-0 bg">
      <a class="navbar-brand bg-nom col-sm-3 col-md-2 mr-0" style="width: fit-content;" href="#"> {{ Auth::guard('prestataire')->user()->nom_magasin }} </a>
      <ul class="navbar-nav px-3">
        <li class="nav-item text-nowrap">
          <span href="#sidebar" data-toggle="collapse" data-target="#sidebar" aria-expanded="true" class="dropdown-toggle" style="cursor:pointer; color:white;"><i class="fa fa-bars"></i></span> 
          <!-- <a class="bg-logout" href="{{route('logout')}}"> Déconnexion </a> -->
        </li>
      </ul>
  </nav>

<div class="container-fluid">
  <div class="row">
    <nav id="sidebar" class="collapse show col-md-2 bg-light sidebar">
      <div class="sidebar-sticky">
        <ul class="nav flex-column">
        
          <li class="nav-item">
            <a class="nav-link" href="{{route('presta-valid-bon')}}">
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
            <a class="nav-link active" href="{{route('presta-dash')}}">
              <svg class="bi bi-compass" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M8 15.016a6.5 6.5 0 100-13 6.5 6.5 0 000 13zm0 1a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" clip-rule="evenodd"/>
                <path d="M6 1a1 1 0 011-1h2a1 1 0 010 2H7a1 1 0 01-1-1zm.94 6.44l4.95-2.83-2.83 4.95-4.95 2.83 2.83-4.95z"/>
              </svg>
              Compte prestataire <span class="sr-only">(current)</span>
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="{{route('logout')}}">
              <i class="fas fa-sign-out-alt"></i>
              Déconnexion
            </a>
          </li>
         
        </ul>

      </div>
    </nav>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
      

      <h6 class="mt-4">Solde du compte: <span class="badge badge-pill badge-warning"> {{ number_format($solde,0,'.',' ') }} </span></h6>
      <div class="table-responsive">
        
        @if(sizeof($data) != 0)
        <table id="operation" class="table table-striped table-sm">
          <thead>
            <tr>
              <th>Désignation</th>
              <th>Date opération</th>
              <th>Débit</th>
              <th>Crédit</th>
            </tr>
          </thead>
          <tbody>
          
          @foreach($data as $dt)
            <tr>
              <td> {{ $dt['designation'] }} </td>
              <td> {{ $dt['date_oper'] }} </td>
              <td> {{ number_format($dt['debit'],0,'.',' ') }} </td>
              <td> {{ number_format($dt['credit'],0,'.',' ') }} </td>
            </tr>
          @endforeach
          </tbody>
        </table>
       
        @else
        <div class="alert alert-info" role="alert">
          Aucune opération trouvée.
        </div>
        @endif

      </div>
    </main>
  </div>
</div>

<script type='text/javascript' src='https://code.jquery.com/jquery-3.3.1.js'></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>


<script type='text/javascript' src='https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js'></script>
<script type='text/javascript' src='https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js'></script>

<script>
  $(document).ready(function() {
    $('#operation').DataTable({
      "language": {
        "search": "Recherche:",
        "lengthMenu": "Affiche _MENU_ lignes",
        "zeroRecords": "Aucun élément à afficher",
        "info": "Page _PAGE_ sur _PAGES_",
        "infoEmpty": "No records available",
        "infoFiltered": "(filtered from _MAX_ total records)",
        "paginate": {
          "previous": "Précédent",
          "next": "Suivant"
        }
      }
    });
  });
</script>

</body>
</html>
