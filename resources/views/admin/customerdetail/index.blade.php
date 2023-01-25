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
        margin-right: 930px!important;
    }
</style>
@section('title')
    {{__('messages.customer_detail_title')}} | {{ __('messages.title') }}
@endsection
@section('content')
    <div class="dashaboard-inner">
        <div class="header-toolbar d-lg-flex align-items-center">
            <div class="header-title">
                <h2 class="title01">{{ __('messages.Payment_PAGAMENTI') }}</h2>
            </div>
            {{-- <div class="toolbar-button-group ml-auto">
                <ul class="d-flex align-items-center flex-wrap">
                    <li> <a href="" class="btn-item btn-excel"><span><img src="images/icon-excel.svg"
                                    alt="">Excel</span></a></li>
                    <li> <a href="" class="btn-item btn-pdf"><span><img src="images/icon-pdf.svg"
                                    alt="">PDF</span></a>
                    </li>
                    <li> <a href="" class="btn-item btn-create-page"><span><img src="images/iocn-add.svg"
                                    alt="">Crea
                                Pagina</span></a></li>
                    <li><a href="" class="btn-item btn-record"><span><img src="images/icon-tickets.svg"
                                    alt="">Registra
                                spesa</span></a></li>
                </ul>
            </div> --}}
        </div>

        <div class="section-payments-monthgrid">
            <div class="payments-header">
                <ul class="d-flex">
                    @foreach ($monthTotal as $m)
                        <li onClick="window.location.href =  `{{route('customer_detail', [Request::segment(3),$m['m'],Request::segment(5)])}}` " class="columnheader <?php if (Request::segment(4) == $m['m']) {
                            echo 'active';
                        } ?>">
                            <a style="padding-bottom: 25px" href="{{route('customer_detail', [Request::segment(3),$m['m'],Request::segment(5)])}}" class="text-pag div">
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
                 
            </div>
        </div>



        <div class="payments-table" style="margin-top:-45px">
<br>
            <select class="js-example-basic-single" name="doctor"  data-toggle="tooltip" data-placement="top" title="search">
                <option value="0">{{__('messages.payment_select_doctor')}}</option>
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
                            <th>{{__('messages.customer_detail_dcustomer_name')}}</th>
                            <th>{{__('messages.customer_detail_doctor')}}</th>
                            <th>{{__('messages.customer_detail_amount_document')}}</th>
                            <th>{{__('messages.customer_detail_paid_from_customer')}}</th>
                            <th>{{__('messages.customer_detail_paid_from_insurance')}}</th>
                            <th>{{__('messages.customer_detail_values_type_for_doctor')}}</th>
                            <th>{{__('messages.customer_detail_values')}}</th>
                            {{-- <th>{{__('messages.payment_table_SDI')}}</th> --}}
                        </tr>
                    </thead>
                    <tbody class="doc_table">
                     @foreach($documentsData as $d)
                     <tr class="active div documentRow" data-id="{{$d->id}}" style="cursor: pointer;">
                        <td > {{$d->customer_name}}</td>
                        <td >{{$d->doctor_name}}</td>
                        <td >
                           <a class="doc_customer_custom">{{$d->document_amount}}</a>
                        </td>
                        <td>
                           @if($d->insurance_stamp == 0)
                                {{$d->TotalToPaid+2}}
                            @else
                            {{$d->TotalToPaid-2}}
                            @endif
                        </td>
                        <td>{{ $d->insurance_amount-$d->vat}}</td>
                        <td class="nagitive-text custom_red_color div">  {{$d->Doctor_amount}} </td>
                        <td >
                          {{ $d->Doctor_percent . ' '. '%'}} 
                           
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
                {{-- {!! $documentsData->withQueryString()->links('pagination::bootstrap-5') !!} --}}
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
    var month = '{{ \Request::segment(4)}}';
    var year = '{{ \Request::segment(5)}}';

    $.ajax({
                    type: "post",
                    url: "{{ route('document-search') }}",
                    data: {
                        "_token": "{{ csrf_token() }}",
                        'id': doctor_id,
                        'month':month,
                        'year':year,
                    },
                    success: function(response) {
                        if(doctor_id == 0){
                            window.location.reload();
                        }
                        var jull = response.data[0].customer_name;
                        // console.log(response.data[0].customer_name);
                        if(jull == null){
                            $('.doc_table').html('');
                            console.log(jull);
                            var html = '<tr>';
                        html += '<td colspan= "7">Data Not Found</td>';

                            $('.doc_table').prepend(html);
                        }else{
                        

                        $('.doc_table').html('');
                    $.each( response.data, function( key, value ) {
                        var insu = value.insurance_amount-value.vat
                        if(value.insurance_stamp == 0){
                           var newAmount = value.TotalToPaid+2
                        }
                              
                            else{
                                var newAmount=value.TotalToPaid-2
                            }
                        var html = '<tr>';
                        html += '<td>'+value.customer_name+'</td>';
                        html += '<td>'+value.doctor_name+'</td>';
                        html += '<td>'+value.document_amount+'</td>';
                        html += '<td>'+ newAmount+'</td>';
                        html += '<td>'+insu +'</td>';
                        html += '<td>'+value.Doctor_amount+'</td>';
                        html += '<td>'+value.Doctor_percent+ '%' +'</td>';
                        

                        $('.doc_table').prepend(html);

                    });

                }
                    }

                });



});



       $("#yearId").change(function (e) {
           let year = $("#yearId").val();
           let doc = {{ Request:: segment(3)
       }};
   let month = {{ Request:: segment(4)}};
   window.location.href = `/admin/customer_detail/${doc}/${month}/${year}`;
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
