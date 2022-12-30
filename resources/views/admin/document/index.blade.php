@extends("layout.master") @section("title") Patient | Centro Medico Lucano @endsection @section("content")
<div class="dashaboard-inner">
   <div class="sec-invoices-documents">
      <div class="header-toolbar d-lg-flex align-items-center">
         <div class="header-title">
            <h2 class="title01">{{ __('messages.document_title') }}</h2>
         </div>
         <div class="toolbar-button-group ml-auto">
            <div class="d-flex align-items-center">
               <div class="d-flex align-items-center flex-wrap invoices-button-list">
                  <div class="invoices-button-item custom_pointer">
                     <a class="btn-item btn-create-page" href="{{route('document-create',[$companyData->last_type_of_document_loaded_id])}}">
                     <span>
                     <img src="/admin/images/iocn-add.svg" alt="">{{ __('messages.document_new_document') }}</span>
                     </a>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="invoices-no-gutter">
         <div class="column-9">
            <div class="card-invoices">
               <div class="invoices-header-toolbar invoice_header_toolbar">
                  <div class="d-lg-flex align-items-center">
                     <div class="col-sm-4 custom_dropdown_document" style="padding-left:0px">
                        <div class="custom_drop">
                           <select class="form-control" name="documentType" id="documentTypeId">
                              @foreach($documentTypes as $doc)
                              <option value="{{$doc->id}}" <?Php if($doc->id ==
                                 $companyData->last_type_of_document_loaded_id){echo 'selected';} ?> >{{$doc->name}}
                              </option>
                              @endforeach
                           </select>
                        </div>
                     </div>
                     <div class="invoices-header-list ml-auto">
                        <!-- <div class="d-flex align-items-center">
                           <div class="invoices-hd-item">
                               <a class="btn-single btn-go-out custom_pointer">
                           <img src="/admin/images/ic-go-out.svg" alt=""> Entrate </a>
                           </div>
                           <div class="invoices-hd-item">
                           <a class="btn-single btn-come-in custom_pointer">
                                   <img src="/admin/images/ic-come-in.svg" alt=""> Uscite </a>
                           </div>
                           <div class="invoices-hd-item">
                               <a class="btn-single btn-excel-sm custom_pointer">
                                   <img src="/admin/images/excel-xm.svg" alt=""> Scarica XLS </a>
                           </div>
                           <div class="invoices-hd-item">
                           <a class="btn-single btn-pdf-xm custom_pointer">
                           <img src="/admin/images/pdf-xm.svg" alt=""> Scarica PDF </a>
                           </div>
                           </div> -->
                     </div>
                  </div>
               </div>
               <div class="section-payments-monthgrid sec-monthgrid-invoices" style="margin-bottom:15px;">
                  <div class="payments-header custom_monthbar_document">
                     <div>
                        <ul class="d-flex">
                           @foreach($monthTotal as $m)
                           <li class="columnheader <?php if(Request::segment(4) == $m['m']) echo 'active'; ?>">
                              <a href="{{route('document', [Request::segment(3),$m['m'],Request::segment(5),1 ])}}"
                                 class="text-pag div">
                              {{$m['m']==1? __('messages.document_month_jan'):''}}
                              {{$m['m']==2? __('messages.document_month_feb'):''}}
                              {{$m['m']==3? __('messages.document_month_march'):''}}
                              {{$m['m']==4? __('messages.document_month_april') :''}}
                              {{$m['m']==5? __('messages.document_month_may') :''}}
                              {{$m['m']==6? __('messages.document_month_june'):''}}
                              {{$m['m']==7? __('messages.document_month_july') :''}}
                              {{$m['m']==8? __('messages.document_month_aug'):''}}
                              {{$m['m']==9? __('messages.document_month_sep'):''}}
                              {{$m['m']==10? __('messages.document_month_oct'):''}}
                              {{$m['m']==11? __('messages.document_month_nov'):''}}
                              {{$m['m']==12?__('messages.document_month_dec'):''}}
                              </a>
                              <div class="w-100 div">
                                 @if(!($m['total_paid_per'] > 0 || $m['total_to_paid_per'] > 0))
                                 <div  class="blank-border">
                                    <img  src="/admin/images/das-line.svg" alt="">
                                 </div>
                                 @endif
                                 @if(($m['total_paid_per'] > 0 || $m['total_to_paid_per'] > 0))
                                 <div class="btn-two-color progress div">
                                    <div role="progressbar" placement="top" tooltipclass="Tooltip-info" aria-valuemin="0"
                                       aria-valuemax="100" class="green-border progress-bar" style="width: {{$m['total_paid_per']}}%;">
                                    </div>
                                    <div role="progressbar" placement="top" tooltipclass="Tooltip-info" aria-valuemin="0"
                                       aria-valuemax="100" class="red-border progress-bar" style="width: {{$m['total_to_paid_per']}}%;"></div>
                                 </div>
                                 @endif
                              </div>
                           </li>
                           @endforeach
                           <li class="columnyear">
                              <span class="text-pag">ANNO</span>
                              <select id="yearId">
                                 <option <?php if(Request::segment(5)==2024) echo 'selected' ; ?> value="2024">2024</option>
                                 <option <?php if(Request::segment(5)==2023) echo 'selected' ; ?> value="2023">2023</option>
                                 <option <?php if(Request::segment(5)==2022) echo 'selected' ; ?> value="2022">2022</option>
                                 <option <?php if(Request::segment(5)==2021) echo 'selected' ; ?> value="2021">2021</option>
                                 <option <?php if(Request::segment(5)==2020) echo 'selected' ; ?> value="2020">2020</option>
                                 <option <?php if(Request::segment(5)==2019) echo 'selected' ; ?> value="2019">2019</option>
                                 <option <?php if(Request::segment(5)==2018) echo 'selected' ; ?> value="2018">2018</option>
                              </select>
                           </li>
                        </ul>
                     </div>
                  </div>
               </div>
               <div class="documents-table-wrapper">
                  <div class="table-responsive">
                     <table class="table table-bordered table-hover table-documents">
                        <thead>
                           <tr>
                              <th>{{__('messages.document_table_Numero')}}</th>
                              <th>{{__('messages.document_table_Data')}}</th>
                              <th>{{__('messages.document_table_Soggetto')}}</th>
                              <th>{{__('messages.document_table_Totale')}}</th>
                              <th>{{__('messages.document_Da_pagare')}}</th>
                              <th>{{__('messages.document_table_Stato')}}</th>
                              <th>{{__('messages.document_table_SDI')}}</th>
                           </tr>
                        </thead>
                        <tbody>
                           @foreach($documentsData as $d)
                           <tr class="active div documentRow" data-id="{{$d->id}}">
                              <td> {{$d->document_number}} / {{$d->document_suffix}}</td>
                              <td>{{date('d.m.Y', strtotime($d->document_create_date))}}</td>
                              <td>
                                 <a class="doc_customer_custom">{{$d->customer_name}}</a>
                              </td>
                              <td>{{$d->TotalToPaid}} €</td>
                              <td class="nagitive-text custom_red_color div"> {{$d->TotalToPaid-$d->TotalPaid}} € </td>
                              <td class="text-center div">
                                 <i class="custom_pointer">
                                 <img placement="top" src="/admin/images/ic-warning-red.svg">
                                 </i>
                              </td>
                              <td class="text-center div">
                              </td>
                           </tr>
                           @endforeach
                           @if(count($documentsData) == 0)
                           <tr class="active div">
                              <td colspan="7">{{__('messages.No_records_found')}}</td>
                           </tr>
                           @endif
                        </tbody>
                     </table>
                     <div class="float-data row custom_page_style"></div>
                  </div>
               </div>
            </div>
         </div>
         <div class="column-3" id="docSidebar" style="height: 100%; ">
            <div class="card-document">
               <div class="block-header">
                  <h3 class="px-0">{{__('messages.document_Fattura')}} 19/10/2022- 17/</h3>
                  <p>
                     <a>{{__('messages.document_RIFUGIO')}} S.R.L.</a>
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
                                          <thead>
                                             <tr>
                                                <th>{{__('messages.document_table_Data')}}</th>
                                                <th>{{__('messages.document_Modalità')}}</th>
                                                <th style="text-align: right;">{{__('messages.document_Importo')}}</th>
                                                <th style="width: 83px;">&nbsp;</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                             <td colspan="7" class="empty-list">{{__('messages.document_Non_ci_sono_pagamenti')}}..</td>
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
                                    <a class="btn-modify">
                                    <img src="/admin/images/ic-modify.svg" alt="">{{__('messages.document_Modifica')}} </a>
                                 </div>
                                 <div class="btn-box-middle">
                                    <a class="btn-remove custom_pointer" style="color: #e84655;">
                                    <img src="/admin/images/ic-remove.svg" alt="">{{__('messages.document_Elimina')}} </a>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>

      </div>
   </div>
</div>
<script>
   $(function () {
       $("#documentTypeId").change(function (e) {
           window.location.href = "{{route('change-document')}}?id=" + $("#documentTypeId").val();
       })

       $("#yearId").change(function (e) {
           let year = $("#yearId").val();
           let doc = {{ Request:: segment(3)
       }};
   let month = {{ Request:: segment(4)}};
   let page = 1;
   window.location.href = `/admin/document/${doc}/${month}/${year}/1`;
       })

   $(".documentRow").click(function (e) {
       let id = $(this).attr("data-id");
       $("#docSidebar").show();
   })


    $(document).on('click','.documentRow',function(){

        $.ajaxSetup({
         headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
         }
      });
            var id = $(this).attr('data-id');
            // alert(id);

            $.ajax({
               type:"post",
               url:"{{ route('document-edit') }}",
               data : {'id' : id},
               success:function(response){
                   console.log(response);

                //    var html = '<tr>';
                //     html += '<td>'+response.document.created_at+'</td>';
                //     // html += '<td>'+response.document.+'</td></tr>';
                //     html += '<td>'+response.document.document_amount+'</td></tr>';
                //     $('#table_data').prepend(html);


               }
            });
   });


   })
</script>
@endsection
