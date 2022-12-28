<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DoctorInfo;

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
        // $doctor_services = DoctorInfo::select('doctor_info.*','specializations.*')
        // ->join('specializations', 'specializations.id', '=', 'doctor_info.specialization_id')
        // ->where('doctor_info.id', $request->id)
        // ->get();
       return response()->json([
        'status' => 200,
        'data' => $request->id
       ]);
    }
}
