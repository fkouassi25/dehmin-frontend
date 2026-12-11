<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //
    public function login(Request $request)
    {
        $credentials = ['cel'=> $request->mobile, 'password'=> $request->pwd];

        if (Auth::guard('custom')->attempt($credentials)) {
            // dd( Auth::user() );
            // $user = Auth::guard('custom')->user();
            // dd($user);
            return redirect('/');
        }

        if (Auth::guard('prestataire')->attempt($credentials)) {
            // dd( Auth::user() );
            // $user = Auth::guard('custom')->user();
            // dd($user);
            return redirect('/dash-prestataire-valid');
        }
        //dd('non ok');

        return redirect('/login');
    }

    public function logout(Request $req) {
        Auth::guard('custom')->logout();
        Auth::guard('prestataire')->logout();
        return redirect('/');
    }

}
