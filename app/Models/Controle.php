<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Controle extends Model
{
    use HasFactory;

    protected $table = 'controles';

    protected $primaryKey = 'id_cont';

    protected $fillable = ['controles'];

    public static function getLast(){
        return self::query()->orderByDesc('num_c')->first();
    }

}
