<?php 
  function getFileStatus($ud){
   if($ud->is_sending === 1 || ($ud->task_status && !$ud->outcome)){ 
       return '<img  placement="top" container="body" data-toggle="tooltip" title="'.__('messages.ts_list_page_tool_tip_added_in_list').'" src="/admin/images/ts-status/ts_in_task_list.svg">';
   } else { 
        if($ud->outcome){
          ?>
              <img  placement="top" onClick="downloadOutCome({{$ud->id}},{{$ud->document_year}},`{{$ud->doc_xml_file_name}}`,`{{$ud->outcome}}`)" container="body" data-toggle="tooltip" title="{{__('messages.ts_list_page_tool_tip_'.$ud->outcome)}}" src="/admin/images/ts-status/{{$ud->outcome}}.svg">
          <?php
          if($ud->is_csv_exists){
            ?>
              <img  placement="top" onClick="downloadOutComeCSV({{$ud->id}},{{$ud->document_year}},`{{$ud->doc_xml_file_name}}`,`{{$ud->outcome}}`)" container="body" data-toggle="tooltip" title="{{__('messages.ts_list_page_tool_tip_csv')}}" src="/admin/images/ts-status/csv.svg">
            <?php
          }
          

          return '';
        }
        if($ud->sdi_operation_id && !$ud->outcome){
            return '<img  placement="top" container="body" data-toggle="tooltip" title="'.__('messages.ts_list_page_tool_tip_added_in_list').'" src="/admin/images/ts-status/ts_in_task_list.svg">';
        }
    } 

    return '<img  placement="top" container="body" data-toggle="tooltip" title="'.__('messages.ts_list_page_tool_tip_no_action_yet').'" src="/admin/images/ts-status/ts.svg">';
  }
?>

<style>
    .table-payments img{
        width: 16px;
        cursor:pointer;
    }
</style>

