<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Appointment;
use Illuminate\Http\Request;

use App\Models\DoctorInfo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Customer;
use App\Models\CustomerAddress;
use Illuminate\Support\Carbon;

class CustomerDetailController extends Controller
{
    public function index(Request $request, $docId)
    {
        $admin = Auth::user();
        $customers = Customer::where(['id' => $docId])->first();
        if (!$customers) {
            return redirect()->to('/admin/404');
        }

        $doctor = DoctorInfo::get();

        $documentsData = DB::select('
        SELECT
        d.id,
        d.customer_first_name,
        d.customer_last_name,
        d.document_number,
        d.document_suffix,
        date_format(d.document_create_date,"%d.%m.%Y") as  document_create_date,
        round(d.stamp_amount, 2) as stamp_amount,
        round(dt.TotalDocument, 2) as TotalDocument,
        round(cdi.amount, 2) as paid_from_customer,
        cdi.is_stamp_covered
      from
        documents as d
        INNER JOIN documents_totals as dt ON dt.document_id = d.id
        LEFT JOIN cml_document_insurances as cdi ON cdi.document_id = d.id
      WHERE
        d.document_is_delete = 0
        AND d.customer_id = ?
        ', [$docId]);

        foreach ($documentsData as $iit) {
            $iit->doctors = DB::select('SELECT doctor_name, service_name FROM document_products WHERE document_id = ?', [$iit->id]);
        }

        return view('admin.customerdetail.index', compact('documentsData', 'doctor', 'customers'));
    }

    public function customerSearch(Request $request)
    {
        $fiscal_code =  $request->fiscal_code;

        $customerData = DB::table('customers')
            ->select('customers.first_name', 'customers.last_name', 'customer_address.city', 'customer_address.state', 'customer_address.country', 'customers.vat_number', 'customers.fiscal_code', 'customer_address.address_line_1', 'customer_address.zip', 'customers.id as customer_id', 'customers.is_signed_privacy', 'customers.fiscal_code', 'customers.company_name')
            ->leftJoin('customer_address', 'customer_address.customer_id', '=', 'customers.id')->where('customers.fiscal_code', $fiscal_code)->where('customers.is_deleted', 0)->first();

        return response()->json([
            'status' => 200,
            'data' => $customerData
        ]);
    }
    public function store(StoreCustomerRequest $request)
    {
        try {
            DB::beginTransaction();

            $customer = Customer::create([
                'company_name'       => $request->last_name . ' ' . $request->first_name,
                'first_name'         => $request->first_name,
                'last_name'          => $request->last_name,
                'date_of_birth'      =>  Carbon::createFromFormat('d/m/Y', $request->date_of_birth)->format('Y-m-d') ,
                'place_of_birth'     => $request->place_of_birth,
                'province_of_birth'  => $request->province_of_birth,
                'gender' => in_array(strtolower($request->gender), ['m', 'male']) ? 'male' : (in_array(strtolower($request->gender), ['f', 'female']) ? 'female' : null),
                'email_pec'              => $request->email,
                'fiscal_code'        => $request->fiscal_code,
                'recipient_code'     => $request->new_patient_es_code ?? null,
                'phone1'             => $request->phone,
                'companies_id'       => 1,
            ]);

            $address = CustomerAddress::create([
                'address_line_1' => $request->address,
                'zip'            => $request->postal_code,
                'city'           => $request->city,
                'state'          => $request->province,
                'country'        => $request->country,
                'customer_id'    => $customer->id,
            ]);

            DB::commit();
            $fullAddress = collect([
                $address->address_line_1,
                $address->city,
                $address->state,
                $address->country,
                $address->zip,
            ])->filter()->implode(', ');

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $customer->id,
                    'full_name' => $customer->first_name . ' ' . $customer->last_name,
                    'fiscal_code' => $customer->fiscal_code,
                    'phone' => $customer->phone1,
                    'full_address' => $fullAddress,
                ],
                'message' => __('Customer created successfully.')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => __('Failed to save customer.')
            ], 500);
        }
    }


    public function customerSearchByTexts(Request $request)
    {
        // dd("this");
        $searchText = $request->search_text;


        $customerData = Customer::with('customerAddress')
            ->where('customers.is_deleted', 0)
            ->when($request->filled('only_fiscal_code'), function ($query) use ($searchText) {
                // If only fiscal code should be searched
                $query->where('customers.fiscal_code', 'LIKE', "%{$searchText}%");
            }, function ($query) use ($searchText) {
                // Otherwise, search across multiple fields
                $query->where(function ($q) use ($searchText) {
                    $q->where('customers.first_name', 'LIKE', "%{$searchText}%")
                        ->orWhere('customers.last_name', 'LIKE', "%{$searchText}%")
                        ->orWhere('customers.phone1', 'LIKE', "%{$searchText}%")
                        ->orWhere('customers.fiscal_code', 'LIKE', "%{$searchText}%")
                        ->orWhereRaw("CONCAT(customers.first_name, ' ', customers.last_name) LIKE ?", ["%{$searchText}%"]);
                });
            })
            ->limit(50)
            ->orderBy('created_at', 'desc')
            ->get();

        if ($customerData->isEmpty()) {
            return response()->json([
                'status' => 404,
                'success' => false,
                'message' => 'No customer found'
            ]);
        }

        return response()->json([
            'status' => 200,
            'success' => true,
            'message' => 'Customer data retrieved successfully',
            'data' => $customerData
        ]);
    }

    public function customerList(Request $request)
    {
        $baseQuery = Customer::where('is_deleted', 0);

        $totalCustomers = (clone $baseQuery)->count();
        $maleCustomers = (clone $baseQuery)->where('gender', 'male')->count();
        $femaleCustomers = (clone $baseQuery)->where('gender', 'female')->count();
        $todayAppointmentPatients = Appointment::whereDate('appointment_date', now()->toDateString())
            ->where('status', '!=', 'cancelled')
            ->count();
        // dd($todayAppointmentPatients);    

        return view('admin.patient.patient_list', compact(
            'totalCustomers',
            'maleCustomers',
            'femaleCustomers',
            'todayAppointmentPatients'
        ));
    }



    public function filterCustomers(Request $request)
    {
        $searchText = $request->searchText;
        $ageRange = $request->filterAge;
        $perPage = 10;
        $page = $request->page ?? 1;

        $query = $query = Customer::with(['customerAddress', 'lastAppointment'])
            ->select('customers.*')
            ->where('is_deleted', 0);


        // Apply search
        if ($searchText) {
            $query->where(function ($q) use ($searchText) {
                $q->where('first_name', 'LIKE', '%' . $searchText . '%')
                    ->orWhere('last_name', 'LIKE', '%' . $searchText . '%')
                    ->orWhere('phone1', 'LIKE', '%' . $searchText . '%')
                    ->orWhere('fiscal_code', 'LIKE', '%' . $searchText . '%')
                    ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%$searchText%"]);
            });
        }

        // Filter by age range
        if ($ageRange && $ageRange !== 'all') {
            [$minAge, $maxAge] = explode('-', $ageRange);
            $query->whereNotNull('date_of_birth')
                ->whereBetween(DB::raw('TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE())'), [(int)$minAge, (int)$maxAge]);
        }
        $customers = $query->orderBy('id', 'DESC')
            ->paginate($perPage, ['*'], 'page', $page);

        $view = view('admin.patient.table', compact('customers'))->render();

        return response()->json([
            'status' => 200,
            'success' => true,
            'message' => 'Filtered customers retrieved successfully',
            'data' => $customers,
            'view' => $view,
        ]);
    }
    public function deleteCustomer($id)
    {
        $customer = Customer::findOrFail($id);

        try {
            $customer->is_deleted = 1;
            $customer->save();

            return response()->json(['success' => true, 'message' => 'Customer deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function show(Customer $customer, Request $request)
    {
        $customer->load('customerAddress');

        if (!$customer) {
            return response()->json(['status' => 404, 'message' => 'Customer not found'], 404);
        }
        if (!empty($customer->date_of_birth)) {
            $customer->date_of_birth = \Carbon\Carbon::parse($customer->date_of_birth)->format('d-m-Y');
        }
        // dd($customer);
        return response()->json([
            'status' => 200,
            'data' => $customer,
            'message' => 'Customer details retrieved successfully'
        ]);
    }

    public function update(UpdateCustomerRequest $request, Customer $customer)
    {
        try {
            DB::beginTransaction();

            $customer->update([
                'company_name'       => $request->last_name . ' ' . $request->first_name,
                'first_name'         => $request->first_name,
                'last_name'          => $request->last_name,
                'date_of_birth'      => Carbon::createFromFormat('d/m/Y', $request->date_of_birth)->format('Y-m-d'),
                'place_of_birth'     => $request->place_of_birth,
                'province_of_birth'  => $request->province_of_birth,
                'gender' => in_array(strtolower($request->gender), ['m', 'male']) ? 'male' : (in_array(strtolower($request->gender), ['f', 'female']) ? 'female' : null),

                'email_pec'          => $request->email,
                'fiscal_code'        => $request->fiscal_code,
                'recipient_code'     => $request->new_patient_es_code ?? null,
                'phone1'             => $request->phone,
            ]);

            $address = CustomerAddress::where('customer_id', $customer->id)->first();
            if ($address) {
                $address->update([
                    'address_line_1' => $request->address,
                    'zip'            => $request->postal_code,
                    'city'           => $request->city,
                    'state'          => $request->province,
                    'country'        => $request->country,
                ]);
            } else {
                CustomerAddress::create([
                    'address_line_1' => $request->address,
                    'zip'            => $request->postal_code,
                    'city'           => $request->city,
                    'state'          => $request->province,
                    'country'        => $request->country,
                    'customer_id'    => $customer->id,
                ]);
            }

            DB::commit();

            $fullAddress = collect([
                $request->address,
                $request->city,
                $request->province,
                $request->country,
                $request->postal_code,
            ])->filter()->implode(', ');

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $customer->id,
                    'full_name' => $customer->first_name . ' ' . $customer->last_name,
                    'fiscal_code' => $customer->fiscal_code,
                    'phone' => $customer->phone1,
                    'full_address' => $fullAddress,
                ],
                'message' => __('Paziente aggiornato con successo.')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => __('Impossibile aggiornare il paziente.')
            ], 500);
        }
    }
}
