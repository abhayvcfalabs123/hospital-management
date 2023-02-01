<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Documents;
use Illuminate\Support\Carbon;
use App\Models\DocumentProduct;
use App\Models\DoctorInfo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerDetailController extends Controller
{
    public function index(Request $request, $docId, $month, $year){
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

        $doctor = DoctorInfo::get();
// dd($doctor);
$documentsData = DB::table('document_products')
            ->select('documents.*','document_products.vat as vat','cml_document_insurances.is_stamp_covered as insurance_stamp','cml_document_insurances.amount as insurance_amount','cml_doctor_services.percent as Doctor_percent','cml_doctor_services.amount as Doctor_amount', 'document_products.doctor_name','documents_totals.TotalToPaid','documents_totals.TotalPaid' ,DB::raw("(GROUP_CONCAT(document_products.doctor_name SEPARATOR '#_#')) as doctor_names"))
            ->join("documents", "documents.id","=","document_products.document_id")
            ->join("documents_totals", "documents.id","=","documents_totals.Document_id")
            ->join("cml_document_insurances", "documents.id","=","cml_document_insurances.document_id")
            ->join("cml_doctor_services", "document_products.service_id","=","cml_doctor_services.doctor_id")
            ->whereYear('document_products.created_at', $year)
            ->whereMonth('document_products.created_at',  $month)
            ->where('documents.document_is_delete',0)
            ->get();
            // ->paginate(10);
            // dd($documentsData);
        // foreach($documentsData as $insu){
        //     $insurncedata =  DB::table('cml_document_insurances')->where('document_id',$insu->id)->get();
        // }


        return view('admin.customerdetail.index',compact('monthTotal','documentTotalCount','documentsData','d','doctor'));
    }

    public function documentsearch(Request $request)
    {

        $id = $request->id;

        // $doctor = DocumentProduct::where('id',$id)->first();
        // $documentsData = Documents::where('id',$doctor->product_id)->where('document_create_date',$date)->get();

        $documentsData = DB::table('document_products')
        ->select('documents.*','document_products.vat as vat','cml_document_insurances.is_stamp_covered as insurance_stamp','cml_document_insurances.amount as insurance_amount','cml_doctor_services.percent as Doctor_percent','cml_doctor_services.amount as Doctor_amount', 'document_products.doctor_name','documents_totals.TotalToPaid','documents_totals.TotalPaid' ,DB::raw("(GROUP_CONCAT(document_products.doctor_name SEPARATOR '#_#')) as doctor_names"))
        ->join("documents", "documents.id","=","document_products.document_id")
        ->join("documents_totals", "documents.id","=","documents_totals.Document_id")
        ->join("cml_document_insurances", "documents.id","=","cml_document_insurances.document_id")
        ->join("cml_doctor_services", "document_products.service_id","=","cml_doctor_services.doctor_id")
        ->where('document_products.doctor_id',$id)
        ->whereYear('document_products.created_at', $request->year)
        ->whereMonth('document_products.created_at',  $request->month)
        ->where('documents.document_is_delete',0)
        ->get();


        return response()->json([
            'status'=> 200,
            'data'=>$documentsData
        ]);
    }


    public function customerSearch(Request $request)
    {
        $fiscal_code =  $request->fiscal_code;
        
        $customerData = DB::table('customers')
        ->select('customers.first_name','customers.last_name','customer_address.city','customer_address.state','customer_address.country','customers.vat_number','customers.fiscal_code','customer_address.address_line_1','customer_address.zip','customers.id as customer_id', 'customers.is_signed_privacy', 'customers.fiscal_code', 'customers.company_name')
        ->leftJoin('customer_address','customer_address.customer_id','=','customers.id')->where('customers.fiscal_code',$fiscal_code)->first();
       
        return response()->json([
            'status'=> 200,
            'data'=>$customerData
        ]);
    }
}
