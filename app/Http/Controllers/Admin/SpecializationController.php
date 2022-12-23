<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Specialization; 
use Session;

class SpecializationController extends Controller
{
    public function index(Request $request)
    {
        $output ="";
        $specialist = Specialization::paginate(5);
        foreach ($specialist as $key => $specialists) {
            $output.='<tr id="edit" data-id="'.$specialists->id.'">'.
            '<td><div class="d-flex align-items-center justify-content-center">'.$specialists->id.'</div></td>'.
            '<td><div class="d-flex align-items-center justify-content-center">'.$specialists->specialization.'</div></td>'.
            '<td><div class="d-flex align-items-center justify-content-center"><button type="button" class="btn btn-info specialist_delete" value="'.$specialists->id.'"   data-id="'.$specialists->id.'"><i class="fa fa-trash" style="color: white"></i></button></div></td>'.
            '</tr>';
            }
            $link = $specialist->withQueryString()->links('pagination::bootstrap-5');
            
        return view('admin.specialist.index',['output_data'=>$output, 'link'=>$link]);
    }


    public function specialistSearch(Request $request)
    {
            $output="";
            if(!empty($request->search))
            {
                
                $specialist = Specialization::where('specialization', 'LIKE', '%'. $request->search. '%')->paginate(5);
                
                foreach ($specialist as $key => $specialists) {
                    $output.='<tr id="edit" data-id="'.$specialists->id.'">'.
                    '<td><div class="d-flex align-items-center justify-content-center">'.$specialists->id.'</div></td>'.
                    '<td><div class="d-flex align-items-center justify-content-center">'.$specialists->specialization.'</div></td>'.
                    '<td><div class="d-flex align-items-center justify-content-center"><button type="button" class="btn btn-info doctor_delete" value="'.$specialists->id.'"   data-id="'.$specialists->id.'"><i class="fa fa-trash" style="color: white"></i></button></div></td>'.
                    '</tr>';
                    }
            return Response($output);
            }
            else
            {
                $specialist = Specialization::paginate(5);
                foreach ($specialist as $key => $specialists) {
                    $output.='<tr id="edit" data-id="'.$specialists->id.'">'.
                    '<td><div class="d-flex align-items-center justify-content-center">'.$specialists->id.'</div></td>'.
                    '<td><div class="d-flex align-items-center justify-content-center">'.$specialists->specialization.'</div></td>'.
                    '<td><div class="d-flex align-items-center justify-content-center"><button type="button" class="btn btn-info doctor_delete" value="'.$specialists->id.'"   data-id="'.$specialists->id.'"><i class="fa fa-trash" style="color: white"></i></button></div></td>'.
                    '</tr>';
                    }


                return Response($output);
            }
    }

    public function store(Request $request)
    {
        
        $request->validate([
            'specialization' => 'required',
        ]);
        $newUser = Specialization::updateOrCreate(['id' => $request->specialist_id],[
            'specialization' => $request->specialization,
            ]);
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
