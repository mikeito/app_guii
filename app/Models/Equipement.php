<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipement extends Model
{
    use HasFactory;

    public static function getLast(){
        return self::query()->orderByDesc('id_equip')->first();
    }
}
