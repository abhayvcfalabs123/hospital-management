<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subspecialist; 
use App\Models\Category; 
use App\Models\Specialization; 
use Session, Auth;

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
        $all_specialization = Category::where('parent_id', null)->where('is_deleted','0')->get();
      
            $subspecialist =Category::with('children')
            ->where('is_deleted','0')
            ->whereNull('parent_id')
            ->orderBy('name', 'asc')
            ->get();
            
        
   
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
        // dd($request->all());
        $admin = Auth::user();
        $spe = Category::where('parent_id','!=',$request->specialization_id)->where('id',$request->sub_specialist_id)->first();
        $request->validate([
            // 'specialization_id' => 'required',
            'sub_specialization' => 'required',
        ],
        [
            'sub_specialization.required' =>  __('messages.The_specialization_field_is_required'),
        ],
    );
        if(!empty($spe)){
            Category::where('id', $request->sub_specialist_id)
            ->update([
                'parent_id' => $request->specialization_id
            ]);
            return redirect()->back()->with('success',__('messages.ds_update'));
        }else{
        if(!empty($request->sub_specialist_id)){
            $speci = Category::whereNull('parent_id')->where('id',$request->sub_specialist_id)->first();
            
            Category::where('id', $request->sub_specialist_id)
            ->update([
                'name' => $request->sub_specialization
            ]);
            if(!empty($speci)){
                return redirect()->back()->with('success',__('messages.sp_update'));
            }else{
                return redirect()->back()->with('success',__('messages.ds_update'));
            }
        }elseif(!empty($request->specialization_id)){
            $user= new Category();
            $user->name= $request->sub_specialization;
            $user->parent_id= $request->specialization_id;
            $user->user_id= $admin->user_type;
            $user->company_id= $admin->last_selected_company;
            $user->save();
            return redirect()->back()->with('success', __('messages.ds_create'));
        }else{
            $user= new Category();
            $user->name= $request->sub_specialization;
            $user->user_id= $admin->user_type;
            $user->company_id= $admin->last_selected_company;
            $user->save();
            return redirect()->back()->with('success', __('messages.sp_create'));
        }
        
    }
    }


    public function edit (Request $request){
        $id = $request->id;
       
         $data = Category::find($id);
        // $data =Category::with('children')
        //     ->whereNull('parent_id')
        //     ->first();
        return response()->json([
            'status' =>200,
            'data' =>$data,
        ]);
    }

    public function delete(Request $request)
    {
        $id = $request->id;
        
        $subspecialist = Category::find($id);
        $doctorservice = Category::where('parent_id',$id)->update(['is_deleted'=>'1']);
        $request->session()->flash('success',__('messages.sp_delete'));
        $subspecialist->update(['is_deleted'=>'1']);
        return response()->json([
        'status' => 200,
        'id'=> $id
        ]);

    }
}
