<?php

namespace App\Models;

use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Traitement extends Model
{
    use HasFactory;

    protected $table = 'traitements';

    protected $primaryKey = 'idtrait';

    protected $fillable = ['traitements'];


    public static function NouveauTraitement(int $dossier, string $operation){
        try{

            DB::beginTransaction();

            $dernierTraitement= self::query()->where('dossier', $dossier)->orderByDesc('created_at')->first();
           
            $traitement = new Traitement();
            $traitement->dossier = $dossier;
            $traitement->operation = $operation;
            if($dernierTraitement===NULL){
                $traitement->date_entree = date('Y-m-d');

            }else{
                $traitement->date_entree = $dernierTraitement->date_sortie;

            }
            $traitement->date_sortie = date('Y-m-d');
            $traitement->save();

            DB::commit();

            return true;
        }catch(Exception $e){

            DB::rollBack();
            dd($e);
            return false;
        }
    }
}
