<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DoctorInfo;
use App\Models\Specialization;


class DoctorController extends Controller
{
    public function doctor()
    {

        $output="";


        $all_specialization = Specialization::all();
        $all_doctor = DoctorInfo::join('specializations', 'specializations.id', '=', 'doctor_info.specialization_id')
        ->select(['doctor_info.*', 'specializations.specialization'])->paginate(10);


        foreach ($all_doctor as $key => $doctor_info) {
        $output.='<tr id="edit" data-id="'.$doctor_info->id.'">'.
        '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->id.'</div></td>'.
        '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->first_name.'</div></td>'.
        '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->last_name.'</div></td>'.
        '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->email.'</div></td>'.
        '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->specialization.'</div></td>'.
        '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->mobile_no.'</div></td>'.
        '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->license_no.'</div></td>'.
        '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->gender.'</div></td>'.
        '<td> <div class="d-flex align-items-center justify-content-center"><button type="button" class="btn btn-info doctor_delete" value="'.$doctor_info->id.'"   data-id="'.$doctor_info->id.'"><i class="fa fa-trash" style="color: white"></i></button></div></td>'.
        '</tr>';

        }
       $link = $all_doctor->withQueryString()->links('pagination::bootstrap-5');

        return view('admin.doctor.index',['output_data'=>$output, 'all_specialization'=>$all_specialization, 'link'=>$link]);

    }

    public function doctorSearch(Request $request)
    {

        // dd($request->search);
            $output="";
            if(!empty($request->search))
            {
            $all_specialization = Specialization::all();
            $all_doctor = DoctorInfo::join('specializations', 'specializations.id', '=', 'doctor_info.specialization_id')
                          ->where('first_name', 'LIKE', '%'. $request->search. '%')->orWhere('last_name', 'LIKE', '%'. $request->search. '%')
                          ->orWhere('email', 'LIKE', '%'. $request->search. '%')
                          ->select(['doctor_info.*', 'specializations.specialization'])->paginate(10);


            foreach ($all_doctor as $key => $doctor_info) {
            $output.='<tr id="edit" data-id="'.$doctor_info->id.'">'.
            '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->id.'</div></td>'.
            '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->first_name.'</div></td>'.
            '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->last_name.'</div></td>'.
            '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->email.'</div></td>'.
            '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->specialization.'</div></td>'.
            '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->mobile_no.'</div></td>'.
            '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->license_no.'</div></td>'.
            '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->gender.'</div></td>'.
            '<td> <div class="d-flex align-items-center justify-content-center"><button type="button" class="btn btn-info doctor_delete" value="'.$doctor_info->id.'"   data-id="'.$doctor_info->id.'"><i class="fa fa-trash" style="color: white"></i></button></div></td>'.

            '</tr>';
            }


            return Response($output);
            }
            else
            {
                $all_specialization = Specialization::all();
                $all_doctor = DoctorInfo::join('specializations', 'specializations.id', '=', 'doctor_info.specialization_id')

                ->select(['doctor_info.*', 'specializations.specialization'])->paginate(10);


                foreach ($all_doctor as $key => $doctor_info) {
                $output.='<tr id="edit" data-id="'.$doctor_info->id.'">'.
                '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->id.'</div></td>'.
                '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->first_name.'</div></td>'.
                '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->last_name.'</div></td>'.
                '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->email.'</div></td>'.
                '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->specialization.'</div></td>'.
                '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->mobile_no.'</div></td>'.
                '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->license_no.'</div></td>'.
                '<td> <div class="d-flex align-items-center justify-content-center">'.$doctor_info->gender.'</div></td>'.
                '<td> <div class="d-flex align-items-center justify-content-center"><button type="button" class="btn btn-info doctor_delete" value="'.$doctor_info->id.'"   data-id="'.$doctor_info->id.'"><i class="fa fa-trash" style="color: white"></i></button></div></td>'.

                '</tr>';
                }


                return Response($output);
            }



               }

    public function store(Request $request)
    {

        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required',
            'mobile_no' => 'required|numeric|min:10',
            'gender' => 'required',
            'license_no' => 'required',
            'specialization' => 'required'

        ]);
        // dd($request->all());
        $newUser = DoctorInfo::updateOrCreate(['id' => $request->doctor_id],[
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'gender' => $request->gender,
            'email' => $request->email,
            'mobile_no' => $request->mobile_no,
            'license_no' => $request->license_no,
            'specialization_id' => $request->specialization,
            ]);

        return redirect()->back()->with('success','Doctor Information created successfully');
    }

    public function edit (Request $request){
        $id = $request->id;
        $data = DoctorInfo::find($id);


        return response()->json([
           'status' =>200,
           'data' =>$data,
       ]);
   }

   public function delete(Request $request)
   {

     $id = $request->id;
       $doctor = DoctorInfo::find($id);
       $request->session()->flash('success', "Doctor Information Deleted successfully");
      $doctor->delete();
      return response()->json([
        'status' => 200,
         'id'=> $id
      ]);

    //   return redirect()->back()->with('success','Doctor Information Deleted successfully');
   }

}