<table class="table table-payments">
                    <thead>
                        <tr>
                            <th>{{__('messages.ts_list_page_date')}}</th>
                            <th>{{__('messages.ts_list_page_document')}}</th>
                            <th>{{__('messages.ts_list_page_customer')}}</th>
                            <th>{{__('messages.ts_list_page_xml')}}</th>
                            <th>{{__('messages.ts_list_page_taxable')}}</th>
                            <th>{{__('messages.ts_list_page_remainig_to_pay')}}</th>
                            <th>{{__('messages.ts_list_page_total_to_pay')}}</th>
                            <th>{{__('messages.ts_list_page_ts_status')}}</th>
                            <th>{{__('messages.ts_list_page_total_earn')}}</th>
                            <!-- <th>{{__('messages.ts_list_page_total_given')}}</th> -->
                            <th>{{__('messages.ts_list_page_total_action')}}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($resultData as $rd)
                        <tr>
                            <td>{{$rd->date}}</td>
                            <td>{{$rd->documentTypeName}} n° {{$rd->document_number}} {{$rd->document_suffix??''}}</td>
                            <td>{{$rd->customer}}</td>
                            <td>
                                <img placement="top" onClick="downloadXml({{$rd->document_year}},{{$rd->id}},{{$rd->is_sending?$rd->is_sending:0}},`{{$rd->outcome}}`,`{{$rd->doc_xml_file_name}}`)" container="body" data-toggle="tooltip" title="{{__('messages.ts_list_page_tool_tip_download_xml')}}" src="/admin/images/ic-download.svg">
                            </td>
                            <td>
                                <span class="<?Php echo ($rd->expiry_date == 1)? 'text-success' : 'nagitive-text' ?>">
                                {{number_format($rd->total_without_vat??'0.00',2,".")}}
                            </span>
                              
                            </td>
                            <td>
                            <span class="<?Php echo (($rd->totaltopaid-$rd->paid) <= 0 )? 'text-success' : 'nagitive-text' ?>">
                                {{number_format(($rd->totaltopaid-$rd->paid) ??'0.00',2,".")}}
                            </span>
                            </td>
                            <td>
                            <span class="<?Php echo ($rd->expiry_date == 1)? 'text-success' : 'nagitive-text' ?>">    
                            {{number_format($rd->total??'0.00',2,".")}}
                            <span>
                         </td>
                            <td>
                              <?php echo getFileStatus($rd); ?>
                            </td>
                            <td>
                                @if($rd->expiry_date == 1 )
                                <span class="text-success">
                                {{number_format($rd->total??'0.00',2,".")}} 
                               </span>
                                @endif
                            </td>
                          <!--  <td>
                             @if($rd->expiry_date == -1 )
                            <span class="nagitive-text">
                                {{number_format($rd->totaltopaid??'0.00',2,".")}}
                            </span>
                            @endif
                            </td> -->
                            <td>

                                @if( $rd->task_action === 'ts'  ||  $rd->task_action === 'xml' || ($rd->task_action === 'done' && (!$rd->outcome) || $rd->outcome == 'OK')  )
                                <button disabled class="comBtn companyAddBtn">{{__('messages.ts_list_sent_button')}}</button>
                                @endif

                                @if(!( $rd->task_action === 'ts'  ||  $rd->task_action === 'xml' || ($rd->task_action === 'done' && (!$rd->outcome) || $rd->outcome == 'OK'))  )
                                <button data-id="{{$rd->id}}"  class="comBtn companyAddBtn sendToTS">{{__('messages.ts_list_send_button')}}</button>
                                @endif
                            </td>
                            
                          
                        </tr>
                        @endforeach
                    </tbody>


                    <tfoot class="">
                    <tr>
                        <td colspan="7" class="blank-td"></td>
                        <td class="color-o-btn text-center text-center" style="word-break: break-all;">{{__('messages.ts_list_page_summry_without_vat')}}</td>
                        <td class="bg-gray">
                             <div class="d-flex align-items-center justify-content-center text-success">
                                <span > {{number_format($total->total_imp_neg??'0.00',2,".")}} </span>
                                <span>€</span>
                            </div>
                        </td>
                        <td class="bg-gray">
                             <div class="d-flex align-items-center justify-content-center nagitive-text" >
                                <span>{{number_format($total->total_imp_pos??'0.00',2,".")}} </span>
                                <span>€</span>
                            </div>
                        </td>
                       
                    </tr>

                    <tr>
                        <td colspan="7" class="blank-td"></td>
                        <td class="color-o-btn text-center text-center" style="word-break: break-all;">{{__('messages.ts_list_page_summry_vat')}}</td>
                        <td class="bg-gray">
                             <div class="d-flex align-items-center justify-content-center text-success">
                                <span > {{number_format($total->vat_neg??'0.00',2,".")}} </span>
                                <span>€</span>
                            </div>
                        </td>
                        <td class="bg-gray">
                             <div class="d-flex align-items-center justify-content-center nagitive-text" >
                                <span>{{number_format($total->vat??'0.00',2,".")}} </span>
                                <span>€</span>
                            </div>
                        </td>
                       
                    </tr>

                    <tr>
                        <td colspan="7" class="blank-td"></td>
                        <td class="color-o-btn text-center text-center" style="word-break: break-all;">{{__('messages.ts_list_page_summry_total')}}</td>
                        <td class="bg-gray">
                             <div class="d-flex align-items-center justify-content-center text-success">
                                <span > {{number_format($total->total??'0.00',2,".")}} </span>
                                <span>€</span>
                            </div>
                        </td>
                        <td class="bg-gray">
                             <div class="d-flex align-items-center justify-content-center nagitive-text" >
                                <span>{{number_format($total->total_neg??'0.00',2,".")}} </span>
                                <span>€</span>
                            </div>
                        </td>
                       
                    </tr>

                    <tr>
                        <td colspan="7" class="blank-td"></td>
                        <td class="color-o-btn text-center text-center" style="word-break: break-all;">{{__('messages.ts_list_page_summry_vat_diff')}}</td>
                        <td class="bg-gray" colspan="2">
                            @if($total->vat_neg-$total->vat > 0)
                             <div class="d-flex align-items-center justify-content-center text-success">
                                <span > {{number_format(($total->vat_neg-$total->vat)??'0.00',2,".")}} </span>
                                <span>€</span>
                            </div>

                            @endif

                            @if($total->vat_neg-$total->vat <= 0)
                            <div class="d-flex align-items-center justify-content-center nagitive-text">
                                <span > {{number_format($total->vat_neg-$total->vat??'0.00',2,".")}} </span>
                                <span>€</span>
                            </div>
                            @endif
                        </td>
                       
                       
                    </tr>

                    <tr>
                        <td colspan="7" class="blank-td"></td>
                        <td class="color-o-btn text-center text-center" style="word-break: break-all;">{{__('messages.ts_list_page_summry_total_diff')}}</td>
                        <td class="bg-gray" colspan="2">
                            @if($total->total-$total->total_neg > 0)
                             <div class="d-flex align-items-center justify-content-center text-success">
                                <span > {{number_format(($total->total-$total->total_neg)??'0.00',2,".")}} </span>
                                <span>€</span>
                            </div>

                            @endif

                            @if($total->total-$total->total_neg <= 0)
                            <div class="d-flex align-items-center justify-content-center nagitive-text">
                                <span > {{number_format($total->total-$total->total_neg??'0.00',2,".")}} </span>
                                <span>€</span>
                            </div>
                            @endif
                        </td>
                       
                       
                    </tr>
                
                
                </tfoot>
                </table>


                <script>
$(function() {

$('[data-toggle="tooltip"]').tooltip()

$(".sendToTS").click(function(e) {
    var documentId = $(this).attr("data-id");
    $(this).prop('disabled', true);
    $.get('/admin/ts-send?__id=' + documentId, function(result) {
        toastr.success(`{{__('messages.ts_list_page_sent_to_ts')}}`);
        getDataTable();
    })

});

});

function downloadXml(documentDate,documentId,status,outCome,xmlFile) {
  if(!xmlFile){
    return toastr.warning(`{{__('messages.ts_list_page_xml_file_not_ready')}}`);
  }

  window.location.href = `/admin/download-xml/${documentId}/${xmlFile}/${documentDate}`;
}

function downloadOutCome(id, year, file,outcome){
    if(!outcome){
      return toastr.warning(`{{__('messages.ts_list_page_outcome_file_not_ready')}}`);
    }
    window.location.href = `/admin/download-outcome/${id}/${file}/${year}`;
}

function downloadOutComeCSV(id, year, file,outcome){
    if(!outcome){
      return toastr.warning(`{{__('messages.ts_list_page_csv_file_not_ready')}}`);
    }
    window.location.href = `/admin/download-csv/${id}/${file}/${year}`;
}


</script>