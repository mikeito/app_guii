<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $table = 'evals';

    protected $primaryKey = 'id_eval';

    protected $fillable = ['evals'];

    public static function getLast(){
        return self::query()->orderByDesc('num_ev')->first();
    }

}
