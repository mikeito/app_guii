<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\HasApiTokens;

class User extends Model
{
    use HasFactory;

    protected $table = 'users';

    protected $primaryKey = 'iduser';

    protected $fillable = ['users'];

    public static function getUser(int $id)
    {
        return self::query()->where('iduser', $id)->first();
    }

    public static function getUserInfos($iduser){
        $utilisateur= self::query()->where('iduser', $iduser)->first();
        if($utilisateur->promotor!==NULL){
            $user = Promoteur::find($utilisateur->promotor);
            $user->num= $user->nump;
            $user->iduser= $utilisateur->iduser;
            $user->type="P";
        }
        if($utilisateur->inscrit!== NULL){
            $user = Inscrit::find($utilisateur->inscrit);
            $user->num= $user->num_i;
            $user->iduser= $utilisateur->iduser;
            $user->type="I";
        }
        // dd('klklk');
        return $utilisateur;
    }

    public static function getLast(){
        return self::query()->orderByDesc('iduser')->first();
    }

}
