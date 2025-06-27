<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInvoiceRequest;
use App\Models\Category;
use App\Models\DoctorService;
use App\Models\DocumentPayment;
use App\Models\DocumentProduct;
use App\Models\Documents;
use App\Models\DocumentType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $totalInvoices=Documents::where('document_type', 1)
            ->count();
        $specializations=Category::where('status', 1)
            ->where('is_deleted', 0)
            ->select('id', 'name')
            ->get();
        $vats = DB::select('SELECT * FROM vats WHERE is_delete = 0');

        $insurances = DB::select('SELECT * FROM cml_insurances WHERE is_deleted = 0');
        $payment_mode = DB::select('SELECT * FROM payment_mode');
    
        $wallets = DB::table('wallet_types')->where('status', '1')->get();    
        $documentTypes = DocumentType::first();
        return view('admin.invoices.create', compact('totalInvoices','documentTypes', 'specializations','vats', 'payment_mode', 'insurances', 'wallets'));


    }
    public function doctorByCategory(Request $request)
    {
        $categoryId = $request->category_id;
    
        $doctors = DoctorService::where('sub_specialization', $categoryId)
            ->with([
                'doctor' => function ($query) {
                    $query->select('id', 'first_name', 'last_name');
                }
            ])
            ->get();
    
        if ($doctors->isEmpty()) {
            return response()->json(['data' => null, 'message' => __('messages.No_records_found')], 400);
        }
    
        return response()->json(['data' => $doctors, 'message' => __('record_found')]);
    }
    
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreInvoiceRequest $request)
    {
        DB::beginTransaction();
    
        try {
            // 1. Create Document
            $document = Documents::create([
                'customer_id'              => $request->customer_id,
                'company_id'               => 1,
                'user_id'                  => auth()->id(),
                'document_create_date'     => $request->document_create_date,
                'document_number'          => $request->document_number,
                'document_type'            => $request->document_type??1,
                'customer_recipient_code'  => '',
                'sdi_trans_format'         => '',
                'sdi_tp'                   => '',
                'sdi_currency'             => 1,
                'is_received'              => 0,
                'is_stamp'                 => $request->stamp === 'on' ? 1 : 0,
                // 'stamp'                    => $request->stamp,
                // 'stamp_amount'            => $request->stampAmount,
                'opposite_document_accept' => 0,
                'document_notes'           => $request->document_note,
                'created_at'               => now(),
                'updated_at'               => now(),
            ]);
    
            // 2. Add Document Products
            foreach ($request->services as $sp) {
                $document->products()->create([
                    'code'             => '',
                    'product_id'       => null,
                    'document_id'      => $document->id,
                    'price'            => (float) $sp['price'],
                    'quantity'         => 1,
                    'vat'              => $sp['vat'],
                    // 'commision'        => (float) $sp['percent'],
                    // 'commision_type'   => $sp['commision_type'],
                    'discount'         => 0,
                    'price_discounted' => (float) $sp['price'],
                    'total_vat'        => (float) $sp['vat'],
                    'total_withoutvat' => (float) $sp['price'],
                    'u_measure'        => null,
                    'total'            => (float) $sp['price'],
                    'type'             => 1,
                    'created_at'       => now(),
                    'updated_at'       => now(),
                    // 'description'      => $sp['service_name'],
                    'doctor_id'        => $sp['doctor'],
                    // 'doc_info_id'      => $sp['doc_info_id'] ?? null,
                    // 'service_id'       => $sp['service_id'],
                    // 'doctor_name'      => $sp['doctor_name'],
                    // 'service_name'     => $sp['service_name'],
                ]);
            }
    
            // 3. Add Payment Info
            $payment=DocumentPayment::create([
                "document_id"         => $document->id,
                "expire_date"         => now()->addDays(30),
                "wallet_id"           => $request->account_type_id ?? null,
                "wallet_coordinate"   => null,
                "payment_mode_id"     => $request->payment_mode,
                "payment_refference"  => '',
                "note"                => '',
                "payment_status"      => 1,
                "expiry_date_moved"   => 0,
                "status"              => 1,
                "amount"              => (float) $request->final_amount,
                "coordinate"          => '',
                'created_at'          => now(),
                'updated_at'          => now(),
            ]);
            DB::table('document_payment_transactions')->insert([
                'company_id' => 1,
                'user_id' => auth()->id(),
                "customer_id" => $request->customer_id,
                "document_id" => $document->id,
                "document_payment_id" => $payment->id,
                "transfar"=> 0,
                "relate_document"=>1,
                // "payment_date" => $request->expiry_date,
                "wallet_id" => $request->account_type_id ? $request->account_type_id : null,
                "payment_mode_id" => $request->payment_mode,
                "amount" => (float) ($request->final_amount),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        if ($request->has_insurance && $request->has_insurance=="on") {
            DB::table('cml_document_insurances')->updateOrInsert(
                [
                    'document_id' => $document->id
                ],
                [
                    'insurance_id' => $request->insurance_id ?? null,
                    'amount' => $request->deductible_amount ?? 0,
                    'is_stamp_covered' => $request->is_stamp == 'true' ? true : false,
                    'insurance_number' => $request->insurance_number,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            );

        }   

        
    
            DB::commit();
    
            return response()->json([
                'success' => true,
                'message' => __('Invoice created successfully.')
            ]);
    
        } catch (\Exception $e) {
            DB::rollBack();
    
            return response()->json([
                'success' => false,
                'message' => __('Error creating invoice: ') . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
