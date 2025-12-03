<?php

namespace App\Http\Controllers;
use DB;
use App\Http\Requests;
use Session;
use Illuminate\Support\Facades\Redirect;
session_start();
use Illuminate\Http\Request;

class admin_logout_controller extends Controller
{
    public function admin_dashboard()
    {
        $this->admincheck();
        return view('admin.admin_dashboard');
    }

    // logout
    public function admin_logout()
    {
        Session::flush();
        return Redirect::to('iCare Benefits Group login_admin');
    }

    // admin check
    public function admincheck()
    {
        $adminID = Session::get('adminID');
        if($adminID){
            return;
        } else{
            return Redirect::to('/iCare Benefits Group login_admin')->send();
        }
    }
}
