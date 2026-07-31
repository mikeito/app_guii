<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RapportAnnuel extends Model
{
    use HasFactory;
    protected $table = 'rapport_annuel';

    protected $primaryKey = 'id_ra';

    protected $fillable = ['rapport_annuel'];

    public static function getLast(){
        return self::query()->orderByDesc('num_ra')->first();
    }
}
