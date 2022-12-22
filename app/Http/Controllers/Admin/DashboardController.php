<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Session;
use Auth;

class DashboardController extends Controller
{
    public function dashboard()
    {
        if(Auth::check()){
            return view('admin.dashboard');
        }

        return redirect("/");

    }

}
