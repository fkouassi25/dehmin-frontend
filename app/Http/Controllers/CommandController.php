<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Commande;
use App\LigneCommande;
use App\TypeBon;
use Illuminate\Support\Facades\Auth;

class CommandController extends Controller
{
    //
    public function getCommand(Request $req) {
        $input = $req->all();
        //dd($input);
        $items = ['250', '500', '2500', '6000'];
        $commande = [];
        foreach ($items as $key => $value) {
            if (isset($input['checkba_'.$value])) {
                $commande['ba_'.$value] = $input['ba_'.$value];
            }
            
            if (isset($input['checkbs_'.$value])) {
                $commande['bs_'.$value] = $input['bs_'.$value];
            }
        }
        // dd($commande);
        if (sizeof($commande) != 0) return view('facture', $commande);
        else return view('donate');
    }

    public function confirm(Request $req) {
        // dd($req->all());

        // enregistrer dans la table commande
        $items_a = ['ba_250' => 250, 'ba_500'=>500, 'ba_2500'=>2500, 'ba_6000'=>6000];
        $items_s = ['bs_250' => 250, 'bs_500'=>500, 'bs_2500'=>2500, 'bs_6000'=>6000];

        try {
            $total = 0;
            foreach ($req->all() as $key => $value) {
                if (isset($items_a[$key])) {
                    $total += $value * $items_a[$key];
                }
                else {
                    if (isset($items_s[$key])) {
                        $total += $value * $items_s[$key];
                    }
                }
            }
            $commande = new Commande;
            $commande->date_cmd = date('d/m/Y H:i');
            $commande->montant_cmd = $total;
            $commande->statut = 'EN_ATTENTE_REGLEMENT';
            $commande->id_donateur = Auth::guard('custom')->user()->id;
            $commande->type_regl = '';
            $commande->date_regl = '';
            $commande->code = $this->generate_code();
            $commande->save();

            foreach ($req->all() as $key => $qte) {
                // $montant = 0;
                // if (isset($items_a[$key])) {
                //     $montant = $qte * $items_a[$key];
                // }
                // else {
                //     if (isset($items_s[$key])) {
                //         $montant += $qte * $items_s[$key];
                //     }
                // }
                for ($i=1; $i <= $qte; $i++) { 
                    $typeBon = TypeBon::where('sobriquet', $key)->first();
                    $ligne_cmd = new LigneCommande;
                    $ligne_cmd->date = date('d/m/Y H:i');
                    // $ligne_cmd->qte = $qte;
                    // $ligne_cmd->montant = $montant;
                    $ligne_cmd->statut = 'INACTIF';
                    $ligne_cmd->id_commande = $commande->id;
                    $ligne_cmd->id_type_bon = $typeBon->id;
                    $ligne_cmd->save();
                }
            }
        } catch (\Throwable $th) {
            return 'error';
        }
        return 'success';
    }

    public function generate_code() {
        $count = Commande::count() + 1;
        $code = "CMD".$count.date('dmy');
        return $code;
    }
}
