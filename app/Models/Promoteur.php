<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promoteur extends Model
{
    use HasFactory;
    protected $table = 'promoteurs';

    protected $primaryKey = 'id_promo';

    protected $fillable = ['promoteurs'];

    public static function getLast(){
        return self::query()->orderByDesc('nump')->first();
    }
}
