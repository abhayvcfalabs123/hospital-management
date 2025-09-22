<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AppointmentProduct;
use App\Models\DoctorInfo;
use Carbon\Carbon;
use Illuminate\Http\Request;

use Auth;
use Session;

class MedicalController extends Controller
{
    public function index()
{
    $user = Auth::user();

    if ($user->user_type == 2) {
        // Doctor login → only their appointments
        $doctor = DoctorInfo::where('auth_id', $user->id)->first();

        $doctors = collect();
        if ($doctor) {
            $doctors = AppointmentProduct::with('doctor')
                ->where('doctor_id', $doctor->id)
                ->get()
                ->pluck('doctor')
                ->unique('id')
                ->sortBy('first_name')
                ->values();
        }
    } else {
        // Admin → all doctors who have appointment products
        $doctors = AppointmentProduct::with('doctor')
        ->whereNotNull('doctor_id')
        ->get()
        ->pluck('doctor')
        ->filter() // remove null values
        ->unique('id')
        ->sortBy('first_name')
        ->values();
    
        // dd($doctors);       
    }

    return view('admin.medical_calendar.index', compact('doctors'));
}

    public function doctorAppointments(Request $request)
    {
        try {

            $startDate = Carbon::parse($request->current_date)->startOfMonth()->toDateString();
            $endDate = Carbon::parse($request->current_date)->endOfMonth()->toDateString();
            $appointments = Appointment::query()
                ->with(['customer','product'=> function ($query) {
                    $query->where('doctor_id', request()->doctor_id)->with('report','doctor','category','category.parent');
                }])
                ->whereBetween('appointment_date', [$startDate, $endDate])
            
                ->whereHas('appointmentProducts', function ($query) use ($request) {
                    $query->where('doctor_id', $request->doctor_id);
                })
                ->get()
                ->groupBy('appointment_date')
                ->sortKeys();
            return response()->json(['data' => $appointments, 'message' => __('record_found')]);
        } catch (\Throwable $th) {
            info($th->getMessage());
            return response()->json(['data' => null, 'message' => __('messages.No_records_found')], 400);
        }
    }
   
}
