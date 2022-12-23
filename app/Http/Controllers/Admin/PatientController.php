<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PatientInfo; 
use Session;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $output ="";
        $patient = PatientInfo::paginate(5);
        foreach ($patient as $key => $patients) {
            $output.='<tr id="edit" data-id="'.$patients->id.'">'.
            '<td><div class="d-flex align-items-center justify-content-center">'.$patients->id.'</div></td>'.
            '<td><div class="d-flex align-items-center justify-content-center">'.$patients->name.'</div></td>'.
            '<td><div class="d-flex align-items-center justify-content-center">'.$patients->age.'</div></td>'.
            '<td><div class="d-flex align-items-center justify-content-center">'.$patients->gender.'</div></td>'.
            '<td><div class="d-flex align-items-center justify-content-center">'.$patients->disease.'</div></td>'.
            '<td><div class="d-flex align-items-center justify-content-center">'.$patients->blood_group.'</div></td>'.
            '<td><div class="d-flex align-items-center justify-content-center">'.$patients->allergies.'</div></td>'.
            '<td><div class="d-flex align-items-center justify-content-center">'.$patients->contact.'</div></td>'.
            '<td><div class="d-flex align-items-center justify-content-center"><button type="button" class="btn btn-info patient_delete" value="'.$patients->id.'"   data-id="'.$patients->id.'"><i class="fa fa-trash" style="color: white"></i></button></div></td>'.
            '</tr>';
            }
            $link = $patient->withQueryString()->links('pagination::bootstrap-5');
            
        return view('admin.patient.index',['output_data'=>$output, 'link'=>$link]);
    }


    public function patientSearch(Request $request)
    {
            $output="";
            if(!empty($request->search))
            {
                
                $patient = PatientInfo::where('name', 'LIKE', '%'. $request->search. '%')
                                        ->orWhere('age', 'LIKE', '%'. $request->search. '%')
                                        ->orWhere('gender', 'LIKE', '%'. $request->search. '%')
                                        ->orWhere('disease', 'LIKE', '%'. $request->search. '%')
                                        ->orWhere('blood_group', 'LIKE', '%'. $request->search. '%')
                                        ->orWhere('allergies', 'LIKE', '%'. $request->search. '%')
                                        ->orWhere('contact', 'LIKE', '%'. $request->search. '%')
                                        ->paginate(5);
                
                foreach ($patient as $key => $patients) {
                    $output.='<tr id="edit" data-id="'.$patients->id.'">'.
                    '<td><div class="d-flex align-items-center justify-content-center">'.$patients->id.'</div></td>'.
                    '<td><div class="d-flex align-items-center justify-content-center">'.$patients->name.'</div></td>'.
                    '<td><div class="d-flex align-items-center justify-content-center">'.$patients->age.'</div></td>'.
                    '<td><div class="d-flex align-items-center justify-content-center">'.$patients->gender.'</div></td>'.
                    '<td><div class="d-flex align-items-center justify-content-center">'.$patients->disease.'</div></td>'.
                    '<td><div class="d-flex align-items-center justify-content-center">'.$patients->blood_group.'</div></td>'.
                    '<td><div class="d-flex align-items-center justify-content-center">'.$patients->allergies.'</div></td>'.
                    '<td><div class="d-flex align-items-center justify-content-center">'.$patients->contact.'</div></td>'.
                    '<td><div class="d-flex align-items-center justify-content-center"><button type="button" class="btn btn-info doctor_delete" value="'.$patients->id.'"   data-id="'.$patients->id.'"><i class="fa fa-trash" style="color: white"></i></button></div></td>'.
                    '</tr>';
                    }
            return Response($output);
            }
            else
            {
                $patient = PatientInfo::paginate(5);
                foreach ($patient as $key => $patients) {
                    $output.='<tr id="edit" data-id="'.$patients->id.'">'.
                    '<td><div class="d-flex align-items-center justify-content-center">'.$patients->id.'</div></td>'.
                    '<td><div class="d-flex align-items-center justify-content-center">'.$patients->name.'</div></td>'.
                    '<td><div class="d-flex align-items-center justify-content-center">'.$patients->age.'</div></td>'.
                    '<td><div class="d-flex align-items-center justify-content-center">'.$patients->gender.'</div></td>'.
                    '<td><div class="d-flex align-items-center justify-content-center">'.$patients->disease.'</div></td>'.
                    '<td><div class="d-flex align-items-center justify-content-center">'.$patients->blood_group.'</div></td>'.
                    '<td><div class="d-flex align-items-center justify-content-center">'.$patients->allergies.'</div></td>'.
                    '<td><div class="d-flex align-items-center justify-content-center">'.$patients->contact.'</div></td>'.
                    '<td><div class="d-flex align-items-center justify-content-center"><button type="button" class="btn btn-info patient_delete" value="'.$patients->id.'"   data-id="'.$patients->id.'"><i class="fa fa-trash" style="color: white"></i></button></div></td>'.
                    '</tr>';
                    }


                return Response($output);
            }
        }

    public function store(Request $request)
    {
        
        $request->validate([
            'name' => 'required',
            'age' => 'required|numeric',
            'gender' => 'required',
            'disease' => 'required',
            'blood_group' => 'required',
            'allergies' => 'required',
            'contact' => 'required|min:10',
        ]);
        
        $newUser = PatientInfo::updateOrCreate(['id' => $request->patient_id],[
            'name' => $request->name,
            'age' => $request->age,
            'gender' => $request->gender,
            'disease' => $request->disease,
            'blood_group' => $request->blood_group,
            'allergies' => $request->allergies,
            'contact' => $request->contact,
            ]);
            Session::flash('message', 'Patient Information created successfully');
        return redirect()->back()->with('success','Patient Information created successfully');
    }

        public function edit (Request $request){
        $id = $request->id;
        $data = PatientInfo::find($id);
        
        
            return response()->json([
            'status' =>200,
            'data' =>$data,
        ]);
    }
    public function delete(Request $request)
    {
        $id = $request->id;
        $patient = PatientInfo::find($id);
        $request->session()->flash('success', "Patient Deleted successfully");
        $patient->delete();
        return response()->json([
            'status' => 200,
            'id'=> $id
        ]);

    }

}
