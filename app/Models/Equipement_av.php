<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipement_av extends Model
{
    use HasFactory;

    protected $table = 'equipements_av';

    protected $primaryKey = 'id_equipav';

    protected $fillable = ['equipements_av'];
    
}
