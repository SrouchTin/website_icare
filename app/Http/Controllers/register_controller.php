<?php

namespace App\Http\Controllers;
use DB;
use App\Http\Requests;
use Session;
use Illuminate\Support\Facades\Redirect;
session_start();
use Illuminate\Http\Request;

class register_controller extends Controller
{
    public function register_admin()
    {
        return view('register_admin');
    }
    public function save_register(Request $request)
    {
        $data = array();
        $data['adminName'] = $request->adminName;
        $data['adminEmail'] = $request->adminEmail;
        $data['adminPassword'] = md5($request->adminPassword);

        $adminImage = $request->file('adminImage');

        if($adminImage)
        {
            $adminImage_name = rand(111,99999);
            $text = strtolower($adminImage->getClientOriginalExtension());
            $adminImage_full_name = $adminImage_name.'.'.$text;
            $upload_path = 'upload/';
            $adminImage_url = $upload_path.$adminImage_full_name;
            $success = $adminImage->move($upload_path,$adminImage_full_name);
            if($success)
            {
                $data['adminImage'] = $adminImage_url;
                DB::table('tbl_admin')->insert($data);
                Session::put('message','Your information was Successfull!');
                return Redirect::to('/login_admin');
            }
        }
    }
}
