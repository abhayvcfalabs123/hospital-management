<style>
   .doc_customer_custom{
      color: #276abf !important;
   }
</style>

<div class="card-document">
               <div class="block-header">
                  <h3 class="px-0">{{$documentData[0]->doc_name}} {{date('d.m.Y',strtotime($documentData[0]->document_create_date))}} - {{$documentData[0]->document_number}}/{{$documentData[0]->document_suffix}}</h3>
                  <p>
                     <a>{{$documentData[0]->customer_first_name}} {{$documentData[0]->customer_last_name}}</a>
                  </p>
               </div>
               <div class="sec-service-cost">
                  <div class="service-cost-inner">
                     <div class="card-payment block-simple">
                        <div class="block-title-header">
                           <div class="d-flex align-items-center">
                              <div class="block-title">{{__('messages.document_Pagamenti')}}</div>
                              <!-- <div class="ml-auto custom_color">
                                 <button class="btn-register-payment" style="border: 0px;">
                                     <img src="/admin/images/ic-register-payment.svg" alt=""> Registra pagamento
                                 </button>
                                 </div> -->
                           </div>
                        </div>
                        <div class="body-item">
                           <div class="table-responsive">
                              <table class="table table-small-main table-bordered payment-table-small">
                                 <div class="col-12">
                                    <div class="row">
                                       <table class="table table-bordered text-center">
                                          <thead style="background-color: #f6f6f6">
                                             <tr>
                                                <th>{{__('messages.document_table_Data')}}</th>
                                                <th>{{__('messages.document_Modalità')}}</th>
                                                <th style="text-align: right;">{{__('messages.document_Importo')}}</th>
                                                <th style="width: 83px;">&nbsp;</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                            @if(count($documentPaymentsData) ==0 )
                                             <td colspan="7" class="empty-list">{{__('messages.document_Non_ci_sono_pagamenti')}}..</td>
                                          @endif
                                          @foreach($documentPaymentsData as $d)

                                             <tr>
                                                <td>{{date('d.m.Y',strtotime($d->expire_date))}}</td>
                                                <td>{{$d->name}}</td>
                                                <td>{{$d->amount}} &euro;</td>
                                                <td>

                                                      <a href="javascript:void(0)" placement="top" container="body" data-toggle="tooltip" title="{{__('messages.document_payment_list_paid_icon_tooltip')}}">
                                                        <i class="custom_pointer">
                                                            <img placement="top" src="/admin/images/ic-check-progress.svg">
                                                            </i>
                                                      </a>

                                                  </td>
                                             </tr>
                                             @endforeach

                                            </tbody>
                                       </table>
                                    </div>
                                 </div>
                              </table>
                           </div>
                        </div>
                        <div class="footer-item">
                           <div class="button-group-top">
                              <div class="button-group-row d-flex align-items-center">
                                 <!-- <div class="button-box custom_color">
                                    <a class="btn-duplicate">
                                        <img src="/admin/images/ic-duplicate.svg" alt=""> Duplica </a>
                                    </div>
                                    <div class="button-box custom_color">
                                    <a class="btn-print">
                                        <img src="/admin/images/ic-print.svg" alt=""> Stampa </a>
                                    </div> -->
                                 <div class="button-box custom_color">
                                    <a class="btn-modify" href="{{url('admin/document_edit/'.$documentData[0]->id) }}">
                                    <img src="/admin/images/ic-modify.svg" alt="">{{__('messages.document_Modifica')}} </a>
                                 </div>
                                 <div class="btn-box-middle">
                                    {{-- <a href="{{url('admin/document_delete/'.$documentData[0]->id) }}" class="btn-remove custom_pointer"  style="color: #e84655;" >
                                    <img src="/admin/images/ic-remove.svg" alt="">{{__('messages.document_Elimina')}} </a> --}}
                                       <button style="width: 100%; background-color:white" type="button" data-id={{ $documentData[0]->id }}  value={{ $documentData[0]->id}}  class="btn-remove custom_pointer document_delete"  style="color: #e84655;" >
                                    <img src="/admin/images/ic-remove.svg" alt="">{{__('messages.document_Elimina')}} </button>
                                 </div>
                                 <div class="button-box custom_color">
                                    <a class="btn-modify" href="{{url('admin/document_invoice/'.$documentData[0]->id) }}" >
                                    <img src="/admin/images/ic-print.svg" alt="">{{__('messages.invoice')}}</a>
                                 </div>

                                 <div class="button-box custom_color">
                                    <a class="btn-modify" onClick="printInvoice({{$documentData[0]->id}})" href="javascript:void(0)" >
                                    <img src="/admin/images/ic-print.svg" alt="">{{__('messages.document_invoice_print')}}</a>
                                 </div>

                              </div>
                           </div>

                           <div class="button-group-top" style="margin-top:8px;">
                              <div class="button-group-row d-flex align-items-center">
                                
                                 <div class="button-box custom_color">
                                 <a class="btn-modify generateDocument"  data-html="true"  href="javascript:void(0)" data-toggle="popover" title="{{__('messages.document_select_generate_document')}}" data-content='' >
                                    <img src="/admin/images/ic-genera.svg" alt="">{{__('messages.document_generate')}}</a>
                                 </div>

                                 <div class="button-box custom_color">
                                 <a class="btn-modify" data-toggle="modal" data-target="#productModel" href="javascript:void(0)" >
                                    <img src="/admin/images/ic-print.svg" alt="">{{__('messages.document_declaration_print')}}</a>
                                 </div>
                                

                              </div>
                           </div>
                           
                        </div>


                     </div>
                  </div>
               </div>
            </div>


          

            <script type="text/javascript">
               $(function () {
                  $('[data-toggle="tooltip"]').tooltip()
               })

               function printInvoice(invoiceId){
                  $.get('/admin/document/print/'+invoiceId,
                     function (data, textStatus, jqXHR) {

                        w = window.open(window.location.href,'', "width=0,height=0");
                        w.document.open();
                        w.document.write(data);
                        w.document.write(data);
                        <?php
                        if(count($ensu) && $ensu[0]->insurance_id){
                           ?>
w.document.write(data);
                           <?php
                        }
                        ?>


                  });
               }

               $("#saveCustInfo").click(function(){
                  window.location.href = "/admin/document/dec-print?txt="+$("#txtVal").val();
               })


               $(function () {
  $('.generateDocument').popover({
    container: 'body',
    html: true,
    placement: 'left',
    content: function(){
      return `<ul class="list-group list-group-flush">
      @foreach($generateDocuments as $gdt)
  <li class="list-group-item"><a href="/admin/generate/{{$documentData[0]->id}}/{{$gdt->id}}" class="doc_customer_custom">{{$gdt->name}}</a></li>
@endforeach
</ul>`;
    }
  })
})

