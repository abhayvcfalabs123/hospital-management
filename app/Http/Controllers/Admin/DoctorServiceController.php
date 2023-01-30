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
        $all_services_sub = Category::select('categories.name','categories.id')->get();
        if(!empty($request->search)){

            $doctor_service = DB::table('cml_doctor_services')
            ->join('doctor_info', 'doctor_info.id', '=', 'cml_doctor_services.doctor_id')
            ->join('categories', 'categories.id', '=', 'cml_doctor_services.sub_specialization')
            ->where(function($query) use ($request){
                $query->where('doctor_info.first_name','LIKE', '%'. $request->search. '%')
                ->orWhere('doctor_info.last_name','LIKE', '%'. $request->search. '%')
                ->orWhere('categories.name','LIKE', '%'. $request->search. '%')
                ->orWhere('cml_doctor_services.amount','LIKE', '%'. $request->search. '%')
                ->orWhere('cml_doctor_services.percent','LIKE', '%'. $request->search. '%');
            })
            ->wherenull('cml_doctor_services.deleted_at')
            ->select(DB::raw("CONCAT( '€ ',FORMAT(cml_doctor_services.amount, 2) ) as amount"),
			DB::raw("CONCAT(FORMAT(cml_doctor_services.percent, 2),
             CASE 
                WHEN cml_doctor_services.commision_type = 1 THEN ' €'
                WHEN cml_doctor_services.commision_type = 2 THEN ' %'
                ELSE ''
             END) as percent"),
			'cml_doctor_services.id'
			,'doctor_info.first_name'   ,'doctor_info.last_name','categories.name')
            ->paginate(30);

        }else{

            /*$doctor_service = DB::table('cml_doctor_services')
            ->join('doctor_info', 'doctor_info.id', '=', 'cml_doctor_services.doctor_id')
            ->join('categories', 'categories.id', '=', 'cml_doctor_services.sub_specialization')
            ->wherenull('cml_doctor_services.deleted_at')
            ->select("cml_doctor_services.amount as amount",'cml_doctor_services.percent','cml_doctor_services.id', 'doctor_info.first_name','doctor_info.last_name','categories.name')
            ->paginate(30);*/
			
			  $doctor_service = DB::table('cml_doctor_services')
            ->join('doctor_info', 'doctor_info.id', '=', 'cml_doctor_services.doctor_id')
            ->join('categories', 'categories.id', '=', 'cml_doctor_services.sub_specialization')
            ->wherenull('cml_doctor_services.deleted_at')
            ->select(
			DB::raw("CONCAT( '€ ',FORMAT(cml_doctor_services.amount, 2) ) as amount"),
			DB::raw("CONCAT(FORMAT(cml_doctor_services.percent, 2),
             CASE 
                WHEN cml_doctor_services.commision_type = 1 THEN ' €'
                WHEN cml_doctor_services.commision_type = 2 THEN ' %'
                ELSE ''
             END) as percent"),
			'cml_doctor_services.id', 'doctor_info.first_name','doctor_info.last_name','categories.name')
            ->paginate(30);

        }

// dd($doctor_service);
        return view('admin.doctor-service.doctor_service',['i'=> $i,'all_doctor'=>$all_doctor, 'doctor_service'=>$doctor_service,'all_services_sub'=>$all_services_sub, 'search'=>$request->search]);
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

        $doctor_services_sub = Category::select('categories.name','categories.id')->leftJoin('cml_doctor_services','cml_doctor_services.sub_specialization','=','categories.id')->where('cml_doctor_services.doctor_id',$request->id)->get();

        $doctor_services_sub = Category::select('categories.name','categories.id')->leftJoin('doctor_info','doctor_info.specialization_id','=','categories.parent_id')->where('doctor_info.id',$request->id)->get();


        // dd($doctor_services_sub);
        // $doctor = DoctorInfo::where('id', $request->id)->first();
        // $doctor_services = Category::where('id', $doctor->specialization_id)
        // ->first();
        // $doctor_services_sub = Category::where('parent_id', $doctor_services->id)
        // ->get();

       return response()->json([
        'status' => 200,
        'data' => $doctor_services_sub
       ]);
    }

    /**
     * this function Add doctor services
     *
     * @param sting $request
     *
     * @return @json
     */

    public function addDoctorService(Request $request)
     {
//  dd($request->all());
       $request->validate([
        'doctor' => 'required',
        'doctor_service' => 'required',
        'amount'=>'required|numeric',
        'percent' => 'required|numeric',
        'commision_type' => 'required',
       ],
       [
        'doctor.required' =>  __('messages.The_doctor_field_is_required'),
        'doctor_service.required' =>  __('messages.The_doctor_service_field_is_required'),
        'amount.required' =>  __('messages.The_amount_field_is_required'),
        'amount.numeric' => __('messages.The_amount_field_must_be_numeric'),
        'percent.required' =>  __('messages.The_percent_field_is_required'),
        'percent.numeric' => __('messages.The_percent_field_must_be_numeric'),
        'commision_type.required' =>  __('messages.The_commision_type_field_is_required'),
    ],
);
    if($request->doctor_id == null)
    {
        $all_service = DoctorService::where('doctor_id' , $request->doctor)->where('sub_specialization', $request->doctor_service)
        ->first();

        if($all_service == null){
            DoctorService::create([
            'doctor_id' => $request->doctor,
            'sub_specialization' => $request->doctor_service,
            'amount' => $request->amount,
            'percent' => $request->percent,
            'commision_type' => $request->commision_type,
            ]);
            return redirect()->back()->with('success', __ ('messages.Doctor_service_create'));

        }
        return redirect()->back()->with('exist', __ ('messages.Doctor_service_exist'));

    }


        $doctor_service = DoctorService::updateOrCreate(['id' => $request->doctor_id],[
            'doctor_id' => $request->doctor,
            'sub_specialization' => $request->doctor_service,
            'amount' => $request->amount,
            'percent' => $request->percent,

            ]);
            if(!empty($request->doctor_id)){
                return redirect()->back()->with('success',__ ('messages.Doctor_service_update'));

            }else{
                return redirect()->back()->with('success',__ ('messages.Doctor_service_create'));
            }

    }

    /**
     * this function Delete doctor services
     *
     * @param sting $request id
     *
     * @return @json
     */

    public function delete(Request $request)
    {
        $id = $request->id;

        $doctor_service = DoctorService::find($request->id);
        $doctor_service->delete();
        $request->session()->flash('success',__ ('messages.Doctor_service_Deleted'));
        return response()->json([
            'status' => 200,
            'id'=> $id
        ]);

    }

    /**
     * this function Edit doctor services
     *
     * @param sting $request id
     *
     * @return @json
     */

    public function edit (Request $request){
        $id = $request->id;
        $doctor_service = DB::table('cml_doctor_services')
        ->join('doctor_info', 'doctor_info.id', '=', 'cml_doctor_services.doctor_id')
        ->join('categories', 'categories.id', '=', 'cml_doctor_services.sub_specialization')
        ->where('cml_doctor_services.id',$request->id)
        ->wherenull('cml_doctor_services.deleted_at')
        ->select('cml_doctor_services.*', 'doctor_info.first_name','doctor_info.last_name','categories.name','categories.id as categories_id')
        ->first();
        // dd($doctor_service);
          return response()->json([
            'status' =>200,
            'data' => $doctor_service
        ]);
        }

}
