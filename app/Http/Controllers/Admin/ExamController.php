<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\DoctorInfo;
use App\Models\Exam;
use App\Models\ExamCategory;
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
            ->with(['examTypes', 'customer', 'doctor', 'examCategory'])
            ->get();
        return view('admin.exams.index', compact('exams'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        $examCategories = ExamCategory::all();
        $doctors = DoctorInfo::all();
        // dd($examCategories);
        return view('admin.exams.create', compact('examCategories', 'doctors'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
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
                    'email_pec'          => $request->new_patient_email,
                    'fiscal_code'        => $request->new_patient_tax_code,
                    'recipient_code'     => $request->new_patient_es_code ?? null,
                    'phone1'             => $request->new_patient_phone,
                    'companies_id'       => 1,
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

            $customerId = $request->patient_type === 'new' ? $customer->id : $request->patient_id;

            $exam =  Exam::create([
                'requesting_doctor_id' => $request->medico_richiedente,
                'customer_id'       => $customerId,
                'company_id'        => 1,
                'exam_category_id'        => $request->categoria_id,
                'requested_date'  => $request->data_richiesta,
                'schedule_date'  => $request->data_prelievo,
                'visit_type'        => $request->visit_type,
                'notes'             => $request->note_clinica,
                'status'             => "ready", // ready , in_process, delivered

                "instructions" => $request->indicazioni_paziente,
                "priority" => $request->priorita,
                'created_by'        => auth()->id(),
            ]);

            $examTypes = collect($request->exam_type, [])->map(function ($type) {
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
