<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use App\Models\DoctorInfo;
use App\Models\Customer;
use App\Models\CustomerAddress;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;



class PatientController extends Controller
{
    /**
     * this function Index
     *
     * @param sting $request
     *
     * @return
     */
    public function index(Request $request)
    {

        $i = 1;
        if (!empty($request->search)) {
            $patient = CustomerAddress::select('customers.*', 'customer_address.address_line_1', 'customer_address.zip', 'customer_address.city', 'customer_address.state', 'customer_address.country')
                ->join('customers', 'customers.id', '=', 'customer_address.customer_id')
                ->where(function ($query) use ($request) {
                    $query->where('customers.company_name', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('customer_address.address_line_1', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('customer_address.zip', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('customer_address.city', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('customer_address.state', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('customers.email_pec', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('customers.phone1', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('customers.fiscal_code', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('customers.vat_number', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('customers.first_name', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('customers.last_name', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('customer_address.country', 'LIKE', '%' . $request->search . '%');
                })
                ->where('customers.is_deleted', 0)
                ->where('customer_address.is_deleted', '=', 0)
                ->paginate(50);
        } else {

            $patient = CustomerAddress::join('customers', 'customers.id', '=', 'customer_address.customer_id')
                ->select('customers.*', 'customer_address.address_line_1', 'customer_address.zip', 'customer_address.city', 'customer_address.state', 'customer_address.country')
                ->where('customers.is_deleted', '0')
                //->where('customer_address.is_deleted', '0')
                ->paginate(50);
            //  dd($patient);
        }
        //dd($patient);
        return view('admin.patient.index', ['i' => $i, 'patient' => $patient, 'search' => $request->search]);

        // return view('admin.patient.index',['i'=>$i,'patient'=>$patient, 'search'=>$request->search]);
    }


    function exportPaitent(Request $request)
    {
        // $patient = CustomerAddress::select('customers.*', 'customer_address.address_line_1', 'customer_address.zip', 'customer_address.city', 'customer_address.state', 'customer_address.country')
        //     ->join('customers', 'customers.id', '=', 'customer_address.customer_id')

        //     ->where('customers.is_deleted', 0)
        //     ->where('customer_address.is_deleted', '=', 0)->get();

        // header("Content-Type: application/xls");
        // header("Content-Disposition: attachment; filename=filename.xls");
        // header("Pragma: no-cache");
        // header("Expires: 0");


        // $html = view('admin.patient.xls', ['patient' => $patient]);
        // echo $html;
        $data = Customer::with(['customerAddress', 'appointments.doctor'])->get();

        $filename = 'Patients.csv';
        $fp = fopen($filename, 'w+');
        fprintf($fp, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM

        // Use TAB as delimiter
        $delimiter = "\t";

        fputcsv($fp, [
            'First Name',
            'Last Name',
            'Email',
            'Phone',
            'Address Line 1',
            'City',
            'State',
            'Doctor Name(s)'
        ], $delimiter);

        foreach ($data as $customer) {
            $address = $customer->customerAddress;

            $doctorNames = $customer->appointments
                ->map(function ($appointment) {
                    return $appointment->doctors->map(function ($doctor) {
                        return trim($doctor->first_name . ' ' . $doctor->last_name);
                    });
                })
                ->flatten()      // nested collections ko ek flat list me convert kare
                ->unique()       // duplicate doctor names remove kare
                ->join(', ');    // comma separated


            fputcsv($fp, [
                $customer->first_name,
                $customer->last_name,
                $customer->email,
                $customer->phone,
                $address->address_line_1 ?? '',
                $address->city ?? '',
                $address->state ?? '',
                $doctorNames
            ], $delimiter);
        }

        fclose($fp);

        $headers = ['Content-Type' => 'text/csv'];

        return response()->download($filename, 'patients.csv', $headers);
    }

    /**
     * this function Store
     *
     * @param sting $request
     *
     * @return
     */

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate(
            [
                'postal_code' => 'numeric',
                'name' => 'required',
                'surname' => 'required',
            ],
            [
                'name.required' => __('messages.The_name_field_is_required'),
                'surname.required' => __('messages.The_surname_field_is_required'),
                'postal_code.numeric' => __('messages.Postal_code_must_be_number'),
            ]
        );
        $customer = Customer::updateOrCreate(['id' => $request->patient_id], [
            'company_name' => $request->surname . ' ' . $request->name,
            'first_name' => $request->name,
            'last_name' => $request->surname,
            'email_pec' => $request->email_pec,
            'vat_number' => $request->vat_number,
            'fiscal_code' => $request->fiscal_code,
            'phone1' => $request->phone1,
            'date_of_birth' => $request->date_of_birth,
            'place_of_birth' => $request->place_of_birth,
            'province_of_birth' => $request->province_of_birth,
            'gender' => $request->gender,

            'companies_id' => 1,
            // 'first_name' => "amit",
            // 'last_name' => 'panwar',
            // 'is_customer' => 1,
            // 'is_supplier' =>1,
        ]);
        $id = $customer->id;

        $customer_address = CustomerAddress::updateOrCreate(['customer_id' => $request->patient_id], [
            'address_line_1' => $request->address,
            'zip' => $request->postal_code,
            'city' => $request->city,
            'state' => $request->province,
            'country' => $request->country,


            'customer_id' => $id,
            // 'type' => 'admin',

        ]);

        if (!empty($request->patient_id)) {
            return redirect()->back()->with('success', __('messages.patient_info_update'));
        } else {
            return redirect()->back()->with('success', __('messages.patient_info_create'));
        }
    }
    /**
     * this function Edit
     *
     * @param sting $request
     *
     * @return data
     */

    public function edit(Request $request)
    {
        $id = $request->id;
        $patient = CustomerAddress::join('customers', 'customers.id', '=', 'customer_address.customer_id')
            ->where('customers.id', $id)
            ->where('customers.is_deleted', '0')
            ->where('customer_address.is_deleted', '0')
            ->select('customers.*', 'customer_address.address_line_1', 'customer_address.zip', 'customer_address.city', 'customer_address.state', 'customer_address.country', 'customers.is_signed_privacy', 'customers.fiscal_code', 'customers.company_name')
            ->first();
        // $data = PatientInfo::find($id);


        return response()->json([
            'status' => 200,
            'data' => $patient
        ]);
    }

    /* @param sting $request
     *
     * @return data
     */
    public function delete(Request $request)
    {
        $id = $request->id;
        $patient = Customer::where('id', $id)->update(['is_deleted' => '1']);
        $patients = CustomerAddress::where('customer_id', $id)->update(['is_deleted' => '1']);
        $request->session()->flash('success', __('messages.patient_info_delete'));
        return response()->json([
            'status' => 200,
            'id' => $id
        ]);
    }

    // public function patientPayment(Request $request)
    // {

    //     // return redirect()->route('payment');
    //     return view('admin.patient.patient_payment');
    // }

    public function patientPayment(Request $request, $docId, $patient_id, $month, $year)
    {
        // dd($patient_id);
        $admin = Auth::user();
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

        $d = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        // $doctor = DocumentProduct::get();
        $doctor = DoctorInfo::all();
        $patient = Customer::find($patient_id);
        $patient_address = CustomerAddress::find($patient_id);

        //

        $documentsData = DB::table('documents')
            ->join('document_products', 'documents.id', '=', 'document_products.document_id')
            ->join('documents_totals', 'documents.id', '=', 'documents_totals.Document_id')
            ->where('documents.customer_id', $patient_id)
            ->where('documents.document_is_delete', 0)
            // ->where('document_create_date', $year.'-'.$month)
            ->whereYear('document_products.created_at', $year)
            ->whereMonth('document_products.created_at', $month)
            ->select('documents.*', 'document_products.doctor_name', 'documents_totals.TotalToPaid', 'documents_totals.TotalPaid')
            // ->get();
            // $documentsData = Documents::where('document_create_date', $year.'-'.$month.'-'.$date)
            ->paginate(30);
        // dd($documentsData);

        return view('admin.patient.patient_payment', compact('monthTotal', 'documentTotalCount', 'documentsData', 'd', 'doctor', 'patient'));
    }

    public function patientPaymentDoctorSearch(Request $request)
    {
        if (!empty($request->id)) {

            $documentsData = DB::table('document_products')
                ->join("documents", "documents.id", "=", "document_products.document_id")
                ->join("documents_totals", "documents.id", "=", "documents_totals.Document_id")
                ->where('documents.customer_id', $request->patient_id)
                ->whereYear('document_products.created_at', $request->year)
                ->whereMonth('document_products.created_at', $request->month)

                ->where('document_products.doctor_id', $request->id)
                // ->where('documents.document_create_date', $date)->where('customer_name','LIKE', '%'. $request->search. '%')
                ->where('documents.document_is_delete', 0)
                ->select('documents.*', 'document_products.doctor_name', 'documents_totals.TotalToPaid', 'documents_totals.TotalPaid')

                // ->paginate(5);
                ->get();

            // dd($documentsData);
        }

        return response()->json([
            'status' => 200,
            'data' => $documentsData
        ]);
    }
}
