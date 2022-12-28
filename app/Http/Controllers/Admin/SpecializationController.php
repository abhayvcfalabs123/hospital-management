<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Specialization;
use Session;

class SpecializationController extends Controller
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
            $specialist = Specialization::where('specialization', 'LIKE', '%'. $request->search. '%')
            ->paginate(5);
        }else{
        $specialist = Specialization::paginate(5);
        }


        return view('admin.specialist.index',['i'=>$i,'specialist'=>$specialist, 'search'=>$request->search]);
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
        // unique:doctor_info,email,NULL,id,deleted_at,NULL'
        $request->validate([
            'specialization' => 'required|unique:specializations,specialization,NULL,id,deleted_at,NULL',
        ]);
        $newUser = Specialization::updateOrCreate(['id' => $request->specialist_id],[
            'specialization' => $request->specialization,
            ]);
        Session::flash('message', 'specialization created successfully');
        if(!empty($request->specialist_id)){
            return redirect()->back()->with('success','specialization Update successfully');
        }else{
        return redirect()->back()->with('success','specialization created successfully');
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
        $data = Specialization::find($id);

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
        $specialization = Specialization::find($id);
        $request->session()->flash('success', "Specialization Deleted successfully");
        $specialization->delete();
        return response()->json([
        'status' => 200,
        'id'=> $id
        ]);

    }
}
