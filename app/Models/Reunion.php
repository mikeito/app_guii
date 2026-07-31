<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reunion extends Model
{
    use HasFactory;


    protected $table = 'reunions';

    protected $primaryKey = 'id_re';

    protected $fillable = ['reunions'];

    public static function getLast(){
        return self::query()->orderByDesc('num_re')->first();
    }

}
