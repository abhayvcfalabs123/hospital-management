<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\DoctorInfo;
use App\Models\PatientInfo;
use App\Models\Subspecialist;
use App\Models\Customer;
use Session;
use Auth,App;

class DashboardController extends Controller
{
    public function dashboard()
    {
        // dd('asdf');
        if(Auth::check()){

            $specialization = Category::whereNull('parent_id')->where('is_deleted','0')->count();
            $doctorInfo = DoctorInfo::count();
            $patientInfo = Customer::where('is_deleted' , '0')->count();
            $subspecialist = Category::where('parent_id','!=','Null')->where('is_deleted','0')->count();

            return view('admin.dashboard',compact('specialization','doctorInfo','patientInfo','subspecialist'));
        }

        return redirect("/");

    }

}
