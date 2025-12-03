<?php

namespace App\Http\Controllers;
use DB;
use App\Http\Requests;
use Session;
use Illuminate\Support\Facades\Redirect;
session_start();
use Illuminate\Http\Request;

class bod_controller extends Controller
{
    public function add_bod()
    {
        return view('admin/add_bod');
    }
    public function save_bod(Request $request)
    {
        $data = array();
        $data['bod_id'] = $request->bod_id;

        $data['bod_name_en'] = $request->bod_name_en;
        $data['bod_position_en'] = $request->bod_position_en;

        $data['bod_name_kh'] = $request->bod_name_kh;
        $data['bod_position_kh'] = $request->bod_position_kh;

        $data['bod_note'] = $request->bod_note;
        $data['bod_status'] = $request->bod_status;
        $data['bod_date'] = $request->bod_date;

        $bod_image_en = $request->file('bod_image_en');
        $bod_image_kh = $request->file('bod_image_kh');

        if($bod_image_en)
        {
            $bod_image_en_name = rand(111,99999);
            $text = strtolower($bod_image_en->getClientOriginalExtension());
            $bod_image_en_full_name = $bod_image_en_name.'.'.$text;
            $upload_path = 'upload/';
            $bod_image_en_url = $upload_path.$bod_image_en_full_name;
            $success = $bod_image_en->move($upload_path,$bod_image_en_full_name);
            if($success)
            {
                $data['bod_image_en'] = $bod_image_en_url;
                $connect_form_about = DB::table('bod')->insert($data);
                Session::put('message','You was add successfull!');
                return Redirect::to('/add_bod');
            }
        }
    }
    public function all_bod()
    {
        $connect_bod = DB::table('bod')->get();
        $connect_view_bod = view('admin/all_bod')->with('connect_bod', $connect_bod);

        return view('admin')->with('admin/all_bod', $connect_view_bod);
    }
    public function edit_bod($bod_id)
    {
        $connect_bod = DB::table('bod')->where('bod_id', $bod_id)->first();
        $connect_bod_view = view('admin.edit_bod')->with('connect_bod',$connect_bod);

        return view('admin')->with('admin.edit_bod', $connect_bod_view);
    }
    public function update_bod(Request $request, $bod_id)
    {
        $data = array();
        $data['bod_id'] = $request->bod_id;

        $data['bod_name_en'] = $request->bod_name_en;
        $data['bod_position_en'] = $request->bod_position_en;

        $data['bod_name_kh'] = $request->bod_name_kh;
        $data['bod_position_kh'] = $request->bod_position_kh;
        
        $data['bod_note'] = $request->bod_note;
        $data['bod_status'] = $request->bod_status;
        $data['bod_date'] = $request->bod_date;

        $bod_image_en = $request->file('bod_image_en');
        $bod_image_kh = $request->file('bod_image_kh');

        if($bod_image_en)
        {
            $bod_image_en_name = rand(111,99999);
            $text = strtolower($bod_image_en->getClientOriginalExtension());
            $bod_image_en_full_name = $bod_image_en_name.'.'.$text;
            $upload_path = 'upload/';
            $bod_image_en_url = $upload_path.$bod_image_en_full_name;
            $success = $bod_image_en->move($upload_path,$bod_image_en_full_name);
            if($success)
            {
                $data['bod_image_en'] = $bod_image_en_url;
                $connect_job = DB::table('bod')->where('bod_id', $bod_id)->update($data);
                Session::put('message','You was update successfull!');
                return Redirect::to('/all_bod');
            }
        }

        
    }
    public function delete_bod($bod_id)
    {
        DB::table('bod')->where('bod_id', $bod_id)->delete();

        Session::put('message','You was delete successfull!');
        return Redirect::to('/all_bod');
    }
    public function active_bod($bod_id)
    {
        DB::table('bod')->where('bod_id', $bod_id)->update(['bod_status' => 0]);
        return Redirect::to('/all_bod');

        Session::put('message','You have active your bod successfull!');
        return Redirect::to('/all_bod');
    }
    public function un_active_bod($bod_id)
    {
        DB::table('bod')->where('bod_id', $bod_id)->update(['bod_status' => 1]);
        return Redirect::to('/all_bod');

        Session::put('message','You have active your bod successfull!');
        return Redirect::to('/all_bod');
    }
}
