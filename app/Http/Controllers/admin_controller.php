<?php

namespace App\Http\Controllers;
use DB;
use App\Http\Requests;
use Session;
use Illuminate\Support\Facades\Redirect;
session_start();
use Illuminate\Http\Request;

class admin_controller extends Controller
{
    // show login page
    public function login_admin()
    {
        return view('login_admin');
    }
    public function admin_loged(Request $request)
    {
        $adminEmail = $request->adminEmail;
        $adminPassword = md5($request->adminPassword);
        $connect = DB::table('tbl_admin')
            ->where('adminEmail', $adminEmail)
            ->where('adminPassword', $adminPassword)
            ->first();

            if($connect){
                Session::put('adminID', $connect->adminID);
                Session::put('adminName', $connect->adminName);
                Session::put('adminImage', $connect->adminImage);
                return Redirect::to('/admin_dashboard');
            } else{
                Session::put('message','E-mail or Password invalide!');
                return Redirect::to('/iCare Benefits Group login_admin');
            }
    }
}
