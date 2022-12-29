<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DoctorInfo;
use App\Models\Category;

class DoctorServiceController extends Controller
{
    /**
     * this function Index
     *
     * @param sting $request
     *
     * @return
     */
    public function index(Request $request)
    {
        $all_doctor = DoctorInfo::all();

        return view('admin.doctor-service.doctor_service',['all_doctor'=>$all_doctor]);
    }

     /**
     * this function Select doctor services
     *
     * @param sting $request id
     *
     * @return @json data
     */

    public function selectDoctorService(Request $request)
    {
        $doctor = DoctorInfo::where('id', $request->id)->first();
        $doctor_services = Category::where('id', $doctor->specialization_id)
        ->first();
        $doctor_services_sub = Category::where('parent_id', $doctor_services->id)
        ->get();
       return response()->json([
        'status' => 200,
        'data' => $doctor_services_sub
       ]);
    }
}
