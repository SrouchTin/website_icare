<?php

namespace App\Http\Controllers;
use DB;
use App\Http\Requests;
use Session;
use Illuminate\Support\Facades\Redirect;
session_start();
use Illuminate\Http\Request;

class event_controller extends Controller
{
    public function add_event()
    {
        return view('admin.add_event');
    }
    // public function saveEvent(Request $request)
    // {
    //     $data = array();
    //     $data['eventID'] = $request->eventID;
    //     $data['eventName'] = $request->eventName;
    //     $data['eventDate'] = $request->eventDate;
    //     $data['eventShortText'] = $request->eventShortText;
    //     $data['eventLongText'] = $request->eventLongText;
    //     $data['eventStatus'] = $request->eventStatus;

    //     $event_image_en = $request->file('event_image_en');
    //     if($event_image_en)
    //     {
    //         $event_image_en_name = rand(111,99999);
    //         $text = strtolower($event_image_en->getClientOriginalExtension());
    //         $event_image_en_full_name = $event_image_en_name.'.'.$text;
    //         $upload_path = 'upload/';
    //         $event_image_en_url = $upload_path.$event_image_en_full_name;
    //         $success = $event_image_en->move($upload_path,$event_image_en_full_name);
    //         if($success)
    //         {
    //             $data['event_image_en'] = $event_image_en_url;
    //             $connect_form_about = DB::table('event')->insert($data);
    //             Session::put('message','You was add successfull!');
    //             return Redirect::to('/add_event');
    //         }
    //     }
    // }
    public function all_event()
    {
        $connect_event = DB::table('event')->get();
        $connect_view_event = view('admin.all_event')->with('connect_event', $connect_event);

        return view('admin')->with('admin.all_event', $connect_view_event);
    }
    public function save_event(Request $request)
    {
        $data = array();
        $data['event_id'] = $request->event_id;
        $data['event_name_en'] = $request->event_name_en;
        $data['event_longText_en'] = $request->event_longText_en;
        $data['event_shortText_en'] = $request->event_shortText_en;
        $data['event_name_kh'] = $request->event_name_kh;
        $data['event_longText_kh'] = $request->event_longText_kh;
        $data['event_shortText_kh'] = $request->event_shortText_kh;
        $data['event_status'] = $request->event_status;
        $data['event_date'] = $request->event_date;

        $event_image_en = $request->file('event_image_en');
        $event_image_kh = $request->file('event_image_kh');

        if($event_image_en)
        {
            $event_image_en_name = rand(111,99999);
            $text = strtolower($event_image_en->getClientOriginalExtension());
            $event_image_en_full_name = $event_image_en_name.'.'.$text;
            $upload_path = 'upload/';
            $event_image_en_url = $upload_path.$event_image_en_full_name;
            $success = $event_image_en->move($upload_path,$event_image_en_full_name);
            if($success)
            {
                $data['event_image_en'] = $event_image_en_url;
                $connect_form_about = DB::table('event')->insert($data);
                Session::put('message','You was add successfull!');
                return Redirect::to('/add_event');
            }
        }
    }
    public function edit_event($event_id)
    {
        $connect_event = DB::table('event')->where('event_id', $event_id)->first();
        $connect_event_view = view('admin.edit_event')->with('connect_event',$connect_event);

        return view('admin')->with('admin.edit_event', $connect_event_view);
    }
    public function update_event(Request $request, $event_id)
    {
        $data = array();
        $data['event_id'] = $request->event_id;
        $data['event_name_en'] = $request->event_name_en;
        $data['event_longText_en'] = $request->event_longText_en;
        $data['event_shortText_en'] = $request->event_shortText_en;
        $data['event_name_kh'] = $request->event_name_kh;
        $data['event_longText_kh'] = $request->event_longText_kh;
        $data['event_shortText_kh'] = $request->event_shortText_kh;
        $data['event_status'] = $request->event_status;
        $data['event_date'] = $request->event_date;

        $event_image_en = $request->file('event_image_en');
        $event_image_kh = $request->file('event_image_kh');

        if($event_image_en)
        {
            $event_image_en_name = rand(111,99999);
            $text = strtolower($event_image_en->getClientOriginalExtension());
            $event_image_en_full_name = $event_image_en_name.'.'.$text;
            $upload_path = 'upload/';
            $event_image_en_url = $upload_path.$event_image_en_full_name;
            $success = $event_image_en->move($upload_path,$event_image_en_full_name);
            if($success)
            {
                $data['event_image_en'] = $event_image_en_url;
                $connect_job = DB::table('event')->where('event_id', $event_id)->update($data);
                Session::put('message','You was update successfull!');
                return Redirect::to('/all_event');
            }
        }
    }
    public function delete_event($event_id)
    {
        DB::table('event')->where('event_id', $event_id)->delete();

        Session::put('message','You was delete successfull!');
        return Redirect::to('/all_event');
    }
    public function active_event($event_id)
    {
        DB::table('event')->where('event_id', $event_id)->update(['event_status' => 0]);
        return Redirect::to('/all_event');

        Session::put('message','You have active your event successfull!');
        return Redirect::to('/all_event');
    }
    public function un_active_event($event_id)
    {
        DB::table('event')->where('event_id', $event_id)->update(['event_status' => 1]);
        return Redirect::to('/all_event');

        Session::put('message','You have active your event successfull!');
        return Redirect::to('/all_event');
    }
}