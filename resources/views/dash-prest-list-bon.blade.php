    @include('header-dash')
            
            <div id="mycontent">
              
              <h2>Liste des bons validés</h2>
              <div class="table-responsive">

                @if(sizeof($data) != 0)
                <table id="listbon" class="table table-striped table-sm">
                  <thead>
                    <tr>
                      <th>Numéro Bon</th>
                      <th>Date</th>
                      <th>Montant</th>
                      <th>Nom Bénéficiaire</th>
                      <th>Cel Bénéficiaire</th>
                    </tr>
                  </thead>
                  <tbody>

                    @foreach($data as $dt)
                    <tr>
                      <td> {{ $dt['num_bon'] }} </td>
                      <td> {{ $dt['date'] }} </td>
                      <td> {{ number_format($dt['pu'],0,'.',' ') }} </td>
                      <td> {{ $dt['nom'] }} </td>
                      <td> {{ $dt['cel'] }} </td>
                    </tr>
                    @endforeach
                
                  </tbody>
                </table>
                @else
                <div class="alert alert-info" role="alert">
                  Aucun bon consommé pour le moment.
                </div>
                @endif
              </div>


            </div>


        </div>
    </div>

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

            $('#listbon').DataTable({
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