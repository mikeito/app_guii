<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recette_param extends Model
{
    use HasFactory;

    protected $table = 'recette_params';

    protected $primaryKey = 'id_param';

    protected $fillable = ['recette_params'];
}
