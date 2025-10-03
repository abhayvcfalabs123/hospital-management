<!DOCTYPE html>
<html lang="en">

<head>
	<title>CML</title>
	<meta charset="utf-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0" />
	<meta name="description" content="" />
	<!-- <link href="assets/css/style.css?ver=1.1" rel="stylesheet"> -->
	<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
	<!--[if lt IE 9]>
	  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
	  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
	<![endif]-->
	<style>
		.table-striped>tbody>tr:nth-of-type(odd) {
			/* background-color: #f9f9f9; */
		}

        @media print{
            h2{
                font-size: 21px;
            
            }

        }
	</style>
</head>

<body style="margin:0;">
	<div class="temp_mainwrap" style="background-color:#FFFFFF;padding: 30px;">
		<div class="pdf_container" style="max-width: 800px; margin: 0 auto;padding: 0px;font-size: 14px;font-weight: 400;background: #fff;font-family: Times New Roman;">
			<div class="topdiv" style="padding:20px;padding-bottom: 70px;width:100%;position: relative;width: 100%;background: #fff;color: #666666;border-radius: 2px;margin-bottom: 70px;">
				<table style="border: none; border-collapse: collapse; border-spacing: 0; width: 100%;" class="topheader">
					<tr>
						<td style="border:none;padding:0;width:50%;">
							<a href="#">
								<img src="https://www.centromedicolucano.it/images/LOGO_sito_cml_ok.png" alt="logo" style="max-width: 299px; width: 299px;">
							</a>
						</td>
						<td style="border:none;padding:0;width:50%;text-align:right;">
							<h4 style="font-size: 14px;line-height: 19px;margin:0;color:#666666;font-weight: bold;">CENTRO MEDICO LUCANO S.R.L.</h4>
							<p style="font-size:14px;line-height:17px;margin:0;color:#666666;font-weight:400;">85050 Tito (PZ) - Via Gerhard Rohlfs, 5</p>
							<p style="font-size:14px;line-height:17px;margin:0;color:#666666;font-weight:400;">Tel. 0971 485316</p>
							<p style="font-size:14px;line-height:17px;margin:0;color:#666666;font-weight:400;">Cod.Fis. 01749550768 P.IVA 01749550768</p>
						</td>
					</tr>		
				</table>
				<table style="border: none; border-collapse: collapse;border-spacing: 0; width: 100%;" class="spacing">
					<tr>
						<td style="border:none;padding:0;height: 50px;"></td>
					</tr>		
				</table>
				<table style="border: none; border-collapse: collapse;border-spacing: 0; width: 100%;" class="">
					<tr>
						<td style="border:none;padding:0;">
							<h2 style="font-size: 30px;font-weight: 500;
							line-height: 1.1;margin-top: 20px;margin-bottom: 10px;">{{$invoice->documentType->name ?? ''}} n° {{$invoice->document_number ?? ''}}</h2>
						</td>
						<td style="border:none;padding:0;">
							
						</td>
					</tr>		
				</table>
				<table style="border: none; border-collapse: collapse;border-spacing: 0; width: 100%;" class="spacing">
					<tr>
						<td style="border:none;padding:0;height: 10px;"></td>
					</tr>		
				</table>
				<hr style="margin-top: 20px;margin-bottom: 20px; border: 0; border-top: 1px solid #eee; height: 0; -webkit-box-sizing: content-box; -moz-box-sizing: content-box;box-sizing: content-box;">
				<table style="border: none; border-collapse: collapse;border-spacing: 0; width: 100%;" class="">
					<tr>
						<td style="border:none;padding:0;width:50%;padding-top: 15px">
							<p style="font-size:14px;line-height:17px;margin:0;color:#666666;font-weight:400;"><strong>Data:</strong></p>
							<p style="font-size:14px;line-height:17px;margin:0;color:#666666;font-weight:400;">{{ date('d-m-Y', strtotime( $invoice->document_create_date)) ?? '' }}</p>
							<p style="font-size:14px;line-height:17px;margin:0;color:#666666;font-weight:400;"><strong>Pagamento:</strong></p>
							<p style="font-size:14px;line-height:17px;margin:0;color:#666666;font-weight:400;">{{ $invoice->documentPaymentTransactions->paymentMode->name ?? ''}}</p>
						</td>
						<td style="border:none;padding:0;width:50%;text-align:right;">
							<p style="font-size:14px;line-height:17px;margin:0;color:#666666;font-weight:400;"><strong>Paziente:</strong></p>
							<p style="font-size:14px;line-height:17px;margin:0;color:#666666;font-weight:400;">{{ $invoice->customer->first_name ?? ''}} {{ $invoice->customer->last_name ?? ''}}</p>
							<p style="font-size:14px;line-height:17px;margin:0;color:#666666;font-weight:400;">{{ $invoice->customer->customerAddress->address_line_1 ?? '' }}</p>
							<p style="font-size:14px;line-height:17px;margin:0;color:#666666;font-weight:400;">{{ $invoice->customer->customerAddress->zip ?? '' }} {{ $invoice->customer->customerAddress->city  ?? '' }} ( {{ $invoice->customer->customerAddress->state ?? '' }} )</p>
							<p style="font-size:14px;line-height:17px;margin:0;color:#666666;font-weight:400;"><strong>{{ $invoice->customer->fiscal_code ?? ''}} {{ $invoice->customer->vat_number ?? ''}}</strong></p>
						</td>
					</tr>		
				</table>

				<table style="border: none; border-collapse: collapse;border-spacing: 0; width: 100%;" class="spacing">
					<tr>
						<td style="border:none;padding:0;height: 80px;"></td>
					</tr>		
				</table>
				<table class="table table-striped" style="border: none; border-collapse: collapse; border-spacing: 0; width: 100%;">
					<thead>
						<tr>
							<td style="border: none;padding:8px;border-bottom: 1px solid #ccc;"></td>
							<td style="border: none;padding:8px;text-align: center;border-bottom: 1px solid #ccc;"><strong>SERVIZI E PRESTAZIONI</strong></td>
							<td style="border: none;padding:8px;text-align: right;border-bottom: 1px solid #ccc;"><strong>IMPORTO</strong></td>
						</tr>
					</thead>
					<tbody>
                    @foreach ($invoice->products as $item)
                        @php
                            $vat = $item->total_vat ?? 0; // VAT as percentage (e.g., 22)
                            $price = $item->price ?? 0; // Base price
                            $finalPrice = $price +  $vat; // VAT added
                        @endphp
                        <?php $total = number_format((float)$finalPrice, 2, '.', ''); ?>
						<tr>
                            @php
                              if ($invoice->type=='exam'){
                                $name=$item->examType->name ??'';
                              }
                              else{
                                $name=$item->service->specialization->name ??'';
                              }
                            @endphp             
							<td style="border: none;padding:8px;"></td>
							<td style="border: none;padding:8px;">{{$name}}</td>
							<td style="text-align: right;border: none;padding:8px;">€ {{ $item->total ?? '0.00' }}</td>
						</tr>
                    @endforeach   
					</tbody>
				</table>
			</div>
			<table style="border: none; border-collapse: collapse; border-spacing: 0; width: 100%;border-spacing: 0;">
				<tr>
					<td style="padding:0;border:none;">
						<p style="font-size: 12px;line-height:16px;margin-top: 0;text-align: center;margin-bottom: 16px;color: #000000;">
						Esenzione da IVA ex D.P.R 663/72 Art.10 n 18 n 19; es Art.2 = Esenzione da IVA Art.2 Comma 3 DRP663/72
						</p>
					</td>
				</tr>
			</table>

			<table style="border: none; border-collapse: collapse; border-spacing: 0; width: 100%;" class="footertable">
				<tr>
					<td style="padding:0 15px 0 0px;border:none;width: 50%;vertical-align: top;">
						<table class="table table-striped" style="width: 100%;border-collapse: collapse;
						border-spacing: 0;">
                         @php
                $withvat = $invoice?->products?->sum('total') ?? 0;
                $total= $withvat ?? 0;
                if (floatval($total) > 77.43) {
                $total +=2;
                }
                @endphp
							<tbody>
								<tr>
									<td style="text-align: center;font-size: 14px;color: #000000;padding: 8px;border-bottom: 1px solid #ccc; border-top: 1px solid #ccc;" colspan="3"><strong>Pagamenti</strong></td>
								</tr>
								<tr>
                                @php
                        $insuranceAmount =($invoice?->documentPayments?->amount ?? 0) -($invoice?->document_amount??0) ;

                        @endphp
									<td colspan="0"></td>
									<td style="text-align: right;font-size: 14px;color: #000000;padding: 8px;">
                                    Quota a carico di {{ $invoice?->insurance?->insuranceType?->name ?? '' }}<br>
										<span style="font-size:12px;">Numero assicurazione : {{ $invoice->insurance->insurance_number ?? '' }}</span>
									</td>
									<td style="text-align: right;font-size: 14px;color: #000000;padding: 8px;">€ {{ number_format($insuranceAmount,2) }}</td>
								</tr>
								<tr>
									<td colspan="0"></td>
									<td style="text-align: right;font-size: 14px;color: #000000;padding: 8px;">
										Quota a carico del Paziente
									</td>
									<td style="text-align: right;font-size: 14px;color: #000000;padding: 8px;">
                                    <?php $paiddfromcustomer= number_format((float) $invoice?->document_amount , 2, '.', ''); ?>
										€ {{ number_format($paiddfromcustomer,2) }}
									</td>
								</tr>
				
							</tbody>
						</table>
					</td>
					<td style="padding:0 0 0 15px;border:none;width: 50%;vertical-align: top;">
						<table class="table table-striped" style="width: 100%;border-collapse: collapse;
						border-spacing: 0;">
							<tbody>
								<tr>
									<td style="text-align: right;font-size: 14px;color: #000000;padding: 8px;border-bottom: 1px solid #ccc; border-top: 1px solid #ccc;" colspan="2"><strong>Base imponibile </strong></td>
									<td style="text-align: right;font-size: 14px;color: #000000;padding: 8px;border-bottom: 1px solid #ccc; border-top: 1px solid #ccc;">€ {{ $withvat ?? '' }}</td>
								</tr>
								<tr>
									<td style="text-align: right;font-size: 14px;color: #000000;padding: 8px;border-bottom: 1px solid #ccc; border-top: 1px solid #ccc;" colspan="2">
										<strong>Imposta BOLLO</strong><br>
                                        <?php $stamp_amount = number_format((float) $invoice->stamp_amount, 2, '.', ''); ?>
										<span style="font-size:12px;">Numero {{ $invoice->insurance->insurance_number ?? '' }}</span>
									</td>
									<td style="text-align: right;font-size: 14px;color: #000000;padding: 8px;border-bottom: 1px solid #ccc; border-top: 1px solid #ccc;">€ {{( ($withvat ?? 0)>77.43) ?'2.00': '0.00' }}</td>
								</tr>
								<tr>
									<td style="text-align: right;font-size: 14px;color: #000000;padding: 8px; border-top: 1px solid #ccc;" colspan="2"><strong>IMPORTO DOCUMENTO</strong>
									</td>
                                    <?php $totaldocument = number_format((int)($total ?? 0), 2, '.', ''); ?>
									<td style="text-align: right;font-size: 14px;color: #000000;padding: 8px; border-top: 1px solid #ccc;">
									€ {{ $totaldocument }}</td>
								</tr>
				
							</tbody>
						</table>
					</td>
				</tr>
			</table>
			<table style="border: none; border-collapse: collapse;border-spacing: 0; width: 100%;" class="spacing">
				<tr>
					<td style="border:none;padding:0;height: 20px;"></td>
				</tr>		
			</table>
			<hr style="margin-top: 20px;margin-bottom: 20px; border: 0; border-top: 1px solid #eee; height: 0; -webkit-box-sizing: content-box; -moz-box-sizing: content-box;box-sizing: content-box;">
			<table style="border: none; border-collapse: collapse; border-spacing: 0; width: 100%;" class="footertablenote">
				<tr>
					<td style="padding: 14px 8px 8px;border:none;width: 10%;vertical-align: top;border-top: 1px solid #eee;">
						<p style="font-size: 14px;line-height: 17px; margin:0;color:#000000;text-align: center;">
							<strong>Via Gerhard Rohlfs, 5 | 85050 Tito Scalo (PZ) Telefono : 0971 485316</strong>
						</p>
						<p style="font-size: 14px;line-height: 17px; margin:0;color:#000000;text-align: center;">
							info@centromedicolucano.it | centromedicolucano@pec.webdec.it | www.centromedicolucano.it

						</p>
					</td>
				</tr>
			</table>
		</div>
	</div>
</body>

</html>
<script>
    @if (isset($action) && $action=='print')
        
    setTimeout(() => {
		
			window.print();
			
		}, 200);
    @endif  
</script>