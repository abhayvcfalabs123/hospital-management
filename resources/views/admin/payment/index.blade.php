@extends('layout.master')
<link rel="stylesheet" href={{ asset('admin/css/delete-confirm-popup.css') }}>
<style>
    .select2-dropdown{
        width: 350px!important;
    }
    .select2-selection{
        width: 350px!important;
    }
    
    .select2-selection__arrow{
        display:none;
    }
</style>
@section('title')
    {{__('messages.Payment_title')}} | {{ __('messages.title') }}
@endsection
@section('content')
    <div class="dashaboard-inner">
        <div class="header-toolbar d-lg-flex align-items-center">
            <div class="header-title">
                <h2 class="title01">{{ __('messages.Payment_PAGAMENTI') }}</h2>
            </div>
            <div class="product-services-toolbar ml-auto">
                <ul class="d-flex align-items-center flex-wrap">
                    <li>
                        <a href="{{route('exportXLSData', [Request::segment(3),Request::segment(4),Request::segment(5),Request::segment(6),Request::segment(7)])}}?doc_id={{ app('request')->input('doc_id')}}&from={{ app('request')->input('from')}}&to={{ app('request')->input('to')}}" class="btn-services  btn-item btn-excel">
                             <span>
                                <img width="15" src={{ asset("admin/images/icon-excel.svg") }} alt="">{{ __('messages.Payment_page_export_xls') }}
                             </span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="section-payments-monthgrid">
            <div class="payments-header">
                <ul class="d-flex">
                    @foreach ($monthTotal as $m)
                        <li onClick="window.location.href =  `{{route('payment', [Request::segment(3),$m['m'],Request::segment(5),1 ,Request::segment(7)])}}?doc_id={{ app('request')->input('doc_id')}}` " class="columnheader <?php if (Request::segment(4) == $m['m']) {
                            echo 'active';
                        } ?>">
                            <a style="padding-bottom: 25px" href="{{route('payment', [Request::segment(3),$m['m'],Request::segment(5),1,Request::segment(7)])}}?doc_id={{ app('request')->input('doc_id')}}" class="text-pag div">
                                {{ $m['m'] == 1 ? __('messages.payment_month_jan') : '' }}
                                {{ $m['m'] == 2 ? __('messages.payment_month_feb') : '' }}
                                {{ $m['m'] == 3 ? __('messages.payment_month_march') : '' }}
                                {{ $m['m'] == 4 ? __('messages.payment_month_april') : '' }}
                                {{ $m['m'] == 5 ? __('messages.payment_month_may') : '' }}
                                {{ $m['m'] == 6 ? __('messages.payment_month_june') : '' }}
                                {{ $m['m'] == 7 ? __('messages.payment_month_july') : '' }}
                                {{ $m['m'] == 8 ? __('messages.payment_month_aug') : '' }}
                                {{ $m['m'] == 9 ? __('messages.payment_month_sep') : '' }}
                                {{ $m['m'] == 10 ? __('messages.payment_month_oct') : '' }}
                                {{ $m['m'] == 11 ? __('messages.payment_month_nov') : '' }}
                                {{ $m['m'] == 12 ? __('messages.payment_month_dec') : '' }}
                            </a>
                                <div class="w-100 div">
                                    @if(!($m['total_paid_per'] > 0 || $m['total_to_paid_per'] > 0))
                                    <div  class="blank-border">
                                    <img  src="/admin/images/das-line.svg" alt="">
                                    </div>
                                    @endif
                                    @if(($m['total_paid_per'] > 0 || $m['total_to_paid_per'] > 0))
                                    <div class="btn-two-color progress div">
                                    <div role="progressbar" placement="top" data-toggle="tooltip" title="{{number_format($m['total_paid'],2)}} {{__('messages.document_month_paid')}}" aria-valuemin="0"
                                        aria-valuemax="100" class="green-border progress-bar" style="width: {{$m['total_paid_per']}}%;">
                                    </div>
                                    <div role="progressbar" data-toggle="tooltip" title="{{number_format($m['total_to_paid'],2)}} {{__('messages.document_month_to_paid')}}" placement="top" tooltipclass="Tooltip-info" aria-valuemin="0"
                                        aria-valuemax="100" class="red-border progress-bar" style="width: {{$m['total_to_paid_per']}}%;"></div>
                                    </div>
                                    @endif
                                </div>
                        </li>
                    @endforeach
                    <li>
                        <span class="text-pag">{{ __('messages.payment_ANNO') }}</span>
                        <select id="yearId">
                            <option <?php if (Request::segment(5) == 2028) {
                                echo 'selected';
                            } ?> value="2028">2028</option>
                            <option <?php if (Request::segment(5) == 2027) {
                                echo 'selected';
                            } ?> value="2027">2027</option>
                            <option <?php if (Request::segment(5) == 2026) {
                                echo 'selected';
                            } ?> value="2026">2026</option>
                            <option <?php if (Request::segment(5) == 2025) {
                                echo 'selected';
                            } ?> value="2025">2025</option>
                            <option <?php if (Request::segment(5) == 2024) {
                                echo 'selected';
                            } ?> value="2024">2024</option>
                            <option <?php if (Request::segment(5) == 2023) {
                                echo 'selected';
                            } ?> value="2023">2023</option>
                            <option <?php if (Request::segment(5) == 2022) {
                                echo 'selected';
                            } ?> value="2022">2022</option>
                        </select>
                    </li>
                </ul>
                <ul class="d-flex" style="margin-top: 20px">

                                @for($x =1; $x <= $d; $x++)
                              <a style="padding-bottom: 25px; width:46px" href="{{route('payment', [Request::segment(3), Request::segment(4),Request::segment(5),$x ,Request::segment(7)])}}?doc_id={{ app('request')->input('doc_id')}}" class="text-pag div">

                                <li style="min-height: 50px!important" class="columnheader <?php if (Request::segment(6) == $x) { echo 'active';} ?>">
                             {{ $x }}


                            </li>
                        </a>
                            @endfor

               
                </ul>
            </div>
        </div>



        <div class="payments-table" style="margin-top:-45px">

        <div class="row">
        <div class="col-md-4">
        <label>{{__('messages.payment_select_doctor')}}</label>
            <select class="js-example-basic-single" name="doctor"  data-toggle="tooltip" data-placement="top" title="search">
                <option value="">{{__('messages.payment_select_doctor')}}</option>
                @foreach($doctor as $doc)
                    <option {{ app('request')->input('doc_id') == $doc->id?'selected':'' }} value="{{$doc->id }}">
                         {{$doc->first_name." ".$doc->last_name }}
                        </option>
                </a>
                  @endforeach
              </select>
                        </div>
                      

                        <div class="col-md-3">
                            <label>{{__('messages.payment_select_from_date')}}</label>
                           <input id="fromDate" type="date" class="form-control disableInput">
                        </div>

                        <div class="col-md-3">
                        <label>{{__('messages.payment_select_to_date')}}</label>
                           <input id="toDate" type="date" class="form-control disableInput">
                        </div>

                        <div class="col-md-2">
                            <button id="searchByPeriod" style="margin-top: 33px; margin-left: -16px;" class="btn btn-services  btn-item btn-excel">
                                <i class="fa fa-search"></i>
                            </button>
                            <button id="removePerodFilter" style="margin-top: 33px; " class="btn btn-services  btn-item btn-pdf">
                            <i class="fa fa-times"></i>
                            </button>
                        </div>

                      
                    </div>

            <div class="table-responsive">
                <br>
                <table class="table table-payments">
                    <thead>
                        <tr>
                            <th>{{__('messages.payment_table_Numero')}}</th>
                            <th>{{__('messages.payment_table_Data')}}</th>
                            <th>{{__('messages.payment_table_Soggetto')}}</th>
                            <th style="width: 250px; word-break: break-all;">{{__('messages.payment_table_doctor_name')}}</th>
                            <th style="width: 250px; word-break: break-all;">{{__('messages.payment_table_service_name')}}</th>
                            <th style="width: 100px; word-break: break-all;">{{__('messages.payment_table_doctor_commision')}}</th>
                            <th style="width: 100px; word-break: break-all;">{{__('messages.payment_table_Totale')}}</th>
                            <th style="width: 100px; word-break: break-all;">{{__('messages.payment_table_stamp')}}</th>
                            
                     
                        </tr>
                    </thead>
                    <tbody class="doc_table">
                     @foreach($documentsData as $d)
                     <tr class="active div documentRow" data-id="{{$d->id}}" style="cursor: pointer;">
                        <td > {{$d->document_number}} / {{$d->document_suffix}}</td>
                        <td >{{date('d.m.Y', strtotime($d->document_create_date))}}</td>
                        <td >
                        <a href="/admin/customer_detail/{{$d->customer_id}}">{{$d->customer_name}}</a>
                        </td>
                        <td colspan="4" style="padding: 0; height: inherit;">
                           <table height="100%">
                            
                            @foreach($d->services as $s)
                            <tr style="border-bottom: 1px solid #d4d5d5;">
                            <td style="width: 250px; border: none; border-right: 1px solid #d4d5d5;word-break: break-all;">{{$s->doctor_name}}</td>
                            <td style="width: 250px; border: none; border-right: 1px solid #d4d5d5;word-break: break-all;">{{$s->service_name}}</td>
                            <td style="width: 100px; border: none; border-right: 1px solid #d4d5d5;word-break: break-all;">{{$s->com_val}} &euro;</td>
                            <td style="width: 100px; border: none; border-right: 1px solid #d4d5d5;word-break: break-all;">{{$s->total}} &euro;</td>
                            
                            </tr>

                            @endforeach
                        
                           </table>
                        </td>
                        <td >
                           <a class="doc_customer_custom">{{$d->stamp_amount}} &euro;</a>
                        </td>
                     </tr>
                     @endforeach
                     @if(count($documentsData) == 0)
                     <tr class="active div">
                        <td colspan="8"  style="
                        text-align: center !important;
                    ">{{__('messages.No_records_found')}}</td>
                     </tr>
                     
                     @endif
                  </tbody>

                  <tfoot  class="">
                    <tr >
                        <td  colspan="4" class="blank-td"></td>
                        <td  class="color-o-btn text-center text-center" style="word-break: break-all;">{{__('messages.payment_table_total_summery')}}</td>
                        <td  class="bg-gray">
                             <div  class="d-flex align-items-center justify-content-center text-success">
                                <span >{{$commisionSum}} </span>
                                <span >€</span>
                            </div>
                        </td>
                        <td  class="bg-gray">
                             <div  class="d-flex align-items-center justify-content-center text-success">
                                <span >{{$totalSum}} </span>
                                <span >€</span>
                            </div>
                        </td>
                        <td  class="bg-gray">
                            <div  class="d-flex align-items-center justify-content-center text-success">
                                <span >{{$stampSum}}</span>
                                <span >€</span>
                            </div>
                        </td>
                    </tfoot>
                 
                </table>
               
            </div>
        </div>


    </div>

   <script>

    $(function () {

        $(document).ready(function() {
    $('.js-example-basic-single').select2();
});


$('.js-example-basic-single').change(function() {
    var doctor_id = $(this).val();
    let year = $("#yearId").val();
           let doc = {{ Request:: segment(3)
       }};
   let month = {{ Request:: segment(4)}};
   let date = {{ Request:: segment(6)}}
    window.location.href = `/admin/payment/${doc}/${month}/${year}/${date}?doc_id=${doctor_id}&from={{ app('request')->input('from')}}&to={{ app('request')->input('to')}}`;
});



       $("#yearId").change(function (e) {
           let year = $("#yearId").val();
           let doc = {{ Request:: segment(3)
       }};
   let month = {{ Request:: segment(4)}};
   let date = {{ Request:: segment(6)}}
   window.location.href = `/admin/payment/${doc}/${month}/${year}/${date}?doc_id={{ app('request')->input('doc_id')}}`;
       })

       $("#searchByPeriod").click(function(){
        var fromDate = $('#fromDate').val();
         var toDate = $('#toDate').val();
        if(!fromDate){
           return toastr.error("{{__('messages.payment_select_from_date_error')}}");
         }
         if(!toDate){
           return toastr.error("{{__('messages.payment_select_to_date_error')}}");
         }

         if(fromDate > toDate){
            return toastr.error("{{__('messages.payment_from_date_should_be_lower_then_to_date')}}");
         }
        searchData();
       })

       $("#removePerodFilter").click(function(){
        $('#fromDate').val("")
       $('#toDate').val("")
       searchData();
       })

       $('#fromDate').val("{{ app('request')->input('from')}}")
       $('#toDate').val("{{ app('request')->input('to')}}")

       function searchData(){
        var fromDate = $('#fromDate').val();
         var toDate = $('#toDate').val();

        
        

         let year = {{ Request:: segment(5)}};
         let doc = {{ Request:: segment(3)}};
         let month = {{ Request:: segment(4)}};
         let date = {{ Request:: segment(6)}}
        window.location.href = `/admin/payment/${doc}/${month}/${year}/${date}?doc_id={{ app('request')->input('doc_id')}}&from=${fromDate}&to=${toDate}`;

       }
    
   })
   </script>



@endsection
