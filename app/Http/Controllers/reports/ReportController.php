<?php

namespace App\Http\Controllers\reports;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReportRequest;
use App\Models\Appointment;
use App\Models\AppointmentProduct;
use App\Models\Report;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PDF;
use Faker\Factory as Faker;
use Illuminate\Support\Str;

class ReportController extends Controller
{

    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    public function store(StoreReportRequest $request)
    {
        $data = $request->validated();
        $data['next_checkup_date'] =  Carbon::createFromFormat('d/m/Y',$request->next_checkup_date)->format('Y-m-d');
        $appointment = AppointmentProduct::find($data['appointment_product_id']);
        $report = Report::updateOrCreate(
            ['appointment_product_id' => $data['appointment_product_id']], 
            $data 
        );
        
        return response()->json([
            'message' => 'Referto salvato con successo.',
            'data' => $data
        ], 201);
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
    public function printPDF($id)
    {
        try {
            $report = Report::with([
                'appointmentProduct',
                'appointmentProduct.doctor',
                'appointmentProduct.appointment.customer',
                'appointmentProduct.appointment.customer.customerAddress',
                'appointmentProduct.category.parent'
                ])->findOrFail($id);
                // dd($report);
            $randomString = Str::upper(Str::random(6));
            $currentDate = Carbon::now()->format('Y-m-d');
            $fileName = "report_{$randomString}_{$currentDate}.pdf"; 
            
            $action= request('action', 'download');

            if ($action === 'print') {
                return view('admin.report-pdf', compact('report','action'));
            }
            elseif ($action === 'download') {
                $pdf = Pdf::loadView('admin.report-pdf', compact('report','action'));
                return $pdf->download($fileName);
            }
    
        } catch (\Throwable $th) {
            info('Error generating PDF: ' . $th->getMessage());
            // return back()->with('error', 'Impossibile generare il PDF al momento.');
        }
    }
    
    
}
