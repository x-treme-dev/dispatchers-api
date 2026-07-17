<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; // ✅ Импортируем трейт

class Ticket extends Model
{
    use HasFactory; 
     //содинить модель с таблицей, передать данные в TapWaterTicketController.php
    public $timestamps = true;
    protected $table = 'tickets';
}


