<html>
  <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="keywords" content="" />
      <meta name="robots" content="" />
      <meta name="author" content="" />
      <meta name="description" content="" />
      <link rel="shortcut icon" type="image/icon" href="">
      <link href="assets/css/bootstrap.min.css" rel="stylesheet">
      <!--jquery ui -->
      <link href="assets/jquery-ui/jquery-ui.min.css" rel="stylesheet">
      <!--jquery ui -->
      <link href="assets/fontawesome/css/all.css" rel="stylesheet">
      <link href="assets/css/font.css" rel="stylesheet">
      <link href="assets/css/style.css?ver=1.5" rel="stylesheet">
      <link href="assets/css/responsive.css?ver=1.5" rel="stylesheet">
      <style type="text/css"></style>

  </head>
  <body >
    <div title="header">
        <div class="declaration-header-wr" style="border-bottom:1px solid #00000014; display:flex;justify-content: space-between; padding-bottom:20px; margin-bottom:10px;">
            <div class="declaration-headerlogo-wr">
                <img src="{{ public_path('admin/images/main_logo.png') }}">
                <div class="declaration-header-heading-wr" style="text-align:center;">
                    <h3>{{__('messages.document_declaration_pdf_title')}}</h3>
                </div>
                <span style="display: block; margin-top: 10px;">{{__('messages.document_declaration_pdf_date')}}: <?php echo date('d/m/Y') ?></span>
            </div>

        </div>

    
    <P>{{__('messages.document_declaration_pdf_hello_dear')}}</p>
      <p style="padding-left: 40px;">
        {{$txt}}
      </p>
    </div>
   
    <div title="footer">
          <img src="{{ public_path('admin/images/pdf_footer.png') }}"  style="width: 100%;position: absolute;bottom: 0;left: 0;">
    </div>
  </body>
</html>