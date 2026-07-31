<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Signataires extends Model
{
    use HasFactory;

    protected $table = 'signataires';

    protected $primaryKey = 'id_sg';

    protected $fillable = ['signataires'];
}
