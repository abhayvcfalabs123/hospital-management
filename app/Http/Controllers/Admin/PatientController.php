<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PatientInfo; 
use Session;

class PatientController extends Controller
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
        $i=1;
        if(!empty($request)){
            $patient = PatientInfo::where('name', 'LIKE', '%'. $request->search. '%')
            ->orWhere('age', 'LIKE', '%'. $request->search. '%')
            ->orWhere('gender', 'LIKE', '%'. $request->search. '%')
            ->orWhere('disease', 'LIKE', '%'. $request->search. '%')
            ->orWhere('blood_group', 'LIKE', '%'. $request->search. '%')
            ->orWhere('allergies', 'LIKE', '%'. $request->search. '%')
            ->orWhere('contact', 'LIKE', '%'. $request->search. '%')
            ->paginate(5);
        }else{
        $patient = PatientInfo::paginate(5);
        }
            
        return view('admin.patient.index',['i'=>$i,'patient'=>$patient, 'search'=>$request->search]);
    }

 /**
     * this function Store 
     * 
     * @param sting $request
     * 
     * @return 
     */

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
            if(!empty($request->patient_id)){
                return redirect()->back()->with('success','Patient Information Update successfully');

            }else{
                return redirect()->back()->with('success','Patient Information created successfully');
            }
    }
    /**
     * this function Edit 
     * 
     * @param sting $request
     * 
     * @return data
     */

        public function edit (Request $request){
        $id = $request->id;
        $data = PatientInfo::find($id);
        
        
            return response()->json([
            'status' =>200,
            'data' =>$data,
        ]);
    }
    /**
     * this function Delete 
     * 
     * @param sting $request
     * 
     * @return data
     */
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
