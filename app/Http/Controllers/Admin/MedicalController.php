<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\DoctorInfo;
use Carbon\Carbon;
use Illuminate\Http\Request;

use Auth;

class MedicalController extends Controller
{
    public function index()
{
    $user = Auth::user();

    // If doctor login, show only his/her data
    if ($user->user_type == 2) {
        $doctor = DoctorInfo::where('auth_id', $user->id)->first();

        $doctors = collect(); // empty collection by default
        if ($doctor) {
            $doctors = DoctorInfo::query()
                ->where('id', $doctor->id)
                ->whereHas('appointmentProducts')
                ->orderBy('first_name')
                ->orderBy('last_name')
                ->get();
        }
    } else {
        // Admin or other user types => show all doctors
        $doctors = DoctorInfo::query()
            ->whereHas('appointmentProducts')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();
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
