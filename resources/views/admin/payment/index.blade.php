@extends('layout.master')
<link rel="stylesheet" href={{ asset('admin/css/delete-confirm-popup.css') }}>
@section('title')
    {{__('messages.Payment_title')}} | {{ __('messages.title') }}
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
                        <li onClick="window.location.href =  `{{route('payment', [Request::segment(3),$m['m'],Request::segment(5),1 ])}}` " class="columnheader <?php if (Request::segment(4) == $m['m']) {
                            echo 'active';
                        } ?>">
                            <a style="padding-bottom: 25px" href="{{route('payment', [Request::segment(3),$m['m'],Request::segment(5),1 ])}}" class="text-pag div">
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
                <ul class="d-flex">
                  
                                @for($x =1; $x <= $d; $x++)
                              <a style="padding-bottom: 25px; width:46px" href="{{route('payment', [Request::segment(3), Request::segment(4),Request::segment(5),$x ])}}" class="text-pag div">

                                <li style="min-height: 50px!important" class="columnheader <?php if (Request::segment(6) == $x) { echo 'active';} ?>">
                             {{ $x }}
                               
                              
                            </li>
                        </a>
                            @endfor

                    {{-- <li class="columnyear">

                    </li> --}}
                </ul>
            </div>
        </div>

    

        <div class="payments-table" style="margin-top:-45px">

            <select class="js-example-basic-single" name="state">
                <option value="AL">Alabama</option>
                  ...
                <option value="WY">Wyoming</option>
              </select>
            <div class="table-responsive">
                <table class="table table-payments">
                    <thead>
                        <tr>
                            <th>{{__('messages.payment_table_Numero')}}</th>
                            <th>{{__('messages.payment_table_Data')}}</th>
                            <th>{{__('messages.payment_table_Soggetto')}}</th>
                            <th>{{__('messages.payment_table_Totale')}}</th>
                            <th>{{__('messages.payment_Da_pagare')}}</th>
                            <th>{{__('messages.payment_table_Stato')}}</th>
                            <th>{{__('messages.payment_table_SDI')}}</th>
                        </tr>
                    </thead>
                    <tbody>
                     @foreach($documentsData as $d)
                     <tr class="active div documentRow" data-id="{{$d->id}}" style="cursor: pointer;">
                        <td> {{$d->document_number}} / {{$d->document_suffix}}</td>
                        <td>{{date('d.m.Y', strtotime($d->document_create_date))}}</td>
                        <td>
                           <a class="doc_customer_custom">{{$d->customer_name}}</a>
                        </td>
                        <td>{{$d->TotalToPaid}} €</td>
                        <td class="nagitive-text custom_red_color div"> {{$d->TotalToPaid-$d->TotalPaid}} € </td>
                        <td class="text-center div">
                           <i class="custom_pointer" placement="top" container="body" data-toggle="tooltip" title="{{__('messages.payment_list_paid_icon_tooltip')}}">
                           <img  src="/admin/images/ic-check-progress.svg">
                           </i>
                        </td>
                        <td class="text-center div">
                        </td>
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
                </table>
                {!! $documentsData->withQueryString()->links('pagination::bootstrap-5') !!}
            </div>
        </div>


    </div>
 
   <script>
    $(function () {

       $("#yearId").change(function (e) {
           let year = $("#yearId").val();
           let doc = {{ Request:: segment(3)
       }};
   let month = {{ Request:: segment(4)}};
   let date = {{ Request:: segment(6)}}
   window.location.href = `/admin/payment/${doc}/${month}/${year}/${date}`;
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

   // In your Javascript (external .js resource or <script> tag)
$(document).ready(function() {
    $('.js-example-basic-single').select2();
});

   </script>
@endsection
