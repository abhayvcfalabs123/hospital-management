<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateExamRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Models\Appointment;
use App\Models\Category;
use App\Models\DoctorService;
use App\Models\DocumentPayment;
use App\Models\DocumentPaymentTransaction;
use App\Models\DocumentProduct;
use App\Models\Documents;
use App\Models\DocumentType;
use App\Models\Exam;
use App\Models\PaymentMode;
use Carbon\Carbon;
use PDF;
use Dom\Document;
use Exception;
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
        $totalInvoices = Documents::where('document_type', 1)
            ->where('document_is_delete', 0)
            ->count();

        $paidInvoices = Documents::where('document_type', 1)
            ->where('document_is_delete', 0)
            ->whereHas('documentPayments', function ($q) {
                $q->where('payment_status', 1); // Paid
            })
            ->count();

        $unpaidInvoices = Documents::where('document_type', 1)
            ->where('document_is_delete', 0)
            ->whereHas('documentPayments', function ($q) {
                $q->where('payment_status', 0); // Unpaid
            })
            ->count();

        $totalPaidAmount = Documents::where('document_type', 1)
            ->where('document_is_delete', 0)
            ->whereHas('documentPayments', function ($q) {
                $q->where('payment_status', 1);
            })
            ->sum('document_amount');

        $totalDueAmount = Documents::where('document_type', 1)
            ->where('document_is_delete', 0)
            ->whereHas('documentPayments', function ($q) {
                $q->where('payment_status', 0);
            })
            ->sum('document_amount');

        $documentTypes = DocumentType::all();
        //  dd($totalPaidAmount);

        return view('admin.invoices.index', compact(
            'documentTypes',
            'totalInvoices',
            'paidInvoices',
            'unpaidInvoices',
            'totalPaidAmount',
            'totalDueAmount'
        ));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $appointment=null;
        $exam=null;
        $examTypes=null;
        $type=request('type','invoice');
        if (!empty(request()->type_id) && request()->type  == 'appointment'){
            $appointment = Appointment::with(['appointmentProducts','customer'=>function($customerQuery) {
                $customerQuery->with('customerAddress');
            }, 'doctor', 'specialization'])
            ->where('id', request()->type_id)
            ->whereNull('deleted_at')
            ->first();
            // dd($appointment);

        }
        if (!empty(request()->type_id) && request()->type  == 'exam'){
            $exam = Exam::with([
                'customer' => function ($customerQuery) {
                    $customerQuery->with('customerAddress');
                },
                'examTypes.examCategory',
                'examReport'
            ])
                ->where('id', request()->type_id)
                ->whereNull('deleted_at')
                ->first();
                $examTypes = $exam->examTypes;
            //  dd($exam);   
            // dd($appointment);

        }
        
        $totalInvoices = Documents::where('document_type', 1)
            ->count();
        $specializations = Category::where('status', 1)
            ->where('is_deleted', 0)
            ->select('id', 'name')
            ->get();
        $vats = DB::select('SELECT * FROM vats WHERE is_delete = 0');

        $insurances = DB::select('SELECT * FROM cml_insurances WHERE is_deleted = 0');
        $payment_mode = DB::select('SELECT * FROM payment_mode');

        $wallets = DB::table('wallet_items')->where('delete_status', '0')->get();
        $documentTypes = DocumentType::first();
        return view('admin.invoices.create', compact('totalInvoices', 'documentTypes', 'specializations', 'vats', 'payment_mode', 'insurances', 'wallets','type','appointment','exam','examTypes'));
    }

    public function invoiceFilterSearch(Request $request)
    {
        $searchTerm = trim($request->searchTerm);
        $filterDateFrom = $request->filterDateFrom?Carbon::createFromFormat('d/m/Y',$request->filterDateFrom)->format('Y-m-d'):null;
        $filterDateTo = $request->filterDateTo?Carbon::createFromFormat('d/m/Y',$request->filterDateTo)->format('Y-m-d'):null;
        $filterStatus = $request->filterStatus;
        $filterType = $request->filterType;

        $perPage = $request->perPage ?? 15;
        $page = $request->page ?? 1;

        $query = Documents::with(['customer', 'documentType', 'documentPayments', 'documentPaymentTransactions' => function ($q) {
            $q->with('paymentMode');
        }])
            ->where('document_type', 1)
            ->where('document_is_delete', 0);

        // Search filter
        $query->when($searchTerm, function ($q) use ($searchTerm) {
            $q->where(function ($q) use ($searchTerm) {
                $q->whereHas('customer', function ($q2) use ($searchTerm) {
                    $q2->where('first_name', 'LIKE', "%{$searchTerm}%")
                        ->orWhere('last_name', 'LIKE', "%{$searchTerm}%")
                        ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$searchTerm}%"]);
                })->orWhere('document_number', 'like', "%{$searchTerm}%")
                    ->orWhere('document_amount', 'like', "%{$searchTerm}%");
            });
        });

        // Date filterFilter
        $query->when($filterDateFrom && $filterDateTo, function ($q) use ($filterDateFrom, $filterDateTo) {
            $q->whereBetween('document_create_date', [$filterDateFrom, $filterDateTo]);
        })->when($filterDateFrom && !$filterDateTo, function ($q) use ($filterDateFrom) {
            $q->where('document_create_date', '>=', $filterDateFrom);
        })->when(!$filterDateFrom && $filterDateTo, function ($q) use ($filterDateTo) {
            $q->where('document_create_date', '<=', $filterDateTo);
        });

        $filterStatus !== 'all' ? $query->whereHas('documentPayments', fn($q) => $q->where('payment_status', $filterStatus === 'paid' ? 1 : 0)) : null;

        if ($filterType && $filterType !== 'all') {
            $query->where('document_type', $filterType);
        }



        // Optional ordering
        $query->orderBy('id', 'desc');

        // Paginate
        $invoices = $query->paginate($perPage, ['*'], 'page', $page);

        // Render view
        $view = view('admin.invoices.table', compact('invoices'))->render();

        return response()->json([
            'status' => 200,
            'view' => $view,
            'message' => 'Invoices fetched successfully',
        ]);
    }
    public function exportInvoicesToXLS(Request $request)
{
    ini_set('memory_limit', '1024M'); // or -1 for unlimited
set_time_limit(300); // increase execution time (in seconds)
    $searchTerm = trim($request->searchTerm);
    $filterDateFrom = $request->filterDateFrom;
    $filterDateTo = $request->filterDateTo;
    $filterStatus = $request->filterStatus;
    $filterType = $request->filterType;

    $query = Documents::with(['customer', 'documentType', 'documentPayments', 'documentPaymentTransactions.paymentMode'])
        ->where('document_type', 1)
        ->where('document_is_delete', 0);

    $query->when($searchTerm, function ($q) use ($searchTerm) {
        $q->where(function ($q) use ($searchTerm) {
            $q->whereHas('customer', function ($q2) use ($searchTerm) {
                $q2->where('first_name', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('last_name', 'LIKE', "%{$searchTerm}%")
                    ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$searchTerm}%"]);
            })->orWhere('document_number', 'like', "%{$searchTerm}%")
              ->orWhere('document_amount', 'like', "%{$searchTerm}%");
        });
    });

    $query->when($filterDateFrom && $filterDateTo, fn($q) => $q->whereBetween('document_create_date', [$filterDateFrom, $filterDateTo]))
        ->when($filterDateFrom && !$filterDateTo, fn($q) => $q->where('document_create_date', '>=', $filterDateFrom))
        ->when(!$filterDateFrom && $filterDateTo, fn($q) => $q->where('document_create_date', '<=', $filterDateTo));

    if ($filterStatus !== 'all') {
        $query->whereHas('documentPayments', fn($q) => $q->where('payment_status', $filterStatus === 'paid' ? 1 : 0));
    }

    if ($filterType && $filterType !== 'all') {
        $query->where('document_type', $filterType);
    }

    $invoices = $query->get();

    // Summaries
    $totalAmount = $invoices->sum('document_amount');

    // Set headers for download
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=invoices_export.xls");
    header("Pragma: no-cache");
    header("Expires: 0");
    echo "\xEF\xBB\xBF";

    echo view('admin.invoices.export', compact('invoices', 'totalAmount'));
    exit;
}
public function printPDF($id)
{
    $document = Documents::select('id', 'type')->findOrFail($id);
    $type = $document->type;
    
    $action= request('action','print');
    $invoice = Documents::with(['customer'=>function($q){
        $q->with('customerAddress');
    }, 'documentType', 'products' => function ($query) use ($type) {
        if ($type == 'exam') {
            $query->with([
                'examType' => function ($subquery) {
                    $subquery->with('examCategory');
                }
            ]);
        } else {
            $query->with(['doctor', 'service' => function ($subquery) {
                $subquery->with('specialization', 'doctor');
            }]);
        }
       
    }, 'documentPayments' => function ($subquery) {
        $subquery->with('paymentMode', 'walletItem');
    }, 'documentPaymentTransactions' => function ($q) {
        $q->with('paymentMode');
    }, 'insurance' => function ($query) {
        $query->with('insuranceType');
    }])->where('id', $id)
        ->where('document_is_delete', 0)
        ->first();
    // dd($invoice->products);    
    $action= request('action','print');
    // $footer_view = view('admin.download_invoice_footer', compact('invoice'))->render();
    
    if ($action === 'print') {
        // return view('admin.download_invoice', compact('invoice', 'footer_view'));
        // return view('admin.download_invoice_new', compact('invoice','action'));
        $pdf = PDF::loadView('admin.download_invoice_new', compact('invoice','action'))
        ->setOption('print-media-type', true)
        ->setOption('encoding', 'UTF-8')
        ->setOption('dpi', 96)
        ->setOption('page-size', 'A4');

    // Stream PDF to browser instead of downloading
    return $pdf->stream('invoice.pdf'); 
    } elseif ($action === 'download') {
        // $pdf = PDF::loadView('admin.download_invoice', compact('invoice', 'footer_view'));
        $pdf = PDF::loadView('admin.download_invoice_new', compact('invoice','action'));
        // $pdf->setOption('footer-html', $footer_view);
        $pdf->setOption('print-media-type', true);

        
        return $pdf->download('invoice.pdf');
    }        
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
            return response()->json(['data' => null, 'message' => __('messages.No_records_found')], 404);
        }
    
        return response()->json(['data' => $doctors, 'message' => __('record_found')]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreInvoiceRequest  $request)
    {
        // dd($request->all());
        DB::beginTransaction();

        try {
            // 1. Create Document
            $document = Documents::create([
                'customer_id'              => $request->customer_id,
                'company_id'               => 1,
                'user_id'                  => auth()->id(),
                'document_create_date'     => Carbon::createFromFormat('d/m/Y',$request->document_create_date)->format('Y-m-d'),
                'document_number'          => $request->document_number,
                'document_type'            => $request->document_type ?? 1,
                'customer_recipient_code'  => '',
                'sdi_trans_format'         => '',
                'sdi_tp'                   => '',
                'sdi_currency'             => 1,
                'is_received'              => 0,
                'is_stamp'                 => $request->is_stamp === 'on' ? 1 : 0,
                'stamp'                    => $request->stamp_number,
                // 'stamp_amount'            => $request->stampAmount,
                'opposite_document_accept' => 0,
                'document_notes'           => $request->document_note,
                'created_at'               => now(),
                'updated_at'               => now(),
                'document_amount'=> (float) $request->final_amount,
                'type'                     =>$request->invoice_type??'invoice',
            ]);

            // 2. Add Document Products
            foreach ($request->services as $sp) {
                $document->products()->create([
                    'code'             => '',
                    'product_id'       => null,
                    'document_id'      => $document->id,
                    'price'            => (float) $sp['price'],
                    'quantity'         => 1,
                    'vat'              => $sp['vat_id'],
                    // 'commision'        => (float) $sp['percent'],
                    // 'commision_type'   => $sp['commision_type'],
                    'discount'         => 0,
                    'price_discounted' => (float) $sp['price'],
                    'total_vat'        => (float) $sp['vat_amount'],
                    'total_withoutvat' => (float) $sp['price'],
                    'u_measure'        => null,
                    'total'            => (float) $sp['product_total'],
                    'type'             => 1,
                    'created_at'       => now(),
                    'updated_at'       => now(),
                    // 'description'      => $sp['service_name'],
                    'doctor_id'        => $sp['doctor']??null,
                    'doc_info_id'      => $sp['doctor'] ?? null,
                    'service_id'       => $sp['service_id']??null,
                    'exam_type_id'=> $sp['exam_type_id'] ?? null,
                    // 'doctor_name'      => $sp['doctor_name'],
                    // 'service_name'     => $sp['service_name'],
                ]);
            }

            // 3. Add Payment Info
            $payment = DocumentPayment::create([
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
                "amount"              => (float) $request->total_amount,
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
                "transfar" => 0,
                "relate_document" => 1,
                "payment_date" => Carbon::createFromFormat('d/m/Y',$request->payment_date)->format('Y-m-d') ,
                "wallet_id" => $request->account_type_id ? $request->account_type_id : null,
                "payment_mode_id" => $request->payment_mode,
                "amount" => (float) ($request->final_amount),
                'created_at' => now(),
                'updated_at' => now()
            ]);
            if ($request->has_insurance && $request->has_insurance == 1) {
                DB::table('cml_document_insurances')->updateOrInsert(
                    [
                        'document_id' => $document->id
                    ],
                    [
                        'insurance_id' => $request->insurance_id ?? null,
                        'amount' => $request->deductible_amount ?? 0,
                        'is_stamp_covered' => $request->is_stamp == 'on' ? true : false,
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
        $document = Documents::select('id', 'type')->findOrFail($id);
        $type = $document->type;
    
        $invoice = Documents::with([
            'customer',
            'documentType',
            'products' => function ($query) use ($type) {
                if ($type == 'exam') {
                    $query->with([
                        'examType' => function ($subquery) {
                            $subquery->with('examCategory');
                        }
                    ]);
                } else {
                    $query->with([
                        'doctor',
                        'service' => function ($subquery) {
                            $subquery->with('specialization', 'doctor');
                        }
                    ]);
                }
            },
            'documentPayments' => function ($subquery) {
                $subquery->with('paymentMode', 'walletItem');
            },
            'documentPaymentTransactions' => function ($q) {
                $q->with('paymentMode');
            },
            'insurance' => function ($query) {
                $query->with('insuranceType');
            }
        ])
            ->where('id', $id)
            ->where('document_is_delete', 0)
            ->first();    
    
        return view('admin.invoices.show', compact('invoice'));
    }
    

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $document = Documents::select('id', 'type')->findOrFail($id);
        $type = $document->type;
        $invoice = Documents::with(['customer', 'documentType', 'products' => function ($query) use ($type) {
            if ($type == 'exam') {
                $query->with([
                    'examType' => function ($subquery) {
                        $subquery->with('examCategory');
                    }
                ]);
            } else {
                $query->with(['doctor', 'service' => function ($subquery) {
                    $subquery->with('specialization', 'doctor');
                }]);
            }
           
        }, 'documentPayments' => function ($subquery) {
            $subquery->with('paymentMode', 'walletItem');
        }, 'documentPaymentTransactions' => function ($q) {
            $q->with('paymentMode');
        }, 'insurance' => function ($query) {
            $query->with('insuranceType');
        }])->where('id', $id)
            ->where('document_is_delete', 0)
            ->first();
        // dd($invoice?->products);sss

        $specializations = Category::where('status', 1)
            ->where('is_deleted', 0)
            ->select('id', 'name')
            ->get();

        $vats = DB::select('SELECT * FROM vats WHERE is_delete = 0');

        $insurances = DB::select('SELECT * FROM cml_insurances WHERE is_deleted = 0');
        $payment_mode = DB::select('SELECT * FROM payment_mode');

        $wallets = DB::table('wallet_items')->where('delete_status', '0')->get();
        $documentTypes = DocumentType::first();
        return view('admin.invoices.edit', compact('invoice', 'documentTypes', 'specializations', 'vats', 'payment_mode', 'insurances', 'wallets'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
 
    
     public function update(UpdateInvoiceRequest $request, $id)
     {
        // dd($request->all());
         try {
             DB::beginTransaction();
     
             $document = Documents::findOrFail($id);
             $document->update([
                 'customer_id' => $request->customer_id,
                 'document_type' => $request->document_type,
                 'document_create_date' =>Carbon::createFromFormat('d/m/Y',$request->document_create_date)->format('Y-m-d') ,
                 'document_number' => $request->document_number,
                 'document_amount'=> (float) $request->final_amount,
                 'is_stamp' => $request->is_stamp === 'on' ? 1 : 0,
                 'stamp' => $request->stamp_number,
             ]);
             $existingProductIds = DocumentProduct::where('document_id', $id)->pluck('id')->toArray();
     
             // Step 2: Track IDs from the request
             $submittedProductIds = [];
     
             foreach ($request->services as $key => $service) {
                $productId = isset($service['product_id']) ? (int) $service['product_id'] : null;
            
                if ($productId) {
                    $submittedProductIds[] = $productId;
            
                    $product = DocumentProduct::find($productId);
            
                    if ($product) {
                        if ($request->invoice_type == 'exam'){
                            $product->update([
                         
                                'price' => (float) $service['price'],
                                'vat' => $service['vat_id'], // fix here
                                'total_vat' => (float) $service['vat_amount'],
                                'total_withoutvat' => (float) $service['price'],
                                'total' => (float) $service['product_total'],
                            
                            ]);

                        }
                        else{
                            $product->update([
                                'doctor_id' => $service['doctor'],
                                'price' => (float) $service['price'],
                                'vat' => $service['vat_id'], // fix here
                                'total_vat' => (float) $service['vat_amount'],
                                'total_withoutvat' => (float) $service['price'],
                                'total' => (float) $service['product_total'],
                                'service_id' => $service['service_id'],
                            ]);
                    }
                        
                    }
                } else {
                    // New product
                    DocumentProduct::create([
                        'code' => '',
                        'product_id' => null,
                        'document_id' => $document->id,
                        'price' => (float) $service['price'],
                        'quantity' => 1,
                        'vat' => $service['vat_id'],
                        'discount' => 0,
                        'price_discounted' => (float) $service['price'],
                        'total_vat' => (float) $service['vat_amount'],
                        'total_withoutvat' => (float) $service['price'],
                        'u_measure' => null,
                        'total' => (float) $service['product_total'],
                        'type' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                        'doctor_id' => $service['doctor'],
                        'doc_info_id' => $service['doctor'] ?? null,
                        'service_id' => $service['service_id'],
                    ]);
                }
            }
            $idsToDelete = array_diff($existingProductIds, $submittedProductIds);
if (!empty($idsToDelete)) {
    DocumentProduct::whereIn('id', $idsToDelete)->delete();
}

            
     
             // Payment update...
             $payment = DocumentPayment::where('document_id', $id)->first();
             if ($payment) {
                 $payment->update([
                     "wallet_id" => $request->account_type_id ?? null,
                     "payment_mode_id" => $request->payment_mode,
                     "amount" => (float) $request->total_amount,
                 ]);
             }
             $paymentTransaction = DocumentPaymentTransaction::query()
                 ->where('document_id', $id)
                 ->first();
             if ($paymentTransaction) { 
                $paymentTransaction->update([

                    "payment_date" => Carbon::createFromFormat('d/m/Y',$request->payment_date)->format('Y-m-d'),
                    "wallet_id" => $request->account_type_id ? $request->account_type_id : null,
                    "payment_mode_id" => $request->payment_mode,
                    "amount" => (float) ($request->final_amount),
                    'updated_at' => now()

                ]);
             }    
     
             // Insurance handling...
             if ($request->has_insurance && $request->has_insurance == 1) {
                 DB::table('cml_document_insurances')->updateOrInsert(
                     ['document_id' => $document->id],
                     [
                         'insurance_id' => $request->insurance_id ?? null,
                         'amount' => $request->deductible_amount ?? 0,
                         'is_stamp_covered' => $request->is_stamp == 'on' ? true : false,
                         'insurance_number' => $request->insurance_number,
                         'created_at' => now(),
                         'updated_at' => now()
                     ]
                 );
             } else {
                 DB::table('cml_document_insurances')->where('document_id', $document->id)->delete();
             }
     
             DB::commit();
     
             return response()->json(['success' => true, 'message' => __('Invoice updated successfully')]);
         } catch (Exception $e) {
             DB::rollBack();
     
             return response()->json([
                 'success' => false,
                 'message' => __('Error in updating invoice: ') . $e->getMessage()
             ], 500);
         }
     }
     
    


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $invoice = Documents::findOrFail($id);

        try {
            $invoice->document_is_delete = 1;
            $invoice->save();

            return response()->json(['success' => true, 'message' => 'Invoice deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
