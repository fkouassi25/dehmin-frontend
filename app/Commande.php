<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    //
    protected $table = 'commande';
    public $timestamps = false;


    public function donateur()
    {
        return $this->belongsTo('App\Donateur', 'id_donateur');
    }
}
