@extends('layout.master')

<style>
    .table.table-payments thead th{
        word-break: break-all;
    }

    .text-success {
    color: #28a745 !important;
}

.nagitive-text{
    color: #e30101 !important;
}

.comBtn {
    font-size: 14px;
    text-align: center;
    border: none;
    border-radius: 0;
    margin: 0;
    color: #fff;
    padding: 9px 10px
}

.companyAddBtn {
    background-image: linear-gradient(90deg, #246fbc 0%, #2f9bc3 100%)
}
</style>

@section('title')
    {{__('messages.ts_list_title')}} | {{ __('messages.title') }}
@endsection
@section('content')
    <div class="dashaboard-inner">
        <div class="header-toolbar d-lg-flex align-items-center">
            <div class="header-title">
                <h2 class="title01">{{ __('messages.ts_list_page_title') }}</h2>
            </div>
            <div class="toolbar-button-group ml-auto">
    <ul class="d-flex align-items-center flex-wrap">
        <li><a href="javascript:void(0)" id="sendAllToTs" type="button" class="btn-item btn-create-page"><span><img
                        src="/admin/images/iocn-add.svg" alt="">{{__('messages.ts_list_send_all_to_ts')}}</span></a></li>
    </ul>
</div>
        </div>

        <div class="section-payments-monthgrid">
            <div class="payments-header">
                <ul class="d-flex">
                    @foreach ($monthTotal as $m)
                        <li onClick="window.location.href =  `{{route('ts-list', [$m['m'],Request::segment(4),1 ])}}` " class="columnheader <?php if (Request::segment(3) == $m['m']) {
                            echo 'active';
                        } ?>">
                            <a style="padding-bottom: 25px" href="{{route('ts-list', [$m['m'],Request::segment(4),1])}}" class="text-pag div">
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
                        <span class="text-pag">{{ __('messages.ts_list_ANNO') }}</span>
                        <select id="yearId">
                            <option <?php if (Request::segment(4) == 2028) {
                                echo 'selected';
                            } ?> value="2028">2028</option>
                            <option <?php if (Request::segment(4) == 2027) {
                                echo 'selected';
                            } ?> value="2027">2027</option>
                            <option <?php if (Request::segment(4) == 2026) {
                                echo 'selected';
                            } ?> value="2026">2026</option>
                            <option <?php if (Request::segment(4) == 2025) {
                                echo 'selected';
                            } ?> value="2025">2025</option>
                            <option <?php if (Request::segment(4) == 2024) {
                                echo 'selected';
                            } ?> value="2024">2024</option>
                            <option <?php if (Request::segment(4) == 2023) {
                                echo 'selected';
                            } ?> value="2023">2023</option>
                            <option <?php if (Request::segment(4) == 2022) {
                                echo 'selected';
                            } ?> value="2022">2022</option>
                        </select>
                    </li>
                </ul>
            </div>
        </div>

        <div class="payments-table" style="margin-top:-45px">
        <div>
            <div class="table-responsive">
                <br>
               <div id="resultDiv"></div>
            </div>
        </div>
    </div>


    <script>
         var currentURL = '{{url()->current()}}';
        
         function getDataTable(){
                $.get(currentURL, function (result) {
                        $("#resultDiv").html(result)
                })
            }

        $(function(){
            getDataTable();   
            $("#sendAllToTs").click(function(){ 
                $(this).prop('disabled', true);
                $.get(currentURL+'?__send__again__=1', function (result) {
                    toastr.success(`{{__('messages.ts_list_page_all_sent_to_ts')}}`);
                        $("#resultDiv").html(result)
                        $(this).prop('disabled', false);
                        window.location.reload();
                })
            });
        });


        @if(session('ts_download_error'))
toastr.error(`{{session('ts_download_error')}}`);
@endif
    </script>
@endsection
