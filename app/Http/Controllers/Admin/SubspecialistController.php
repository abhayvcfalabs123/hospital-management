<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subspecialist; 
use App\Models\Specialization; 
use Session;

class SubspecialistController extends Controller
{

       /**
     * this function return 
     * 
     * @param sting $search
     * 
     * @return result
     */
    public function index(Request $request)
    {
        $i=1;
        $all_specialization = Specialization::all();
        if(!empty($request)){
            $subspecialist = Subspecialist::with('specialization')->
            where('sub_specialization', 'LIKE', '%'. $request->search. '%')
            ->paginate(5);
        }else{
            $subspecialist = Subspecialist::with('specialization')->paginate(5);
        }
   
        return view('admin.subspecialist.index',['i'=>$i,'subspecialist'=>$subspecialist ,'all_specialization'=>$all_specialization, 'search'=>$request->search]);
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
            'specialization_id' => 'required',
            'sub_specialization' => 'required',
        ]);
        $newUser = Subspecialist::updateOrCreate(['id' => $request->sub_specialist_id],[
            'specialization_id' => $request->specialization_id,
            'sub_specialization' => $request->sub_specialization,
            ]);
        // Session::flash('message', 'Sub Specialization created successfully'); 
        return redirect()->back()->with('success','Sub Specialization created successfully');
    }

    public function edit (Request $request){
        $id = $request->id;
       
        $data = Subspecialist::find($id);
        
        return response()->json([
            'status' =>200,
            'data' =>$data,
        ]);
    }

    public function delete(Request $request)
    {
        $id = $request->id;
        
        $subspecialist = Subspecialist::find($id);
        $request->session()->flash('success', "Sub Specialization Deleted successfully");
        $subspecialist->delete();
        return response()->json([
        'status' => 200,
        'id'=> $id
        ]);

    }
}
