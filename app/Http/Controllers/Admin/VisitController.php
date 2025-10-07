<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EditVisitRequest;
use App\Http\Requests\VisitRequest;
use App\Models\Appointment;
use App\Models\AppointmentProduct;
use App\Models\Category;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\DoctorInfo;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;


class VisitController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function filterSearch(Request $request)
    {


        $searchText = $request->searchText;
        $appointmentDate = $request->appointment_date;
        $status = $request->status;
        $doctorId = $request->doctor_id;
        $perPage = 10;
        $page = $request->page ?? 1;



        $query = Appointment::with(['customer', 'doctor', 'specialization', 'appointmentProducts'])
            ->where('company_id', 1)
            ->whereNull('deleted_at');
        if ($searchText) {
            $query->where(function ($q) use ($searchText) {
                $q->whereHas('customer', function ($q) use ($searchText) {
                    $q->where('first_name', 'LIKE', '%' . $searchText . '%')
                        ->orWhere('last_name', 'LIKE', '%' . $searchText . '%');
                })->orWhereHas('appointmentProducts.doctor', function ($q) use ($searchText) {
                    $q->where('first_name', 'LIKE', '%' . $searchText . '%')
                        ->orWhere('last_name', 'LIKE', '%' . $searchText . '%');
                })
                    // 🔥 Search appointment product specializations
                    ->orWhereHas('appointmentProducts.category', function ($q) use ($searchText) {
                        $q->where('name', 'LIKE', '%' . $searchText . '%');
                    });
            });
        }
        if ($appointmentDate && $appointmentDate !== 'all') {
            $appointmentDate = Carbon::createFromFormat('d/m/Y', $appointmentDate)->format('Y-m-d');
            $query->whereDate('appointment_date', $appointmentDate);
        }
        
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }
        if ($doctorId  && $doctorId !== 'all') {
            $query->whereHas('appointmentProducts', function ($query) {
                $query->where('doctor_id', request()->doctor_id);
            });
        }
        //  $query->orderBy('appointment_date', 'desc')
        //     ->orderBy('appointment_time', 'desc');
        $query->orderBy('created_at', 'desc');

        $appointments = $query->paginate($perPage, ['*'], 'page', $page);

        $view = view('admin.visit.table', compact('appointments'))->render();
        return response()->json([
            'status' => 200,
            'view' => $view,
            'message' => 'Appointments fetched successfully',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {

        $doctors = DoctorInfo::whereNull('deleted_at')
            ->select('id', 'first_name', 'last_name')
            ->orderBy('first_name', 'asc')
            ->orderBy('last_name', 'asc')
            ->get();

        $BookedTodayCount = Appointment::query()
            ->whereDate('created_at', Carbon::today())
            ->count();
        $counts = Appointment::query()
            ->select('status', DB::raw('count(*) as total'))
            ->whereIn('status', ['present', 'completed', 'booked'])
            ->groupBy('status')
            ->pluck('total', 'status');
        // Access counts
        $presentCount = $counts['present'] ?? 0;
        $completedCount = $counts['completed'] ?? 0;
        $bookedCount = $counts['booked'] ?? 0;


        return view('admin.visit.index', compact(
            'doctors',
            'BookedTodayCount',
            'presentCount',
            'completedCount',
            'bookedCount'
        ));
    }
    public function create()
    {

        $customers = Customer::where('is_deleted', '0')
            ->select('id', 'first_name', 'last_name')
            ->get();
        $specializations = Category::where('status', 1)
            ->where('is_deleted', 0)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return view('admin.visit.create', compact('customers', 'specializations'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(VisitRequest $request)
    {
        // dd(Carbon::createFromFormat('d/m/Y',$request->appointment_date)->format('Y-m-d'));
        try {
            DB::beginTransaction();

            if ($request->patient_type === 'new') {
                $customer = Customer::create([
                    'company_name'       => $request->new_patient_surname . ' ' . $request->new_patient_name,
                    'first_name'         => $request->new_patient_name,
                    'last_name'          => $request->new_patient_surname,
                    'date_of_birth'      => Carbon::createFromFormat('d/m/Y', $request->new_patient_date_of_birth)->format('Y-m-d'),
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

            $customerId = $request->patient_type === 'new' ? $customer->id : $request->patient_id;

            $appointment = Appointment::create([
                'doctor_id'         => $request->doctor_id,
                'customer_id'       => $customerId,
                'specialization_id' => $request->specialization_id,
                'company_id'        => 1,
                'appointment_date'  =>  Carbon::createFromFormat('d/m/Y', $request->appointment_date)->format('Y-m-d'),
                'appointment_time'  => $request->appointment_time,
                'visit_type'        => $request->visit_type,
                'notes'             => $request->note,
                // 'cost'              => $request->cost,
                'status'            => 'booked',
                'created_by'        => auth()->id(),
            ]);
            if ($request->has('appointment_products') && is_array($request->appointment_products)) {
                foreach ($request->appointment_products as $product) {
                    AppointmentProduct::create([
                        'appointment_id' => $appointment->id,
                        'doctor_id'   => $product['doctor_id'] ?? null,
                        'category_id' => $product['specialization_id'] ?? null,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status' => 200,
                'success' => true,
                'message' => "Appuntamento creato con successo",
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 500,
                'message' => "Errore interno del server",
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

        $appointment = Appointment::with(['appointmentProducts', 'customer' => function ($customerQuery) {
            $customerQuery->with('customerAddress');
        }, 'doctor', 'specialization'])
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->first();

        if (!$appointment) {
            return response()->json([
                'status' => 404,
                'message' => 'Appointment not found',
            ], 404);
        }

        return view('admin.visit.show', compact('appointment'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $appointment = Appointment::with(['appointmentProducts', 'customer' => function ($customerQuery) {
            $customerQuery->with('customerAddress');
        }, 'doctor', 'specialization'])
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->first();
        // dd($appointment->appointmentProducts);    

        if (!$appointment) {
            return response()->json([
                'status' => 404,
                'message' => 'Appointment not found',
            ], 404);
        }

        // $customers = Customer::where('is_deleted', '0')
        $specializations = Category::where('status', 1)
            ->where('is_deleted', 0)
            ->select('id', 'name')
            ->get();
        if (!empty($appointment->appointment_date)) {
            $appointment->appointment_date = \Carbon\Carbon::parse($appointment->appointment_date)->format('d-m-Y');
        }

        return view('admin.visit.edit', compact('appointment', 'specializations'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(EditVisitRequest $request, $id)
    {
        // dd($request->appointment_products);
        DB::beginTransaction();
        // dd($request->all());

        try {
            $appointment = Appointment::findOrFail($id);

            $appointment->update([
                'appointment_date'    => Carbon::createFromFormat('d/m/Y', $request->appointment_date)->format('Y-m-d'),
                'appointment_time'    => $request->appointment_time,
                'doctor_id'           => $request->doctor_id,
                'customer_id'         => $request->customer_id,
                'status'              => $request->status,
                'notes'               => $request->note,
                'specialization_id'   => $request->specialization_id,
                'visit_type'          => $request->visit_type,
            ]);

            $existingProductIds = [];

            foreach ($request->appointment_products as $product) {
                if (isset($product['id'])) {
                    $appointmentProduct = AppointmentProduct::find($product['id']);
                    if ($appointmentProduct) {
                        $appointmentProduct->update([
                            'category_id' => $product['specialization_id'],
                            'doctor_id'         => $product['doctor_id'],
                        ]);
                        $existingProductIds[] = $appointmentProduct->id;
                    }
                } else {
                    // Insert new
                    $newProduct = AppointmentProduct::create([
                        'appointment_id'     => $appointment->id,
                        'category_id'  => $product['specialization_id'] ?? null,
                        'doctor_id'          => $product['doctor_id'] ?? null,
                    ]);
                    $existingProductIds[] = $newProduct->id;
                }
            }

            // Remove deleted ones
            $appointment->appointmentProducts()
                ->whereNotIn('id', $existingProductIds)
                ->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Appuntamento aggiornato con successo"
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => "Errore durante l'aggiornamento dell'appuntamento",
                'error' => $e->getMessage(), // Optional for debugging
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
            $appointment = Appointment::findOrFail($id);
            $appointment->delete();

            return response()->json([
                'success' => true,
                'message' => 'Appuntamento eliminato con successo.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Si è verificato un errore durante l\'eliminazione dell\'appuntamento.',

            ], 500);
        }
    }

    public function updateAppointmentStatus(Request $request, $id)
    {
        try {
            $appointment = Appointment::find($id);
            $appointment->update([
                'status' => $request->status
            ]);
            return response()->json(['success' => true, 'message' => 'Visita completata (simulazione).']);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => $th->getMessage()]);
        }
    }
    public function printPDF( Request $request)
    {
        $appointmentId= $request->appointment_id;
        $appointmentProductId=$request->appointment_product_id;
        try {
            // $appointmentProducts = AppointmentProduct::query()->with([
            //     'appointment.customer',
            //     'doctor',
            //     'category'
            // ])
            //     ->where('appointment_id', $id)->get();
            $appointment = Appointment::with(['customer',
                'appointmentProducts'=>function ($q) use ($appointmentProductId) {
                    if(!empty($appointmentProductId) ){
                        $q->where('id', $appointmentProductId);
                    }
                },
               'appointmentProducts.category',
                'appointmentProducts.doctor', 
                'appointmentProducts.report'])
                ->where('id', $appointmentId)->first();
            // dd($appointment);
            $action = request('action', 'download');
            if ($action === 'print') {
                return view('admin.appointment-pdf', compact('appointment', 'action'));
            } else {
                $randomString = Str::upper(Str::random(6));
                $currentDate = Carbon::now()->format('Y-m-d');
                $fileName = "report_{$randomString}_{$currentDate}.pdf";
                $pdf = Pdf::loadView('admin.appointment-pdf', compact('appointment', 'action'));
                return $pdf->download($fileName);
            }
        } catch (Exception $e) {
            return response()->json(['data' => null, 'message' => $e->getMessage()], 400);
            // return $this->respondWithError(__('messages.something_went_wrong'));
        }
    }
}
