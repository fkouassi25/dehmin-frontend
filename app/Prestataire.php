<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Prestataire extends Authenticatable
{
    use Notifiable;
    
    protected $table = 'prestataire';
    public $timestamps = false;
}
