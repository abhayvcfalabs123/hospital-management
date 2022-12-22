<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Specialization; 
use Session;

class SpecializationController extends Controller
{
    public function index()
    {
        $specialist = Specialization::all();

        return view('admin.specialist.index',compact('specialist'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'specialization' => 'required',
        ]);
        $newUser = Specialization::updateOrCreate(['id' => $request->specialist_id],[
            'specialization' => $request->specialization,
            ]);
        // Specialization::create($request->post());
        Session::flash('message', 'specialization created successfully'); 
        return redirect()->back()->with('success','specialization created successfully');
    }

    public function edit (Request $request){
        $id = $request->id;
        $data = Specialization::find($id);
        
        return response()->json([
           'status' =>200,
           'data' =>$data,
       ]);
   }
   public function update(Request $request)
   {
       $request->validate([
           'specialization' => 'required',
       ]);
       $specialization = Specialization::where('id', $request->specialist_id)
       ->update(['specialization' => $request->specialization]);
       return redirect()->back()->with('success','specialization Has Been updated successfully');
   }

    public function delete($id)
    {
        Specialization::find($id)->delete();
        return redirect()->back()->with('success','specialization Has Been Delete successfully');
    }
}
