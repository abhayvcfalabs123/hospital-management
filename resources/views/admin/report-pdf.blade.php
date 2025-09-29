<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="utf-8" />
  <title>CML - Referto</title>
  <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0"/>
  <style>
    :root{ --c-accent:#d01123; --c-text:#333333; --c-muted:#666666; --c-line:#e0e0e0; --c-bg:#ffffff; }
    *{box-sizing:border-box;}
    html,body{margin:0;padding:0;background:#fff;color:var(--c-text);font-family:arial;font-weight:400;}
    img{border:0;vertical-align:middle;max-width:100%;}
    hr{border:0;border-top:1px solid #eee;margin:16px 0;}
    .container{max-width:1170px;margin:0 auto;padding:0 15px;}
    .row{display:flex;flex-wrap:wrap;margin:0 -15px;}
    .col{padding:0 15px;flex:1 0 0;}
    .col-6{flex:0 0 50%;max-width:50%;}
    .col-12{flex:0 0 100%;max-width:100%;}
    .text-right{text-align:right;} .text-center{text-align:center;}
    .small{font-size:85%;} .muted{color:var(--c-muted);}
    .badge{display:inline-block;padding:4px 10px;color:var(--c-accent);border-radius:999px;font-weight:bold;font-size:13px;letter-spacing:.2px;}

    .grid{background:#fff;color:#666;border-radius:8px;margin:25px 0;box-shadow:0 1px 4px rgba(0,0,0,.12);}
    .grid-body{padding:30px;}
    .section-title{font-size:18px;margin:22px 0 8px 0;color:var(--c-accent);padding-bottom:8px;border-bottom:2px solid var(--c-line);}

    /* Header/ footer per SCHERMO */
    header.site-header{position:fixed;top:0;left:0;right:0;background:#fff;z-index:10;border-bottom:1px solid var(--c-line);}
    .header-wrap{padding:12px 0;}
    .logo img{height:60px;}
    .clinic-address{font-size:12px;color:var(--c-text);line-height:1.4;text-align:right;}
    .doc-meta{margin-top:6px;font-size:12px;color:var(--c-muted);text-align:right;}
    .page-offset{height:96px;}
    footer.site-footer{position:fixed;bottom:0;left:0;right:0;background:#fff;border-top:1px solid var(--c-line);z-index:10;}
    .footer-wrap{padding:10px 0;}
    .footer-text{font-size:12px;color:var(--c-text);text-align:center;line-height:1.6;}
    .footer-sub{font-size:12px;color:var(--c-muted);}

    /* Tabelle */
    table{border-collapse:collapse;width:100%;background-color:transparent;}
    .table{width:100%;max-width:100%;margin:10px 0 4px;}
    .table thead th{border-bottom:1px solid #ddd;padding:10px 8px;font-weight:bold;color:var(--c-text);text-align:left;}
    .table tbody td{border-top:1px solid #ddd;padding:8px;vertical-align:top;color:var(--c-text);}
    .table-striped tbody tr:nth-of-type(odd){background:#f9f9f9;}
    .table .text-right{text-align:right;} .table .text-center{text-align:center;}

    /* Dati paziente */
    .patient-grid{padding:6px 0;}
    .patient-grid:after{content:"";display:table;clear:both;}
    .patient-grid .field{float:left;width:48%;margin-right:4%;margin-bottom:8px;}
    .patient-grid .field:nth-child(2n){margin-right:0;}
    .field{}
    .field .label{display:inline-block;margin-right:6px;vertical-align:baseline;}
    .label{font-weight:bold;white-space:nowrap;color:var(--c-text);}

    /* Card prestazione */
    .exam{border:1px solid var(--c-line);border-radius:8px;padding:12px 14px;margin:14px 0 18px;position:relative;background:#fff;}
    .exam:before{content:"";position:absolute;left:0;top:0;bottom:0;width:4px;background:var(--c-accent);border-radius:8px 0 0 8px;}
    .exam-head{margin-bottom:6px;position:relative;min-height:30px;}
    .exam-head .badge{float:left;}
    .exam-meta{float:right;font-size:13px;color:var(--c-muted);}
    .exam-meta > div{display:inline-block;margin-left:18px;}
    .exam-head:after{content:"";display:table;clear:both;}
    .exam-body{margin-top:8px;}
    .exam-body:after{content:"";display:table;clear:both;}
    .exam-body .kv{float:left;width:48%;margin-right:4%;margin-bottom:10px;}
    .exam-body .kv:nth-child(2n){margin-right:0;}
    .exam-body .kv:nth-child(3){clear:left;}
    .exam-body .kv:nth-child(4){margin-right:0;}
    .kv{border-top:1px dashed var(--c-line);padding-top:8px;}
    .k{display:block;font-size:12px;color:var(--c-muted);margin-bottom:2px;}
    .v{font-size:14px;color:var(--c-text);}
    .signature{margin-top:14px;font-size:13px;color:var(--c-text);text-align:right;}
    .signature .sign-name{font-weight:bold;color:var(--c-text);}
    .signature .qr{height:56px;width:56px;border:1px solid var(--c-line);display:inline-block;vertical-align:middle;border-radius:4px;margin-left:8px;background:repeating-linear-gradient(45deg,#eee,#eee 4px,#fff 4px,#fff 8px);}

    /* ======== SOLO STAMPA ======== */

    /* Mobile */
    @media(max-width:768px){
      .clinic-address,.doc-meta{text-align:left;}
      .patient-grid .field{float:none;width:100%;margin-right:0;}
      .exam-body .kv{float:none;width:100%;margin-right:0;}
    }

    /* Header/footer “solo stampa” nascosti a schermo */
    
  </style>
</head>
<body>

  <!-- HEADER per SCHERMO -->
  <header class="site-header">
    <div class="container header-wrap">
      <div class="row" style="align-items:center;">
        <div class="col col-6 logo">
          <img src="https://www.centromedicolucano.it/images/LOGO_sito_cml_ok.png" alt="Centro Medico Lucano">
        </div>
        <div class="col col-6 clinic-address">
          <strong>CENTRO MEDICO LUCANO S.R.L.</strong><br/>
          Via Gerhard Rohlfs, 5 — 85050 Tito (PZ)<br/>
          Tel. 0971 485316 — C.F./P.IVA 01749550768
          <div class="doc-meta">
            <span><strong>Referto n°:</strong> 2025-0001</span> &nbsp;•&nbsp;
            <span><strong>Emesso il:</strong> {{ \Carbon\Carbon::now()->format('d/m/Y') }}</span>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- HEADER per STAMPA (ripetuto ad ogni pagina) -->
  <table class="print-header" role="presentation" style="width:100%;">
    <tbody><tr><td>
      <div class="container" style="padding-top:6px;padding-bottom:6px;border-bottom:1px solid var(--c-line);">
        <div style="position:relative;min-height:48px;">
          <img src="https://www.centromedicolucano.it/images/LOGO_sito_cml_ok.png" alt="Centro Medico Lucano" style="height:48px;float:left;">
          <div style="float:right;text-align:right;font-size:12px;color:var(--c-text);line-height:1.4;">
            <strong>CENTRO MEDICO LUCANO S.R.L.</strong><br/>
            Via Gerhard Rohlfs, 5 — 85050 Tito (PZ)<br/>
            Tel. 0971 485316 — C.F./P.IVA 01749550768<br/>
            <span class="muted"><strong>Referto n°:</strong> 2025-0001 • <strong>Emesso il:</strong> 29/09/2025</span>
          </div>
        </div>
      </div>
    </td></tr></tbody>
  </table>

  <!-- Offset per non coprire il contenuto a SCHERMO -->
  <div class="page-offset"></div>

  <main class="container">
    <div class="grid">
      <div class="grid-body">

        <div class="row">
          <div class="col col-12">
            <h2 class="text-center" style="margin:0 0 4px 0;color:var(--c-text);line-height:1.1;">REFERTO MEDICO</h2>
            <p class="text-center small muted" style="margin:0;">Riepilogo prestazioni e dettagli clinici</p>
          </div>
        </div>

        <hr/>

        <h4 class="section-title">Dati Paziente</h4>
        <div class="patient-grid">
            <table>
                <tr>
                    <td style="width: 50%;">
                    <div class="field"><span class="label">Nome:</span><span>{{ $report->appointmentProduct->appointment->customer->first_name }}</span></div>
                    <div class="field"><span class="label">Cognome:</span><span>{{ $report->appointmentProduct->appointment->customer->last_name }}</span></div>

                    </td>
                    <td style="width: 50%;">
                    <div class="field"><span class="label">Codice Fiscale:</span><span>{{ $report->appointmentProduct->appointment->customer->fiscal_code ?? '' }}</span></div>
                    <div class="field"><span class="label">Data di Nascita:</span><span>{{  !empty($report->appointmentProduct->appointment->customer->date_of_birth) ? \Carbon\Carbon::parse($report->appointmentProduct->appointment->customer->date_of_birth)->format('d/m/Y') : 'N/A' }}</span></div>
                    </td>
                </tr>
            </table>
       
          
        </div>

        <h4 class="section-title">Riepilogo Prestazioni</h4>
        <table class="table table-striped">
          <thead>
            <tr>
              <th class="text-center">#</th>
              <th>Prestazione</th>
              <th class="text-center">Data</th>
              <th class="text-center">Ora</th>
              <th>Medico</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="text-center">1</td>
              <td><span class="badge">{{ $report->appointmentProduct->category->name }}</span></td>
              <td class="text-center">{{  !empty($report->appointmentProduct->appointment->appointment_date) ? \Carbon\Carbon::parse($report->appointmentProduct->appointment->appointment_date)->format('d/m/Y') : 'N/A' }}</td>
              <td class="text-center">{{ $report->appointmentProduct->appointment->appointment_time ?? '' }}</td>
              <td>{{ $report->appointmentProduct->doctor ? $report->appointmentProduct->doctor->first_name . ' ' . $report->appointmentProduct->doctor->last_name : '' }}</td>
            </tr>
          </tbody>
        </table>

        <div class="exam">
          <div class="exam-head">
            <div class="badge">{{ $report->appointmentProduct->category->name }}</div>
            <div class="exam-meta">
              <div><span class="label">Data:</span> {{  !empty($report->appointmentProduct->appointment->appointment_date) ? \Carbon\Carbon::parse($report->appointmentProduct->appointment->appointment_date)->format('d/m/Y') : 'N/A' }}</div>
              <div><span class="label">Ora:</span> {{ $report->appointmentProduct->appointment->appointment_time ?? '' }}</div>
              <div><span class="label">Medico:</span> {{ $report->appointmentProduct->doctor ? $report->appointmentProduct->doctor->first_name . ' ' . $report->appointmentProduct->doctor->last_name : '' }}</div>
            </div>
          </div>
          <div class="exam-body">
            <table>
                <tr>
                
                
                    <td style="width:50%"><div class="kv"><span class="k">Descrizione della Visita</span><span class="v">{{ $report->description }}</span></div></td>
                    <td style="width:50%"><div class="kv"><span class="k">Diagnosi</span><span class="v"> {{ $report->diagnosis }}</span></div></td>
                </tr>
                <tr>
                
                
                    <td style="width:50%"><div class="kv"><span class="k">Prescrizioni e Terapie</span><span class="v"> {{ $report->prescriptions_and_therapies }}</span></div></td>
                    <td style="width:50%"><div class="kv"><span class="k">Note Aggiuntive</span><span class="v"> {{ $report->report_notes }}</span></div></td>
                </tr>
                <tr>
                    <td><div class="kv"><span class="k">Prossimo Controllo</span><span class="v">{{ !empty($report->next_checkup_date) ? \Carbon\Carbon::parse($report->next_checkup_date)->format('d/m/Y') : 'N/A' }}</span></div></td>
                    
                </tr>
            </table>
            
        
            
          </div>
        </div>

        

        <div class="signature">
          Firma digitale: <span class="sign-name">VITO MOLFESE</span>
          <span class="qr" title="QR verifica firma"></span>
          <div class="small muted">Referto generato il {{ \Carbon\Carbon::now()->format('d/m/Y') }} alle ore {{ \Carbon\Carbon::now()->format('H:i') }}</div>
        </div>

      </div>
    </div>
  </main>

  <!-- FOOTER per SCHERMO -->
  <footer class="site-footer">
    <div class="container footer-wrap">
      <div class="footer-text">
        <strong>Via Gerhard Rohlfs, 5 | 85050 Tito Scalo (PZ) — Tel. 0971 485316</strong><br/>
        <span class="footer-sub">info@centromedicolucano.it | centromedicolucano@pec.webdec.it | www.centromedicolucano.it</span>
      </div>
    </div>
  </footer>

  <!-- FOOTER per STAMPA (ripetuto) -->
  <table class="print-footer" role="presentation" style="width:100%;">
    <tbody><tr><td>
      <div class="container" style="padding-top:6px;padding-bottom:6px;border-top:1px solid var(--c-line);">
        <div class="footer-text">
          <strong>Via Gerhard Rohlfs, 5 | 85050 Tito Scalo (PZ) — Tel. 0971 485316</strong><br/>
          <span class="footer-sub">info@centromedicolucano.it | centromedicolucano@pec.webdec.it | www.centromedicolucano.it</span>
        </div>
      </div>
    </td></tr></tbody>
  </table>


</body>
</html>
