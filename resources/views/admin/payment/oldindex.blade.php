@extends('layout.master')
<link rel="stylesheet" href={{ asset('admin/css/delete-confirm-popup.css') }}>
@section('title')
    {{ ('messages.Doctor') }} | {{ ('messages.title') }}
@endsection
@section('content')
    <div class="dashaboard-inner">
        <div class="header-toolbar d-lg-flex align-items-center">
            <div class="header-title">
                <h2 class="title01">PAGAMENTI</h2>
            </div>
            <div class="toolbar-button-group ml-auto">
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
            </div>
        </div>

        <div class="section-payments-monthgrid">
            <div class="payments-header">
                <ul class="d-flex">
                    @foreach ($monthTotal as $m)
                        <li onClick="window.location.href =  ` #` " class="columnheader <?php if (Request::segment(4) == $m['m']) {
                            echo 'active';
                        } ?>">
                            <a style="padding-bottom: 25px" href="#" class="text-pag div">
                                {{ $m['m'] == 1 ? __('messages.document_month_jan') : '' }}
                                {{ $m['m'] == 2 ? __('messages.document_month_feb') : '' }}
                                {{ $m['m'] == 3 ? __('messages.document_month_march') : '' }}
                                {{ $m['m'] == 4 ? __('messages.document_month_april') : '' }}
                                {{ $m['m'] == 5 ? __('messages.document_month_may') : '' }}
                                {{ $m['m'] == 6 ? __('messages.document_month_june') : '' }}
                                {{ $m['m'] == 7 ? __('messages.document_month_july') : '' }}
                                {{ $m['m'] == 8 ? __('messages.document_month_aug') : '' }}
                                {{ $m['m'] == 9 ? __('messages.document_month_sep') : '' }}
                                {{ $m['m'] == 10 ? __('messages.document_month_oct') : '' }}
                                {{ $m['m'] == 11 ? __('messages.document_month_nov') : '' }}
                                {{ $m['m'] == 12 ? __('messages.document_month_dec') : '' }}
                            </a>
                            <div class="w-100 div">
                                @if (!($m['total_paid_per'] > 0 || $m['total_to_paid_per'] > 0))
                                    <div class="blank-border">
                                        <img src="/admin/images/das-line.svg" alt="">
                                    </div>
                                @endif
                                @if ($m['total_paid_per'] > 0 || $m['total_to_paid_per'] > 0)
                                    <div class="btn-two-color progress div">
                                        <div role="progressbar" placement="top" data-toggle="tooltip"
                                            title="{{ number_format($m['total_paid'], 2) }} {{ __('messages.document_month_paid') }}"
                                            aria-valuemin="0" aria-valuemax="100" class="green-border progress-bar"
                                            style="width: {{ $m['total_paid_per'] }}%;">
                                        </div>
                                        <div role="progressbar" data-toggle="tooltip"
                                            title="{{ number_format($m['total_to_paid'], 2) }} {{ __('messages.document_month_to_paid') }}"
                                            placement="top" tooltipclass="Tooltip-info" aria-valuemin="0"
                                            aria-valuemax="100" class="red-border progress-bar"
                                            style="width: {{ $m['total_to_paid_per'] }}%;"></div>
                                    </div>
                                @endif
                            </div>
                        </li>
                    @endforeach
                    <li class="columnyear">
                        <span class="text-pag">{{ __('messages.document_ANNO') }}</span>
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
                    @for($month=1;$month<=12;$month++)
                    <li onclick="window.location.href =  ` #` " >
                       
                            <table>
                              <a style="padding-bottom: 25px" href="#" class="text-pag div">
                                <tbody id="table_data_{{$month}}">
                                </tbody>
                              </a>

                              </table>

                       
                         
                    </li>
                    @endfor
                   
                    <li class="columnyear">

                    </li>
                </ul>
            </div>
        </div>



        <div class="payments-table">
            <div class="table-responsive">
                <table class="table table-payments">
                    <thead>
                        <tr>
                            <th scope="col">Data</th>
                            <th scope="col">Documento</th>
                            <th scope="col">Soggetto</th>
                            <th scope="col">Conto</th>
                            <th scope="col">Pagamento</th>
                            <th scope="col">Entrate</th>
                            <th scope="col">Uscite</th>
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
                           <i class="custom_pointer" placement="top" container="body" data-toggle="tooltip" title="{{__('messages.document_list_paid_icon_tooltip')}}">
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
            </div>
        </div>


    </div>
    <script>

        var days = function(month,year) {
           return new Date(year, month, 0).getDate();
        };

        $(document).ready(function(){


            var year;
            var num_days_month = [];
            $('#yearId').change(function(){
               
                year = $('#yearId').find(":selected").val();
                console.log(year);

                var jan = days(1, year);
                console.log(jan);

            var feb = days(2, year);
            console.log(feb);

            var march = days(3, year);
            console.log(march);

            var apr = days(4, year);
            console.log(apr);

            var may = days(5, year);
            console.log(may);

            var june = days(6, year);
            console.log(june);

            var july = days(7, year);
            console.log(july);

            var aug = days(8, year);
            console.log(aug);

            var sept = days(9, year);
            console.log(sept);

            var oct = days(10, year);
            console.log(oct);

            var nov = days(11, year);
            console.log(nov);

            var dec = days(12, year);
            console.log(dec);
            num_days_month[1]=jan;
            num_days_month[2]=feb;
            num_days_month[3]=march;
            num_days_month[4]=apr;
            num_days_month[5]=may;
            num_days_month[6]=june;
            num_days_month[7]=july;
            num_days_month[8]=aug;
            num_days_month[9]=sept;
            num_days_month[10]=oct;
            num_days_month[11]=nov;
            num_days_month[12]=dec;
            console.log(num_days_month);

            $.each(num_days_month,function(key, value)
            {
                    console.log(value+"days");
                    var html = '<tr>';
                    for($i=1; $i<=value; $i++)
                    {
                     $('#table_data_'+ key).html('');
                    html += '<td>'+$i+'</td>';
                    if($i%5==0)
                    {
                        html += '</tr><tr>';
                    }

                }
                html += '</tr>';
                $('#table_data_'+ key).prepend(html);
                
                });
            })
           

        });
      
    </script>
@endsection
