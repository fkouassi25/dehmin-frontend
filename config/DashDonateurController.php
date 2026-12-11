<?php



namespace App\Http\Controllers;



use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;



use Illuminate\Http\Request;

/*use App\Attribution;

use App\TypeBon;

use App\LigneCommande;

use App\Beneficiaire;

use App\Operation;

use App\ConsoBon;*/





class DashDonateurController extends Controller

{

    public function showDash(Request $req) {

        /*$attribution = Operation::where('id_prestataire', Auth::guard('prestataire')->user()->id)->get();

        $solde = 0;

        $debit = 0;

        $credit = 0;

        foreach ($attribution as $key => $value) {

            $debit += $value['debit'];

            $credit += $value['credit'];

        }

        $solde = $credit - $debit;



        // return view('dash-prestataire', ['data'=> $attribution, 'solde'=>$solde]);

        return view('dash-prest-compte', ['data'=> $attribution, 'solde'=>$solde]);*/

    }


    public function commandes(Request $req){

    }


    public function beneficiaires(Request $req)
    {
        
    }

    //

    /*public function showNewDash(Request $req) {

        $attribution = Operation::where('id_prestataire', Auth::guard('prestataire')->user()->id)->get();

        $solde = 0;

        $debit = 0;

        $credit = 0;

        foreach ($attribution as $key => $value) {

            $debit += $value['debit'];

            $credit += $value['credit'];

        }

        $solde = $credit - $debit;



        return view('dash-prest-compte', ['data'=> $attribution, 'solde'=>$solde]);

    }

    

    

    

    public function showvalidBon(Request $req) {

        // return view('dash-prestataire-valid');

        return view('dash-prest-valid-bon');

    }

    

    public function showlistBon(Request $req) {



        $attribution = DB::table('attribution')

                     ->join('conso_bon', 'attribution.id', '=', 'conso_bon.id_attribution')

                     ->where('conso_bon.id_prestataire', '=', Auth::guard('prestataire')->user()->id)

                     ->select(DB::raw('attribution.num_bon as num_bon, conso_bon.date as date, conso_bon.montant as pu, attribution.id_benef as id_benef'))

                     ->get();



        // $attribution = Attribution::where('id_prestataire', Auth::guard('prestataire')->user()->id)->get();

        $data = [];

        foreach ($attribution as $attr) {

            $dt = [];

            $dt['num_bon'] = $attr->num_bon;

            $dt['date'] = $attr->date;

            // $dt['pu'] = $ligne->typebon->pu;

            $dt['pu'] = $attr->pu;

            $benef = Beneficiaire::where('id', $attr->id_benef)->first();

            $dt['nom'] = $benef->nom." ".$benef->prenom;

            $dt['cel'] = $benef->cel;

            array_push($data, $dt);

        }



        // return view('dash-prestataire-list-bons', ['data'=> $data]);

        return view('dash-prest-list-bon', ['data'=> $data]);

    }



    public function validBon(Request $req) {

        if (isset($req->num_bon)) {

            $attribution = Attribution::where('num_bon', $req->num_bon)->first();

            if ($attribution) {

                if ($attribution->solde == 0) return 'bon_deja_utilise';



                $ligne = LigneCommande::where('id', $attribution->id_ligne_cmd)->first();

                $data = ['num_bon'=>$req->num_bon];

                

                // $data['pu'] = $ligne->typebon->montant_reel;

                $data['pu'] = $attribution->solde;

                

                $data['categorie'] = $ligne->typebon->categorie->libelle;

                $benef = Beneficiaire::where('id', $attribution->id_benef)->first();

            

                $data['nom'] = $benef->nom." ".$benef->prenom;

                $data['cel'] = $benef->cel;



                return $data;

            }

            else return 'not found';

        }

        else return 'error';

    }



    public function consommer(Request $req) {

        if (isset($req->num_bon) && isset($req->montant)) {

            $attribution = Attribution::where('num_bon', $req->num_bon)->first();

            if ($attribution) {

                $montant = intval(str_replace(' ', '', $req->montant));

                if ($montant > intval($attribution->solde)) return 'montant_trop_grand';



                // ecrire dans la table conso_bon et mettre à jour solde

                $conso = new ConsoBon;

                $conso->id_attribution = $attribution->id;

                $conso->id_prestataire = Auth::guard('prestataire')->user()->id;

                $conso->date = date('d/m/Y H:i');

                $conso->montant = $montant;

                $conso->save();



                $attribution->solde = intval($attribution->solde) - $montant;

                $attribution->save();



                // si solde = 0, mettre a jour statut table attribution

                if ($attribution->solde == 0) {

                    

                    // $attribution->update(['statut'=> 'CONSOMMEE']);

                    $attribution->statut = 'CONSOMMEE';

                    $attribution->save();

                    

                    $ligne = LigneCommande::where('id', $attribution->id_ligne_cmd)->first();

                    $ligne->statut = "CONSOMMEE";

                    $ligne->save();

                }



                // $attribution->update(['date_consommation'=>date('d/m/Y H:i'),

                // 'id_prestataire' => Auth::guard('prestataire')->user()->id]);



                // ajout dans la table operation

                $oper = new Operation;

                $oper->date_oper = date('d/m/Y H:i');

                $oper->designation = "CONSOMMATION DE BON";

                

                // $oper->debit = $ligne->typebon->montant_reel;

                $oper->debit = $montant;

                $oper->credit = 0;

                $oper->id_prestataire = Auth::guard('prestataire')->user()->id;

                $oper->id_attribution = $attribution->id;

                $oper->save();

                

                return 'success';

            }

            else return 'not found';

        }

        else return 'error';

    }*/



}

