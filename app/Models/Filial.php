<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Filial extends Model
{
     use HasFactory;
    
    public function tapwatertickets(){
        return $this->hasMany(TapWaterTicket::class);
    }

    protected $hidden = ['createsd_at', 'updated_at'];
}
