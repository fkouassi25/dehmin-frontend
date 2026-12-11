<?php



namespace App\Http\Controllers;



use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;




class DashDonateurController extends Controller{

    
    public function home(Request $req) {

        dd("dern");

        return view('dash-donateur');

    }


    public function commandes(Request $req){
        return view('dash-dona-commandes');
    }


    public function beneficiaires(Request $req)
    {
        return view('dash-dona-beneficiaires');
    }


    public function compte(Request $req)
    {
        return view('dash-dona-compte');
    }

}

