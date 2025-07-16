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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
    public function store(CreateExamRequest $request)
    {

        try {
            DB::beginTransaction();

            if ($request->patient_type === 'new') {
                $customer = Customer::create([
                    'company_name'       => $request->new_patient_surname . ' ' . $request->new_patient_name,
                    'first_name'         => $request->new_patient_name,
                    'last_name'          => $request->new_patient_surname,
                    'date_of_birth'      => $request->new_patient_date_of_birth,
                    'place_of_birth'     => $request->new_patient_place_of_birth,
                    'province_of_birth'  => $request->new_patient_province,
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
                    'state'          => $request->new_patient_province,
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
            ]);

            $examTypes = collect($request->exam_types, [])->map(function ($type) {
                return [
                    'exam_type_id' => $type
                ];
            });
            $exam->examTypes()->sync($examTypes);

            DB::commit();

            return response()->json([
                'status' => 200,
                'success' => true,
                'message' => 'Appointment created successfully',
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
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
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

        $examCategories = ExamCategory::all();
        $selectedExamCategories = ExamCategory::whereIn('id', $exam->examTypes->pluck('exam_category_id')->toArray())->pluck('id')->toArray();

        if (!$exam) {
            return response()->json([
                'status' => 404,
                'message' => __('messages.No_records_found'),
                'success' => false,
            ], 404);
        }


        return view('admin.exams.show', compact('exam', 'examCategories','selectedExamCategories'));
    }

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
        $query->orderBy('requested_date', 'ASC');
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
        $exam = Exam::with(['customer' => function ($customerQuery) {
            $customerQuery->with('customerAddress');
        }, 'examTypes'])
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->first();




        if (!$exam) {
            return response()->json([
                'status' => 404,
                'message' => __('messages.No_records_found'),
                'success' => false,
            ], 404);
        }

        $examCategories = ExamCategory::all();
        $selectedExamCategories = ExamCategory::whereIn('id', $exam->examTypes->pluck('exam_category_id')->toArray())->pluck('id')->toArray();


        $selectedExamTypeIds = $exam->examTypes->pluck('id')->toArray();



        // Get all exam types for the exam's category
        $examTypes = ExamTypes::whereIn('exam_category_id', $selectedExamCategories)->get();

        return view('admin.exams.edit', compact(
            'exam',
            'examCategories',
            'examTypes',
            'selectedExamTypeIds',
            'selectedExamCategories'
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
            $examTypes = collect($request->exam_types, [])->map(function ($type) {
                return [
                    'exam_type_id' => $type
                ];
            });
            $exam->examTypes()->sync($examTypes);

            DB::commit();

            return response()->json([
                'status' => 200,
                'success' => true,
                'message' => 'Exam updated successfully',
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
}
