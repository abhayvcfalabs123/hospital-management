<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\DocumentType;
use App\Models\Documents;
use App\Models\DocumentPayment;
use App\Models\PaymentMode;
use App\Models\DocumentsTotal;
use App\Models\DocumentInsurances;
use App\Models\DocumentProduct;
use App\Models\DoctorInfo;
use App\Models\CompanyAddress;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PDF;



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
        d.customer_first_name  as first_name,
        d.customer_last_name as last_name,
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

      left JOIN customers as cust
      ON cust.id = d.customer_id

      WHERE
      d.company_id = ' . $admin->last_selected_company . '
      AND d.document_type = ' . $docId . '
      AND MONTH(d.document_create_date) = ' . $month . '
      AND YEAr(d.document_create_date) = ' . $year . '
      AND d.document_is_delete = 0
      ORDER BY d.id DESC
      LIMIT ' . $page . ', 30
      ');

        //   foreach ($documentsData as $item)
        //   {
        //     $wallet_data[] = DB::table('document_payments')->where('document_id',$item->id)->first();

        //   }

        //   dd($wallet_data);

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

        return view('admin.document.index', compact('documentTypes', 'companyData', 'documentsData', 'documentTotalCount', 'monthTotal'));
    }

    public function changeDocument(Request $request)
    {
        $docId = $request->all();
        $admin = Auth::user();
        Company::where('id', $admin->last_selected_company)->update(['last_type_of_document_loaded_id' => $docId['id']]);
        return redirect()->to('/admin/document/' . $docId['id'] . '/' . date('m') . '/' . date('Y') . '/1');
    }

    function getCustomersById($id)
    {
        
        $customers = DB::select('
      SELECT 
      c.first_name, c.last_name, 
      c.is_signed_privacy, c.id, c.company_name,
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
      WHERE c.id = ' . $id . '
      AND c.is_deleted = 0
    ');
        return $customers;
    }

    function getCustomers($companyId)
    {
        
        $customers = DB::select('
      SELECT 
      c.first_name, c.last_name, 
      c.is_signed_privacy, c.id, c.company_name,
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
      WHERE c.companies_id = ' . $companyId . '
      AND c.is_deleted = 0
    ');
        return $customers;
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

        $customers = $this->getCustomers($admin->last_selected_company);

        $doctors = $this->getAllServices();

        $vats = DB::select('SELECT * FROM vats WHERE is_delete = 0');

        $insurances = DB::select('SELECT * FROM cml_insurances WHERE is_deleted = 0');
        $payment_mode = DB::select('SELECT * FROM payment_mode');

        $wallets = DB::table('wallet_items')->where('delete_status', '0')->get();
        // dd($wallets);
        return view('admin.document.createdocument', compact('documentTypes', 'documentNumber', 'companyData', 'customers', 'doctors', 'vats', 'payment_mode', 'insurances', 'wallets'));
    }

    public function  getDocumentNumber($docId){
        $admin = Auth::user();
        $suffixCondition = '';
        $companyData = Company::select('default_numeration')->where('id', $admin->last_selected_company)->first();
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
        return $documentNumber->number;
    }

    public function getDocumentProducts($documentId)
    {
        $documentProducts = DB::select('
          SELECT
           id,
           document_id,
           commision as percent,
           commision_type,
           price as amount,
           quantity,
           vat,
           discount,
           price_discounted,
           total_vat,
           total_withoutvat,
           u_measure,
           total as total_with_vat,
           type,
           created_at,
           description,
           doctor_id,
           doctor_name,
           service_id,
           service_name
            from document_products
           WHERE document_id = ' . $documentId . '

       ');

        return $documentProducts;
    }

    function getDocumentPayment($documentId)
    {
        $payment = DB::select('SELECT * from document_payments WHERE document_id = ' . $documentId);
        if (count($payment)) {
            return $payment[0];
        }
    }

    function getDocumentInsurance($documentId)
    {
        $payment = DB::select('SELECT * from cml_document_insurances WHERE document_id = ' . $documentId);
        if (count($payment)) {
            return $payment[0];
        } else {
            return (object) array();
        }
    }

    public function document_edit(Request $request, $docId)
    {
        $admin = Auth::user();
        $companyData = Company::select('default_numeration')->where('id', $admin->last_selected_company)->first();
        $document = DB::select('SELECT documents.* , customers.is_signed_privacy, customers.first_name, customers.last_name
        FROM documents LEFT JOIN customers ON customers.id = documents.customer_id
         where documents.id=' . $docId);
        if (count($document)) {
            $document = $document[0];
            $documentTypes = DocumentType::where(array("id" => $document->document_type))->first();
            $customers = $this->getCustomers($admin->last_selected_company);
            $doctors = $this->getAllServices();
            $vats = DB::select('SELECT * FROM vats WHERE is_delete = 0');
            $insurances = DB::select('SELECT * FROM cml_insurances WHERE is_deleted = 0');
            $payment_mode = DB::select('SELECT * FROM payment_mode');
            $productList = $this->getDocumentProducts($document->id);
            $payment = $this->getDocumentPayment($document->id);
            $insu = $this->getDocumentInsurance($document->id);
            $wallets = DB::table('wallet_items')->where('delete_status', '0')->get();
            return view('admin.document.editdocument', compact('insu', 'payment', 'productList', 'document', 'documentTypes', 'companyData', 'customers', 'doctors', 'vats', 'payment_mode', 'insurances', 'wallets'));
        }
    }

    function getAllServices()
    {
        $doctors = DB::select('
      SELECT * FROM categories WHERE is_deleted = 0 AND parent_id IS NOT NULL 
        ');
      
        foreach ($doctors as $d) {
            $d->services = DB::select('
                    SELECT s.id, s.amount, s.percent,s.commision_type, c.first_name, c.last_name
                    from cml_doctor_services as s
                    INNER JOIN doctor_info as c
                    ON c.id = s.doctor_id
                    WHERE  s.deleted_at IS NULL And s.sub_specialization = ' . $d->id .'  AND c.deleted_at IS NULL  
                ');
        }

        return $doctors;
    }
    public function documentSave(Request $request)
    {
        //  dd($request->wallet_id['id']);

        $admin = Auth::user();
        $request->validate([
            'document_type_id' => 'required',
            'document_create_date' => 'required',
            'document_number' => 'required'
        ]);



        // dd($request);

        DB::statement('SET FOREIGN_KEY_CHECKS=0');



        if(!$request->allow_old){
        $isDocumentExists = DB::select(
            'SELECT id from documents WHERE document_number = ? AND YEAR(document_create_date)=YEAR(?) AND document_type = ? AND document_is_delete = 0 AND company_id = ?',
        [$request->document_number,$request->document_create_date,$request->document_type_id,$admin->last_selected_company]);
        if($isDocumentExists && count($isDocumentExists) > 0){
            $documentNumber = $this->getDocumentNumber($request->document_type_id);
            return json_encode(array('status' => false, "number" => $documentNumber));
        }
    }


        DB::table('documents')->insert([
            'customer_id' => $request->customer['id'],
            'company_id' => $admin->last_selected_company,
            'user_id' => $admin->id,
            'customer_name' => $request->customer['company_name'],
            'customer_first_name' => $request->customer['first_name'],
            'customer_last_name' => $request->customer['last_name'],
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
            'document_amount' => (float) ($request->total_to_pay),
            'document_type' => $request->document_type_id,
            'customer_recipient_code' => '',
            'sdi_trans_format' => '',
            'sdi_tp' => '',
            'sdi_currency' => 1,
            'is_received' => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
            'is_stamp' => $request->stamp ? 1 : 0,
            'stamp' => $request->stamp,
            'stamp_amount' => $request->stampAmount,
            'opposite_document_accept' => 0,
            'document_notes' => $request->document_note
        ]);

        $dcuId = DB::getPdo()->lastInsertId();

        //if($request->is_signed_privacy){
        DB::table('customers')->where([
            'id' => $request->customer['id']
        ])->update([
                'is_signed_privacy' => $request->is_signed_privacy == 'true' ? 1 : 0
            ]);
        // }

        foreach ($request->products as $p) {
            if ($p['doctor_id']) {

                $docInfoId = DB::select('SELECT doctor_id FROM cml_doctor_services WHERE id=?', [$p['doctor_id']]);
                DB::table('document_products')->insert([
                    'code' => '',
                    'product_id' => null,
                    'document_id' => $dcuId,
                    'price' => (float) $p['amount'],
                    'quantity' => 1,
                    'vat' => $p['vat'],
                    'commision' => (float) ($p['percent']),
                    'commision_type' => ($p['commision_type']),
                    'discount' => 0,
                    'price_discounted' => (float) ($p['amount']),
                    'total_vat' => (float) ($p['total_vat']),
                    'total_withoutvat' => (float) ($p['amount']),
                    'u_measure' => null,
                    'total' => (float) ($p['total_with_vat']),
                    'type' => 1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                    'description' => $p['service_name'],
                    'doctor_id' => ($p['doctor_id']),
                    'doc_info_id' => ($docInfoId[0]->doctor_id),
                    'service_id' => ($p['service_id']),
                    'doctor_name' => ($p['doctor_name']),
                    'service_name' => ($p['service_name'])
                ]);
            }
        }

        DB::table('document_payments')->insert([
            "document_id" => $dcuId,
            "expire_date" => $request->expiry_date,
            "wallet_id" => $request->wallet_id ? $request->wallet_id : null,
            // "wallet_id" => $request->wallet_id['id'],
            "wallet_coordinate" => null,
            "payment_mode_id" => $request->payment_mode['id'],
            "payment_refference" => '',
            "note" => '',
            "payment_status" => 1,
            "expiry_date_moved" => 0,
            "status" => 1,
            "amount" => (float) ($request->total_document),
            "coordinate" => '',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        $payId  = DB::getPdo()->lastInsertId();

        DB::table('document_payment_transactions')->insert([
            'company_id' => $admin->last_selected_company,
            'user_id' => $admin->id,
            "customer_id" => $request->customer['id'],
            "document_id" => $dcuId,
            "document_payment_id" => $payId,
            "payment_date" => $request->expiry_date,
            "wallet_id" => $request->wallet_id ? $request->wallet_id : null,
            "payment_mode_id" => $request->payment_mode['id'],
            "amount" => (float) ($request->total_to_pay),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);


        DB::table('cml_document_insurances')->updateOrInsert(
            [
                'document_id' => $dcuId
            ],
            [
                'insurance_id' => $request->insurance_id ?? null,
                'amount' => $request->insurance_amount ?? 0,
                'is_stamp_covered' => $request->is_stamp == 'true' ? true : false,
                'insurance_number' => $request->insurance_number,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        );


        DB::select('CALL `documents_totals_update`(' . $dcuId . ', ' . $admin->last_selected_company . ')');
        return json_encode(array('status' => true, "id" => $dcuId));

    }


    function documentUpdate(Request $request)
    {


        // $wallet = isset($request->wallet_id);

        $admin = Auth::user();
        $request->validate([
            'document_type_id' => 'required',
            'document_create_date' => 'required',
            'document_number' => 'required'



        ]);
        // dd($request->customer);

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        DB::table('documents')->where(['id' => $request->id])->update([
            'customer_id' => $request->customer['id'],
            'company_id' => $admin->last_selected_company,
            'user_id' => $admin->id,
            'customer_name' => $request->customer['company_name'],
            'customer_first_name' => $request->customer['first_name'],
            'customer_last_name' => $request->customer['last_name'],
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
            'document_amount' => (float) ($request->total_to_pay),
            'document_type' => $request->document_type_id,
            'customer_recipient_code' => '',
            'sdi_trans_format' => '',
            'sdi_tp' => '',
            'sdi_currency' => 1,
            'is_received' => 0,
            'updated_at' => date('Y-m-d H:i:s'),
            'is_stamp' => $request->stamp ? 1 : 0,
            'stamp' => $request->stamp,
            'stamp_amount' => $request->stampAmount,
            'opposite_document_accept' => 0,
            'document_notes' => $request->document_note
        ]);

        $dcuId = $request->id;
        DB::table('document_products')->where(['document_id' => $dcuId])->delete();

        DB::table('customers')->where([
            'id' => $request->customer['id']
        ])->update([
                'is_signed_privacy' => $request->is_signed_privacy == 'true' ? 1 : 0
            ]);

        foreach ($request->products as $p) {
            if ($p['doctor_id']) {
                $docInfoId = DB::select('SELECT doctor_id FROM cml_doctor_services WHERE id=?', [$p['doctor_id']]);
                DB::table('document_products')->insert([
                    'code' => '',
                    'product_id' => null,
                    'document_id' => $dcuId,
                    'price' => (float) $p['amount'],
                    'quantity' => 1,
                    'vat' => $p['vat'],
                    'commision' => (float) ($p['percent']),
                    'commision_type' => ($p['commision_type']),
                    'discount' => 0,
                    'price_discounted' => (float) ($p['amount']),
                    'total_vat' => (float) ($p['total_vat']),
                    'total_withoutvat' => (float) ($p['amount']),
                    'u_measure' => null,
                    'total' => (float) ($p['total_with_vat']),
                    'type' => 1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                    'description' => $p['service_name'],
                    'doctor_id' => ($p['doctor_id']),
                    'doc_info_id' => ($docInfoId[0]->doctor_id),
                    'service_id' => ($p['service_id']),
                    'doctor_name' => ($p['doctor_name']),
                    'service_name' => ($p['service_name'])
                ]);
            }
        }

        DB::table('document_payments')->where(["document_id" => $dcuId])->update([
            "expire_date" => $request->expiry_date,
            // "wallet_id" =>$wallet ? $request->wallet_id:null,
            // "wallet_id" =>(empty($request->wallet_id)) ? null : $$request->wallet_id,
            "wallet_id" => $request->wallet_id,
            "wallet_coordinate" => null,
            "payment_mode_id" => $request->payment_mode['id'],
            "payment_refference" => '',
            "note" => '',
            "payment_status" => 1,
            "expiry_date_moved" => 0,
            "status" => 1,
            "amount" => (float) ($request->total_document),
            "coordinate" => '',
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        DB::table('document_payment_transactions')->where(["document_id" => $dcuId])->update([
            'company_id' => $admin->last_selected_company,
            'user_id' => $admin->id,
            "customer_id" => $request->customer['id'],
            "document_id" => $dcuId,
            "payment_date" => $request->expiry_date,
            "wallet_id" => $request->wallet_id ? $request->wallet_id : null,
            "payment_mode_id" => $request->payment_mode['id'],
            "amount" => (float) ($request->total_to_pay),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        //if ($request->insurance_id) {

        DB::table('cml_document_insurances')->updateOrInsert(
            [
                'document_id' => $dcuId
            ],
            [
                'insurance_id' => $request->insurance_id ?? null,
                'amount' => $request->insurance_amount ?? 0,
                'is_stamp_covered' => $request->is_stamp == 'true' ? true : false,
                'insurance_number' => $request->insurance_number,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        );
        // } else {
        //     DB::table('cml_document_insurances')->where(['document_id' => $dcuId])->delete();
        // }

        DB::select('CALL `documents_totals_update`(' . $dcuId . ', ' . $admin->last_selected_company . ')');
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

        $generateDocuments = DB::select('SELECT document_type.* FROM document_type_associations INNER JOIN document_type ON (document_type_associations.generate_type_id = document_type.id) WHERE document_type_associations.document_type_id = ?',[$documentData[0]->document_type]);

        $documentPaymentsData = DB::select('SELECT pd.*, pm.name FROM document_payments as pd
          INNER JOIN payment_mode as pm ON pm.id = pd.payment_mode_id
          WHERE document_id = ' . $id . '
         ');

        $ensu = DB::select('SELECT * FROM cml_document_insurances WHERE document_id = ' . $id);
        //   dd($documentData[0]->id);
        return view('admin.document.sidebar', compact('documentData', 'documentPaymentsData', 'ensu', 'generateDocuments'));

    }

    public function Documentdelete(Request $request)
    {
        $document = DB::table('documents')->where('id', $request->id)->update([
            'document_is_delete' => '1',
        ]);
        return redirect()->back()->with('success', __('Document Delete Successfully'));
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

    public function documentAddCustomer(Request $request)
    {
        $validator = \Validator::make(
            $request->all(),
            [
                // 'description' => 'required',
                // 'postal_code' => 'numeric',
            ],
            // [
            //     'postal_code.numeric' =>   __('messages.Postal_code_must_be_number'),
            // ]
        );

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }



        $customer = Customer::create([
            'company_name' => $request->last_name . ' ' . $request->first_name,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'date_of_birth' => $request->date_of_birth,
            'place_of_birth' => $request->place_of_birth,
            'province_of_birth' => $request->province_of_birth,
            'gender' => $request->gender,
            'email_pec' => $request->email_pec,
            'vat_number' => $request->vat_number,
            'fiscal_code' => $request->fiscal_code,
            'recipient_code' => $request->es_code,
            'phone1' => $request->phone1,
            'companies_id' => 1,

        ]);

        $id = $customer->id;

        $customer_address = CustomerAddress::create([
            'address_line_1' => $request->address,
            'zip' => $request->postal_code,
            'city' => $request->city,
            'state' => $request->province,
            'country' => $request->country,

            'customer_id' => $id,


        ]);


        return response()->json([
            'status' => 200,
            'customer' => $this->getCustomersById($id),
            'customer_id' => $id,
            'success' => __('messages.customer_info_created')

        ]);

    }

    public function document_invoice(Request $request, $id)
    {

        $document = Documents::where('id', $id)->first();
        $company = Company::where('id', $document->company_id)->first();
        $companyaddress = CompanyAddress::where('company_id', $company->id)->first();
        $cutomer = Customer::where('id', $document->customer_id)->first();
        $document_payments = DocumentPayment::where('document_id', $id)->first();
        $payment_mode = PaymentMode::where('id', $document_payments->payment_mode_id)->first();
        $documentstatol = DocumentsTotal::where('document_id', $id)->first();
        $documentinsurance = DocumentInsurances::where('document_id', $id)->first();
        // dd($documentinsurance->insurance_id);
        $documentInsuranceName = DB::table('cml_insurances')->where('id', $documentinsurance->insurance_id)->first();
        // dd($documentInsuranceName);
        $documentproduct = DocumentProduct::where('document_id', $id)->get();
        $amountproduct = DocumentProduct::where('document_id', $id)->first();
        $total = [];
        $vat = [];
        $wthoutvats = [];
        foreach ($documentproduct as $item) {
            $total[] = $item->total;
            $vat[] = $item->total_vat;
            $wthoutvats[] = $item->total_withoutvat;
        }
        $totalvalue = array_sum($total);
        $totalvat = array_sum($vat);
        $wthoutvat = array_sum($wthoutvats);
        $totalDocument = ($document->stamp_amount ?? 0) + $totalvalue;
        $customerPaid = $documentinsurance->amount ?? 0;

        $insuranceAmount = $totalvalue - $customerPaid;

        if (!$documentinsurance->is_stamp_covered) {
            $customerPaid = $customerPaid + 2;
        } else {
            $insuranceAmount = $insuranceAmount + 2;
        }


        $insuranceAmount = number_format($insuranceAmount, 2, ".");
        $document_type = DocumentType::where('id', $document->document_type)->first();
        $data = [
            'document' => $document,
            'company' => $company,
            'cutomer' => $cutomer,
            'document_payments' => $document_payments,
            'payment_mode' => $payment_mode,
            'document_type' => $document_type,
            'documentstatol' => $documentstatol,
            'documentinsurance' => $documentinsurance,
            'documentproduct' => $documentproduct,
            'amountproduct' => $amountproduct,
            'totalvalue' => $totalvalue,
            'totalvat' => $totalvat,
            'wthoutvat' => $wthoutvat,
            'companyaddress' => $companyaddress,
            'totalDocument' => number_format($totalDocument, 2, "."),
            'customerPaid' => number_format($customerPaid, 2, "."),
            'insuranceAmount' => $insuranceAmount,
            'documentInsuranceName' => $documentInsuranceName ? $documentInsuranceName->name : ''
        ];

        // $pdf = new WKPDF();



        $pdf = PDF::loadView('admin.invoice', $data);

        $pdf->setOption('footer-html', route('pdfFooter', [$id]));


        return $pdf->download('invoice.pdf');

        // $pdf = PDF::loadView('admin.invoice', $data);
        // // $pdf->set_paper(array('A4','portrait',900,800));

        // return $pdf->download('invoice.pdf');

        // return view('admin.invoice',compact('companyaddress','wthoutvat','totalvat','totalvalue','amountproduct','documentproduct','documentinsurance','company','document_type','cutomer','document','payment_mode','documentstatol'));
    }

    public function pdfFooter($id)
    {
        $document = Documents::where('id', $id)->first();
        $company = Company::where('id', $document->company_id)->first();
        $companyaddress = CompanyAddress::where('company_id', $company->id)->first();
        $cutomer = Customer::where('id', $document->customer_id)->first();
        $document_payments = DocumentPayment::where('document_id', $id)->first();
        $payment_mode = PaymentMode::where('id', $document_payments->payment_mode_id)->first();
        $documentstatol = DocumentsTotal::where('document_id', $id)->first();
        $documentinsurance = DocumentInsurances::where('document_id', $id)->first();
        $documentInsuranceName = DB::table('cml_insurances')->where('id', $documentinsurance->insurance_id)->first();
        $documentproduct = DocumentProduct::where('document_id', $id)->get();
        $amountproduct = DocumentProduct::where('document_id', $id)->first();
        $total = [];
        $vat = [];
        $wthoutvats = [];
        foreach ($documentproduct as $item) {
            $total[] = $item->total;
            $vat[] = $item->total_vat;
            $wthoutvats[] = $item->total_withoutvat;
        }
        $totalvalue = array_sum($total);
        $totalvat = array_sum($vat);
        $wthoutvat = array_sum($wthoutvats);
        $totalDocument = ($document->stamp_amount ?? 0) + $totalvalue;
        $customerPaid = $documentinsurance->amount ?? 0;

        $insuranceAmount = $totalvalue - $customerPaid;

        if (!$documentinsurance->is_stamp_covered) {
            $customerPaid = $customerPaid + ($document->stamp_amount ?? 0);
        } else {
            $insuranceAmount = $insuranceAmount + ($document->stamp_amount ?? 0);
        }



        //$insuranceAmount = number_format($insuranceAmount, 2, ".");
        $documentInsuranceName = $documentInsuranceName ? $documentInsuranceName->name : '';
        $document_type = DocumentType::where('id', $document->document_type)->first();
        // $data = [
        //     'document' => $document,
        //     'company' => $company,
        //     'cutomer' => $cutomer,
        //     'document_payments' => $document_payments,
        //     'payment_mode' => $payment_mode,
        //     'document_type' => $document_type,
        //     'documentstatol' => $documentstatol,
        //     'documentinsurance' => $documentinsurance,
        //     'documentproduct' => $documentproduct,
        //     'amountproduct' => $amountproduct,
        //     'totalvalue' => $totalvalue,
        //     'totalvat' => $totalvat,
        //     'wthoutvat' => $wthoutvat,
        //     'companyaddress' => $companyaddress,
        //     'totalDocument' => number_format($totalDocument, 2, "."),
        //     'customerPaid' => number_format($customerPaid, 2, "."),
        //     'insuranceAmount'=> $insuranceAmount,
        //     'documentInsuranceName'=>$documentInsuranceName->name
        // ];
// dd($data);
        return view('admin.pdf_footer', compact('wthoutvat', 'document', 'insuranceAmount', 'customerPaid', 'documentInsuranceName','documentinsurance'));
    }
    public function createPDF($id)
    {
        //  dd($id);

        $document = Documents::where('id', $id)->first();
        $company = Company::where('id', $document->company_id)->first();
        $cutomer = Customer::where('id', $document->customer_id)->first();
        $document_payments = DocumentPayment::where('document_id', $id)->first();
        $payment_mode = PaymentMode::where('id', $document_payments->payment_mode_id)->first();
        $documentstatol = DocumentsTotal::where('document_id', $id)->first();
        $documentinsurance = DocumentInsurances::where('document_id', $id)->leftJoin('cml_insurances', 'cml_insurances.id', '=', 'cml_document_insurances.insurance_id')->first();
        $document_type = DocumentType::where('id', $document->document_type)->first();
        $documentproduct = DocumentProduct::where('document_id', $id)->get();
        $amountproduct = DocumentProduct::where('document_id', $id)->first();
        $data = [
            'document' => $document,
            'company' => $company,
            'cutomer' => $cutomer,
            'document_payments' => $document_payments,
            'payment_mode' => $payment_mode,
            'document_type' => $document_type,
            'documentstatol' => $documentstatol,
            'documentinsurance' => $documentinsurance,
            'documentproduct' => $documentproduct,
            'amountproduct' => $amountproduct,
        ];
        $pdf = PDF::loadView('admin.invoice', $data);

        return $pdf->download('invoice.pdf');
        // $html = view()->make('admin/invoice',$data)->render();

        // $filename = 'invoice.pdf';
        // $pdf = new TCPDF;
        // $pdf::SetTitle('Hello World');
        // $pdf::AddPage();
        // $pdf::writeHTML($html, true, false, true, false, '');
        // $pdf::Output(public_path($filename), 'F');

        // return response()->download(public_path($filename));

        // return $pdf->stream('document.pdf');

    }

    public function printPDF($id)
    {

        $document = Documents::where('id', $id)->first();
        $company = Company::where('id', $document->company_id)->first();
        $companyaddress = CompanyAddress::where('company_id', $company->id)->first();
        $cutomer = Customer::where('id', $document->customer_id)->first();
        $document_payments = DocumentPayment::where('document_id', $id)->first();
        $payment_mode = PaymentMode::where('id', $document_payments->payment_mode_id)->first();
        $documentstatol = DocumentsTotal::where('document_id', $id)->first();
        $documentinsurance = DocumentInsurances::where('document_id', $id)->first();
        $documentInsuranceName = DB::table('cml_insurances')->where('id', $documentinsurance->insurance_id)->first();
        $documentproduct = DocumentProduct::where('document_id', $id)->get();
        $amountproduct = DocumentProduct::where('document_id', $id)->first();
        $total = [];
        $vat = [];
        $wthoutvats = [];
        foreach ($documentproduct as $item) {
            $total[] = $item->total;
            $vat[] = $item->total_vat;
            $wthoutvats[] = $item->total_withoutvat;
        }
        $totalvalue = array_sum($total);
        $totalvat = array_sum($vat);
        $wthoutvat = array_sum($wthoutvats);
        $totalDocument = ($document->stamp_amount ?? 0) + $totalvalue;
        $customerPaid = $documentinsurance->amount ?? 0;

        $insuranceAmount = (float) ($totalvalue - $customerPaid);
 

        if (!$documentinsurance->is_stamp_covered) {
            $customerPaid = $customerPaid + ($document->stamp_amount ?? 0);
        } else {
            $insuranceAmount = $insuranceAmount + ($document->stamp_amount ?? 0);
        }

      



        $documentInsuranceName = $documentInsuranceName ? $documentInsuranceName->name : '';
        $document_type = DocumentType::where('id', $document->document_type)->first();
        return view('admin.newinvoice', compact('documentproduct', 'wthoutvat', 'document', 'insuranceAmount', 'customerPaid', 'documentInsuranceName', 'document_type','payment_mode','documentinsurance'));
    }


    function printDecPDF(Request $request)
    {
        $data = ["txt" => $request->txt];
        $pdf = PDF::loadView('admin.declaration', $data);
        return $pdf->download('declaration.pdf');

        // return view('admin.declaration', $data);
    }

    function printPrivacyPDF(Request $request)
    {
        $customer = DB::select('
        SELECT c.is_signed_privacy, c.id, c.company_name,
        c.fiscal_code, c.vat_number,c.place_of_birth,c.place_of_birth,c.date_of_birth,c.province_of_birth,
        c.phone1,c.email,
        ca.address_line_1,
  ca.address_line_2,
  ca.city,
  ca.state,
  ca.country,
  ca.zip

        from customers as c
        LEFT JOIN customer_address as ca ON ca.customer_id = c.id AND ca.is_deleted = 0
        WHERE c.companies_id = ' . 1 . '
        AND c.is_deleted = 0
        AND c.id = ' . $request->id . '
      ');
        //dd($customer);
        $data = ["txt" => $request->id, 'c' => $customer[0], "type" => 2];
        $pdf = PDF::loadView('admin.privacy', $data);
        // return $pdf->stream('privacy.pdf');

        return view('admin.privacy', $data);
    }


    // download privacy

    function downloadPrivacyPDF(Request $request)
    {
        $customer = DB::select('
    SELECT c.is_signed_privacy, c.id, c.company_name,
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
    WHERE c.companies_id = ' . 1 . '
    AND c.is_deleted = 0
    AND c.id = ' . $request->id . '
  ');
        //dd($customer);
        $data = ["txt" => $request->id, 'c' => $customer[0], "type" => 1];
        $pdf = PDF::loadView('admin.privacy', $data);
        return $pdf->download('privacy.pdf');

        //return view('admin.privacy', $data);
    }



    public function document_generate(Request $request, $docId, $documentType)
    {
        $admin = Auth::user();
        $companyData = Company::select('default_numeration')->where('id', $admin->last_selected_company)->first();
        $document = DB::select('SELECT documents.* , customers.is_signed_privacy, customers.first_name, customers.last_name
        FROM documents LEFT JOIN customers ON customers.id = documents.customer_id
         where documents.id=' . $docId);
        
        if (count($document)) {
            $document = $document[0];
            $documentOriginalType = $document->document_type;
            $document->document_type = $documentType; 
            $document->document_number = $this->getDocumentNumber($documentType);
            $documentTypes = DocumentType::where(array("id" => $document->document_type))->first();
            $customers = $this->getCustomers($admin->last_selected_company);
            $doctors = $this->getAllServices();
            $vats = DB::select('SELECT * FROM vats WHERE is_delete = 0');
            $insurances = DB::select('SELECT * FROM cml_insurances WHERE is_deleted = 0');
            $payment_mode = DB::select('SELECT * FROM payment_mode');
            $productList = $this->getDocumentProducts($document->id);
            $payment = $this->getDocumentPayment($document->id);
            $insu = $this->getDocumentInsurance($document->id);
            $wallets = DB::table('wallet_items')->where('delete_status', '0')->get();
            return view('admin.document.generate_document', compact('insu', 'payment', 'productList', 'document', 'documentTypes', 'companyData', 'customers', 'doctors', 'vats', 'payment_mode', 'insurances', 'wallets','documentOriginalType'));
        }
    }

}