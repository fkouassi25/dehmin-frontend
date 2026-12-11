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
    <link rel="stylesheet" href="css/new-dash-presta.css">

    <!-- Ce import doit être mieux fait à l'avenir -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css">

    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/swiper.min.css') }}">
    <link href="css/dash.css" rel="stylesheet">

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

                <!-- <li class="{{ Route::is('presta-valid-bon') ? 'active' : '' }}">
                    <a href="{{route('presta-valid-bon')}}"> <i class="fas fa-shopping-cart"></i> Valider un Bon</a>
                </li>
                <li class="{{ Route::is('presta-list-bon') ? 'active' : '' }}">
                    <a href="{{route('presta-list-bon')}}">
                        <i class="fa fa-file"></i> Liste des Bons
                    </a>
                </li>
                <li class="{{ Route::is('presta-dash') ? 'active' : '' }}">
                    <a href="{{route('presta-dash')}}">
                        <svg class="bi bi-compass" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M8 15.016a6.5 6.5 0 100-13 6.5 6.5 0 000 13zm0 1a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" clip-rule="evenodd"/>
                            <path d="M6 1a1 1 0 011-1h2a1 1 0 010 2H7a1 1 0 01-1-1zm.94 6.44l4.95-2.83-2.83 4.95-4.95 2.83 2.83-4.95z"/>
                        </svg> Compte Prestataire
                    </a>
                </li>
                <li>
                    <a href="{{route('logout')}}">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion</a>
                </li> -->

                <li class="nav-item active">
                  <a class="nav-link" href="">
                    <i class="fa fa-folder"></i>
                    Mon espace
                  </a>
                </li>


                <li class="nav-item">
                  <a class="nav-link" href="{{route('logout')}}">
                    <i class="fas fa-sign-out-alt"></i>
                    Déconnexion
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
                <div class="tabs">
                  <ul class="tabs-nav d-flex">
                    <li class="tab-nav d-flex justify-content-center align-items-center" data-target="#tab_1">Mes bénéficiaires</li>
                    <li class="tab-nav d-flex justify-content-center align-items-center" data-target="#tab_2">Mes commandes</li>
                    <li class="tab-nav d-flex justify-content-center align-items-center" data-target="#tab_3">Mes informations</li>
                  </ul>

                  <div class="tabs-container">

                    <div id="tab_1" class="tab-content row">
                      <div class="col-md-12">
                        <table class="col-md-12 table" style="width:100%">
                          <thead>
                            <tr>
                              <th>Code Benef.</th>
                              <th>Tel. mobile</th>
                              <th>N° Commande</th>
                              <th>N° Bon</th>
                              <th>Catégorie</th>
                              <th>Montant</th>


                            </tr>
                          </thead>
                          <tbody>
                            @foreach($benefs as $dt)
                            <tr>
                              <td> {{ $dt->code }} </td>
                              <td> {{ $dt->cel }} </td>
                              <td> {{ $dt->comd }} </td>
                              <td> {{ $dt->num_bon }} </td>
                              <td> {{ $dt->libelle }} </td>
                              <td> {{ $dt->pu }} </td>


                            </tr>
                            @endforeach
                          </tbody>
                        </table>
                      </div>
                    </div>

                    <div id="tab_2" class="tab-content row">
                      <div class="col-md-12">
                        <table class="col-md-12 table" style="width:100%">
                          <thead>
                            <tr>
                              <th>Code</th>
                              <th>Date</th>
                              <th>Montant</th>
                              <th>Type Regl</th>
                              <th>Date Regl</th>
                              <th>Actions</th>
                            </tr>
                          </thead>
                          <tbody>
                            @foreach($dons as $dt)
                            <tr>
                              <td> {{ $dt['code'] }} </td>
                              <td> {{ $dt['date_cmd'] }} </td>
                              <td> {{ number_format($dt['montant_cmd'],0,'.',' ') }} </td>
                              <td> {{ $dt['type_regl'] }} </td>
                              <td> {{ $dt['date_regl'] }} </td>
                              <td> <a href="{{ url('/details-commande/'.$dt['code']) }}" target="_blank" style="line-height: initial;padding:5px" class="btn btn-warning btn-sm"> Détails</a> </td>
                            </tr>
                            @endforeach
                          </tbody>
                        </table>
                      </div>
                    </div>

                    <div id="tab_3" class="tab-content">
                      <div class="card">
                        <div class="card-body">
                          <form>
                            <div class="form-group row">
                              <label class="col-sm-2 col-form-label col-form-label-sm">Code</label>
                              <div class="col-sm-10"><input type="text" value="{{ $donateur->code }}" class="form-control form-control-sm" aria-describedby=""></div>
                            </div>
                            <div class="form-group row">
                              <label class="col-sm-2 col-form-label col-form-label-sm" for="cel">Type personne</label>
                              <div class="col-sm-10"><input type="text" value="{{ $donateur->typepers == 'pp' ? 'Personne physique' : 'Personne morale' }}" class="form-control form-control-sm"></div>
                            </div>
                            <div class="form-group row">
                              <label class="col-sm-2 col-form-label col-form-label-sm" for="nom">Nom</label>
                              <div class="col-sm-10"><input type="text" value="{{ $donateur->nom }}" class="form-control form-control-sm"></div>
                            </div>
                            @if($donateur->typepers == 'pp')
                            <div class="form-group row">
                              <label class="col-sm-2 col-form-label col-form-label-sm" for="prenom">Prénoms</label>
                              <div class="col-sm-10"><input type="text" value="{{ $donateur->prenom }}" class="form-control form-control-sm"></div>
                            </div>
                            @endif
                            <div class="form-group row">
                              <label class="col-sm-2 col-form-label col-form-label-sm" for="commune">Commune</label>
                              <div class="col-sm-10"><input type="text" value="{{ $donateur->commune }}" class="form-control form-control-sm"></div>
                            </div>
                            <div class="form-group row">
                              <label class="col-sm-2 col-form-label col-form-label-sm" for="cel">Mobile</label>
                              <div class="col-sm-10"><input type="text" class="form-control form-control-sm" value="{{ $donateur->cel }}"></div>
                            </div>
                            <div class="form-group row">
                              <label class="col-sm-2 col-form-label col-form-label-sm" for="tel">Téléphone</label>
                              <div class="col-sm-10"><input type="text" value="{{ $donateur->tel }}" class="form-control form-control-sm"></div>
                            </div>
                            <div class="form-group row">
                              <label class="col-sm-2 col-form-label col-form-label-sm" for="email">Email</label>
                              <div class="col-sm-10"><input type="text" value="{{ $donateur->email }}" class="form-control form-control-sm"></div>
                            </div>
                            <!-- <button type="submit" class="btn btn-primary">Submit</button> -->
                          </form>
                        </div>
                      </div>
                    </div>
                  </div>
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
