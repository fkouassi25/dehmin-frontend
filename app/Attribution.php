<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Attribution extends Model
{
    protected $table = 'attribution';
    public $timestamps = false;

    protected $fillable = [
        'id_prestataire', 'date_consommation'
    ];

    public function typebon()
    {
        return $this->belongsTo('App\TypeBon', 'id_type_bon');
    }
}
