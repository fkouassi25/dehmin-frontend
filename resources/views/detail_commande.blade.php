<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <title>Dashboard Prestataire - {{-- Auth::guard('prestataire')->user()->nom_magasin --}}</title>

  <!-- Bootstrap CSS CDN -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css" integrity="sha384-9gVQ4dYFwwWSjIDZnLEWnxCjeSWFphJiwGPXr1jddIhOegiu1FwO5qRGvFXOdJZ4" crossorigin="anonymous">
  <!-- Our Custom CSS -->
  <link rel="stylesheet" href="../css/new-dash-presta.css">

  <!-- Ce import doit être mieux fait à l'avenir -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css">

  <!-- <link rel="stylesheet" href="./style.css">
  <link rel="stylesheet" href="./css/swiper.min.css">
  <link href="./css/dash.css" rel="stylesheet"> -->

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
    /* color: #FF7700 !important; */
    color: #FFF !important;
  }

  #sidebar {
    /* min-height: 100vh; */
    transition: all 0.3s;
  }

  .dropdown-toggle::after {
    display:none !important;
  }

  </style>



  <!-- Font Awesome JS -->
  <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/solid.js" integrity="sha384-tzzSw1/Vo+0N5UhStP3bvwWPq+uvzCMfrN1fEFe+xBmv1C/AtVX5K0uZtmcHitFZ" crossorigin="anonymous"></script>
  <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/fontawesome.js" integrity="sha384-6OIrr52G08NpOFSZdxxz1xdNSndlD4vdcf/q2myIUVO0VsqaGHJsB0RaBE01VTOY" crossorigin="anonymous"></script>

</head>

<body>

  <div class="wrapper">
    <!-- Sidebar Holder -->
    <nav id="sidebar">
      <div class="sidebar-header">
        <h4>Espace Donateur</h4>
      </div>

      <ul class="list-unstyled components">


        <li class="nav-item active">
          <a class="nav-link" href="">
            <i class="fa fa-list-alt"></i>
            Mes commandes
          </a>
        </li>


        <li class="nav-item">
          <a class="nav-link" href="{{url('/dash-donateur')}}">
            <i class="fas fa-arrow-left"></i>
            Retour
          </a>
        </li>
      </ul>

    </nav>

    <!-- Page Content Holder -->
    <div id="content">

      <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">

          <button type="button" id="sidebarCollapse" class="navbar-btn">
            <span></span>
            <span></span>
            <span></span>
          </button>
        </div>
      </nav>
      <div id="mycontent">

        <div class="col-12">
          <h5>Commande N° {{ $cmde->code }}</h5>
          <div class="card">
            <div class="card-body">
              <form class="row">
                <div class="form-group col-sm-6">
                  <label class="col-sm-4 col-form-label col-form-label-sm">Date cmde</label>
                  <div class="col-sm-6"><input type="text" value="{{ $cmde->date_cmd }}" class="form-control form-control-sm" aria-describedby=""></div>
                </div>
                <div class="form-group col-sm-6">
                  <label class="col-sm-4 col-form-label col-form-label-sm" for="cel">Montant</label>
                  <div class="col-sm-6"><input type="text" value="{{ $cmde->montant_cmd }}" class="form-control form-control-sm"></div>
                </div>
                <div class="form-group col-sm-6">
                  <label class="col-sm-4 col-form-label col-form-label-sm" for="nom">Mode reg</label>
                  <div class="col-sm-6"><input type="text" value="{{ $cmde->type_regl }}" class="form-control form-control-sm"></div>
                </div>
                <div class="form-group col-sm-6">
                  <label class="col-sm-4 col-form-label col-form-label-sm" for="email">Date regl</label>
                  <div class="col-sm-6"><input type="text" value="{{ $cmde->date_regl }}" class="form-control form-control-sm"></div>
                </div>
                <!-- <button type="submit" class="btn btn-primary">Submit</button> -->
              </form>
            </div>
          </div>
        </div>
        <p>&nbsp;</p>
        <div class="col-md-12">
          <table class="col-md-12 table" style="width:100%">
            <thead>
              <tr>
                <th>Type Bon</th>
                <th>Qté</th>
                <th>PU</th>
                <th>Montant</th>
              </tr>
            </thead>
            <tbody>
              @foreach($lignes as $l)
              <tr>
                <td> {{ $l->libelle }} </td>
                <td> {{ $l->qte }} </td>
                <td> {{ $l->pu }}  </td>
                <td> {{ number_format(intval($l->pu) * $l->qte,0,'.',' ') }}  </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

    </div>


  </div>
</div>

<script type='text/javascript' src="{{ asset('js/jquery.js') }}"></script>
<script type='text/javascript' src="{{ asset('js/swiper.min.js') }}"></script>
<script type='text/javascript' src="{{ asset('js/jquery.collapsible.min.js') }}"></script>
<script type='text/javascript' src="{{ asset('js/circle-progress.min.js') }}"></script>
<script type='text/javascript' src="{{ asset('js/jquery.barfiller.js') }}"></script>
<script type='text/javascript' src="{{ asset('js/custom.js') }}"></script>

<!-- jQuery CDN - Slim version (=without AJAX) -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<!-- Popper.JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js" integrity="sha384-cs/chFZiN24E4KMATLdqdvsezGxaGsi4hLGOzlXwp5UZB1LY//20VyM2taTB4QvJ" crossorigin="anonymous"></script>
<!-- Bootstrap JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js" integrity="sha384-uefMccjFJAIv6A+rW+L4AHf99KvxDjWSu1z9VI8SKNVmz4sk7buKt/6v9KI65qnm" crossorigin="anonymous"></script>

<script type='text/javascript' src='https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js'></script>
<script type='text/javascript' src='https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js'></script>

<script type="text/javascript">
$(document).ready(function () {
  $('#sidebarCollapse').on('click', function () {
    $('#sidebar').toggleClass('active');
    $(this).toggleClass('active');
  });

  $('.table').DataTable({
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
