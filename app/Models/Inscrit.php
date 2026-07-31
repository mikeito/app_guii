<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inscrit extends Model
{
    use HasFactory;

    protected $table = 'inscrits';

    protected $primaryKey = 'id_ins';

    protected $fillable = ['inscrits'];

    public static function getLast(){
        return self::query()->orderByDesc('num_i')->first();
    }
}
