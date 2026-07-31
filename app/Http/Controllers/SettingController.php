<?php

namespace App\Http\Controllers;

use App\Models\Param;
use App\Models\Recette_param;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
    public function index(){

        return view('pages.setting');
    }

    
}
