<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Donateur;
use App\Prestataire;
use App\Proposition;

class InscriptionController extends Controller
{
    //
    public function signup(Request $req) {
        $input = $req->all();
        $donateur = new Donateur;

        try {
            $donateur->nom = isset($req->nom) ? $req->nom : '';
            $donateur->prenom = isset($req->prenom) ? $req->prenom : '';
            $donateur->typepers = isset($req->typepersonne) ? $req->typepersonne : '';
            $donateur->designation = isset($req->designation) ? $req->designation : '';
            $donateur->tel = isset($req->telephone) ? $req->telephone : '';
            $donateur->cel = isset($req->mobile) ? $req->mobile : '';
            $donateur->bp = isset($req->bp) ? $req->bp : '';
            $donateur->commune = isset($req->commune) ? $req->commune : '';
            $donateur->pays = isset($req->country) ? $req->country : '';
            $donateur->ville = isset($req->ville) ? $req->ville : '';
            $donateur->email = isset($req->email) ? $req->email : '';
            $donateur->password = isset($req->pwd) ? bcrypt($req->pwd) : '';
            $donateur->referent = '';
            $donateur->date_inscription = date('d/m/Y h:i');
            $donateur->code = $this->generate_code('donateur');

            $donateur->save();
            $resp['code'] = 'success';
            $resp['num'] = $donateur->code;
            return $resp;
        } catch (\Throwable $th) {
            $resp['code'] = 'err';
            $resp['msg'] = "Oups! Une erreur s'est produite lors de l'enregistrement en base de données.";
            return $resp;
        }
    }

    public function signup_presta(Request $req) {
        $prest = new Prestataire;
        try {
            $prest->code = $this->generate_code('prestataire');
            $prest->nom_magasin = isset($req->nom_magasin) ? $req->nom_magasin : '';
            $prest->localisation = isset($req->localisation_magasin) ? $req->localisation_magasin : '';
            $prest->nom_representant = isset($req->nom_prenom_representant) ? $req->nom_prenom_representant : '';
            $prest->tel = isset($req->tel_representant) ? $req->tel_representant : '';
            $prest->cel = isset($req->mobile) ? $req->mobile : '';
            $prest->commune = isset($req->commune) ? $req->commune : '';
            $prest->email = isset($req->email) ? $req->email : '';
            $prest->password = isset($req->pwd) ? bcrypt($req->pwd) : '';
            $prest->date_inscription = date('d/m/Y h:i');

            $prest->save();
            $resp['code'] = 'success';
            return $resp;
        } catch (\Throwable $th) {
            // dd($th);
            $resp['code'] = 'err';
            $resp['msg'] = "Oups! Une erreur s'est produite lors de l'enregistrement en base de données.";
            return $resp;
        }
    }

    public function generate_code($param) {
        $code = '';
        switch ($param) {
            case 'donateur':
                $count = Donateur::count() + 1;
                $code = $count."-D-".date('dy');
                break;
            case 'prestataire':
                $count = Prestataire::count() + 1;
                $code = $count."-P-".date('dy');
                break;
        }
        return $code;
    }

    public function proposition_benef(Request $req) {
        $data = $req->all();

        $prop = new Proposition;

        try {
            $prop->typepersonne = isset($req->typepersonne) ? $req->typepersonne : '';
            $prop->parrain_nom = isset($req->parrain_nom) ? $req->parrain_nom : '';
            $prop->parrain_profession = isset($req->parrain_profession) ? $req->parrain_profession : '';
            $prop->parrain_email = isset($req->parrain_email) ? $req->parrain_email : '';
            $prop->parrain_mobile = isset($req->parrain_mobile) ? $req->parrain_mobile : '';
            $prop->benef_nom = isset($req->benef_nom) ? $req->benef_nom : '';
            $prop->benef_prenom = isset($req->benef_prenom) ? $req->benef_prenom : '';
            $prop->benef_localisation = isset($req->benef_localisation) ? $req->benef_localisation : '';
            $prop->benef_mobile = isset($req->benef_mobile) ? $req->benef_mobile : '';
            $prop->benef_motivation = isset($req->benef_motivation) ? $req->benef_motivation : '';
            $prop->benef_lien_parente = isset($req->benef_lien_parente) ? $req->benef_lien_parente : '';
            $prop->date_proposition = date('d/m/Y h:i');

            $prop->save();
            $resp['code'] = 'success';
            return $resp;
        } catch (\Throwable $th) {
            $resp['code'] = 'err';
            $resp['msg'] = "Oups! Une erreur s'est produite lors du traitement.";
            return $resp;
        }
    }
}
