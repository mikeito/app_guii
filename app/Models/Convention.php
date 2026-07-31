<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Convention extends Model
{
    use HasFactory;

    protected $table = 'convention';

    protected $primaryKey = 'id_conv';

    protected $fillable = ['convention'];


    public static function getLast(){
        return self::query()->orderByDesc('num_conv')->first();
    }
}