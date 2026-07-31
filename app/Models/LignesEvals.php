<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LignesEvals extends Model
{
    use HasFactory;

    protected $table = 'lignes_evaluation';

    protected $primaryKey = 'id_lev';

    protected $fillable = ['lignes_evaluation'];

}
