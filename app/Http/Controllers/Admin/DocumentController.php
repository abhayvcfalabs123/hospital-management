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
      left JOIN documents_totals as dt 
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
    left JOIN documents_totals as dt 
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
        $documentNumber = $documentNumber[0];
        if (!$documentNumber->number) {
            $documentNumber->number = 1;
        }

        $customers = DB::select('
          SELECT c.id, c.company_name,
          c.fiscal_code, c.vat_number,
          c.phone1,c.email,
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

        $doctors = DB::select('
SELECT s.id, c.name
from cml_doctor_services as s 
INNER JOIN categories as c 
ON c.id = s.sub_specialization
WHERE  s.deleted_at  is null
');

        foreach ($doctors as $d) {
            $d->services = DB::select('
                SELECT s.id, s.amount, s.percent,s.commision_type, c.first_name, c.last_name
                from cml_doctor_services as s 
                INNER JOIN doctor_info as c 
                ON c.id = s.doctor_id
                WHERE s.id = ' . $d->id . '
            ');
        }

        $vats = DB::select('SELECT * FROM vats WHERE is_delete = 0');

        $insurances = DB::select('SELECT * FROM cml_insurances WHERE is_deleted = 0');
        $payment_mode = DB::select('SELECT * FROM payment_mode');


        return view('admin.document.createdocument', compact('documentTypes', 'documentNumber', 'companyData', 'customers', 'doctors', 'vats', 'payment_mode', 'insurances'));
    }


    public function documentSave(Request $request)
    {

        
        $admin = Auth::user();
        $request->validate([
            'document_type_id' => 'required',
            'document_create_date' => 'required',
            'document_number' => 'required',
            'doctorId' => 'required',
        ]);
        

         DB::table('documents')->insert([
            'customer_id' => $request->customer['id'],
            'company_id' => $admin->last_selected_company,
            'user_id' => $admin->id,
            'customer_name' => $request->customer['company_name'],
            'customer_address' => $request->customer['address_line_1'],
            'customer_city' => $request->customer['city'],
            'customer_zip' => $request->customer['zip'],
            'customer_state' => $request->customer['state'],
            'customer_province' => $request->customer['country'],
            'customer_fiscal_code' => $request->customer['fiscal_code'],
            'customer_vat_number' => $request->customer['vat_number'],
            'customer_phone' => $request->customer['phone1'],
            'customer_email' => $request->customer['email'],
            'document_create_date' => $request->document_create_date,
            'document_number' => $request->document_number,
            'document_suffix' => $request->document_suffix,
            'document_amount' => (float)($request->total_with_vat_stamp),
            'document_type' => $request->document_type_id,
            'customer_recipient_code' => '',
            'sdi_trans_format' => '',
            'sdi_tp' => '',
            'sdi_currency' => 1,
            'is_received' => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
            'is_stamp' => $request->stamp?1:0,
            'stamp' => $request->stamp,
            'opposite_document_accept' => 0
        ]);

        $dcuId = DB::getPdo()->lastInsertId();

        foreach ($request->products as $p) {
            if ($p['doctor_id'] ) {
             
                DB::table('document_products')->insert([
                    'code' => '',
                    'product_id' => null,
                    'document_id' => $dcuId,
                    'price' => (float) $p['amount'],
                    'quantity' => 1,
                    'vat' => $p['vat'],
                    'commision' => (float) ($p['percent'] ),
                    'commision_type' => ($p['commision_type'] ),
                    'discount' => 0,
                    'price_discounted' => (float) ($p['amount']),
                    'total_vat' => (float) ($p['total_vat']),
                    'total_withoutvat' => (float) ($p['amount'] ),
                    'u_measure' => null,
                    'total' => (float) ($p['total_with_vat'] ),
                    'type' => 1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                    'description' => $p['name'],
                    'doctor_id' => ($p['doctor_id']),
                    'service_id' => ($p['service_id']),
                    'doctor_name' => ($p['doctor_name']),
                    'service_name' => ($p['service_name'])
                ]);
            }
        }

        DB::table('document_payments')->insert([
            "document_id" => $dcuId,
            "expire_date" => $request->expiry_date,
            "wallet_id" => null,
            "wallet_coordinate" => null,
            "payment_mode_id" => $request->payment_mode['id'],
            "payment_refference" => '',
            "note" => '',
            "payment_status" => 1,
            "expiry_date_moved" => 0,
            "status" => 1,
            "amount" => (float) ($request->total_with_vat_stamp),
            "coordinate" => '',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        if ($request->insurance) {
            DB::table('cml_document_insurances')->insert([
                'document_id' => $dcuId,
                'insurance_id' => $request->insurance,
                'amount' => ($request->insurance_amount || 0),
                'is_stamp_covered'=>($request->is_stamp?1:0),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }


        //  DB::select('CALL `documents_totals_update`(' . $dcuId . ', ' . $admin->last_selected_company . ')');
        return json_encode(array('status' => true, "id" => $dcuId));

    }

    // get document details
    public function getDocumentDetail(Request $request)
    {
        //dd($request->id);

        $id = $request->id;

        $documentData = DB::select('SELECT d.*, dt.name as doc_name FROM documents as d 
        INNER JOIN document_type as dt ON dt.id = d.document_type
        WHERE d.id = ' . $id . '
        ');

        $documentPaymentsData = DB::select('SELECT pd.*, pm.name FROM document_payments as pd 
          INNER JOIN payment_mode as pm ON pm.id = pd.payment_mode_id
          WHERE document_id = ' . $id . '
         ');
        //   dd($documentData[0]->id);
        return view('admin.document.sidebar', compact('documentData', 'documentPaymentsData'));

    }

    public function Documentdelete(Request $request){
        $document = DB::table('documents')->where('id',$request->id)->update([
                'document_is_delete'=> '1',
        ]);
        return redirect()->back()->with('success',__('Document Delete Successfully'));
    }

    public function getDocumentDoctorService(Request $request)
    {
        $id = $request->id;

        $doctor = DB::select('SE');
        // dd($doctor);
        return response()->json([
            'status' => 200,
            'data' => $doctor,
        ]);
    }

}