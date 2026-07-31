<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LignesControle extends Model
{
    use HasFactory;

    protected $table = 'lignes_controle';

    protected $primaryKey = 'id_lct';

    protected $fillable = ['lignes_controle'];
}
