<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category; 
use Session, Auth;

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
            $specialist = Category::where('is_deleted','0')->where('name', 'LIKE', '%'. $request->search. '%')
            ->paginate(5);
        }else{
        $specialist = Category::where('is_deleted','0')->paginate(5);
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
        $admin = Auth::user();
        $request->validate([
            'specialization' => 'required',
        ]);
        if(!empty($request->specialist_id)){
            Category::where('id', $request->specialist_id)
            ->update([
                'name' => $request->specialization
             ]);
        }else{
            $user= new Category();
            $user->name= $request->specialization;
            $user->user_id= $admin->user_type;
            $user->company_id= $admin->last_selected_company;
            $user->save();
        }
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
        $data = Category::find($id);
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
        $specialization = Category::find($id);
        $request->session()->flash('success', "Specialization Deleted successfully");
        $specialization->update(array('is_deleted' => '1'));
        return response()->json([
        'status' => 200,
        'id'=> $id
        ]);

    }
}
