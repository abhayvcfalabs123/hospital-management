<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subspecialist; 
use Session;

class SubspecialistController extends Controller
{
    public function index(Request $request)
    {
        $output ="";
        $subspecialist = Subspecialist::paginate(5);
        foreach ($subspecialist as $key => $subspecialists) {
            $output.='<tr id="edit" data-id="'.$subspecialists->id.'">'.
            '<td><div class="d-flex align-items-center justify-content-center">'.$subspecialists->id.'</div></td>'.
            '<td><div class="d-flex align-items-center justify-content-center">'.$subspecialists->specialization.'</div></td>'.
            '<td><div class="d-flex align-items-center justify-content-center">'.$subspecialists->sub_specialization.'</div></td>'.
            '<td><div class="d-flex align-items-center justify-content-center"><button type="button" class="btn btn-info specialist_delete" value="'.$subspecialists->id.'"   data-id="'.$subspecialists->id.'"><i class="fa fa-trash" style="color: white"></i></button></div></td>'.
            '</tr>';
            }
            $link = $specialist->withQueryString()->links('pagination::bootstrap-5');
            
        return view('admin.subspecialist.index',['output_data'=>$output, 'link'=>$link]);
    }
}
