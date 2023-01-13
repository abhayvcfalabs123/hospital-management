<!DOCTYPE html>
<html lang="en">
   <head>
<style>

abbr[title]{border-bottom:1px dotted;}
strong{font-weight:700;}
img{border:0;}
hr{height:0;-webkit-box-sizing:content-box;-moz-box-sizing:content-box;box-sizing:content-box;}
table{border-spacing:0;border-collapse:collapse;}
td{padding:0;}
@media print{
*,:after,:before{color:#000!important;text-shadow:none!important;background:0 0!important;-webkit-box-shadow:none!important;box-shadow:none!important;}
abbr[title]:after{content:" (" attr(title) ")";}
thead{display:table-header-group;}
img,tr{page-break-inside:avoid;}
img{max-width:100%!important;}
h2,h3,p{orphans:3;widows:3;}
h2,h3{page-break-after:avoid;}
.table{border-collapse:collapse!important;}
.table td{background-color:#fff!important;}
}
*{-webkit-box-sizing:border-box;-moz-box-sizing:border-box;box-sizing:border-box;}
:after,:before{-webkit-box-sizing:border-box;-moz-box-sizing:border-box;box-sizing:border-box;}
img{vertical-align:middle;}
hr{margin-top:20px;margin-bottom:20px;border:0;border-top:1px solid #eee;}
h2,h3{font-family:inherit;font-weight:500;line-height:1.1;color:inherit;}
h2 .small{font-weight:400;line-height:1;color:#777;}
h2,h3{margin-top:20px;margin-bottom:10px;}
h2 .small{font-size:65%;}
h2{font-size:30px;}
h3{font-size:24px;}
p{margin:0 0 10px;}
.small{font-size:85%;}
.text-right{text-align:right;}
.text-center{text-align:center;}
abbr[title]{cursor:help;border-bottom:1px dotted #777;}
address{margin-bottom:20px;font-style:normal;line-height:1.42857143;}
.container{padding-right:15px;padding-left:15px;margin-right:auto;margin-left:auto;}
@media (min-width:768px){
.container{width:750px;}
}
@media (min-width:992px){
.container{width:970px;}
}
@media (min-width:1200px){
.container{width:1170px;}
}
.row{margin-right:-15px;margin-left:-15px;}
.col-md-12,.col-xs-12,.col-xs-6{position:relative;min-height:1px;padding-right:15px;padding-left:15px;}
.col-xs-12,.col-xs-6{float:left;}
.col-xs-12{width:100%;}
.col-xs-6{width:50%;}
@media (min-width:992px){
.col-md-12{float:left;}
.col-md-12{width:100%;}
}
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
<div class="container"><div class="row"><div class="col-xs-12"><div class="grid invoice"><div class="grid-body"><div class="invoice-title"><div class="row"><div class="col-xs-6"> <img src="https://cml.paciolo.cloud/admin/images/main_logo.png" alt="" height="60"></div>
	<div class="col-xs-6" style="text-align: right"> 
	<address> <strong>CENTRO MEDICO LUCANO S.R.L. </strong><br> 85050 Tito (PZ) - Via Gerhard Rohlfs, 5 <br> 
		Tel. 0971 485316 <br> Cod.Fis. 01749550768 P.IVA 01749550768 <br>  </address>
	</div>
	
	</div> <br><div class="row"><div class="col-xs-12">
  <h2>{{$document_type->name ?? ''}} n° {{$document_type->id ?? ''}}<br>
  </h2>
</div></div></div><hr><div class="row"><div class="col-xs-6">
  <address>
  &nbsp;
  </address>
</div><div class="col-xs-6 text-right"> <address> <strong>Paziente:</strong>
	<br>{{ $company->name ?? ''}}<br>
	{{ $company->subtitle ?? '' }}<br> 
	{{ $companyaddress->address_line_2 ?? '' }}<br> 
	{{ $companyaddress->zip ?? '' }} {{ $companyaddress->state ?? '' }}<br>
	
	</address></div></div><div class="row"><div class="col-xs-6"> <address> <strong>Pagamento:</strong><br> {{ $payment_mode->sdi_modality ?? ''}}<br> </address></div><div class="col-xs-6 text-right"> <address> <strong>Data:</strong>
	<br> {{ date('d-m-Y', strtotime( $document->document_create_date)) ?? '' }}</address></div></div><div class="row"><div class="col-md-12"><h3>ORDER SUMMARY</h3><table class="table table-striped"><thead><tr class="line"><td><strong>#</strong></td><td class="text-center"><strong>PROJECT</strong></td><td class="text-center"><strong>HRS</strong></td><td class="text-right"><strong>RATE</strong></td><td class="text-right"><strong>SUBTOTAL</strong></td></tr></thead><tbody><tr><td>1</td><td><strong>Template Design</strong><br>A website template is a pre-designed webpage, or set of webpages, that anyone can modify with their own content and images to setup a website.</td><td class="text-center">15</td><td class="text-center">$75</td><td class="text-right">$1,125.00</td></tr><tr><td>2</td><td><strong>Template Development</strong><br>Web development is a broad term for the work involved in developing a web site for the Internet (World Wide Web) or an intranet (a private network).</td><td class="text-center">15</td><td class="text-center">$75</td><td class="text-right">$1,125.00</td></tr><tr class="line"><td>3</td><td><strong>Testing</strong><br>Take measures to check the quality, performance, or reliability of (something), especially before putting it into widespread use or practice.</td><td class="text-center">2</td><td class="text-center">$75</td><td class="text-right">$150.00</td></tr><tr><td colspan="3"></td><td class="text-right"><strong>Taxes</strong></td><td class="text-right"><strong>N/A</strong></td></tr><tr><td colspan="3"></td><td class="text-right"><strong>Total</strong></td><td class="text-right"><strong>$2,400.00</strong></td></tr></tbody></table></div></div><div class="row"><div class="col-md-12 text-right identity"><p>Designer identity<br><strong>Jeffrey Williams</strong></p></div></div></div></div></div></div></div>

 </body>
</html>
