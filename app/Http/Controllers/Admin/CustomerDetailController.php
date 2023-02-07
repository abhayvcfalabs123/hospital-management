<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\DoctorInfo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Customer;

class CustomerDetailController extends Controller
{
    public function index(Request $request, $docId)
    {
        $admin = Auth::user();
        $customers = Customer::where(['id' => $docId])->first();
        if (!$customers) {
            return redirect()->to('/admin/404');
        }
       
        $doctor = DoctorInfo::get();

        $documentsData = [];


        return view('admin.customerdetail.index', compact('documentsData', 'doctor','customers'));
    }
}