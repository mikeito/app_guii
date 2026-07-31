<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DossierAvenant extends Model
{
    use HasFactory;
    protected $table = 'dossiers_avenant';

    protected $primaryKey = 'id_dos';

    protected $fillable = ['dossiers_avenant'];

    public static function getLast(){
        return self::query()->orderByDesc('num_d')->first();
    }

    public static function getDossiersAdistribuer(){
        return self::query()->select('dossiers_avenant.*')
                    // ->join('inscrits AS I', 'dossiers.num_p','=','I.num_i')
                    ->where('statut','V')->get();
    }
}
