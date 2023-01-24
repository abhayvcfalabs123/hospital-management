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
        margin-right: 1080px!important;
    }
</style>
@section('title')
    {{_('messages.Payment_title')}} | {{ _('messages.title') }}
@endsection
@section('content')
    <div class="dashaboard-inner">
        <div class="header-toolbar d-lg-flex align-items-center">
            <div class="header-title">
                <h2 class="title01">{{$patient->company_name}}</h2>
            </div>

        </div>

        <div class="section-payments-monthgrid">
            <div class="payments-header">
                <ul class="d-flex">
                    @foreach ($monthTotal as $m)
                        <li onClick="window.location.href =  `{{route('patient_payment',[Request::segment(3),Request::segment(4),$m['m'],Request::segment(6)])}}` " class="columnheader <?php if (Request::segment(5) == $m['m']) {
                            echo 'active';
                        } ?>">
                            <a style="padding-bottom: 25px" href="{{route('patient_payment',[Request::segment(3),Request::segment(4),$m['m'],Request::segment(6)])}}" class="text-pag div">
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
                    <li  >
                        <span class="text-pag">{{ __('messages.payment_ANNO') }}</span>
                        <select id="yearId">
                            <option <?php if (Request::segment(6) == 2028) {
                                echo 'selected';
                            } ?> value="2028">2028</option>
                            <option <?php if (Request::segment(6) == 2027) {
                                echo 'selected';
                            } ?> value="2027">2027</option>
                            <option <?php if (Request::segment(6) == 2026) {
                                echo 'selected';
                            } ?> value="2026">2026</option>
                            <option <?php if (Request::segment(6) == 2025) {
                                echo 'selected';
                            } ?> value="2025">2025</option>
                            <option <?php if (Request::segment(6) == 2024) {
                                echo 'selected';
                            } ?> value="2024">2024</option>
                            <option <?php if (Request::segment(6) == 2023) {
                                echo 'selected';
                            } ?> value="2023">2023</option>
                            <option <?php if (Request::segment(6) == 2022) {
                                echo 'selected';
                            } ?> value="2022">2022</option>
                        </select>
                    </li>
                </ul>

            </div>
        </div>



        <div class="payments-table" style="margin-top:-45px">
