<?php

namespace App\Http\Controllers;

use App\Models\Doctordata;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class DoctordataController extends Controller
{
    // Show the import page with existing doctors
    public function index()
    {
        $doctors = Doctordata::all();
        return view('Doctorimport', compact('doctors'));
    }

    // Handle CSV import from uploaded file
    public function ImportCsv(Request $request)
    {
        // Validate uploaded file
        $request->validate([
            'csv_file' => 'required|mimes:csv,txt',
        ]);

        // Get uploaded file
        $file = $request->file('csv_file');

        if (!$file->isValid()) {
            return back()->with('error', 'Invalid file upload.');
        }

        $filePath = $file->getRealPath();
        $fileHandle = fopen($filePath, 'r');

        $header = fgetcsv($fileHandle);

        $columns = ['first_name', 'last_name', 'email', 'phone', 'specialization'];
        $missing = array_diff($columns, $header);

        if (!empty($missing)) {
            fclose($fileHandle);
            return back()->with('error', 'Missing columns: ' . implode(', ', $missing));
        }

        // Loop through CSV rows
        while (($data = fgetcsv($fileHandle)) !== false) {
            $row = array_combine($header, $data);

            Doctordata::updateOrCreate(
                ['email' => $row['email']],
                [
                    'first_name' => $row['first_name'],
                    'last_name' => $row['last_name'],
                    'phone' => $row['phone'],
                    'specialization' => $row['specialization'],
                ]
            );
        }

        fclose($fileHandle);

        return back()->with('success', 'Doctors imported successfully.');
    }



    public function DoctorListExportCSV(){

        $data=Doctordata::all();
        $filename='Doctorlist.csv';
        $fp=fopen($filename,'w+');
        fputcsv($fp,array('first_name', 'last_name', 'email', 'phone', 'specialization'));

        foreach($data as $row){
            fputcsv($fp,array($row->first_name,$row->last_name,$row->email,$row->phone,$row->specialization));
        }

        fclose($fp);

        $header=array('content-type'=>'text/csv');

        return response()->download($filename,'Doctorlist.csv',$header);
    }
}
