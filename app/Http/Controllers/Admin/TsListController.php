<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use Session;
use Auth, App;

class TsListController extends Controller
{
    public function index(Request $request, $month, $year, $date)
    {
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


        if (!$request->ajax()) {
            $d = cal_days_in_month(CAL_GREGORIAN, $month, $year);
            $documentTotalByMonth = $this->getMonthWiseTotal(1, $year); 

            foreach ($documentTotalByMonth as $dtt) {
                $monthTotal[$dtt->m] = (array) $dtt;
            }



            //dd($resultData);

            return view('admin.ts_list.index', compact('d', 'monthTotal', []));

        } else {
            $resultData = $this->getDocumentList(1, $year, $month);
            $total = (object) ['total_imp_pos' => 0, 'total_imp_neg' => 0, 'vat' => 0, 'vat_neg' => 0, 'total' => 0, 'total_neg' => 0];

            if ($request->input('__send__again__') && $request->input('__send__again__') == 1) {
                foreach ($resultData as $xd) {
                    $this->sendSaveToDb($xd->id);
                }
                $resultData = $this->getDocumentList(1, $year, $month);
            }

            foreach ($resultData as $ddt) {
                if ($ddt->expiry_date == 1) {
                    $total->total_imp_pos = $total->total_imp_pos + $ddt->total_without_vat;
                    $total->vat = $total->vat + $ddt->total_vat;
                    $total->total = $total->total + $ddt->total;
                } else {
                    $total->total_imp_neg = $total->total_imp_neg + $ddt->total_without_vat;
                    $total->vat_neg = $total->vat_neg + $ddt->total_vat;
                    $total->total_neg = $total->total_neg + $ddt->total;
                }
            }


            return view('admin.ts_list.table', compact('resultData', 'total'));
        }

    }

    public function sendToTs(Request $request)
    {
        
        $this->sendSaveToDb($request->input('__id'));

        return json_encode(array('status' => true));

    }

    public function downloadXml($document_id, $xml_file, $year)
    {
        //dd(getcwd());
        $file_path = '/usr/home/cmlrpz/cml_ts_cron/private-files/1/' . $year . '/' . $document_id . '/' . $xml_file;
        if (file_exists($file_path)) {
            // Set the appropriate headers to force the browser to download the file
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename=' . basename($file_path));
            header('Content-Length: ' . filesize($file_path));

            // Read and output the file
            readfile($file_path);
            exit;
        } else {
            // If the file does not exist, you can handle the error accordingly
            session()->flash('ts_download_error', __('messages.ts_page_not_file_ready'));

            return redirect()->back();
        }
    }



    public function downloadNotification($document_id, $xml_file, $year)
    {
        $xml_file = str_replace('.xml', '.pdf', $xml_file);
        $file_path = '/usr/home/cmlrpz/cml_ts_cron/private-files/1/' . $year . '/' . $document_id . '/pdf/' . $xml_file;
        if (file_exists($file_path)) {
            // Set the appropriate headers to force the browser to download the file
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename=' . basename($file_path));
            header('Content-Length: ' . filesize($file_path));

            // Read and output the file
            readfile($file_path);
            exit;
        } else {
            // If the file does not exist, you can handle the error accordingly
            session()->flash('ts_download_error', __('messages.ts_page_not_file_ready'));

            return redirect()->back();
        }
    }


    public function downloadCSVNotification($document_id, $xml_file, $year){
        $xml_file = str_replace('.xml', '.zip', $xml_file);
        $file_path = '/usr/home/cmlrpz/cml_ts_cron/private-files/1/' . $year . '/' . $document_id . '/csv/' . $xml_file;
        if (file_exists($file_path)) {
            // Set the appropriate headers to force the browser to download the file
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename=' . basename($file_path));
            header('Content-Length: ' . filesize($file_path));

            // Read and output the file
            readfile($file_path);
            exit;
        } else {
            // If the file does not exist, you can handle the error accordingly
            session()->flash('ts_download_error', __('messages.ts_page_not_file_ready'));

            return redirect()->back();
        }
    }

