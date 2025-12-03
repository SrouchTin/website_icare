<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\facebook_signup;
use App\Exports\facebook_signup_export;
use Maatwebsite\Excel\Facades\Excel;
class ExportfacebookController extends Controller
{
    public function export()
    {
        return Excel::download(New facebook_signup_export, 'Customer Sign Up.csv');
    }
}
