<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Donateur;
use App\Commande;

class DonateurController extends Controller
{
  public function __construct(){}


    public function home(Request $req) {
      $code = Auth::guard()->user()->code;
      $donateur = Donateur::where('code', $code)->first();
      if (empty($donateur)) return redirect('/list_donateur');

      $dons = Commande::where('id_donateur', $donateur->id)->get();

      $benefs = DB::table('commande')
      ->join('ligne_cmd', 'ligne_cmd.id_commande', '=', 'commande.id')
      ->join('type_bon', 'type_bon.id', '=', 'ligne_cmd.id_type_bon')
      ->join('categorie', 'categorie.id', '=', 'type_bon.id_cat')
      ->join('attribution', 'attribution.id_ligne_cmd', '=', 'ligne_cmd.id')
      ->join('beneficiaire', 'attribution.id_benef', '=', 'beneficiaire.id')
      ->where('commande.id_donateur', '=', $donateur->id)
      //->distinct()
      ->select(DB::raw('beneficiaire.*, attribution.*, type_bon.pu, categorie.libelle, commande.code as comd'))
      ->get();

      return view('dash-donateur', ['donateur'=>$donateur, 'benefs'=>$benefs, 'dons'=>$dons, 'code'=>$code, 'data'=>[]]);

    }


    public function detail_commande(Request $req, $code) {
      $cmd   = Commande::with('donateur')->where('code', $code)->first();
      $total = 0;
      $lignes = null;

      if($cmd)
      {
        $lignes = DB::table('ligne_cmd')
        ->join('type_bon', 'ligne_cmd.id_type_bon', '=', 'type_bon.id')
        ->join('categorie', 'type_bon.id_cat', '=', 'categorie.id')
        ->select(DB::raw('count(*) as qte, ligne_cmd.id_type_bon, type_bon.pu, categorie.libelle'))
        ->where('ligne_cmd.id_commande', '=', $cmd->id)
        ->groupBy('ligne_cmd.id_type_bon','type_bon.pu', 'categorie.libelle')
        ->get();

        foreach ($lignes as $ligne) {
          if($ligne)
          {
            $total += $ligne->qte * intval($ligne->pu);
          }
        }
      }

      return view('detail_commande', ['donateur'=>($cmd ? $cmd->donateur : null),'lignes'=>$lignes, 'total'=>$total, 'cmde'=>$cmd]);

    }
  }
