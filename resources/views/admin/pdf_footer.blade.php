<!DOCTYPE html>
<html lang="en">
<meta charset="utf-8">

<head>

</head>

<body>

    <div class="col-xs-6 text-right">

		<table class="table table-striped"><tbody>
			<?php $wthoutvat = number_format((float)$wthoutvat, 2, '.', ''); ?>
	<tr><td colspan="0"></td><td class="text-right"><strong>Base imponibile </strong></td><td class="text-right">€ {{ $wthoutvat ?? ''}}</td></tr>
		<tr><td colspan="0"></td><td class="text-right"><strong>Imposta BOLLO</strong> <br>
			<?php $stamp_amount = number_format((float)$document->stamp_amount, 2, '.', ''); ?>
<span style="font-size: 12px"> Numero : {{ $document->stamp ?? ''}}</span></td>
			<td class="text-right">€ {{ $stamp_amount ?? '0.00'}}</td></tr>

		 <?php if($insuranceAmount > 0){?>
		<tr><td colspan="0"></td><td class="text-right"><strong>Quota a carico di {{$insurance->name ??''}} </strong></td><td class="text-right">€ {{$insuranceAmount}}</td></tr>
		<?php } ?>

		<tr><td colspan="0"></td><td class="text-right"><strong>IMPORTO TOTALE</strong></td><td class="text-right"><strong>€ {{ $customerPaid}}</strong></td></tr>

		</tbody></table>
		</div>

    <div class="row" style="text-align: center">
        <div class="col-md-12 text-center identity">
            <p><strong>Via Gerhard Rohlfs, 5 | 85050 Tito Scalo (PZ) Telefono : 0971
                    485316</strong><br>info@centromedicolucano.it | centromedicolucano@pec.webdec.it |
                www.centromedicolucano.it</p>
        </div>
    </div>

</body>

</html>
