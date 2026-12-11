<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LigneCommande extends Model
{
    //
    protected $table = 'ligne_cmd';
    public $timestamps = false;

    public function typebon()
    {
        return $this->belongsTo('App\TypeBon', 'id_type_bon');
    }
}