    public function manageFileTemp()
    {
    die;
        $query = 'SELECT * FROM ts_operations WHERE outcome is not null';
        $data = DB::select($query);

        for ($i = 0; $i < count($data); $i++) {
            $pdf_file_path = null;
            $csv_file_path = null;
            $xml_file = str_replace('.xml.zip', '.pdf', $data[$i]->nome_file_allegato);
            $csv_file = str_replace('.xml.zip', '.zip', $data[$i]->nome_file_allegato);
            $file_path = '/usr/home/cmlrpz/cml_ts_cron/private-files/1/2023/' . $data[$i]->document_id . '/pdf/' . $xml_file;
           
           
            $csv_path = '/usr/home/cmlrpz/cml_ts_cron/private-files/1/2023/' . $data[$i]->document_id . '/csv/' . $csv_file;
            if (file_exists($file_path)) {
                $pdf_file_path = $xml_file;
            }
            if (file_exists($csv_path)) {
                $csv_file_path = $csv_file;
            }

            DB::table('ts_response_files')->insert([
                'ts_operation_id' => $data[$i]->id,
                'csv_file' => $csv_file_path,
                'pdf_file' => $pdf_file_path,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }

    }

    public function sendSaveToDb($id)
    {
        $canSend = true;
        $query = 'SELECT id, action FROM task_list_ts WHERE invoice_id = ? AND name = "tessera" order by id DESC LIMIT 1  ';
        $isExists = DB::select($query, [$id]);
        if(count($isExists)> 0){
            $canSend = false;
            $extQuery = 'SELECT id from ts_operations WHERE task_id = ? AND outcome = "KO"';
            $taskOutCome = DB::select($extQuery, [$isExists[0]->id]);
            if(count($taskOutCome)> 0){
                $canSend = true;
            }
        }

        

        
        if ($canSend) {
            DB::table('task_list_ts')->insert([
                "company_id" => 1,
                "invoice_id" => $id,
                "name" => 'tessera',
                "action" => 'xml',
                "params" => '{}',
                "status" => 0,
                "for_task" => 'send invoice xml for sign',
                "message" => 'sending file to  ts',
                "created_at" => date('Y-m-d H:i:s'),
                "updated_at" => date('Y-m-d H:i:s')
            ]);
        }
    }


    public function getMonthWiseTotal($compnayId, $year)
    {
        return DB::select('SELECT
        SUM(dt.TotalToPaid-dt.TotalPaid) as total_to_paid,
        SUM(dt.TotalPaid) as total_paid,
        MONTH(d.document_create_date) as m,
        SUM((dt.TotalToPaid/(dt.TotalToPaid+dt.TotalPaid))*100) as total_to_paid_per,
        SUM((dt.TotalPaid/(dt.TotalToPaid+dt.TotalPaid))*100) as total_paid_per


      FROM documents as d
      left JOIN documents_totals as dt
      ON dt.Document_id = d.id
      INNER JOIN document_type as dtype
      ON dtype.id =  d.document_type
      WHERE
      d.company_id = ?
      

      AND YEAr(d.document_create_date) = ?
      AND d.document_is_delete = 0
      AND dtype.sdi_econding IS NOT NULL
      GROUP BY MONTH(d.document_create_date)
      ', [$compnayId, $year]);
    }


    public function getDocumentList($compnayId, $year, $month)
    {
        $query = 'SELECT 
        ttso.status as task_status,
        ttso.action as task_action,

        document_type.name                                documentTypeName,
      doc.id,
      sdi_op1.id                                        AS sdi_operation_id,
      sdi_op1.outcome,
      sdi_op1.protocollo,
      doc.customer_id,
      doc.company_id,
      concat(doc.customer_first_name," ", doc.customer_last_name)                                 AS customer,
      doc.document_status,
      document_xml.sanitized_file_name                  AS doc_xml_file_name,
      doc.is_received,
      doc.document_suffix,
      doc.document_number,
      Date_format(doc.document_create_date, "%d.%m.%Y") date,
      document_type.expiry_date,
      Year(doc.document_create_date)                    AS document_year,
      documents_totals.totaldocument                    AS total,
      documents_totals.totaltopaid,
      Ifnull(documents_totals.totalpaid, 0) *
      IF(document_type.expiry_date = -1, -1, 1
      )         AS paid,
      # sdi_op1.sdi_id,
      document_xml.sdi_trans_format,
      document_type.id                                  document_type_id,
      document_type.opposite_document,
      document_type.sdi_econding,
      sdi_op1.created_at,
      sdi_op1.TYPE                                      TYPE,
      documents_totals.totalwithoutvat1                 AS total_without_vat,
      documents_totals.totalvat                         AS total_vat,
(SELECT count(tl.status) FROM task_list_ts as tl WHERE tl.id = ttso.id AND tl.name = "tessera" AND (tl.action = "ts" OR tl.action = "xml" )  ORDER BY  tl.id DESC LIMIT 1) as is_sending, 
(SELECT tl.status FROM task_list_ts as tl 
INNER JOIN ts_operations as tos 
ON tos.task_id = tl.id
WHERE (tos.outcome is NOT null or tos.outcome = "OK") AND tl.status = 1
ORDER BY  tl.id DESC LIMIT 1) as can_send_again,
(SELECT trs.id from ts_response_files as trs WHERE trs.ts_operation_id = sdi_op1.id AND trs.pdf_file IS NOT NULL LIMIT 1) as is_pdf_exists,
(SELECT trs.id from ts_response_files as trs WHERE trs.ts_operation_id = sdi_op1.id AND trs.csv_file IS NOT NULL LIMIT 1) as is_csv_exists,
sdi_desc.description
FROM   documents AS doc
      inner join document_type
              ON doc.document_type = document_type.id
      inner join documents_totals
              ON doc.id = documents_totals.document_id
              LEFT JOIN task_list_ts as ttso ON ttso.invoice_id = doc.id
              LEFT JOIN (SELECT MAX(id) as last_row , document_id, id FROM ts_operations GROUP BY document_id ) as sdo ON sdo.document_id = doc.id
              left join ts_operations sdi_op1
                     ON (  sdi_op1.id = sdo.last_row AND sdi_op1.task_id = ttso.id) 
              LEFT JOIN sdi_notification_description as sdi_desc ON sdi_op1.outcome = sdi_desc.outcome
      
      left join document_xml
             ON ( sdi_op1.protocollo = document_xml.sdi_id )
             
   WHERE doc.document_is_delete = 0 AND  document_type.sdi_econding IS NOT NULL AND  Year(doc.document_create_date) = ? AND  MONTH(doc.document_create_date) = ? AND doc.company_id = ?
   AND (ttso.id is NULL OR ttso.id IN (SELECT max(id) from task_list_ts WHERE invoice_id = doc.id ))
#AND doc.id = 261
   ORDER BY sdi_op1.stato DESC, doc.id ASC 
   ';
        return DB::select($query, [$year, $month, $compnayId]);
    }

}