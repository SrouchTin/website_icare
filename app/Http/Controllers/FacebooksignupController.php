<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class FacebooksignupController extends Controller
{
    public function signup()
    {
        $facebook_signup = DB::table('facebook_signup')->paginate(5);
        return view('admin.signup')->with(compact('facebook_signup'));
    }
}
