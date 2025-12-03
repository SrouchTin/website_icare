<?php

namespace App\Http\Controllers;
use RealRashid\SweetAlert\Facades\Alert;
use DB;
use App\Http\Requests;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Http\Request;
use Session;
session_start();

class WebhomeController extends Controller
{
    // English
    public function home_en()
    {
        $connect_allpartner_en = DB::table('tbl_who_serve')->where('partner_status', 1)->get();
        $connect_view_allpartner_en = view('pages.home_en')->with('connect_allpartner_en', $connect_allpartner_en);
        return view('home_en')->with('pages.home_en', $connect_view_allpartner_en);
    }
    public function event_en()
    {
        $connect_allevent_en = DB::table('event')
            ->where('event_status', 1)
            ->paginate(2);
            return view('pages.event_en')->with(compact('connect_allevent_en'));
    }
    public function event_detail_en($event_id)
    {
        $connect_allevent_by_id_en = DB::table('event')
            ->where('event_id', $event_id)
            ->get();
            return view('pages.event_detail_en')->with(compact('connect_allevent_by_id_en'));
    }
    public function career_en()
    {
        $connect_alljob_en = DB::table('job')->paginate(2);
        return view('pages.career_en')->with(compact('connect_alljob_en'));
    }
    public function career_detail_en($job_id)
    { 
        $connect_alljob_detail_en = DB::table('job')->where('job_id',$job_id)->get();
        return view('pages.career_detail_en')->with(compact('connect_alljob_detail_en'));
    }
    public function apply_career(Request $request)
    {
        $data = array();
        $data['job_id'] = $request->job_id;
        $data['f_name'] = $request->f_name;
        $data['l_name'] = $request->l_name;
        $data['email'] = $request->email;
        $data['phone'] = $request->phone;
        $data['comment'] = $request->comment;
        $data['term_condition'] = $request->term_condition;
        $cv = $request->file('cv');
        if($cv)
        {
            $cv_name = rand(111,99999);
            $text = strtolower($cv->getClientOriginalExtension());
            $cv_full_name = $cv_name.'.'.$text;
            $upload_path = 'cv/';
            $cv_url = $upload_path.$cv_full_name;
            $success = $cv->move($upload_path,$cv_full_name);
        }
        $data['cv'] = $cv_url;
        $table = DB::table('apply')->insert($data);
        if($table > 0)
        {
            return back()->with('success','Your CV was successfull!');
        }
    }
    public function winner_detail_en($winner_id)
    {
        $connect_allwinner_detail_en = DB::table('winner')->where('winner_id', $winner_id)->get();
        return view('pages.winner_detail_en')->with(compact('connect_allwinner_detail_en'));
    }
    public function customer_en()
    {
        return view('pages.customer_en');
    }
    public function product_en()
    {
        return view('pages.product_en');
    }
    public function  shareholder_en()
    {
        return view('pages.shareholder_en');
    }
    public function  director_en()
    {
        return view('pages.director_en');
    }
    public function  cambodia_en()
    {
        return view('pages.cambodia_en');
    }
    public function  laos_en()
    {
        return view('pages.laos_en');
    } 
    public function  leasing_en()
    {
        return view('pages.leasing_en');
    }
    public function  about_en()
    {
        return view('pages.about_en');
    }
    public function  management_en()
    {
        return view('pages.management_en');
    }
    public function media_en()
    {
        return view('pages.media_en');
    }
    public function signup()
    {
        return view('pages.signup');
    }
    public function shop25_en()
    {
        return view('pages.shop25_en');
    }

    // Submit Installment
    public function submitIstallment(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'age' => 'required',
            'company' => 'required',
            'phone' => 'required',
            'address' => 'required',
            
        ],[
            'name.required' => 'សូមបំពេញឈ្មោះ!',
            'age.required' => 'សូមបំពេញអាយុ!',
            'company.required' => 'សូមបំពេញមុខរបរ!',
            'phone.required' => 'សូមបំពេញលេខទូរស័ព្ទ!',
            'address.required' => 'សូមបំពេញអាស័យដ្ឋាន!',

        ]);

        $data = array();
        $data['name'] = $request->name;
        $data['gender'] = $request->gender;
        $data['age'] = $request->age;
        $data['company'] = $request->company;
        $data['phone'] = $request->phone;
        $data['address'] = $request->address;

        // echo "<pre>";
        // print_r($data);
        // echo "</pre>";
        $table = DB::table('facebook_signup')->insert($data);
        if($table > 0)
        {
            Alert::alert('អរគុណសម្រាប់ការចុះឈ្មោះ!', 'ជោគជ័យ!', 'Type');
            return Redirect::to('icare benefites asia sign-up');
        }
    }


    // Khmer
    public function home_kh()
    {
        $connect_allpartner_kh = DB::table('tbl_who_serve')->where('partner_status', 1)->get();
        $connect_view_allpartner_kh = view('pages.home_kh')->with('connect_allpartner_kh', $connect_allpartner_kh);
        return view('home_kh')->with('pages.home_kh', $connect_view_allpartner_kh);
    }
    public function winner_detail_kh($winner_id)
    {
        $connect_allwinner_kh = DB::table('winner')->where('winner_id', $winner_id)->get();
        return view('pages.winner_detail_kh')->with(compact('connect_allwinner_kh'));
    }
    public function event_kh()
    {
        $connect_allevent_kh = DB::table('event')
            ->where('event_status', 1)
            ->paginate(2);
        return view('pages.event_kh')->with(compact('connect_allevent_kh'));
    }
    public function event_details_kh($event_id)
    {
        $connect_allevent_by_id_kh = DB::table('event')
            ->where('event_id', $event_id)
            ->get();
        return view('pages.event_details_kh')->with(compact('connect_allevent_by_id_kh'));
    }

    public function career_kh()
    {
        $connect_alljob_kh = DB::table('job')->paginate(2);
        return view('pages.career_kh')->with(compact('connect_alljob_kh'));
    }
    public function career_detail_kh($job_id)
    {
        $connect_alljob_detail_kh = DB::table('job')->where('job_id', $job_id)->get();
        return view('pages.career_detail_kh')->with(compact('connect_alljob_detail_kh'));
    }
    public function product_kh()
    {
        return view('pages.product_kh');
    }
    public function  customer_kh()
    {
        return view('pages.customer_kh');
    }
    public function  shareholder_kh()
    {
        return view('pages.shareholder_kh');
    } 
    public function  director_kh()
    {
        return view('pages.director_kh');
    }
    public function  cambodia_kh()
    {
        return view('pages.cambodia_kh');
    }
    public function  laos_kh()
    {
        return view('pages.laos_kh');
    } 
    public function  leasing_kh()
    {
        return view('pages.leasing_kh');
    }
    public function  about_kh()
    {
        return view('pages.about_kh');
    }
    public function  management_kh()
    {
        return view('pages.management_kh');
    }
    public function media_kh()
    {
        return view('pages.media_kh');
    }
    public function shop25_kh()
    {
        return view('pages.shop25_kh');
    }
}