<br>
            <select class="js-example-basic-single" name="doctor"  data-toggle="tooltip" data-placement="top" title="search">
                <option value="AL">{{__('messages.payment_select_doctor')}}</option>
                @foreach($doctor as $doc)
                    <option value="{{$doc->id }}">
                         {{$doc->first_name." ".$doc->last_name }}
                        </option>
                </a>
                  @endforeach
              </select>

            <div class="table-responsive">
                <br>
                <table class="table table-payments">
                    <thead>
                        <tr>
                            <th>{{__('messages.payment_table_Numero')}}</th>
                            <th>{{__('messages.payment_table_Data')}}</th>
                            <th>{{__('messages.payment_table_Soggetto')}}</th>
                            <th>{{__('messages.payment_table_doctor_name')}}</th>
                            <th>{{__('messages.payment_table_Totale')}}</th>
                            <th>{{__('messages.payment_Da_pagare')}}</th>
                            <th>{{__('messages.payment_table_Stato')}}</th>
                            {{-- <th>{{__('messages.payment_table_SDI')}}</th> --}}
                        </tr>
                    </thead>
                    <tbody class="doc_table">
                     @foreach($documentsData as $d)
                     <tr class="active div documentRow" data-id="{{$d->id}}" style="cursor: pointer;">
                        <td > {{$d->document_number}} / {{$d->document_suffix}}</td>
                        <td >{{date('d.m.Y', strtotime($d->document_create_date))}}</td>
                        <td >
                           <a class="doc_customer_custom">{{$d->customer_name}}</a>
                        </td>
                        <td>
                          {{$d->doctor_name}}
                        </td>
                        {{-- <td style="padding: 0px;">
                        <table style="width: 100%">
                        @foreach (explode("#_#",$d->doctor_names) as $doc_name)
                            <tr>
                                <td style="border:1px solid#d4d5d5!important">{{$doc_name}}</td>
                            </tr>
                        @endforeach
                        </table>
                        </td> --}}
                        <td>{{$d->TotalToPaid}} €</td>
                        <td class="nagitive-text custom_red_color div"> {{$d->TotalToPaid-$d->TotalPaid}} € </td>
                        <td class="text-center div">
                           <i class="custom_pointer" placement="top" container="body" data-toggle="tooltip" title="{{__('messages.payment_list_paid_icon_tooltip')}}">
                           <img  src="/admin/images/ic-check-progress.svg">
                           </i>
                        </td>
                        {{-- <td class="text-center div">
                        </td> --}}
                     </tr>
                     @endforeach

                     @if(count($documentsData) == 0)
                     <tr class="active div">
                        <td colspan="7"  style="
                        text-align: center !important;
                    ">{{__('messages.No_records_found')}}</td>
                     </tr>
                     @endif
                  </tbody>
                  {{-- <tfoot>
                    <tr>
                       <td class="blank-td"></td>
                       <td class="blank-td"></td>
                       <td class="blank-td"></td>
                       <td class="blank-td"></td>
                       <td class="color-o-btn text-center"><a href="#" class=" text-center">TOTALI PARZIALI</a></td>
                       <td class="bg-gray">
                          <div class="d-flex align-items-center justify-content-center">
                             <span>0</span> <span>€</span>
                          </div>
                       </td>
                       <td class="bg-gray">
                          <div class="d-flex align-items-center justify-content-center">
                             <span>0</span> <span>€</span>
                          </div>
                       </td>
                    </tr>
                    <tr>
                       <td class="blank-td"></td>
                       <td class="blank-td"></td>
                       <td class="blank-td"></td>
                       <td class="blank-td"></td>
                       <td class=" text-center color-r-btn"><a href="#" class=" text-center">SALDO</a></td>
                       <td colspan="2" class="text-center font-big bg-gray">
                          <div class="d-flex align-items-center justify-content-center">
                             <span>0</span> <span>€</span>
                          </div>
                       </td>
                    </tr>
                 </tfoot> --}}
                </table>
                {!! $documentsData->withQueryString()->links('pagination::bootstrap-5') !!}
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
    var patient_id = '{{ \Request::segment(4)}}';
    var month = '{{ \Request::segment(5)}}';
    var year = '{{ \Request::segment(6)}}';

    // var day = '{{ \Request::segment(6)}}';
    $.ajax({
                    type: "post",
                    url: "{{ route('patient-payment-doctor-search') }}",
                    data: {
                        "_token": "{{ csrf_token() }}",
                        'id': doctor_id,
                        'patient_id' : patient_id,
                        'month':month,
                        'year':year,
                        // 'day':day,
                    },
                    success: function(response) {
                        console.log(response.data);
                        $('.doc_table').html('');
                    $.each( response.data, function( key, value ) {
                        $.each( response.data, function( key, value ) {
                        var total = value.TotalToPaid-value.TotalPaid;
                        var html = '<tr>';
                        html += '<td>'+value.document_number+'/'+value.document_suffix+'</td>';
                        html += '<td>'+value.document_create_date+'</td>';
                        html += '<td>'+value.customer_name+'</td>';
                        html += '<td>'+value.doctor_name+'</td>';
                        html += '<td>'+value.TotalToPaid+' €'+'</td>';
                        html += '<td>'+total+' '+' €'+'</td>';
                        html +=  '<td class="text-center div"><i class="custom_pointer" placement="top" container="body" data-toggle="tooltip" title="{{__('messages.payment_list_paid_icon_tooltip')}}"><img  src="/admin/images/ic-check-progress.svg"></i></td>';

                        $('.doc_table').prepend(html);

                    });



                        $('.doc_table').prepend(html);

                    });
                    }

                });



});



       $("#yearId").change(function (e) {
           let year = $("#yearId").val();
           let doc = {{ Request:: segment(3)
       }};
       let patient_id = {{ Request:: segment(4)
       }};
   let month = {{ Request:: segment(5)}};
   window.location.href = `/admin/patient_payment/${doc}/${patient_id}/${month}/${year}`;
       })



   $(".paymentRow").click(function (e) {
      let id = $(this).attr("data-id");
      $("tr").click(function(){
                   $(this).addClass("selected").siblings().removeClass("selected");
                })
      getADetails(id);

    });
         /*******************************************/

         @if(count($documentsData) > 0)
         getADetails({{$documentsData[0]->id}});
         @endif
   })

   function getADetails(id){

$.ajaxSetup({
   headers: {
       'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
   }
});
$.ajax({
  url: '/admin/document_detail/'+id,
  type: 'get',
  success: function(response){
    $("#docSidebar").html(response);
    $("#docSidebar").show();
  }
});
}

   </script>
<style>

    </style>


@endsection

