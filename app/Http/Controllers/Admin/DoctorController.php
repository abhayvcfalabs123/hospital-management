<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DoctorInfo;
use App\Models\Specialization;
use App\Models\Category;
use App\Models\DoctorService;

class DoctorController extends Controller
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
        // $all_specialization = Specialization::all();
        $all_specialization = Category::whereNull('parent_id')->where('is_deleted', '0')->get();
        if (!empty($request)) {
            $all_doctor = DoctorInfo::join('categories', 'categories.id', '=', 'doctor_info.specialization_id')
                ->where('first_name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('last_name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('email', 'LIKE', '%' . $request->search . '%')
                ->orWhere('mobile_no', 'LIKE', '%' . $request->search . '%')
                ->orWhere('license_no', 'LIKE', '%' . $request->search . '%')
                ->orWhere('gender', 'LIKE', '%' . $request->search . '%')
                ->select(['doctor_info.*', 'categories.name'])
                ->paginate(30);
            // dd($all_doctor);
        } else {
            $all_doctor = DoctorInfo::join('categories', 'categories.id', '=', 'doctor_info.specialization_id')
                ->select(['doctor_info.*', 'categories.name'])->paginate(30);
            // dd($all_doctor);
        }

        return view('admin.doctor.index', ['i' => $i, 'all_doctor' => $all_doctor, 'all_specialization' => $all_specialization, 'search' => $request->search]);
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

        if ($request->doctor_id == null) {
            $request->validate(
                [
                    'first_name' => 'required',
                    'last_name' => 'required',
                    // 'email'=>'required|email:rfc,dns|unique:doctor_info,email,NULL,id,deleted_at,NULL',
                    // 'mobile_no' => 'required|numeric',
                    'gender' => 'required',

                    'specialization' => 'required'

                ],
                [
                    'first_name.required' =>  __('messages.The_first_name_field_is_required'),
                    'last_name.required' =>  __('messages.The_last_name_field_is_required'),
                    // 'email.required' =>  __('messages.The_email_field_is_required'),
                    // 'mobile_no.required' =>  __('messages.The_mobile_no_field_is_required'),
                    'gender.required' =>  __('messages.The_gender_field_is_required'),
                    'specialization.required' =>  __('messages.The_specialization_field_is_required'),
                    'email.unique' => __('messages.email_exist'),

                ],
                // [
                //     'email.unique' => __('messages.email_exist'),
                // ]

            );
        }
        //  dd($request->all());
        $newUser = DoctorInfo::updateOrCreate(['id' => $request->doctor_id], [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'gender' => $request->gender,
            'email' => $request->email ?? '',
            'mobile_no' => $request->mobile_no ?? '',
            'license_no' => $request->license_no ?? '',
            'specialization_id' => $request->specialization,
        ]);
        if (!empty($request->doctor_id)) {
            return redirect()->back()->with('success', __('messages.doctor_info_update'));
        } else {
            return redirect()->back()->with('success', __('messages.doctor_info_create'));
        }
    }
    /**
     * this function edit
     *
     * @param sting $request
     *
     * @return
     */
    public function edit(Request $request)
    {
        $id = $request->id;
        $data = DoctorInfo::find($id);
        return response()->json([
            'status' => 200,
            'data' => $data,
        ]);
    }
    /**
     * this function Delete
     *
     * @param sting $request
     *
     * @return
     */
    public function delete_new(Request $request)
    {

        $id = $request->id;
        $doctor = DoctorInfo::find($id);
        $request->session()->flash('success', __('messages.doctor_info_delete'));
        $doctor->delete();
        return response()->json([
            'status' => 200,
            'id' => $id
        ]);
    }

    public function getSpecializationDoctors(Request $request)
    {
        $doctors = DoctorService::with(['doctor' => function ($query) {
            $query->orderBy('first_name')
                ->orderBy('last_name');
        }])
            ->where('sub_specialization', $request->specialization_id)
            ->whereHas('doctor', function ($query) {
                $query->whereNotNull('first_name');
                $query->whereNotNull('last_name');
                $query->whereNull('deleted_at');
            })
            ->get()
            ->sortBy(function ($item) {
                return strtolower($item->doctor->first_name . ' ' . $item->doctor->last_name);
            })->values();
            
        if ($doctors->isEmpty()) {
            return response()->json([
                'status' => 404,
                'message' => __('messages.No_doctor_found')
            ]);
        }
        return response()->json([
            'status' => 200,
            'data' => $doctors
        ]);
    }
}
