<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Documents;
use App\Models\DocumentProduct;
 


class PaymentController extends Controller
{
    public function index(Request $request, $docId, $month, $year, $date){
   
        $monthTotal = array(
            1 => array(
                "total_to_paid" => 0,
                "total_paid" => 0,
                "total_to_paid_per" => 0,
                "total_paid_per" => 0,
                "m" => 1
            ),
            2 => array(
                "total_to_paid" => 0,
                "total_paid" => 0,
                "total_to_paid_per" => 0,
                "total_paid_per" => 0,
                "m" => 2
            ),
            3 => array(
                "total_to_paid" => 0,
                "total_paid" => 0,
                "total_to_paid_per" => 0,
                "total_paid_per" => 0,
                "m" => 3
            ),
            4 => array(
                "total_to_paid" => 0,
                "total_paid" => 0,
                "total_to_paid_per" => 0,
                "total_paid_per" => 0,
                "m" => 4
            ),
            5 => array(
                "total_to_paid" => 0,
                "total_paid" => 0,
                "total_to_paid_per" => 0,
                "total_paid_per" => 0,
                "m" => 5
            ),
            6 => array(
                "total_to_paid" => 0,
                "total_paid" => 0,
                "total_to_paid_per" => 0,
                "total_paid_per" => 0,
                "m" => 6
            ),
            7 => array(
                "total_to_paid" => 0,
                "total_paid" => 0,
                "total_to_paid_per" => 0,
                "total_paid_per" => 0,
                "m" => 7
            ),
            8 => array(
                "total_to_paid" => 0,
                "total_paid" => 0,
                "total_to_paid_per" => 0,
                "total_paid_per" => 0,
                "m" => 8
            ),
            9 => array(
                "total_to_paid" => 0,
                "total_paid" => 0,
                "total_to_paid_per" => 0,
                "total_paid_per" => 0,
                "m" => 9
            ),
            10 => array(
                "total_to_paid" => 0,
                "total_paid" => 0,
                "total_to_paid_per" => 0,
                "total_paid_per" => 0,
                "m" => 10
            ),
            11 => array(
                "total_to_paid" => 0,
                "total_paid" => 0,
                "total_to_paid_per" => 0,
                "total_paid_per" => 0,
                "m" => 11
            ),
            12 => array(
                "total_to_paid" => 0,
                "total_paid" => 0,
                "total_to_paid_per" => 0,
                "total_paid_per" => 0,
                "m" => 12
            )

        );
        
        $d=cal_days_in_month(CAL_GREGORIAN,$month,$year);
        $doctor = DocumentProduct::get();
       
        if(!empty($request->search)){
        $documentsData = Documents::where('document_create_date', $year.'-'.$month.'-'.$date)->where('customer_name','LIKE', '%'. $request->search. '%')->paginate(5);
        }else{
            $documentsData = Documents::where('document_create_date', $year.'-'.$month.'-'.$date)->paginate(5);
        }

     
        return view('admin.payment.index',compact('monthTotal','documentsData','d','doctor'));
    }

    public function documentsearch(Request $request)
    {
        $date = $request->year.'-'.$request->month.'-'.$request->day;
        $id = $request->id;
        $doctor = DocumentProduct::where('id',$id)->first();
        $documentsData = Documents::where('id',$doctor->product_id)->where('document_create_date',$date)->get();
        return response()->json([
            'status'=> 200,
            'data'=>$documentsData
        ]);
    }
}
