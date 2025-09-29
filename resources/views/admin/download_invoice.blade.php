<!DOCTYPE html>
<html lang="en">
	<meta charset="utf-8">
   <head>
<style>

abbr[title]{border-bottom:1px dotted;}
strong{font-weight:700;}
img{border:0;}
hr{height:0;-webkit-box-sizing:content-box;-moz-box-sizing:content-box;box-sizing:content-box;}
table{border-spacing:0;border-collapse:collapse;}
td{padding:0;}

table{background-color:transparent;}
.table{width:100%;max-width:100%;margin-bottom:20px;}
.table>tbody>tr>td,.table>thead>tr>td{padding:8px;line-height:1.42857143;vertical-align:top;border-top:1px solid #ddd;}
.table>thead:first-child>tr:first-child>td{border-top:0;}
.table-striped>tbody>tr:nth-of-type(odd){background-color:#f9f9f9;}
.container:after,.container:before,.row:after,.row:before{display:table;content:" ";}
.container:after,.row:after{clear:both;}
/*! CSS Used from: Embedded */
.invoice{padding:30px;}
.invoice h2{margin-top:0px;line-height:0.8em;}
.invoice .small{font-weight:300;}
.invoice hr{margin-top:10px;border-color:#ddd;}
.invoice .table tr.line{border-bottom:1px solid #ccc;}
.invoice .table td{border:none;}
.invoice .identity{margin-top:10px;font-size:1.1em;font-weight:300;}
.invoice .identity strong{font-weight:600;}
.grid{position:relative;width:100%;background:#fff;color:#666666;border-radius:2px;margin-bottom:25px;box-shadow:0px 1px 4px rgba(0, 0, 0, 0.1);}

</style>
 </head>
   <body>
<div class="container"><div class="row"><div class="col-xs-12"><div class="grid invoice"><div class="grid-body"><div class="invoice-title"><div class="row"><div class="col-xs-6"> <img src="https://www.centromedicolucano.it/images/LOGO_sito_cml_ok.png" alt="" height="60"></div>
	<div class="col-xs-6" style="text-align: right">
	<address> <strong>CENTRO MEDICO LUCANO S.R.L. </strong><br> 85050 Tito (PZ) - Via Gerhard Rohlfs, 5 <br>
		Tel. 0971 485316 <br> Cod.Fis. 01749550768 P.IVA 01749550768 <br>  </address>
	</div>

	</div> <br><div class="row"><div class="col-xs-12">
  <h2><br><br>{{$invoice->documentType->name ?? ''}} n° {{$invoice->document_number ?? ''}}<br><br>
  </h2>
</div></div></div><hr><div class="row"><div class="col-xs-6"><br><br>
  <address> <strong>Data:</strong>
	<br> {{ date('d-m-Y', strtotime( $invoice->document_create_date)) ?? '' }}<br>
	  <strong>Pagamento:</strong><br> {{ $invoice->documentPaymentTransactions->paymentMode->name ?? ''}}<br>
 </address>


</div><div class="col-xs-6 text-right"> <address> <strong>Paziente:</strong>
	<br>{{ $invoice->customer->first_name ?? ''}} {{ $invoice->customer->last_name ?? ''}}<br>
	{{ $invoice->customer->customerAddress->address_line_1 ?? '' }}<br>
	{{ $invoice->customer->customerAddress->zip ?? '' }} {{ $invoice->customer->customerAddress->city  ?? '' }} ( {{ $invoice->customer->customerAddress->state ?? '' }} )<br>
	<strong>{{ $invoice->customer->fiscal_code ?? ''}} {{ $invoice->customer->vat_number ?? ''}} </strong>

	</address></div></div>
<br><br>
	<div class="row"><div class="col-md-12"><h3 class="text-center"></h3>

	<table class="table table-striped"><thead>
	<tr class="line"><td><strong></strong></td>
		<td class="text-center"><strong>SERVIZI E PRESTAZIONI</strong></td>
		<td class="text-right"><strong>IMPORTO</strong></td></tr></thead><tbody>

			 @foreach ($invoice->products as $item)

	<tr><td> </td>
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
	<td> </td><td> </td><td> </td>
	</tr><tr>
	<td> </td><td> </td><td> </td>
	</tr><tr>
	<td> </td><td> </td><td> </td>
	</tr>
		<tr><td></td><td></td>
	<td class="text-right"></td></tr>
		</tbody></table>

		<?php if($invoice->document_notes) { ?>
		<div class="col-xs-6">
		<table class="table">
			
			<tr><td>Note : </td></tr>
			<tr><td>{{ $invoice->document_notes?? '' }}</td></tr>
			

			</table>
		</div>
<?php } ?>


	</div></div><div class="row"><div class="col-md-12 text-right identity"><p><br><strong> </strong></p></div></div></div></div></div></div></div>

<div style="font-size: 12px" class="text-center"><br>Esenzione da IVA ex D.P.R 663/72 Art.10 n 18 n 19; es Art.2 = Esenzione da IVA Art.2 Comma 3 DRP663/72<br><br></div>
@if(isset($footer_view))
    {!! $footer_view !!}
@endif

	<script>
		@if(isset($footer_view))
		setTimeout(() => {
			const originalTitle = document.title;
			document.title = 'invoice_{{ $invoice->document_number ?? "unknown" }}.pdf';
			window.print();
			document.title = originalTitle; // Restore the original title after printing
		}, 200);
@endif
 
          




</script>

 </body>
</html>
