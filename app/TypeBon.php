<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TypeBon extends Model
{
    protected $table = 'type_bon';
    public $timestamps = false;

    public function categorie()
    {
        return $this->belongsTo('App\Categorie', 'id_cat');
    }
}
