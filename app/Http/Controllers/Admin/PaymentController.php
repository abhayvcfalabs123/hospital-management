<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Documents;
use App\Models\DocumentProduct;
use App\Models\DoctorInfo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class PaymentController extends Controller
{
    public function index(Request $request, $docId, $month, $year, $date){
        $admin = Auth::user();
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

        $documentTotalByMonth = DB::select('SELECT
        SUM(dt.TotalToPaid-dt.TotalPaid) as total_to_paid,
        SUM(dt.TotalPaid) as total_paid,
        MONTH(d.document_create_date) as m,
        SUM((dt.TotalToPaid/(dt.TotalToPaid+dt.TotalPaid))*100) as total_to_paid_per,
        SUM((dt.TotalPaid/(dt.TotalToPaid+dt.TotalPaid))*100) as total_paid_per


      FROM documents as d
      left JOIN documents_totals as dt
      ON dt.Document_id = d.id
      WHERE
      d.company_id = ' . $admin->last_selected_company . '
      AND d.document_type = ' . $docId . '

      AND YEAr(d.document_create_date) = ' . $year . '
      AND d.document_is_delete = 0
      GROUP BY MONTH(d.document_create_date)
      ');


          foreach ($documentTotalByMonth as $d) {
              $monthTotal[$d->m] = (array) $d;
          }




          $documentTotalCount = DB::select('SELECT
          COUNT(d.id) as total
        FROM documents as d

        WHERE
        d.company_id = ' . $admin->last_selected_company . '
        AND d.document_type = ' . $docId . '
        AND MONTH(d.document_create_date) = ' . $month . '
        AND YEAr(d.document_create_date) = ' . $year . '
        AND d.document_is_delete = 0

        ');

        $d=cal_days_in_month(CAL_GREGORIAN,$month,$year);
        // $doctor = DocumentProduct::get();
        $doctor = DoctorInfo::all();

        if(!empty($request->search)){

            $documentsData = DB::table('document_products')
            ->select('documents.*', 'document_products.doctor_name','documents_totals.TotalToPaid','documents_totals.TotalPaid' ,DB::raw("(GROUP_CONCAT(document_products.doctor_name SEPARATOR '#_#')) as doctor_names"))
            ->join("documents", "documents.id","=","document_products.document_id")
            ->join("documents_totals", "documents.id","=","documents_totals.Document_id")
            ->groupBy('document_products.document_id')
            ->where('documents.document_create_date', $year.'-'.$month.'-'.$date)->where('customer_name','LIKE', '%'. $request->search. '%')
            ->where('documents.document_is_delete',0)
            ->paginate(5);

            // $documentsData = DB::table('documents')
            // ->join('document_products', 'documents.id', '=', 'document_products.document_id')
            // ->join('documents_totals', 'documents.id', '=', 'documents_totals.Document_id')
            // ->where('document_create_date', $year.'-'.$month.'-'.$date)->where('customer_name','LIKE', '%'. $request->search. '%')
            // ->select('documents.*', 'document_products.doctor_name','documents_totals.TotalToPaid','documents_totals.TotalPaid')
            // ->get();
        // $documentsData = Documents::where('document_create_date', $year.'-'.$month.'-'.$date)->where('customer_name','LIKE', '%'. $request->search. '%')
        // ->paginate(5);
        // ->get();
        // dd($documentsData);
        }else{

            $documentsData = DB::table('document_products')
            ->select('documents.*', 'document_products.doctor_name','documents_totals.TotalToPaid','documents_totals.TotalPaid' ,DB::raw("(GROUP_CONCAT(document_products.doctor_name SEPARATOR '#_#')) as doctor_names"))
            ->join("documents", "documents.id","=","document_products.document_id")
            ->join("documents_totals", "documents.id","=","documents_totals.Document_id")
            ->groupBy('document_products.document_id')
            ->where('documents.document_create_date', $year.'-'.$month.'-'.$date)
            ->where('documents.document_is_delete',0)
            ->paginate(5);

            // $documentsData = DB::table('documents')
            // ->join('document_products', 'documents.id', '=', 'document_products.document_id')
            // ->join('documents_totals', 'documents.id', '=', 'documents_totals.Document_id')
            // ->where('document_create_date', $year.'-'.$month.'-'.$date)
            // ->select('documents.*', 'document_products.doctor_name','documents_totals.TotalToPaid','documents_totals.TotalPaid')
            // // ->get();
            // // $documentsData = Documents::where('document_create_date', $year.'-'.$month.'-'.$date)
            // ->paginate(5);
            // ->get();
            // dd($documentsData);
        }


        return view('admin.payment.index',compact('monthTotal','documentTotalCount','documentsData','d','doctor'));
    }

    public function documentsearch(Request $request)
    {
        // dd($request->id);
        $date = $request->year.'-'.$request->month.'-'.$request->day;
        $id = $request->id;
        // $doctor = DocumentProduct::where('id',$id)->first();
        // $documentsData = Documents::where('id',$doctor->product_id)->where('document_create_date',$date)->get();

        $documentsData = DB::table('document_products')
            ->select('documents.*', 'document_products.doctor_name','documents_totals.TotalToPaid','documents_totals.TotalPaid' ,DB::raw("(GROUP_CONCAT(document_products.doctor_name SEPARATOR '#_#')) as doctor_names"))
            ->join("documents", "documents.id","=","document_products.document_id")
            ->join("documents_totals", "documents.id","=","documents_totals.Document_id")
            ->groupBy('document_products.document_id')
            ->where('document_products.doctor_id',$request->id)
            // ->where('documents.document_create_date', $date)->where('customer_name','LIKE', '%'. $request->search. '%')
            ->where('documents.document_is_delete',0)
            // ->paginate(5);
            ->get();

            // dd($documentsData);

        return response()->json([
            'status'=> 200,
            'data'=>$documentsData
        ]);
    }
}
