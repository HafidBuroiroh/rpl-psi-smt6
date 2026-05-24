<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admindashboard(){
        return view('admin.index');
    }

    public function picdashboard(){
        return view('pic.index');
    }
}
