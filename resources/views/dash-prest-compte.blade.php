    @include('header-dash')
            
            <div id="mycontent">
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