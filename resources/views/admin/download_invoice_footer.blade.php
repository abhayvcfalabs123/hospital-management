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

        @media print {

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
                content: " ("attr(title) ")";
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
        }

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
            font-weight: 600;
        }

        .grid {
            position: relative;
            width: 100%;
            background: #fff;
            color: #666666;
            border-radius: 2px;
            margin-bottom: 25px;
            box-shadow: 0px 1px 4px rgba(0, 0, 0, 0.1);
        }
</style>
 </head>
   <body>
   <div class="row">
    <div class="col-xs-6">
    <table class="table table-striped">
    @php
                $withvat = $invoice?->products?->sum('total') ?? 0;
                $total= $withvat ?? 0;
                if (floatval($total) > 77.43) {
                $total +=2;
                }
                @endphp
            <tbody>
                <?php $wthoutvat = number_format((float) $wthoutvat, 2, '.', ''); ?>
                <tr>
                    <td class="text-center" colspan="3"><strong>Pagamenti</strong></td>
                </tr>
                @php
                        $insuranceAmount =($invoice?->documentPayments?->amount ?? 0) -($invoice?->document_amount??0) ;

                        @endphp

                <?php if($insuranceAmount > 0){?>
                <tr>
                    <td colspan="0"></td>
                    <td class="text-right">Quota a carico di {{ $invoice?->insurance?->insuranceType?->name ?? '' }}
                        <br>
                          <span style="font-size: 12px"> Numero assicurazione : {{ $invoice->insurance->insurance_number ?? '' }}</span>
                    </td>
                    <td class="text-right">€ {{ number_format($insuranceAmount,2) }}</td>
                </tr>
                <?php } ?>

                <tr>
                    <td colspan="0"></td>
                    <td class="text-right">Quota a carico del Paziente </td>
               <?php $paiddfromcustomer= number_format((float) $invoice?->document_amount , 2, '.', ''); ?>
                    <td class="text-right"><strong>€ {{ number_format($paiddfromcustomer,2) }}</strong></td>
                </tr>

            </tbody>
        </table>
    
    </div>
    <div class="col-xs-6 text-right">

        <table class="table table-striped">
            <tbody>
                <?php $wthoutvat = number_format((float) $wthoutvat, 2, '.', ''); ?>
                <tr>
                    <td colspan="0"></td>
                    <td class="text-right"><strong>Base imponibile </strong></td>
                    <td class="text-right">€ {{ $withvat ?? '' }}</td>
                </tr>
                <tr>
                    <td colspan="0"></td>
                    <td class="text-right"><strong>Imposta BOLLO</strong> <br>
                        <?php $stamp_amount = number_format((float) $invoice->stamp_amount, 2, '.', ''); ?>
                        <span style="font-size: 12px"> Numero : {{ $invoice->insurance->insurance_number ?? '' }}</span>
                    </td>
                    <td class="text-right">€ {{( ($withvat ?? 0)>77.43) ?'2.00': '0.00' }}</td>
                </tr>


                <tr>
                    <td colspan="0"></td>
                    <td class="text-right"><strong>IMPORTO DOCUMENTO</strong></td>
					<?php $totaldocument = number_format((int)($total ?? 0), 2, '.', ''); ?>
                    <td class="text-right"><strong>€ {{ $totaldocument }}</strong></td>
                </tr>

            </tbody>
        </table>
    </div>
                </div>
    <hr><hr>
    <div style="border-top color:#666 1px" class="row" style="text-align: center">
        <div class="col-md-12 text-center identity">
            <p><strong>Via Gerhard Rohlfs, 5 | 85050 Tito Scalo (PZ) Telefono : 0971
                    485316</strong><br>info@centromedicolucano.it | centromedicolucano@pec.webdec.it |
                www.centromedicolucano.it</p>
        </div>
    </div>

</body>

</html>
