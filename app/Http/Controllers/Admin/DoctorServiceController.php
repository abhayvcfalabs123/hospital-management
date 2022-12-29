<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DoctorInfo;
use App\Models\Category;
use App\Models\DoctorService;
use DB;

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
        $i = 1;
        $all_doctor = DoctorInfo::all();

        $doctor_service = DB::table('cml_doctor_services')
        ->join('doctor_info', 'doctor_info.id', '=', 'cml_doctor_services.doctor_id')
        ->join('categories', 'categories.id', '=', 'cml_doctor_services.sub_specialization')
        ->wherenull('cml_doctor_services.deleted_at')
        ->select('cml_doctor_services.*', 'doctor_info.first_name','doctor_info.last_name','categories.name')
        ->paginate(10);
// dd($doctor_service);
        return view('admin.doctor-service.doctor_service',['i'=> $i,'all_doctor'=>$all_doctor, 'doctor_service'=>$doctor_service]);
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

    public function addDoctorService(Request $request)
    {
//   dd($request->all());
        $request->validate([
            'doctor' => 'required',
            'doctor_service' => 'required',
            'amount'=>'required|numeric',
            'percent' => 'required|numeric',


        ]);

        //  dd($request->all());
        $doctor_service = DoctorService::updateOrCreate(['id' => $request->doctor_id],[
            'doctor_id' => $request->doctor,
            'sub_specialization' => $request->doctor_service,
            'amount' => $request->amount,
            'percent' => $request->percent,

            ]);
            if(!empty($request->doctor_id)){
                return redirect()->back()->with('success','Doctor Service Update successfully');

            }else{
                return redirect()->back()->with('success','Doctor Service created successfully');
            }

    }
    public function delete(Request $request)
    {
        $id = $request->id;

        $doctor_service = DoctorService::find($request->id);
        $doctor_service->delete();
        $request->session()->flash('success', "Doctor Service Deleted successfully");
        return response()->json([
            'status' => 200,
            'id'=> $id
        ]);

    }

    public function edit (Request $request){
        $id = $request->id;
        $doctor_service = DB::table('cml_doctor_services')
        ->join('doctor_info', 'doctor_info.id', '=', 'cml_doctor_services.doctor_id')
        ->join('categories', 'categories.id', '=', 'cml_doctor_services.sub_specialization')
        ->where('cml_doctor_services.id',$request->id)
        ->wherenull('cml_doctor_services.deleted_at')
        ->select('cml_doctor_services.*', 'doctor_info.first_name','doctor_info.last_name','categories.name','categories.id as categories_id')
        ->first();
          return response()->json([
            'status' =>200,
            'data' => $doctor_service
        ]);
        }

}
