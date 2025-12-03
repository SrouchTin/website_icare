<?php

namespace App\Http\Controllers;
use DB;
use App\Http\Requests;
use Session;
use Illuminate\Support\Facades\Redirect;
session_start();
use Illuminate\Http\Request;

class content_controller extends Controller
{
    // -------------------about form----------------
    public function add_form_about()
    {
        return view('admin.add_form_about');
    }
    public function save_form_about(Request $request)
    {
        $data = array();
        $data['about_id'] = $request->about_id;

        $data['about_description_en'] = $request->about_description_en;
        $data['about_description_kh'] = $request->about_description_kh;

        $connect_form_about = DB::table('form_about')->insert($data);
        Session::put('message','You was add successfull!');
        return Redirect::to('/add_form_about');
    }
    public function all_form_about()
    {
        $connect_form_about = DB::table('form_about')->get();
        $connect_view_form_about = view('admin/all_form_about')->with('connect_form_about', $connect_form_about);

        return view('admin')->with('admin/all_form_about', $connect_view_form_about);
        return view('admin.all_form_about');
    }
    public function edit_form_about($about_id)
    {
        $connect_about = DB::table('form_about')->where('about_id', $about_id)->first();
        $connect_about_view = view('admin.edit_form_about')->with('connect_about',$connect_about);

        return view('admin')->with('admin.edit_form_about', $connect_about_view);
    }
    public function update_form_about(Request $request, $about_id)
    {
        $data = array();
        $data['about_id'] = $request->about_id;

        $data['about_description_en'] = $request->about_description_en;
        $data['about_description_kh'] = $request->about_description_kh;

        $connect_form_about = DB::table('form_about')->where('about_id', $about_id)->update($data);
        Session::put('message','You was update successfull!');
        return Redirect::to('/all_form_about');
    }
    public function delete_form_product($event_id)
    {
        DB::table('form_product')->where('event_id', $event_id)->delete();

        Session::put('message','You was delete successfull!');
        return Redirect::to('/all_form_product');
    }

    // -------------------product form----------------
    public function add_form_product()
    {
        return view('admin.add_form_product');
    }
    public function save_form_product(Request $request)
    {
        $data = array();
        $data['product_id'] = $request->product_id;

        $data['form_product_description_en'] = $request->form_product_description_en;
        $data['form_product_description_kh'] = $request->form_product_description_kh;

        $connect_form_product = DB::table('form_product')->insert($data);
        Session::put('message','You was add successfull!');
        return Redirect::to('/add_form_product');
    }
    public function all_form_product()
    {
        $connect_form_product = DB::table('form_product')->get();
        $connect_view_form_product = view('admin/all_form_product')->with('connect_form_product', $connect_form_product);

        return view('admin')->with('admin/all_form_product', $connect_view_form_product);
        return view('admin.all_form_product');
    }
    public function edit_form_product($product_id)
    {
        $connect_product = DB::table('form_product')->where('product_id', $product_id)->first();
        $connect_product_view = view('admin.edit_form_product')->with('connect_product',$connect_product);

        return view('admin')->with('admin.edit_form_product', $connect_product_view);
    }
    public function update_form_product(Request $request, $product_id)
    {
        $data = array();
        $data['product_id'] = $request->product_id;

        $data['form_product_description_en'] = $request->form_product_description_en;
        $data['form_product_description_kh'] = $request->form_product_description_kh;

        $connect_form_product = DB::table('form_product')->where('product_id', $product_id)->update($data);
        Session::put('message','You was update successfull!');
        return Redirect::to('/all_form_product');
    }
    public function delete_form_about($about_id)
    {
        DB::table('form_product')->where('about_id', $about_id)->delete();

        Session::put('message','You was delete successfull!');
        return Redirect::to('/all_form_about');
    }

    // -------------------event form----------------
    public function all_form_event()
    {
        $connect_form_event = DB::table('form_event')->get();
        $connect_view_form_event = view('admin/all_form_event')->with('connect_form_event', $connect_form_event);

        return view('admin')->with('admin/all_form_event', $connect_view_form_event);
        return view('admin.all_form_event');
    }
    public function add_form_event()
    {
        return view('admin.add_form_event');
    }
    public function save_form_event(Request $request)
    {
        $data = array();
        $data['event_id'] = $request->event_id;

        $data['event_description_en'] = $request->event_description_en;

        $data['event_description_kh'] = $request->event_description_kh;

        $connect_form_event= DB::table('form_event')->insert($data);
        Session::put('message','You was add successfull!');
        return Redirect::to('/add_form_event');
    }
    public function edit_form_event($event_id)
    {
        $connect_event = DB::table('form_event')->where('event_id', $event_id)->first();
        $connect_event_view = view('admin.edit_form_event')->with('connect_event',$connect_event);

        return view('admin')->with('admin.edit_form_event', $connect_event_view);
    }
    public function update_form_event(Request $request, $event_id)
    {
        $data = array();
        $data['event_id'] = $request->event_id;
        $data['event_description_en'] = $request->event_description_en;
        $data['event_description_kh'] = $request->event_description_kh;

        $connect_partner = DB::table('form_event')->where('event_id', $event_id)->update($data);
        Session::put('message','You was update successfull!');
        return Redirect::to('/all_form_event');
    }
    public function delete_form_event($event_id)
    {
        DB::table('form_event')->where('event_id', $event_id)->delete();

        Session::put('message','You was delete successfull!');
        return Redirect::to('/all_form_event');
    }
}
