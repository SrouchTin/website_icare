<?php

namespace App\Http\Controllers;
use Session;
session_start();
use Illuminate\Support\Facades\Redirect;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function index(Request $request, $parameter)
    {
        if($parameter == 'en'){
            return Redirect::to('home_en');
        }else{
            return Redirect::to('home_kh');
        }
    }
}
