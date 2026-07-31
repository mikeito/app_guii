<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dossier extends Model
{
    use HasFactory;
    protected $table = 'dossiers';

    protected $primaryKey = 'id_dos';

    protected $fillable = ['dossiers'];

    public static function getLast(){
        return self::query()->orderByDesc('num_d')->first();
    }

    public static function getDossiersAdistribuer(){
        return self::query()->select('dossiers.*','dossiers.type as type_d', 'P.*')
        ->join('users AS U', 'dossiers.num_p','=','U.iduser')
        ->join('promoteurs AS P', 'U.promotor','=','P.id_promo')
        ->where('statut','V')->get();
    }
    public static function getDossiers(array $where= NULL){
        return self::query()->select('dossiers.*','dossiers.type as type_d', 'P.*')
                    ->join('users AS U', 'dossiers.num_p','=','U.iduser')
                    ->join('promoteurs AS P', 'U.promotor','=','P.id_promo')
                    ->where($where)->orderBy('dossiers.num_d')->get();


    }
    public static function getDossier($dossier){
        return self::query()->select('dossiers.*','dossiers.type as type_d', 'P.*')
                    ->join('users AS U', 'dossiers.num_p','=','U.iduser')
                    ->join('promoteurs AS P', 'U.promotor','=','P.id_promo')
                    ->where('dossiers.id_dos', $dossier)->first();


    }
}
