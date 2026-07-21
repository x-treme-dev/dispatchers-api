<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; 

class Ticket extends Model
{
    use HasFactory; 
     //содинить модель с таблицей, передать данные в TapWaterTicketController.php
    public $timestamps = true;
    // разрешенные поля для записи в БД
    protected $fillable = [
        "filial_id",
        "date",
        "time",
        'service',
        "type",
        "description",
        "radio",
        "phone",
        "district",
        "city",
        "street",
        "building",
        "addressmap",
        "notes",
        "cityarea"
    ];
    
}


