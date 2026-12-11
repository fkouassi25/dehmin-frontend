    @include('header-dash')
            
            <div id="mycontent">
              <meta name="csrf-token" content="{{ csrf_token() }}">
              <h5 class="mt-5 mb-4" style="text-align:center">Veuillez saisir le numéro du Bon de commande</h5>
              <div class="mb-5" style="width:100%;text-align:center">
                <input id="num_bon" name="num_bon" style="width: 67%;height: 44px;border: 1px solid #868e96;border-radius: 6px;" type="text"> <br>
                <button id="send" type="button" style="border-radius: 6px;" class="mt-4 btn btn-warning">Rechercher</button>
              </div>

              <div id="info" class="row" style="display:none;text-align:center">
                <div class="card" style="width: 18rem;margin: auto;">
                  <div class="card-body">
                    <h5 class="card-title">Bon valide!</h5>
                    <p style="color: black!important">Numéro: <b style="font-weight:bold!important" id="numbon">112 258 369</b></p>
                    <p class="card-text" style="color: black!important">Il s'agit d'un bon <b id="typebon" style="font-weight:bold!important">alimentaire</b> d'une valeur de <b style="font-weight:bold!important" id="prixbon">500</b> Francs CFA 
                    disponible pour le bénéficaire <b id="nombenef" style="font-weight:bold!important">Nom prenom</b> / <b id="celbenef" style="font-weight:bold!important">cel</b>. </p>
                    
                    <div class="form-group">
                      <input type="text" placeholder="Montant" class="form-control" id="montant_conso">
                    </div>


                    <a id="consommer" style="background-color: #ff5a00;border: #ff5a00;" href="#" class="btn btn-primary">Consommer le bon</a>
                  </div>
                </div>
              </div>    


            </div>


        </div>
    </div>

    <!-- jQuery CDN - Slim version (=without AJAX) -->
    <!-- <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script> -->
    
    <script type='text/javascript' src='js/jquery.js'></script>
    <!-- Popper.JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js" integrity="sha384-cs/chFZiN24E4KMATLdqdvsezGxaGsi4hLGOzlXwp5UZB1LY//20VyM2taTB4QvJ" crossorigin="anonymous"></script>
    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js" integrity="sha384-uefMccjFJAIv6A+rW+L4AHf99KvxDjWSu1z9VI8SKNVmz4sk7buKt/6v9KI65qnm" crossorigin="anonymous"></script>

    <script>
  var $=jQuery.noConflict();
  $.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}});
  $(document).ready(function(){
    $('#sidebarCollapse').on('click', function () {
      $('#sidebar').toggleClass('active');
      $(this).toggleClass('active');
    });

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
        let montant = $("#montant_conso").val();
        $.post("/consommerbon", {'num_bon': num_bon, 'montant': montant},
          function(data, status){
          if (data == 'error') {alert(`Une erreur s'est produite.`); return}
          if (data == 'not found') {alert(`Ce numéro de bon n'est pas valable.`); return}
          if (data == 'montant_trop_grand') {alert(`Le montant saisi dépasse la valeur du bon.`); return}
          
          alert(`Bon consommé avec succès! Merci!`);
          $('#info').hide();
        });
      }
    });


  });
</script>
</body>

</html>