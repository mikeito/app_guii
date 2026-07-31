<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NoteService extends Model
{
    use HasFactory;

    protected $table = 'note_service';

    protected $primaryKey = 'id_nt';

    protected $fillable = ['note_service'];

    public static function getLast(){
        return self::query()->orderByDesc('num_nt')->first();
    }
}
