<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LignesReunion extends Model
{
    use HasFactory;

    protected $table = 'lignes_reunion';

    protected $primaryKey = 'id_lre';

    protected $fillable = ['lignes_reunion'];
}
