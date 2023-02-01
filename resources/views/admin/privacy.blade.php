<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="keywords" content="" />
      <meta name="robots" content="" />
      <meta name="author" content="" />
      <meta name="description" content="" />
      <link rel="shortcut icon" type="image/icon" href="">


      <style>
		.logo-wr a{
			display: inline-block;
			
		}
		.cml-informative-top-wr p {
		    color: #000;
		    font-size: 10pt;
		    line-height: 52px;
		    font-weight: 600;
		    text-align: center;
		    margin-bottom: 20px;
		}
		.cml-informative-middle-wr h3 {
		    font-size: 20px;
		    font-weight: 600;
		    line-height: 40px;
		    margin-bottom: 25px;
		}
		.cml-informative-middle-wr ul li,.cml-tito-date-wr span {
		    list-style-type: none;
		    font-size: 15x;
		    font-weight:400;
		    line-height: 35px;
            margin-bottom: 20px;
		}
		.cml-informative-middle-wr p {
		    font-size: 18px;
		    line-height: 37px;
		    text-align: center;
		    color: #000;
		    font-weight: 600;
		}
		.cml-tito-date-wr {
		    display: flex;
		    justify-content: space-between;
		    margin-top: 50px;
		    width: 85%;
            font-size: 10pt;
		}
		.cml-tito-date-wr p {
		    font-size: 15px;
		}
		.cml-informative-middle-wr ul {
		    margin-bottom: 30px;
		}
		.cml-informative-bottom-wr p {
		    color: #000;
		    font-size: 8pt;
		    line-height: 30px;
		    font-weight: 600;
		}
		.cml-informative-bottom-wr {
		    margin-top: 10px;
		}
        ul{
            list-style: none;
        }
	</style>
</head>
<body>
<header>
	<div class="logo-wr">
		<a href="#">
			@if($type==2)
			<img src="{{ asset('admin/images/main_logo.png') }}">
			@else
			<img src="https://cml.paciolo.cloud/admin/images/main_logo.png">
			@endif
          
         </a>
	</div>
</header>
<section class="cml-informative-main-wr">
	<div class="cml-informative-top-wr">
		<p>INFORMATIVA E CONSENSO AL TRATTAMENTO DEI DATI PERSONALI E SENSIBILI</p>
		<p>STRUTTURA SANITARIA MEDICA CENTRO MEDICO LUCANO S.R.L. SEDE DI TITO</p>
		<p>
        Il sottoscritto {{$c->company_name??''}} nato a - il - C.F. {{$c->fiscal_code??''}} <br>
residente a {{$c->city?? ''}} in {{$c->address_line_1??''}} {{$c->zip??''}} {{$c->state ??''}}
<br> @if(!empty($c->place_of_birth)) Luogo di Nascita : {{$c->place_of_birth??''}} , @endif  @if(!empty($c->province_of_birth))  Provincia di nascita : {{$c->province_of_birth??''}} @endif @if(!empty($c->date_of_birth)) e data : {{$c->date_of_birth??''}} @endif 

    
       </p>
	</div>
	<div class="cml-informative-middle-wr">
		<h3>dichiara di essere stato informato su:</h3>
		<ul>
			<li>1 &nbsp; le finalità e le modalità del trattamento cui sono destinati i dati, connesse con le attività di prevenzione, diagnosi, cura e riabilitazione, svolte dal medico a tutela della propria salute;</li>
			<li>2 &nbsp; i soggetti o le categorie di soggetti ai quali i dati personali possono essere comunicati (laboratorio analisi, medici specialisti, farmacisti, aziende ospedaliere, case di cura private, fiscalisti, medici associati e</li>
			<li>3 &nbsp; il diritto di accesso ai dati personali, la facoltà di chiederne l'aggiornamento, la rettifica,l'integrazione e la cancellazione nonché di opporsi all'invio di comunicazioni commerciali;</li>
			<li>4 &nbsp; il nome del medico che sarà titolare del trattamento dei dati personali nonché l'indirizzo della struttura;</li>
			<li style="margin-bottom: 0px;">5 &nbsp; la necessità di fornire dati richiesti per poter ottenere l'erogazione di prestazioni mediche adeguate e la fruizione dei servizi sanitari secondo l'attuale disciplina</li>
			
		</ul>
		<p>Esprimo il mio consenso al trattamento dei dati personali e sensibili, esclusivamente a fini di diagnosi, cura, riabilitazione e prevenzione</p>
		<div class="cml-tito-date-wr">
		<b>Tito lì, <?php echo date('d/m/Y h:i:s')?> </b> <span style="margin-bottom:0px;"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Firma dell'interessato o del rappresentante legale</span>
			
		</div>
		
	</div>
	<div class="cml-informative-bottom-wr">
		<p style="line-height:20px;">Da conservare da parte del Titolare della struttura sanitaria</p>
		<p style="font-weight: 400;padding: 5px 0px 20px 50px;border-top: 1px solid black;margin-top: 35px;">Via Gerhard Rohlfs, 5 – 85050 Tito Scalo (PZ) Tel. / Fax 0971485316 – info@centromedicolucano.it - P. Iva e C. F. 01749550768</p>
	</div>
</section>


<script>

          

            setTimeout(() => {
            //    let height = $($(".grid_invoice_design")[0]).height();
            // let extraHeight = height%1000;
            // if(extraHeight){
            //    $('.extDiv').height(1000-extraHeight);
            // }
               window.print();
               window.close();
            }, 200);
            
      
           
         </script>


</body>
</html>
