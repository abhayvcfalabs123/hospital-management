<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\DoctorInfo;
use App\Models\DocumentType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DocumentController extends Controller
{
    public function index(Request $request, $docId, $month, $year, $page)
    {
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
        $page = ($page - 1) * 30;
        $admin = Auth::user();
        $companyData = Company::select('last_type_of_document_loaded_id')->where('id', $admin->last_selected_company)->first();
        $documentTypes = DocumentType::get();
        $documentsData = DB::select('SELECT 
        d.id, 
        d.customer_id, 
        d.customer_name,
        d.document_number, 
        d.document_suffix,
        d.document_create_date,
        dt.*
      FROM documents as d
      INNER JOIN documents_totals as dt 
      ON dt.Document_id = d.id
      WHERE 
      d.company_id = ' . $admin->last_selected_company . '
      AND d.document_type = ' . $docId . '
      AND MONTH(d.document_create_date) = ' . $month . '
      AND YEAr(d.document_create_date) = ' . $year . '
      LIMIT ' . $page . ', 30
      ');

        $documentTotalByMonth = DB::select('SELECT 
      SUM(dt.TotalToPaid-dt.TotalPaid) as total_to_paid,
      SUM(dt.TotalPaid) as total_paid,
      MONTH(d.document_create_date) as m,
      SUM((dt.TotalToPaid/(dt.TotalToPaid+dt.TotalPaid))*100) as total_to_paid_per,
      SUM((dt.TotalPaid/(dt.TotalToPaid+dt.TotalPaid))*100) as total_paid_per
      

    FROM documents as d
    INNER JOIN documents_totals as dt 
    ON dt.Document_id = d.id
    WHERE 
    d.company_id = ' . $admin->last_selected_company . '
    AND d.document_type = ' . $docId . '

    AND YEAr(d.document_create_date) = ' . $year . '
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
      LIMIT ' . $page . ', 30
      ');

        return view('admin.document.index', compact('documentTypes', 'companyData', 'documentsData', 'documentTotalCount', 'monthTotal'));
    }

    public function changeDocument(Request $request)
    {
        $docId = $request->all();
        $admin = Auth::user();
        Company::where('id', $admin->last_selected_company)->update(['last_type_of_document_loaded_id' => $docId['id']]);
        return redirect()->to('/admin/document/' . $docId['id'] . '/' . date('m') . '/' . date('Y') . '/1');
    }

    public function documentCreate(Request $request, $docId)
    {
        $admin = Auth::user();
        $suffixCondition = '';
        $companyData = Company::select('default_numeration')->where('id', $admin->last_selected_company)->first();
        $documentTypes = DocumentType::where(array("id" => $docId))->first();
        if ($companyData->default_numeration) {
            $suffixCondition = ' AND d1.document_suffix = "' . $companyData->default_numeration . '"';
        }

        $documentNumber = DB::select('
        SELECT 
  (max(document_number * 1) + 1) as number 
FROM 
  documents d1 
WHERE 
  YEAR(d1.document_create_date) = YEAR(current_date())
  ' . $suffixCondition . '
   AND company_id = ' . $admin->last_selected_company . '
   AND document_type = ' . $docId . '
  AND document_number > 0 
  and document_number is not NULL 
  AND document_is_delete = 0 
ORDER BY 
  d1.id
        ');
        $documentNumber =  $documentNumber[0];
        if (!$documentNumber->number) {
            $documentNumber->number = 1;
        }

        $customers = DB::select('
          SELECT c.id, c.company_name,
          ca.address_line_1,
ca.address_line_2,
ca.city,
ca.state,
ca.country,
ca.zip
          
          from customers as c 
          LEFT JOIN customer_address as ca ON ca.customer_id = c.id AND ca.is_deleted = 0
          WHERE c.companies_id = ' . $admin->last_selected_company . '
          AND c.is_deleted = 0 
        ');


        $doctors = DoctorInfo::get();
        foreach($doctors as $d){
            $d->services = DB::select('
                SELECT s.id, s.amount, s.percent, c.name
                from cml_doctor_services as s 
                INNER JOIN categories as c 
                ON c.id = s.sub_specialization
                WHERE s.doctor_id = '.$d->id.'
            ');
        }

        return view('admin.document.createdocument', compact('documentTypes','documentNumber','companyData','customers','doctors'));
    }
}