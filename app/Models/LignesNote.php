<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LignesNote extends Model
{
    use HasFactory;

    protected $table = 'lignes_note_service';

    protected $primaryKey = 'id_lns';

    protected $fillable = ['lignes_note_service'];
}
