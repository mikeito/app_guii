<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Demande extends Model
{
    use HasFactory;

    protected $table = 'demandes';

    protected $primaryKey = 'id_dos';

    protected $fillable = ['demandes'];


    public static function getLast(){
        return self::query()->orderByDesc('num_d')->first();
    }
}
