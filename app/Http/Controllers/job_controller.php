<?php

namespace App\Http\Controllers;
use DB;
use App\Http\Requests;
use Session;
use Illuminate\Support\Facades\Redirect;
session_start();
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class job_controller extends Controller
{
    public function add_job()
    {
        return view('admin.add_job');
    }
    public function save_job(Request $request)
    {
        $data = array();
        $data['job_id'] = $request->job_id;
        $data['job_name_en'] = $request->job_name_en;
        $data['job_responsibility_en'] = $request->job_responsibility_en;
        $data['job_requirement_en'] = $request->job_requirement_en;
        $data['job_name_kh'] = $request->job_name_kh;
        $data['job_responsibility_kh'] = $request->job_responsibility_kh;
        $data['job_requirement_kh'] = $request->job_requirement_kh;
        $data['job_position'] = $request->job_position;
        $data['job_close_date'] = $request->job_close_date;

        DB::table('job')->insert($data);
        Session::put('message','Job was add Successfull!');
        return Redirect::to('/add_job');
    }
    public function update_job(Request $request, $job_id)
    {
        $data = array();
        $data['job_id'] = $request->job_id;
        $data['job_name_en'] = $request->job_name_en;
        $data['job_responsibility_en'] = $request->job_responsibility_en;
        $data['job_requirement_en'] = $request->job_requirement_en;
        $data['job_name_kh'] = $request->job_name_kh;
        $data['job_responsibility_kh'] = $request->job_responsibility_kh;
        $data['job_requirement_kh'] = $request->job_requirement_kh;
        $data['job_position'] = $request->job_position;
        $data['job_close_date'] = $request->job_close_date;

        $connect_job = DB::table('job')->where('job_id', $job_id)->update($data);
        Session::put('message','You was update successfull!');
        return Redirect::to('/all_job');
    }
    public function all_job()
    {
        $connect_job = DB::table('job')->get();
        $connect_view_job = view('admin.all_job')->with('connect_job', $connect_job);

        return view('admin')->with('admin.all_job', $connect_view_job);
    }
    public function edit_job($job_id)
    {
        $connect_job = DB::table('job')->where('job_id', $job_id)->first();
        $connect_job_view = view('admin.edit_job')->with('connect_job',$connect_job);

        return view('admin')->with('admin.edit_job', $connect_job_view);
    }
    public function delete_job($job_id)
    {
        Alert::alert()->warning('Plase ask admin for delete this!', 'Warning!');
        return Redirect::to('/all_job');
    }
    public function apply_job()
    {
        $apply_job = DB::table('apply')
            ->join('job','job.job_id','=','apply.job_id')
            ->select('job.*','apply.*')
            ->paginate(2);
        return view('admin.apply_job',compact('apply_job'));
    }
}