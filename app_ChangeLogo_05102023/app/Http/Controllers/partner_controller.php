<?php

namespace App\Http\Controllers;
use DB;
use App\Http\Requests;
use Session;
use Illuminate\Support\Facades\Redirect;
session_start();
use Illuminate\Http\Request;

class partner_controller extends Controller
{
    public function add_partner()
    {
        return view('admin.add_partner');
    }
    public function all_partner()
    {
        $connect_partner = DB::table('tbl_who_serve')->get();
        $connect_view_partner = view('admin.all_partner')->with('connect_partner', $connect_partner);

        return view('admin')->with('admin.all_partner', $connect_view_partner);
    }
    public function save_partner(Request $request)
    {
        $data = array();
        $data['partner_id'] = $request->partner_id;
        $data['partner_name_en'] = $request->partner_name_en;
        $data['partner_longText_en'] = $request->partner_longText_en;
        $data['partner_shortText_en'] = $request->partner_shortText_en;
        $data['partner_name_kh'] = $request->partner_name_kh;
        $data['partner_longText_kh'] = $request->partner_longText_kh;
        $data['partner_shortText_kh'] = $request->partner_shortText_kh;
        $data['partner_status'] = $request->partner_status;
        $data['partner_date'] = $request->partner_date;

        $data['partner_image_en'] = $request->partner_image_en;
        $data['partner_image_kh'] = $request->partner_image_kh;
        
        DB::table('tbl_who_serve')->insert($data);
        Session::put('message','Job was add Successfull!');
        return Redirect::to('/add_partner');
    }
    public function edit_partner($partner_id)
    {
        $connect_partner = DB::table('tbl_who_serve')->where('partner_id', $partner_id)->first();
        $connect_partner_view = view('admin.edit_partner')->with('connect_partner',$connect_partner);

        return view('admin')->with('admin.edit_partner', $connect_partner_view);
    }
    public function update_partner(Request $request, $partner_id)
    {
        $data = array();
        $data['partner_id'] = $request->partner_id;
        $data['partner_name_en'] = $request->partner_name_en;
        $data['partner_longText_en'] = $request->partner_longText_en;
        $data['partner_shortText_en'] = $request->partner_shortText_en;
        $data['partner_name_kh'] = $request->partner_name_kh;
        $data['partner_longText_kh'] = $request->partner_longText_kh;
        $data['partner_shortText_kh'] = $request->partner_shortText_kh;
        $data['partner_status'] = $request->partner_status;
        $data['partner_date'] = $request->partner_date;

        $partner_image_en = $request->file('partner_image_en');
        $partner_image_kh = $request->file('partner_image_kh');

        if($partner_image_en)
        {
            $partner_image_en_name = rand(111,99999);
            $text = strtolower($partner_image_en->getClientOriginalExtension());
            $partner_image_en_full_name = $partner_image_en_name.'.'.$text;
            $upload_path = 'upload/';
            $partner_image_en_url = $upload_path.$partner_image_en_full_name;
            $success = $partner_image_en->move($upload_path,$partner_image_en_full_name);
            if($success)
            {
                $data['partner_image_en'] = $partner_image_en_url;
                $connect_partner = DB::table('tbl_who_serve')->where('partner_id', $partner_id)->update($data);
                Session::put('message','You was update successfull!');
                return Redirect::to('/all_partner');
            }
        }
    }
    public function delete_partner($partner_id)
    {
        DB::table('tbl_who_serve')->where('partner_id', $partner_id)->delete();

        Session::put('message','You was delete successfull!');
        return Redirect::to('/all_partner');
        echo "Delete";
    }
    public function active_partner($partner_id)
    {
        DB::table('tbl_who_serve')->where('partner_id', $partner_id)->update(['partner_status' => 0]);
        return Redirect::to('/all_partner');

        Session::put('message','You have active your partner successfull!');
        return Redirect::to('/all_partner');
    }
    public function un_active_partner($partner_id)
    {
        DB::table('tbl_who_serve')->where('partner_id', $partner_id)->update(['partner_status' => 1]);
        return Redirect::to('/all_partner');

        Session::put('message','You have active your partner successfull!');
        return Redirect::to('/all_partner');
    }
}
