<!DOCTYPE html>
<html lang="en">
<meta charset="utf-8">

<head>
    <style>
        abbr[title] {
            border-bottom: 1px dotted;
        }

        strong {
            font-weight: 700;
        }

        img {
            border: 0;
        }

        hr {
            height: 0;
            -webkit-box-sizing: content-box;
            -moz-box-sizing: content-box;
            box-sizing: content-box;
        }

        table {
            border-spacing: 0;
            border-collapse: collapse;
        }

        td {
            padding: 0;
        }

        /* @media print {

            *,
            :after,
            :before {
                color: #000 !important;
                text-shadow: none !important;
                background: 0 0 !important;
                -webkit-box-shadow: none !important;
                box-shadow: none !important;
            }

            abbr[title]:after {
                content: " (" attr(title) ")";
            }

            thead {
                display: table-header-group;
            }

            img,
            tr {
                page-break-inside: avoid;
            }

            img {
                max-width: 100% !important;
            }

            h2,
            h3,
            p {
                orphans: 3;
                widows: 3;
            }

            h2,
            h3 {
                page-break-after: avoid;
            }

            .table {
                border-collapse: collapse !important;
            }

            .table td {
                background-color: #fff !important;
            }
        } */

        * {
            -webkit-box-sizing: border-box;
            -moz-box-sizing: border-box;
            box-sizing: border-box;
        }

        :after,
        :before {
            -webkit-box-sizing: border-box;
            -moz-box-sizing: border-box;
            box-sizing: border-box;
        }

        img {
            vertical-align: middle;
        }

        hr {
            margin-top: 20px;
            margin-bottom: 20px;
            border: 0;
            border-top: 1px solid #eee;
        }

        h2,
        h3 {
            font-family: inherit;
            font-weight: 500;
            line-height: 1.1;
            color: inherit;
        }

        h2 .small {
            font-weight: 400;
            line-height: 1;
            color: #777;
        }

        h2,
        h3 {
            margin-top: 20px;
            margin-bottom: 10px;
        }

        h2 .small {
            font-size: 65%;
        }

        h2 {
            font-size: 30px;
        }

        h3 {
            font-size: 24px;
        }

        p {
            margin: 0 0 10px;
        }

        .small {
            font-size: 85%;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        abbr[title] {
            cursor: help;
            border-bottom: 1px dotted #777;
        }

        address {
            margin-bottom: 20px;
            font-style: normal;
            line-height: 1.42857143;
        }

        .container {
            padding-right: 15px;
            padding-left: 15px;
            margin-right: auto;
            margin-left: auto;
        }

        @media (min-width:768px) {
            .container {
                width: 750px;
            }
        }

        @media (min-width:992px) {
            .container {
                width: 970px;
            }
        }

        @media (min-width:1200px) {
            .container {
                width: 1170px;
            }
        }

        .row {
            margin-right: -15px;
            margin-left: -15px;
        }

        .col-md-12,
        .col-xs-12,
        .col-xs-6 {
            position: relative;
            min-height: 1px;
            padding-right: 15px;
            padding-left: 15px;
        }

        .col-xs-12,
        .col-xs-6 {
            float: left;
        }

        .col-xs-12 {
            width: 100%;
        }

        .col-xs-6 {
            width: 50%;
        }

        @media (min-width:992px) {
            .col-md-12 {
                float: left;
            }

            .col-md-12 {
                width: 100%;
            }
        }

        table {
            background-color: transparent;
        }

        .table {
            width: 100%;
            max-width: 100%;
            margin-bottom: 20px;
        }

        .table>tbody>tr>td,
        .table>thead>tr>td {
            padding: 8px;
            line-height: 1.42857143;
            vertical-align: top;
            border-top: 1px solid #ddd;
        }

        .table>thead:first-child>tr:first-child>td {
            border-top: 0;
        }

        .table-striped>tbody>tr:nth-of-type(odd) {
            background-color: #f9f9f9;
        }

        .container:after,
        .container:before,
        .row:after,
        .row:before {
            display: table;
            content: " ";
        }

        .container:after,
        .row:after {
            clear: both;
        }

        /*! CSS Used from: Embedded */
        .invoice {
            padding: 30px;
        }

        .invoice h2 {
            margin-top: 0px;
            line-height: 0.8em;
        }

        .invoice .small {
            font-weight: 300;
        }

        .invoice hr {
            margin-top: 10px;
            border-color: #ddd;
        }

        .invoice .table tr.line {
            border-bottom: 1px solid #ccc;
        }

        .invoice .table td {
            border: none;
        }

        .invoice .identity {
            margin-top: 10px;
            font-size: 1.1em;
            font-weight: 300;
        }

        .invoice .identity strong {
            font-weight: 500;
        }

        .grid {
            position: relative;
            width: 100%;
            background: #fff;
            color: #666666;
            border-radius: 2px;
            margin-bottom: 25px;
            box-shadow: 0px 1px 4px rgba(0, 0, 0, 0.3);
        }

        @media print {
            footer {
                page-break-after: always;
            }
        }
    </style>
</head>

<body>
    <div class="container" >
        <div class="row">
            <div class="col-xs-12">
                <div class="grid invoice">
                    <div class="grid-body">
                        <div class="invoice-title">
                            <div class="row">
                                <div class="col-xs-6"> <img src="https://www.centromedicolucano.it/images/LOGO_sito_cml_ok.png" alt="" height="60"></div>
                                <div class="col-xs-6" style="text-align: right">
                                    <address> <strong>CENTRO MEDICO LUCANO S.R.L. </strong><br> 85050 Tito (PZ) - Via Gerhard Rohlfs, 5 <br>
                                        Tel. 0971 485316 <br> Cod.Fis. 01749550768 P.IVA 01749550768 <br> </address>
                                </div>

                            </div> <br>
                            <div class="row">
                                <div class="col-xs-12">
                                    <h2><br><br>{{$invoice->documentType->name ?? ''}} n° {{$invoice->document_number ?? ''}}<br><br>
                                    </h2>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-xs-6"><br><br>
                                <address> <strong>Data:</strong>
                                    <br> {{ date('d-m-Y', strtotime( $invoice->document_create_date)) ?? '' }}<br>
                                    <strong>Pagamento:</strong><br> {{ $invoice->documentPaymentTransactions->paymentMode->name ?? ''}}<br>
                                </address>


                            </div>
                            <div class="col-xs-6 text-right">
                                <address> <strong>Paziente:</strong>
                                    <br>{{ $invoice->customer->first_name ?? ''}} {{ $invoice->customer->last_name ?? ''}}<br>
                                    {{ $invoice->customer->customerAddress->address_line_1 ?? '' }}<br>
                                    {{ $invoice->customer->customerAddress->zip ?? '' }} {{ $invoice->customer->customerAddress->city  ?? '' }} ( {{ $invoice->customer->customerAddress->state ?? '' }} )<br>
                                    <strong>{{ $invoice->customer->fiscal_code ?? ''}} {{ $invoice->customer->vat_number ?? ''}} </strong>

                                </address>
                            </div>
                        </div>
                        <br><br>
                        <div class="row">
                            <div class="col-md-12">
                                <h3 class="text-center"></h3>

                                <table class="table table-striped">
                                    <thead>
                                        <tr class="line">
                                            <td><strong></strong></td>
                                            <td class="text-center"><strong>SERVIZI E PRESTAZIONI</strong></td>
                                            <td class="text-right"><strong>IMPORTO</strong></td>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($invoice->products as $item)

                                        <tr>
                                            <td> </td>
                                            <td>{{ $item->service->specialization->name ??'' }}</td>
                                            @php
                                            $vat = $item->total_vat ?? 0; // VAT as percentage (e.g., 22)
                                            $price = $item->price ?? 0; // Base price
                                            $finalPrice = $price + ($price * $vat / 100); // VAT added
                                            @endphp

                                            <?php $total = number_format((float)$finalPrice, 2, '.', ''); ?>
                                            <td class="text-right">€ {{ $total ?? '0.00' }}</td>

                                            @endforeach
                                        </tr>
                                        <tr>
                                            <td> </td>
                                            <td> </td>
                                            <td> </td>
                                        </tr>
                                        <tr>
                                            <td> </td>
                                            <td> </td>
                                            <td> </td>
                                        </tr>
                                        <tr>
                                            <td> </td>
                                            <td> </td>
                                            <td> </td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td class="text-right"></td>
                                        </tr>
                                    </tbody>
                                </table>

                                <?php if ($invoice->document_notes) { ?>
                                    <div class="col-xs-6">
                                        <table class="table">

                                            <tr>
                                                <td>Note : </td>
                                            </tr>
                                            <tr>
                                                <td>{{ $invoice->document_notes?? '' }}</td>
                                            </tr>


                                        </table>
                                    </div>
                                <?php } ?>


                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 text-right identity"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div style="font-size: 12px" class="text-center"><br>Esenzione da IVA ex D.P.R 663/72 Art.10 n 18 n 19; es Art.2 = Esenzione da IVA Art.2 Comma 3 DRP663/72<br><br></div>

    <footer style="margin-top: 140px;">

        <div class="row">
            <div class="col-xs-6">
                <table class="table table-striped">
                    <tbody>

                        <tr>
                            <td class="text-center" colspan="3"><strong>Pagamenti</strong></td>
                        </tr>
                        @php
                        $insuranceAmount =($invoice?->documentPayments?->amount ?? 0) -($invoice?->document_amount??0) ;

                        @endphp

                        <?php if ($insuranceAmount > 0) { ?>
                            <tr>
                                <td colspan="0"></td>
                                <td class="text-right">Quota a carico di {{ $invoice?->insurance?->insuranceType?->name ?? '' }}
                                    <br>
                                    <span style="font-size: 12px"> Numero assicurazione : {{ $invoice->insurance->insurance_number ?? '' }}</span>
                                </td>
                                <td class="text-right">€ {{ $insuranceAmount }}</td>
                            </tr>
                        <?php } ?>

                        <tr>
                            <td colspan="0"></td>
                            <td class="text-right">Quota a carico del Paziente </td>
                            <?php $paiddfromcustomer = number_format((float) $invoice?->document_amount, 2, '.', ''); ?>
                            <td class="text-right"><strong>€ {{ $paiddfromcustomer }}</strong></td>
                        </tr>

                    </tbody>
                </table>

            </div>


            <div class="col-xs-6 text-right">
                @php
                $withvat = $invoice?->products?->sum('total') ?? 0;
                $total= $withvat ?? 0;
                if (floatval($total) > 77.43) {
                $total +=2;
                }
                @endphp

                <table class="table table-striped">
                    <tbody>
                        <tr>
                            <td colspan="0"></td>
                            <td class="text-right"><strong>Base imponibile </strong></td>
                            <td class="text-right">€ {{ $withvat ?? '' }}</td>
                        </tr>
                        <tr>
                            <td colspan="0"></td>
                            <td class="text-right"><strong>Imposta BOLLO</strong> <br>
                                <?php $stamp_amount =  number_format((float) $invoice->stamp_amount, 2, '.', ''); ?>
                                <span style="font-size: 12px"> </span>
                            </td>
                            <td class="text-right">€ {{( ($withvat ?? 0)>77.43) ?'2.00': '0.00' }}</td>
                        </tr>


                        <tr>
                            <td colspan="0"></td>
                            <td class="text-right"><strong>IMPORTO DOCUMENTO</strong></td>
                            <?php $totaldocument =  number_format((int)($total ?? 0), 2, '.', ''); ?>
                            <td class="text-right"><strong>€ {{ $totaldocument }}</strong></td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>

        <hr>
        <hr>
        <div style="border-top color:#666 1px" class="row" style="text-align: center">

            <div class="col-md-12 text-center identity">
                <p>
                    <strong>Via Gerhard Rohlfs, 5 | 85050 Tito Scalo (PZ) Telefono : 0971
                        485316</strong><br>info@centromedicolucano.it | centromedicolucano@pec.webdec.it |
                    www.centromedicolucano.it
                </p>
            </div>
        </div>

    </footer>
    <script>
        setTimeout(() => {
            //    let height = $($(".grid_invoice_design")[0]).height();
            // let extraHeight = height%1000;
            // if(extraHeight){
            //    $('.extDiv').height(1000-extraHeight);
            // }
            window.print();
            //    window.close();
        }, 200);
    </script>

</body>

</html>