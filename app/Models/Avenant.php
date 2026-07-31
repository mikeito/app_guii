<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Avenant extends Model
{
    use HasFactory;
    protected $table = 'avenants';

    protected $primaryKey = 'id_av';

    protected $fillable = ['avenants'];

    public static function getLast(){
        return self::query()->orderByDesc('num_a')->first();
    }
}