$('body').on('click', function (e) {
    $('[data-toggle=popover]').each(function () {
        // hide any open popovers when the anywhere else in the body is clicked
        if (!$(this).is(e.target) && $(this).has(e.target).length === 0 && $('.popover').has(e.target).length === 0) {
            $(this).popover('hide');
        }
    });
});

            </script>






<div class="modal fade document_edit_modal" id="productModel"  role="dialog" aria-labelledby="productModel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
     <div class="modal-content">
         <div class="modal-body">
            <span class="form_bg_icon">
               <img src="/admin/images/documents/form_bg_icon.svg" alt="bg icon">
            </span>
            <div class="modal-header">
               <h5 class="modal-title" id="document_edit_modal">{{__('messages.document_create_print_declaration_Model')}}</h5>
               <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
               </button>
            </div>

            <div class="document_edit_form">
               <div class="row">
                  <div class="col-lg-12">
                     <textarea style="height: 242px;" id="txtVal" class="form-control">Il Sig. {{$documentData[0]->customer_name}} Codice Fiscale {{$documentData[0]->customer_fiscal_code}}, si è recato oggi
dalle ore 9:00 alle ore 11:00 presso la nostra Struttura Sanitaria per effettuare
accertamenti clinici.</textarea>
                  </div>
               </div>
            </div>
         </div>
         <div class="modal-footer">
            <button class="btn btn-modal-save doc_savebtn" id="saveCustInfo"  type="submit">{{__('messages.document_download_declaration_form')}}</button>
         </div>
     </div>
   </div>
 </div>


