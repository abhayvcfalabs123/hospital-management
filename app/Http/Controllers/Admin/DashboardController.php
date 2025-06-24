<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\DoctorInfo;
use App\Models\PatientInfo;
use App\Models\Subspecialist;
use App\Models\Customer;
use App\Models\Company;

use App\Models\DoctorService;
use Session;
use Auth,App;

class DashboardController extends Controller
{
    public function dashboard()
    {

        return redirect(route('visit.index'));
        // dd('asdf');
        if(Auth::check()){
            $admin = Auth::user();
            $companyData = Company::select('last_type_of_document_loaded_id')->where('id', $admin->last_selected_company)->first();
           
            $specialization = Category::whereNull('parent_id')->where('is_deleted','0')->count();
            $doctorInfo = DoctorInfo::count();
            $patientInfo = Customer::where('is_deleted','0')->count();
            $subspecialist = DoctorService::count(); 

            return view('admin.dashboard',compact('specialization','doctorInfo','patientInfo','subspecialist','companyData'));
        }

        return redirect("/");

    }

}
