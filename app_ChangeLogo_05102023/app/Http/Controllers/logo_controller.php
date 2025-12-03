<?php

namespace App\Http\Controllers;
use DB;
use App\Http\Requests;
use Session;
use Illuminate\Support\Facades\Redirect;
session_start();
use Illuminate\Http\Request;

class logo_controller extends Controller
{
    public function add_logo()
    {
        return view('admin.add_logo');
    }
    public function saveEvent(Request $request)
    {
        $data = array();
        $data['eventID'] = $request->eventID;
        $data['eventName'] = $request->eventName;
        $data['eventDate'] = $request->eventDate;
        $data['eventShortText'] = $request->eventShortText;
        $data['eventLongText'] = $request->eventLongText;
        $data['eventStatus'] = $request->eventStatus;

        DB::table('tbl_event')->insert($data);
        Session::put('message','event was add Successfull!');
        return Redirect::to('/addevent');
    }
    public function all_logo()
    {
        $connect_logo = DB::table('logo')->get();
        $connect_view_logo = view('admin.all_logo')->with('connect_logo', $connect_logo);

        return view('admin')->with('admin.all_logo', $connect_view_logo);
    }
    public function save_logo(Request $request)
    {
        $data = array();
        $data['logo_id'] = $request->logo_id;
        $data['logo_name'] = $request->logo_name;
        $data['logo_shortText'] = $request->logo_shortText;
        $data['logo_longText'] = $request->logo_longText;
        $data['logo_status'] = $request->logo_status;
        $data['logo_date'] = $request->logo_date;

        $logo_icon = $request->file('logo_icon');
        if($logo_icon)
        {
            $logo_icon_name = rand(111,99999);
            $text = strtolower($logo_icon->getClientOriginalExtension());
            $logo_icon_full_name = $logo_icon_name.'.'.$text;
            $upload_path = 'upload/';
            $logo_icon_url = $upload_path.$logo_icon_full_name;
            $success = $logo_icon->move($upload_path,$logo_icon_full_name);
        }
        
        $logo_image = $request->file('logo_image');
        if($logo_image)
        {
            $logo_image_name = rand(111,99999);
            $text = strtolower($logo_image->getClientOriginalExtension());
            $logo_image_full_name = $logo_image_name.'.'.$text;
            $upload_path = 'upload/';
            $logo_image_url = $upload_path.$logo_image_full_name;
            $success = $logo_image->move($upload_path,$logo_image_full_name);
        }
        $data['logo_icon'] = $logo_icon_url;
        $data['logo_image'] = $logo_image_url;

        $connect_partner = DB::table('logo')->insert($data);
        Session::put('message','You was update successfull!');
        return Redirect::to('/add_logo');
    }
    public function edit_logo($logo_id)
    {
        $connect_logo = DB::table('logo')->where('logo_id', $logo_id)->first();
        $connect_logo_view = view('admin.edit_logo')->with('connect_logo',$connect_logo);

        return view('admin')->with('admin.edit_logo', $connect_logo_view);
    }
    public function update_logo(Request $request, $logo_id)
    {
        $data = array();
        $data['logo_id'] = $request->logo_id;
        $data['logo_name'] = $request->logo_name;
        $data['logo_shortText'] = $request->logo_shortText;
        $data['logo_longText'] = $request->logo_longText;
        $data['logo_status'] = $request->logo_status;
        $data['logo_date'] = $request->logo_date;

        $logo_icon = $request->file('logo_icon');
        if($logo_icon)
        {
            $logo_icon_name = rand(111,99999);
            $text = strtolower($logo_icon->getClientOriginalExtension());
            $logo_icon_full_name = $logo_icon_name.'.'.$text;
            $upload_path = 'upload/';
            $logo_icon_url = $upload_path.$logo_icon_full_name;
            $success = $logo_icon->move($upload_path,$logo_icon_full_name);
        }
        
        $logo_image = $request->file('logo_image');
        if($logo_image)
        {
            $logo_image_name = rand(111,99999);
            $text = strtolower($logo_image->getClientOriginalExtension());
            $logo_image_full_name = $logo_image_name.'.'.$text;
            $upload_path = 'upload/';
            $logo_image_url = $upload_path.$logo_image_full_name;
            $success = $logo_image->move($upload_path,$logo_image_full_name);
        }
        $data['logo_icon'] = $logo_icon_url;
        $data['logo_image'] = $logo_image_url;

        $connect_partner = DB::table('logo')->where('logo_id', $logo_id)->update($data);
        Session::put('message','You was update successfull!');
        return Redirect::to('/all_logo');
    }
    public function delete_logo($logo_id)
    {
        DB::table('logo')->where('logo_id', $logo_id)->delete();

        Session::put('message','You was delete successfull!');
        return Redirect::to('/all_logo');
    }
    public function active_logo($logo_id)
    {
        DB::table('logo')->where('logo_id', $logo_id)->update(['logo_status' => 0]);
        return Redirect::to('/all_logo');

        Session::put('message','You have active your logo successfull!');
        return Redirect::to('/all_logo');
    }
    public function un_active_logo($logo_id)
    {
        DB::table('logo')->where('logo_id', $logo_id)->update(['logo_status' => 1]);
        return Redirect::to('/all_logo');

        Session::put('message','You have active your logo successfull!');
        return Redirect::to('/all_logo');
    }
}
