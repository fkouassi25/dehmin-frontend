<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Donateur extends Authenticatable
{
    use Notifiable;
    
    protected $table = 'donateur';
    public $timestamps = false;

}
