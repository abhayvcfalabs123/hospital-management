<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PatientInfo;
use App\Models\Customer;
use App\Models\CustomerAddress;

use Session;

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

        $i=1;
        if(!empty($request->search)){
            $patient = CustomerAddress::select('customers.*','customer_address.address_line_1', 'customer_address.zip', 'customer_address.city' , 'customer_address.state', 'customer_address.country')
            ->join('customers', 'customers.id', '=', 'customer_address.customer_id')
            ->where(function($query) use ($request){
                $query->where('customers.company_name','LIKE', '%'. $request->search. '%')
                ->orWhere('customer_address.address_line_1','LIKE', '%'. $request->search. '%')
                ->orWhere('customer_address.zip','LIKE', '%'. $request->search. '%')
                ->orWhere('customer_address.city','LIKE', '%'. $request->search. '%')
                ->orWhere('customer_address.state','LIKE', '%'. $request->search. '%')
                ->orWhere('customers.email_pec','LIKE', '%'. $request->search. '%')
                ->orWhere('customers.recipient_code','LIKE', '%'. $request->search. '%')
                ->orWhere('customers.fiscal_code','LIKE', '%'. $request->search. '%')
                ->orWhere('customers.vat_number','LIKE', '%'. $request->search. '%')
                ->orWhere('customer_address.country','LIKE', '%'. $request->search. '%');
            })
            ->where('customers.is_deleted',0)
            ->where('customer_address.is_deleted','=',0)
            ->paginate(10);



        }else{

         $patient = CustomerAddress::join('customers', 'customers.id', '=', 'customer_address.customer_id')
         ->select('customers.*','customer_address.address_line_1', 'customer_address.zip', 'customer_address.city' , 'customer_address.state', 'customer_address.country')
         ->where('customers.is_deleted', '0')
         ->where('customer_address.is_deleted', '0')
         ->paginate(10);
        //  dd($patient);
 }
        return view('admin.patient.index',['i'=>$i,'patient'=>$patient, 'search'=>$request->search]);

        // return view('admin.patient.index',['i'=>$i,'patient'=>$patient, 'search'=>$request->search]);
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
        $request->validate([
            'description' => 'required',
            // 'address' => 'required',
            // 'postal_code' => 'required',
            // 'city' => 'required',
            // 'province' => 'required',
            // 'email_pec' => 'required|email',
            // 'es_code' => 'required',
            // 'fiscal_code' => 'required',
            // 'vat_number' => 'required',
            // 'country' => 'required',

        ]);
// dd($request->all());
        $customer = Customer::updateOrCreate(['id' => $request->patient_id],[
            'company_name' => $request->description,
            'email_pec' => $request->email_pec,
            'vat_number' => $request->vat_number,
            'fiscal_code' => $request->fiscal_code,
            'recipient_code' => $request->es_code,

            'companies_id' =>1,
            // 'first_name' => "amit",
            // 'last_name' => 'panwar',
            // 'is_customer' => 1,
            // 'is_supplier' =>1,
            ]);
            $id = $customer->id;

            $customer_address = CustomerAddress::updateOrCreate(['customer_id' => $request->patient_id],[
                'address_line_1' => $request->address,
                'zip' => $request->postal_code,
                'city' => $request->city,
                'state' => $request->province,
                'country' => $request->country,

                'customer_id' =>$id,
                // 'type' => 'admin',

                ]);

            if(!empty($request->patient_id)){
                return redirect()->back()->with('success',__('messages.patient_info_update'));

            }else{
                return redirect()->back()->with('success',__('messages.patient_info_update'));
            }
    }
    /**
     * this function Edit
     *
     * @param sting $request
     *
     * @return data
     */

        public function edit (Request $request){
        $id = $request->id;
        $patient = CustomerAddress::join('customers', 'customers.id', '=', 'customer_address.customer_id')
        ->where('customers.id', $id)
        ->where('customers.is_deleted', '0')
         ->where('customer_address.is_deleted', '0')
         ->select('customers.*','customer_address.address_line_1', 'customer_address.zip', 'customer_address.city' , 'customer_address.state', 'customer_address.country')
        ->first();
        // $data = PatientInfo::find($id);


            return response()->json([
            'status' =>200,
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
        $patient = Customer::where('id',$id)->update(['is_deleted' => '1']);
        $patients = CustomerAddress::where('customer_id',$id)->update(['is_deleted' => '1']);
        $request->session()->flash('success', __('messages.patient_info_delete'));
        return response()->json([
            'status' => 200,
            'id'=> $id
        ]);

    }

}
