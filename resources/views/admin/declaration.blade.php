<html>
  <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="keywords" content="" />
      <meta name="robots" content="" />
      <meta name="author" content="" />
      <meta name="description" content="" />
      <link rel="shortcut icon" type="image/icon" href="">

  </head>
  <body >
    <div title="header">
        <div class="declaration-header-wr" style="display:flex;justify-content: space-between; padding-bottom:20px; margin-bottom:10px;">
            <div class="declaration-headerlogo-wr">
                <img src="https://cml.paciolo.cloud/admin/images/main_logo.png">
                <div class="declaration-header-heading-wr" style="text-align:center;"><br><br><br><br>
                    <h1>{{__('messages.document_declaration_pdf_title')}}</h1><br><br><br><br>
                </div>
                <span style="display: block; margin-top: 10px;">{{__('messages.document_declaration_pdf_date')}}: <?php echo date('d/m/Y') ?></span>
            </div>

        </div>


    <p style="font-size: 18px; margin-top: 10px;">{{__('messages.document_declaration_pdf_hello_dear')}}</p>
      <p style="padding-left: 40px; font-size: 18px">
        {{$txt}}
      </p>
    </div>
	  
	  <p style="text-align: right; font-size: 18px; margin-top: 200px;"><b>La Direzione<br>Tito, Lì  <?php echo date('d/m/Y') ?></b></p>

	  
    <div title="footer">
          <img src="https://cml.paciolo.cloud/admin/images/pdf_footer.png"  style="width: 100%;position: absolute;bottom: 0;left: 0;">
    </div>
  </body>
</html>
