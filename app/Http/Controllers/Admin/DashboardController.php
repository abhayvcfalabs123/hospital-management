<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Specialization; 
use App\Models\DoctorInfo;
use App\Models\PatientInfo; 
use App\Models\Subspecialist; 
use Session;
use Auth;

class DashboardController extends Controller
{
    public function dashboard()
    {
        
        if(Auth::check()){
            $specialization = Specialization::count();
            
            $doctorInfo = DoctorInfo::count();
            $patientInfo = PatientInfo::count();
            $subspecialist = Subspecialist::count();

            return view('admin.dashboard',compact('specialization','doctorInfo','patientInfo','subspecialist'));
        }

        return redirect("/");

    }

}
