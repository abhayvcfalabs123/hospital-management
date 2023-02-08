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
  
    .table.table-payments thead th{
        word-break: break-all;
    }

    .spanManager{
        padding: 0; height: inherit;
    }

</style>
@section('title')
    {{__('messages.customer_detail_title')}} | {{ __('messages.title') }}
@endsection
@section('content')
    <div class="dashaboard-inner">
        <div class="header-toolbar d-lg-flex align-items-center">
            <div class="header-title">
            <a class="d-block go-back" href="{{ URL::previous() }}">
                <i class="fa fa-angle-left"></i>
                {{ __('messages.customer_details_go_back_page') }}
             </a>
                <h2 class="title01">{{$customers->first_name }} {{$customers->last_name }}</h2>
            </div>

            <!-- <div class="toolbar-button-group ml-auto">
                <ul class="d-flex align-items-center flex-wrap">
                    <li> 
                    <select class="js-example-basic-single" name="doctor"  data-toggle="tooltip" data-placement="top" title="search">
                <option value="0">{{__('messages.payment_select_doctor')}}</option>
                @foreach($doctor as $doc)
                    <option value="{{$doc->id }}">
                         {{$doc->first_name." ".$doc->last_name }}
                        </option>
                </a>
                  @endforeach
              </select>
                    </li>
                   
                </ul>
            </div>  -->
        </div>




        <div class="payments-table" style="margin-top:-45px">
<br>
           

            <div class="table-responsive">
                <br>
                <table class="table table-payments">
                    <thead>
                        <tr>
                            <th>{{__('messages.customer_details_page_document_number')}}</th>
                            <th>{{__('messages.customer_details_page_document_date')}}</th>
                            <th>{{__('messages.customer_details_page_customer_name')}}</th>
                            <th width="200">{{__('messages.customer_details_page_doctor_name')}}</th>
                            <th width="200">{{__('messages.customer_details_page_service_name')}}</th>
                            <th>{{__('messages.customer_details_page_document_total')}}</th>
                            <th>{{__('messages.customer_details_page_document_insurance_total')}}</th>
                            <th>{{__('messages.customer_details_page_document_customer_total')}}</th>
                            <th>{{__('messages.customer_details_page_document_stamp')}}</th>
                        </tr>
                    </thead>
                    <tbody class="doc_table">
                     @foreach($documentsData as $d)
                     <tr class="active div documentRow" data-id="{{$d->id}}" style="cursor: pointer;">
                        <td > {{$d->document_number}}/{{$d->document_suffix}}</td>
                        <td >{{$d->document_create_date}}</td>
                        <td >
                        {{$d->customer_first_name}} {{$d->customer_last_name}}
                        </td>
                        <td colspan="2" style="padding: 0; height: inherit;">
                            <table height="100%">
                                <tbody>
                                    @foreach($d->doctors as $doc)
                                    <tr style="border-bottom: 1px solid #d4d5d5;">
                                        <td style="width: 200px; border: none; border-right: 1px solid #d4d5d5;word-break: break-all;">{{$doc->doctor_name}}</td>
                                        <td style="width: 200px; border: none; border-right: 1px solid #d4d5d5;word-break: break-all;">{{$doc->service_name}}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </td>
                        <td>
                        {{$d->TotalDocument}} &euro;
                        </td>
                        <td>
                        <?Php 
                          if(!$d->is_stamp_covered){
                           echo $d->TotalDocument - ($d->paid_from_customer + $d->stamp_amount);
                          } else {
                            echo $d->TotalDocument - $d->paid_from_customer;
                          }
                        ?>
                        &euro;
                        </td>
                        <td>
                        <?Php 
                          if(!$d->is_stamp_covered){
                           echo $d->paid_from_customer + $d->stamp_amount;
                          } else {
                            echo $d->paid_from_customer;
                          }
                        ?>
                        &euro;</td>
                        <td >
                        {{$d->stamp_amount}} &euro;
                           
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
           
            </div>
        </div>


    </div>

    <script>

$(function () {

    $(document).ready(function() {
$('.js-example-basic-single').select2();
});

})



</script>



@endsection
