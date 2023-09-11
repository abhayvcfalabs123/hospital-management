<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Documents;
use App\Models\DocumentProduct;
use App\Models\DoctorInfo;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class PaymentbyservController extends Controller
{
    public function index(Request $request, $docId, $month, $year, $date)
    {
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

        $d = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        // $doctor = DocumentProduct::get();
        $doctor = Category::all();

        $doctorId = $request->input('doc_id');
        $extDocQuery = '';
        $extProductQuery = '';
        if ($doctorId) {
            $extDocQuery = ' AND dp.service_id =' . $doctorId . '';
        }

        $fromDate = $request->input('from');
        $toDate = $request->input('to');

        if ($fromDate) {
            /*$documentsData = DB::select('SELECT 
            d.id,
            d.customer_id,
            d.stamp_amount,
            d.document_suffix,
            d.document_number, 
            d.document_create_date, 
            concat(d.customer_first_name, " ",  d.customer_last_name) as customer_name
          from 
            documents as d 
          WHERE 
             d.document_is_delete = 0 AND DATE(d.document_create_date) BETWEEN DATE(?) AND DATE(?)' . $extDocQuery, [$fromDate, $toDate]);
			 */
			$documentsData = DB::select('SELECT 
            d.id,
            d.customer_id,
            d.stamp_amount,
            d.document_suffix,
            d.document_number, 
            d.document_create_date, 
            concat(d.customer_first_name, " ",  d.customer_last_name) as customer_name,
            ROUND(dp.total, 2) as total,
            dp.doctor_name, 
            dp.service_name, 
            ROUND(dp.commision,2) as commision, 
            dp.commision_type,
            ROUND(if(dp.commision_type = 2, (dp.total*dp.commision)/100 ,dp.commision),2) as com_val
          from 
            documents as d 
            JOIN document_products as dp ON dp.document_id = d.id
          WHERE 
             d.document_is_delete = 0 AND DATE(d.document_create_date) BETWEEN DATE(?) AND DATE(?)'. $extDocQuery, [$fromDate, $toDate]); 
			 
			 
			 
        } else {
            
			/*$documentsData = DB::select('SELECT 
            d.id,
            d.customer_id,
            d.stamp_amount,
            d.document_suffix,
            d.document_number, 
            d.document_create_date, 
            concat(d.customer_first_name, " ",  d.customer_last_name) as customer_name
          from 
            documents as d 
          WHERE 
            YEAR(d.document_create_date) = ? 
            AND MONTH(d.document_create_date) = ? 
            AND DAY(d.document_create_date) = ? 
            AND d.document_is_delete = 0' . $extDocQuery, [$year, $month, $date]);*/
			
			$documentsData = DB::select('SELECT 
            d.id,
            d.customer_id,
            d.stamp_amount,
            d.document_suffix,
            d.document_number, 
            d.document_create_date, 
            concat(d.customer_first_name, " ",  d.customer_last_name) as customer_name,
            ROUND(dp.total, 2) as total,
            dp.doctor_name, 
            dp.service_name, 
            ROUND(dp.commision,2) as commision, 
            dp.commision_type,
            ROUND(if(dp.commision_type = 2, (dp.total*dp.commision)/100 ,dp.commision),2) as com_val
          from 
            documents as d 
            JOIN document_products as dp ON dp.document_id = d.id
          WHERE 
			YEAR(d.document_create_date) = ? 
            AND MONTH(d.document_create_date) = ? 
            AND DAY(d.document_create_date) = ? 
            AND d.document_is_delete = 0' . $extDocQuery, [$year, $month, $date]);				
			
			
        }




        $commisionSum = 0;
        $totalSum = 0;
        $stampSum = 0;


        $extDocTorQuery = '';
        if ($doctorId) {
            $extDocTorQuery = " AND doc_info_id = $doctorId";
        }
        foreach ($documentsData as $dt) {
            $stampSum = $stampSum + $dt->stamp_amount;
           
            $commisionSum = $commisionSum + $dt->com_val;
            $totalSum = $totalSum + $dt->total;
            
        }
	
		

        // dd($documentsData);

        return view('admin.paymentbyserv.index', compact('monthTotal', 'documentTotalCount', 'documentsData', 'd', 'doctor', 'commisionSum', 'totalSum', 'stampSum'));
    }

    public function exportXLSDataService(Request $request, $docId, $month, $year, $date)
    {
        $admin = Auth::user();
        $doctorId = $request->input('doc_id');
        $extDocQuery = '';
        $extProductQuery = '';

        $xlsDoctorName = '';
        $xlsFromDate = "$date/$month/$year";
        $xlsToDate = "$date/$month/$year";
        if ($doctorId) {
            $doctorInfo = DB::select('select * from categories WHERE id = ?', [$doctorId]);
            $xlsDoctorName = $doctorInfo[0]->name;
            //$extDocQuery = ' AND EXISTS (SELECT dp.id FROM document_products as dp WHERE d.id = dp.document_id AND dp.doc_info_id =  ' . $doctorId . ')';
            $extDocQuery = ' AND dp.service_id =' . $doctorId . '';
        }


        $fromDate = $request->input('from');
        $toDate = $request->input('to');

  if ($fromDate) {
            /*$documentsData = DB::select('SELECT 
            d.id,
            d.customer_id,
            d.stamp_amount,
            d.document_suffix,
            d.document_number, 
            d.document_create_date, 
            concat(d.customer_first_name, " ",  d.customer_last_name) as customer_name
          from 
            documents as d 
          WHERE 
             d.document_is_delete = 0 AND DATE(d.document_create_date) BETWEEN DATE(?) AND DATE(?)' . $extDocQuery, [$fromDate, $toDate]);
			 */
			$documentsData = DB::select('SELECT 
            d.id,
            d.customer_id,
            d.stamp_amount,
            d.document_suffix,
            d.document_number, 
            d.document_create_date, 
            concat(d.customer_first_name, " ",  d.customer_last_name) as customer_name,
            ROUND(dp.total, 2) as total,
            dp.doctor_name, 
            dp.service_name, 
            ROUND(dp.commision,2) as commision, 
            dp.commision_type,
            ROUND(if(dp.commision_type = 2, (dp.total*dp.commision)/100 ,dp.commision),2) as com_val
          from 
            documents as d 
            JOIN document_products as dp ON dp.document_id = d.id
          WHERE 
             d.document_is_delete = 0 AND DATE(d.document_create_date) BETWEEN DATE(?) AND DATE(?)'. $extDocQuery, [$fromDate, $toDate]); 
			 
			 
			 
        } else {
            

			
			$documentsData = DB::select('SELECT 
            d.id,
            d.customer_id,
            d.stamp_amount,
            d.document_suffix,
            d.document_number, 
            d.document_create_date, 
            concat(d.customer_first_name, " ",  d.customer_last_name) as customer_name,
            ROUND(dp.total, 2) as total,
            dp.doctor_name, 
            dp.service_name, 
            ROUND(dp.commision,2) as commision, 
            dp.commision_type,
            ROUND(if(dp.commision_type = 2, (dp.total*dp.commision)/100 ,dp.commision),2) as com_val
          from 
            documents as d 
            JOIN document_products as dp ON dp.document_id = d.id
          WHERE 
			YEAR(d.document_create_date) = ? 
            AND MONTH(d.document_create_date) = ? 
            AND DAY(d.document_create_date) = ? 
            AND d.document_is_delete = 0' . $extDocQuery, [$year, $month, $date]);				
			
			
        }



        $commisionSum = 0;
        $totalSum = 0;
        $stampSum = 0;
        $extDocTorQuery = '';
        if ($doctorId) {
            $extDocTorQuery = " AND doc_info_id = $doctorId";
        }
        foreach ($documentsData as $dt) {
            $stampSum = $stampSum + $dt->stamp_amount;
                $commisionSum = $commisionSum + $dt->com_val;
                $totalSum = $totalSum + $dt->total;
            
        }

        header("Content-Type: application/xls");
        header("Content-Disposition: attachment; filename=filename.xls");
        header("Pragma: no-cache");
        header("Expires: 0");


        $html = view('admin.paymentbyserv.xls', compact('documentsData', 'commisionSum', 'totalSum', 'stampSum', 'xlsDoctorName', 'xlsFromDate', 'xlsToDate'));
        echo $html;
    }

    public function documentsearch(Request $request)
    {
        // dd($request->id);
        $date = $request->year . '-' . $request->month . '-' . $request->day;
        $id = $request->id;
        // $doctor = DocumentProduct::where('id',$id)->first();
        // $documentsData = Documents::where('id',$doctor->product_id)->where('document_create_date',$date)->get();

        $documentsData = DB::table('document_products')
            ->select('documents.*', 'document_products.doctor_name', 'documents_totals.TotalToPaid', 'documents_totals.TotalPaid', DB::raw("(GROUP_CONCAT(document_products.doctor_name SEPARATOR '#_#')) as doctor_names"))
            ->join("documents", "documents.id", "=", "document_products.document_id")
            ->join("documents_totals", "documents.id", "=", "documents_totals.Document_id")
            ->groupBy('document_products.document_id')
            ->where('document_products.doctor_id', $request->id)
            // ->where('documents.document_create_date', $date)->where('customer_name','LIKE', '%'. $request->search. '%')
            ->where('documents.document_is_delete', 0)
            // ->paginate(5);
            ->get();

        // dd($documentsData);

        return response()->json([
            'status' => 200,
            'data' => $documentsData
        ]);
    }
}