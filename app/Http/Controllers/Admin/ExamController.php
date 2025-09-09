<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateExamRequest;
use App\Http\Requests\UpdateExamRequest;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\DoctorInfo;
use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\ExamTypes;
use App\Models\Material;
use App\Services\ReportService;
// use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class ExamController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {


        $exams = Exam::query()
            ->with(['examTypes', 'customer', 'examCategory'])
            ->orderByDesc('id')
            ->get();
        $readyCounts = Exam::query()
            ->where('status', 'ready')
            ->count();
        $toBeDeliveredCount = Exam::query()
            ->whereNot('status', 'delivered')
            ->count();
        $urgentCount = Exam::query()
            ->whereNot('priority', 'urgent')
            ->count();




        return view('admin.exams.index', compact(
            'exams',
            'readyCounts',
            'toBeDeliveredCount',
            'urgentCount'
        ));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        $examCategories = ExamCategory::all();
        // $doctors = DoctorInfo::all();
        // dd($examCategories);
        return view('admin.exams.create', compact('examCategories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ReportService $reportService, CreateExamRequest $request)
    {  
       
        // return response()->json($response);
        // dd($request->all()); 
        try {
            // dd($request->all());
            // $examTypeData = ExamTypes::whereIn('id', $request->exam_types)
            // ->get(['code', 'material_id', 'anatomical_site_id'])
            // ->toArray();
        
        $listaAnalisi = [];
        foreach ($request->exams as $exam){
            $examCode=ExamTypes::find($exam['exam_type_id'])->code;
            if (!empty($exam['material_id'])) {
                $examMaterial=Material::find($exam['material_id'])->code;
            } else {
                $examMaterial=null;
            }
            // $examMaterial=Material::find($exam['material_id'])->code;
            $item = [
                "codice" => $examCode,
            ];
            
            if (!empty($examMaterial)) {
                $item["materiale"] = $examMaterial;
            }
            
            // if (!empty($exam['anatomical_site_id'])) {
                //     $item["sedeAnatomica"] = $exam['anatomical_site_id'];
             
            // }
        
            $listaAnalisi[] = $item;
        }
        // dd($listaAnalisi);    
            
            if ( !empty($request->customer_id)) {
                $customer= Customer::find($request->customer_id);
           
            $gender="";
            if ($customer->gender="male") {
                $gender="M";
            } else {
                $gender="F";
            }
            $paziente=array(
                "cognome"=>$customer->last_name,
                "nome" =>$customer->first_name,
                "sesso"=>$gender,
                "dataNascita"=> !empty($customer->date_of_birth) ? date('d-m-Y', strtotime($customer->date_of_birth)) : "",
                "codiceFiscale"=> $customer->fiscal_code
            );
                
            }
            else{
                if ($request->new_patient_gender="male") {
                    $gender="M";
                } else {
                    $gender="F";
                }
                $paziente=array(
                    "cognome"=>$request->new_patient_surname,
                    "nome" =>$request->new_patient_name,
                    "sesso"=>$gender,
                    "dataNascita"=> !empty($request->new_patient_date_of_birth) ? date('d-m-Y', strtotime($request->new_patient_date_of_birth)) : "",
                    "codiceFiscale"=> $request->new_patient_tax_code
                );

            }
            
            $identificativo = 'RICHIESTA_' . date('YmdHis');
            $data = [
                'identificativo' => $identificativo,
                'reparto' => "B0417",
                'puntoPrelievo' => "B01",
                'listaDate' => [
                    [
                        'tipo' => 'dataAcc',
                        'data' => date('d-m-Y-H:i')
                    ]
                ],
                'tipoRichiesta' => 'NW',
                'oscuramento' => 'N',
                'tipologiaAccesso' => 'R',
                'paziente' => $paziente,
                'listaAnalisi' => $listaAnalisi
            ];
            // info ('Invio richiesta con i seguenti dati:');
            //   info(print_r($data, true));
            $response = $reportService->callApi(
                '/apiS/accettazione/richiesta', 
                
                $data, 
                'POST', 
                'Test API Call'
            );
          
            if ($response['success']==true){
                // $identificationId=$response['identificativo'];
                // $labelData=$response['listaCampioni'][0]['etichetta'];
                // $codeBar=$response['identificativo'][0]['codabar'];
                $identificationId = $response['identificativo'] ?? null;
    $labelData        = $response['listaCampioni'][0]['etichetta'] ?? null;
    $codeBar          = $response['listaCampioni'][0]['codabar'] ?? null;
                DB::beginTransaction();

            if ($request->patient_type === 'new') {
                $customer = Customer::create([
                    'company_name'       => $request->new_patient_surname . ' ' . $request->new_patient_name,
                    'first_name'         => $request->new_patient_name,
                    'last_name'          => $request->new_patient_surname,
                    'date_of_birth'      => $request->new_patient_date_of_birth,
                    'place_of_birth'     => $request->new_patient_place_of_birth,
                    // 'province_of_birth'  => $request->new_patient_province,
                    'gender'             => $request->new_patient_gender,
                    'email'          => $request->new_patient_email,
                    'fiscal_code'        => $request->new_patient_tax_code,
                    'recipient_code'     => $request->new_patient_es_code ?? null,
                    'phone1'             => $request->new_patient_phone,
                    'companies_id'       => 1,
                    'email_pec' => $request->new_patient_email
                ]);

                CustomerAddress::create([
                    'address_line_1' => $request->new_patient_address,
                    'zip'            => $request->new_patient_postal_code,
                    'city'           => $request->new_patient_city,
                    // 'state'          => $request->new_patient_province,
                    'country'        => $request->new_patient_country,
                    'customer_id'    => $customer->id,
                ]);
            }

            $customerId = $request->patient_type === 'new' ? $customer->id : $request->customer_id;
            $exam =  Exam::create([
                // 'requesting_doctor_id' => $request->doctor_id,
                'customer_id'       => $customerId,
                'company_id'        => 1,
                // 'exam_category_id'        => $request->exam_category_id,
                'requested_date'  => $request->requested_date,
                // 'schedule_date'  => $request->scheduled_date,
                'note'             => $request->note,
                "is_instant_invoice" => ($request->crea_fattura_immediata === 'on'),
                "send_reminder" => ($request->invia_promemoria === 'on'),
                'status'             => "in_progress", // ready , in_process, delivered

                "instructions" => $request->instructions,
                // "priority" => $request->priority,
                'created_by'        => auth()->id(),
                'identification_id' => $identificationId,
                'label_data' => $labelData,
                'codabar' => $codeBar
            ]);

            // $examTypes = collect($request->exam_types, [])->unique();
            // $exam->examTypes()->sync($examTypes);
            $examTypeIds = collect($request->exams)
    ->pluck('exam_type_id') 
    ->unique()              
    ->toArray();           

// Sync the exam types
$exam->examTypes()->sync($examTypeIds);

            DB::commit();

            return response()->json([
                'status' => 200,
                'success' => true,
                'message' => 'Esame creato con successo',
            ]);
            } else {
                return response()->json([
                    'status' => 500,
                    'message' => 'Errore nella creazione della richiesta esterna: ' . ($response['error'] ?? 'Errore sconosciuto'),
                    'success' => false,
                    'error' => $response,
                ], 500);

            }
            
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 500,
                'message' => 'Internal Server Error',
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function show( ReportService $reportService ,$id)
    {
        $exam = Exam::with([
            'customer' => function ($customerQuery) {
                $customerQuery->with('customerAddress');
            },
            'examTypes.examCategory'
        ])
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->first();
            
            $examTypes = $exam->examTypes;
            $examCategories = ExamCategory::with(['examType'])->get();
            
            $selectedExamCategories = $exam->examTypes->pluck('exam_category_id')->unique()->toArray();
            $selectedExamTypeIds = $exam->examTypes->pluck('id')->toArray();
    //         $examTypeData = $exam->examTypes()   // note the parentheses
    // ->get(['code', 'material_id', 'anatomical_site_id'])
    // ->toArray();

// dd($selectedExamCodes);

// $examCategories = ExamCategory::all();
// $identificativo = $exam->identification_id;
// $paziente=array(
//     "cognome"=>$exam->customer->last_name,
//     "nome" =>$exam->customer->first_name,
//     "sesso"=>$exam->customer->gender,
//     "dataNascita"=> !empty($exam->customer->date_of_birth) ? date('d-m-Y', strtotime($exam->customer->date_of_birth)) : "",
//     "codiceFiscale"=> $exam->customer->fiscal_code
// );
//             $listaAnalisi=array();
//             foreach ($examTypeData as $exam) {
//                 $item = [
//                     "codice" => $exam['code'],
//                 ];

//                 if (!empty($exam['material_id'])) {
//                     $item["materiale"] = $exam['material_id'];
//                 }

//                 // if (!empty($exam['anatomical_site_id'])) {
//                 //     $item["sedeAnatomica"] = $exam['anatomical_site_id'];
//                 // }

//                 $listaAnalisi[] = $item;
//             } 
            
            
            // $data = [
            //     'identificativo' => $identificativo ,
            //     'reparto' => "B0417",
            //     'puntoPrelievo' => "B01",
            //     'listaDate' => [
            //         [
            //             'tipo' => 'dataAcc',
            //             'data' => date('d-m-Y-H:i')
            //         ]
            //     ],
            //     'tipoRichiesta' => 'NW',
            //     'oscuramento' => 'N',
            //     'tipologiaAccesso' => 'R',
            //     'paziente' =>$paziente, 
            //     'listaAnalisi' => $listaAnalisi
            // ];
            // dd($data);
                // dd($exam);
            // $response = $reportService->callApi(
            //    '/apiS/accettazione/richiestaReferto',
            // // '/apiS/accettazione/richiestaRefertoSingolo',
            //     $data, 
            //     'POST',
            //  'Scarica Referto per ' . $identificativo
            // );
            // dd($response);

        if (!$exam) {
            return response()->json([
                'status' => 404,
                'message' => __('messages.No_records_found'),
                'success' => false,
            ], 404);
        }


        return view('admin.exams.show', compact(
            'exam',
            'examCategories',
            'selectedExamCategories',
            'selectedExamTypeIds',
            'examCategories',
            'examTypes'
        ));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
   

    public function examFilterSearch(Request $request)
    {
        // dd($request->all());
        $searchText = $request->searchText;
        $examDate = $request->exam_date;
        $status = $request->status;
        // $prority = $request->priority;
        $perPage = 10;
        $page = $request->page ?? 1;

        $query = Exam::with(['examTypes', 'customer', 'examCategory'])
            ->where('company_id', 1)
            ->whereNull('deleted_at');
        if ($searchText) {
            $query->where(function ($q) use ($searchText) {
                $q->whereHas('customer', function ($q) use ($searchText) {
                    $q->where('first_name', 'LIKE', '%' . $searchText . '%')
                        ->orWhere('last_name', 'LIKE', '%' . $searchText . '%')
                        ->orWhere('fiscal_code', 'LIKE', '%' . $searchText . '%');
                });
            })
                ->orWhereHas('examTypes', function ($q) use ($searchText) {
                    $q->where('name', 'LIKE', '%' . $searchText . '%');
                });
        }
        if ($examDate && $examDate !== 'all') {
            $query->whereDate('requested_date', $examDate);
        }
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }
        // if ($prority  && $prority !== 'all') {
        //     $query->where('priority', $prority);
        // }
        $query->orderByDesc('id');
        $exams = $query->paginate($perPage, ['*'], 'page', $page);
        $view = view('admin.exams.table', compact('exams'))->render();
        return response()->json([
            'status' => 200,
            'view' => $view,
            'message' => 'Exam fetched successfully',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $exam = Exam::with(['customer', 'customer.customerAddress', 'examTypes.examCategory'])->findOrFail($id);


        $examTypes = $exam->examTypes;


        $examCategories = ExamCategory::with(['examType'])->get();

        $selectedExamCategories = $exam->examTypes->pluck('exam_category_id')->unique()->toArray();
        $selectedExamTypeIds = $exam->examTypes->pluck('id')->toArray();
        return view('admin.exams.edit', compact(
            'exam',
            'examCategories',
            'selectedExamCategories',
            'selectedExamTypeIds',
            'examTypes'
        ));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateExamRequest $request, $id)
    {
        // dd($request);
        try {
            DB::beginTransaction();

            $exam = Exam::findOrFail($id);
            $exam->update([
                'customer_id' => $request->customer_id,
                // 'requesting_doctor_id' => $request->requesting_doctor_id,
                // 'exam_category_id' => $request->exam_category_id,
                'requested_date' => $request->requested_date,
                // 'schedule_date' => $request->scheduled_date,
                // 'priority' => $request->priority,
                'note' => $request->note,
                "is_instant_invoice" => ($request->crea_fattura_immediata === 'on'),
                "send_reminder" => ($request->invia_promemoria === 'on'),
                'status' => $request->status,
                'instructions' => $request->instructions
            ]);
            $examTypes = collect($request->exam_types, [])->unique();

            $exam->examTypes()->detach();
            $exam->examTypes()->sync($examTypes);


            DB::commit();

            return response()->json([
                'status' => 200,
                'success' => true,
                'message' => 'Esame aggiornato con successo',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 500,
                'message' => 'Internal Server Error',
                'success' => false,
                'error' => $e->getMessage(),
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
        try {
            $appointment = Exam::findOrFail($id);
            $appointment->delete();

            return response()->json([
                'success' => true,
                'message' => 'Esame eliminato con successo.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Si è verificato un errore durante l\'eliminazione dell\'esame.',
            ], 500);
        }
    }
  

    function savePdfFromJson($saveDirectory = 'pdf_files')
    {
        // Read JSON content
        $jsonFilePath = public_path('pdf_res.json');
        $jsonContent = file_get_contents($jsonFilePath);
        $data = json_decode($jsonContent, true);
    
        if (!isset($data['listaRisultati'])) {
            return "No results found in JSON.";
        }
    
        // Ensure directory exists in public/
        $savePath = public_path($saveDirectory);
        if (!file_exists($savePath)) {
            mkdir($savePath, 0777, true);
        }
    
        foreach ($data['listaRisultati'] as $resultIndex => $result) {
            if (isset($result['listaReferti'])) {
                foreach ($result['listaReferti'] as $refertoIndex => $referto) {
                    if (!empty($referto['base64'])) {
                        // Decode Base64 PDF
                        $pdfContent = base64_decode($referto['base64']);
                        // Prepare file name
                        $fileName = $referto['nome'] . '.pdf';
                        // Save directly to public/pdf_files
                        file_put_contents($savePath . '/' . $fileName, $pdfContent);
                    }
                }
            }
        }
    
        return "PDF files saved to public/{$saveDirectory}";
    }
    

}
