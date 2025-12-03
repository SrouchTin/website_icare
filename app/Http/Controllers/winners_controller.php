<?php

namespace App\Http\Controllers;
use DB;
use App\Http\Requests;
use Session;
use Illuminate\Support\Facades\Redirect;
session_start();
use Illuminate\Http\Request;

class winners_controller extends Controller
{
    public function add_winner()
    {
        return view('admin.add_winner');
    }
    public function all_winner()
    {
        $connect_winner = DB::table('winner')->get();
        $connect_view_winner = view('admin.all_winner')->with('connect_winner', $connect_winner);

        return view('admin')->with('admin.all_winner', $connect_view_winner);
    }
    public function save_winner(Request $request)
    {
        $data = array();
        $data['winner_id'] = $request->winner_id;
        $data['winner_name_en'] = $request->winner_name_en;
        $data['winner_sub_name_en'] = $request->winner_sub_name_en;
        $data['customer_name_en'] = $request->customer_name_en;
        $data['company_name_en'] = $request->company_name_en;
        $data['customer_phone'] = $request->customer_phone;
        $data['winner_shortText_en'] = $request->winner_shortText_en;
        $data['winner_longText_en'] = $request->winner_longText_en;
        $data['winner_name_kh'] = $request->winner_name_kh;
        $data['winner_sub_name_kh'] = $request->winner_sub_name_kh;
        $data['company_name_kh'] = $request->company_name_kh;
        $data['winner_shortText_kh'] = $request->winner_shortText_kh;
        $data['winner_longText_kh'] = $request->winner_longText_kh;
        $data['customer_name_kh'] = $request->customer_name_kh;
        $data['company_name_kh'] = $request->company_name_kh;
        $data['prize'] = $request->prize;
        $data['winner_date'] = $request->winner_date;
        
        DB::table('winner')->insert($data);
        Session::put('message','Winner was add Successfull!');
        return Redirect::to('/add_winner');
    }
    public function update_winner(Request $request, $winner_id)
    {
        $data = array();
        $data['winner_id'] = $request->winner_id;
        $data['winner_name_en'] = $request->winner_name_en;
        $data['winner_sub_name_en'] = $request->winner_sub_name_en;
        $data['customer_name_en'] = $request->customer_name_en;
        $data['company_name_en'] = $request->company_name_en;
        $data['customer_phone'] = $request->customer_phone;
        $data['winner_shortText_en'] = $request->winner_shortText_en;
        $data['winner_longText_en'] = $request->winner_longText_en;
        $data['winner_name_kh'] = $request->winner_name_kh;
        $data['winner_sub_name_kh'] = $request->winner_sub_name_kh;
        $data['company_name_kh'] = $request->company_name_kh;
        $data['winner_shortText_kh'] = $request->winner_shortText_kh;
        $data['winner_longText_kh'] = $request->winner_longText_kh;
        $data['customer_name_kh'] = $request->customer_name_kh;
        $data['company_name_kh'] = $request->company_name_kh;
        $data['prize'] = $request->prize;
        $data['winner_date'] = $request->winner_date;

        $connect_job = DB::table('winner')->where('winner_id', $winner_id)->update($data);
        Session::put('message','You was update successfull!');
        return Redirect::to('/all_winner');
    }
    public function edit_winner($winner_id)
    {
        $connect_winner = DB::table('winner')->where('winner_id', $winner_id)->first();
        $connect_winner_view = view('admin.edit_winner')->with('connect_winner',$connect_winner);

        return view('admin')->with('admin.edit_winner', $connect_winner_view);
    }
    public function delete_winner($winner_id)
    {
        // DB::table('tbl_who_serve')->where('winner_id', $winner_id)->delete();

        // Session::put('message','You was delete successfull!');
        // return Redirect::to('/all_winner');
        echo "Delete";
    }
}
