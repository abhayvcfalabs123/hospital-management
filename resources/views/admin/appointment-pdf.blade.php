<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="utf-8" />
    <title>CML - Referto</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0" />
</head>
<style>

</style>

<body style="margin:0;padding:0;background:#fff;color:#333333;font-family:Arial,sans-serif;font-weight:400;">

    <!-- HEADER per STAMPA -->
    <table style="width:100%;border-collapse:collapse;">
        <tbody>
            <tr>
                <td>
                    <div style="max-width:1170px;margin:0 auto;padding:6px 15px;border-bottom:1px solid #e0e0e0;">
                        <table style="width:100%;border-collapse:collapse;">
                            <tr>
                                <td style="width:200px;vertical-align:middle;">
                                    <img src="https://www.centromedicolucano.it/images/LOGO_sito_cml_ok.png" alt="Centro Medico Lucano" style="height:48px;border:0;vertical-align:middle;max-width:100%;">
                                </td>
                                <td style="text-align:right;font-size:12px;color:#333333;line-height:1.4;vertical-align:middle;">
                                    <strong>CENTRO MEDICO LUCANO S.R.L.</strong><br />
                                    Via Gerhard Rohlfs, 5 — 85050 Tito (PZ)<br />
                                    Tel. 0971 485316 — C.F./P.IVA 01749550768<br />
                                    <span style="color:#666666;"><strong>Referto n°:</strong> 2025-{{$appointment->id}} • <strong>Emesso il:</strong> {{ \Carbon\Carbon::now()->format('d/m/Y') }}</span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <main style="max-width:1170px;margin:0 auto;padding:0 15px;">
        <div style="background:#fff;color:#666;border-radius:8px;margin:25px 0;box-shadow:0 1px 4px rgba(0,0,0,.12);">
            <div class="shadowbox" style="padding:30px;box-shadow: 0 4px 6px rgba(0,0,0,0.2);
s-webkit-box-shadow: 0 4px 6px rgba(0,0,0,0.2);border:1px solid #e0e0e0;border-radius:12px;">

                <div style="text-align:center;">
                    <h2 style="margin:0 0 4px 0;color:#333333;line-height:1.1;font-size:24px;">Dettagli Visita Specialistica</h2>
                    <p style="margin:0;font-size:14px;color:#666666;">Riepilogo prestazioni e dettagli clinici</p>
                </div>

                <hr style="border:0;border-top:1px solid #eee;margin:16px 0;" />

                <h4 style="font-size:18px;margin:22px 0 8px 0;color:#d01123;padding-bottom:8px;border-bottom:2px solid #e0e0e0;">Dati Paziente</h4>
                <table style="width:100%;border-collapse:collapse;margin-bottom:20px;">
                    <tr>
                        <td style="width:50%;">
                            <div style="margin-bottom:8px;">
                                <span style="font-weight:bold;color:#333333;margin-right:6px;">Nome:</span>
                                <span>{{ $appointment->customer->first_name }}</span>
                            </div>

                        </td>
                        <td style="width:50%;">
                            <div style="margin-bottom:8px;">
                                <span style="font-weight:bold;color:#333333;margin-right:6px;">Cognome:</span>
                                <span>{{ $appointment->customer->last_name }}</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:50%;">
                            <div style="margin-bottom:8px;">
                                <span style="font-weight:bold;color:#333333;margin-right:6px;">Via:</span>
                                <span>{{ $appointment->customer?->customerAddress?->address_line_1 }}</span>
                            </div>

                        </td>
                        <td style="width:50%;">
                            <div style="margin-bottom:8px;">
                                <span style="font-weight:bold;color:#333333;margin-right:6px;">Cap:</span>
                                <span>
                                    {{ $appointment->customer?->customerAddress?->zip }}
                                    {{ $appointment->customer?->customerAddress?->city }}
                                    @if(!empty($appointment->customer?->customerAddress?->state))
                                    ({{ $appointment->customer?->customerAddress?->state }})
                                    @endif
                                </span>

                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:50%;">
                            <div style="margin-bottom:8px;">
                                <span style="font-weight:bold;color:#333333;margin-right:6px;">Codice Fiscale:</span>
                                <span>{{ $appointment->customer->fiscal_code ?? '' }}</span>
                            </div>

                        </td>
                        <td style="width:50%;">
                            <div style="margin-bottom:8px;">
                                <span style="font-weight:bold;color:#333333;margin-right:6px;">Data di Nascita:</span>
                                <span>{{ !empty($appointment->customer->date_of_birth) ? \Carbon\Carbon::parse($appointment->customer->date_of_birth)->format('d/m/Y') : 'N/A' }}</span>
                            </div>
                        </td>
                    </tr>
                </table>

                <h4 style="font-size:18px;margin:22px 0 8px 0;color:#d01123;padding-bottom:8px;border-bottom:2px solid #e0e0e0;">Riepilogo Prestazioni</h4>
                <table style="border-collapse:collapse;width:100%;margin:10px 0 4px;">
                    <thead>
                        <tr>
                            <th style="border-bottom:1px solid #ddd;padding:10px 8px;font-weight:bold;color:#333333;text-align:center;">#</th>
                            <th style="border-bottom:1px solid #ddd;padding:10px 8px;font-weight:bold;color:#333333;text-align:left;">Prestazione</th>
                            <th style="border-bottom:1px solid #ddd;padding:10px 8px;font-weight:bold;color:#333333;text-align:center;">Data</th>
                            <th style="border-bottom:1px solid #ddd;padding:10px 8px;font-weight:bold;color:#333333;text-align:center;">Ora</th>
                            <th style="border-bottom:1px solid #ddd;padding:10px 8px;font-weight:bold;color:#333333;text-align:left;">Medico</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($appointment->appointmentProducts) && $appointment->appointmentProducts->count() > 0)
                        @foreach ($appointment->appointmentProducts as $index=>$product)
                        <tr style="background:#f9f9f9;">
                            <td style="border-top:1px solid #ddd;padding:8px;vertical-align:top;color:#333333;text-align:center;">{{$index+1}}</td>
                            <td style="border-top:1px solid #ddd;padding:8px;vertical-align:top;color:#333333;">
                                <span style="display:inline-block;padding:4px 10px;color:#d01123;font-weight:bold;font-size:13px;letter-spacing:.2px;">{{ $product->category->name }}</span>
                            </td>
                            <td style="border-top:1px solid #ddd;padding:8px;vertical-align:top;color:#333333;text-align:center;">{{ !empty($appointment->appointment_date) ? \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y') : 'N/A' }}</td>
                            <td style="border-top:1px solid #ddd;padding:8px;vertical-align:top;color:#333333;text-align:center;">{{ $appointment->appointment_time ?? '' }}</td>
                            <td style="border-top:1px solid #ddd;padding:8px;vertical-align:top;color:#333333;">{{ $product->doctor ? $product->doctor->first_name . ' ' . $product->doctor->last_name : '' }}</td>
                        </tr>
                        @endforeach
                        @endif
                    </tbody>
                </table>
                @if (!empty($appointment->appointmentProducts) && $appointment->appointmentProducts->count() > 0)
                @foreach ($appointment->appointmentProducts as $product)
                @if (!empty($product->report))
                @php
                $report = $product->report;
                @endphp


                <!-- <div style="border:1px solid #e0e0e0;border-radius:8px;padding:12px 14px;margin:14px 0 18px;position:relative;background:#fff;border-left:4px solid #d01123;">
                    <div style="margin-bottom:6px;">
                        <table style="width:100%;border-collapse:collapse;">
                            <tr>
                                <td style="vertical-align:middle;">
                                    <span style="display:inline-block;padding:4px 10px;color:#d01123;font-weight:bold;font-size:13px;letter-spacing:.2px;">{{ $product->category->name }}</span>
                                </td>
                                <td style="text-align:right;font-size:13px;color:#666666;vertical-align:middle;">
                                    <span style="margin-left:18px;"><strong>Data:</strong> {{ !empty($appointment->appointment_date) ? \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y') : 'N/A' }}</span>
                                    <span style="margin-left:18px;"><strong>Ora:</strong> {{ $appointment->appointment_time ?? '' }}</span>
                                    <span style="margin-left:18px;"><strong>Medico:</strong> {{ $product->doctor ? $product->doctor->first_name . ' ' . $product->doctor->last_name : '' }}</span>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <div style="margin-top:8px;">
                        <table style="width:100%;border-collapse:collapse;">
                            <tr>
                                <td style="width:50%;padding:0 12px 10px 0;vertical-align:top;">
                                    <div style="border-top:1px dashed #e0e0e0;padding-top:8px;">
                                        <span style="display:block;font-size:12px;color:#666666;margin-bottom:2px;">Descrizione della Visita</span>
                                        <span style="font-size:14px;color:#333333;">{{ $report->description }}</span>
                                    </div>
                                </td>
                                <td style="width:50%;padding:0 0 10px 12px;vertical-align:top;">
                                    <div style="border-top:1px dashed #e0e0e0;padding-top:8px;">
                                        <span style="display:block;font-size:12px;color:#666666;margin-bottom:2px;">Diagnosi</span>
                                        <span style="font-size:14px;color:#333333;">{{ $report->diagnosis }}</span>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td style="width:50%;padding:0 12px 10px 0;vertical-align:top;">
                                    <div style="border-top:1px dashed #e0e0e0;padding-top:8px;">
                                        <span style="display:block;font-size:12px;color:#666666;margin-bottom:2px;">Prescrizioni e Terapie</span>
                                        <span style="font-size:14px;color:#333333;">{{ $report->prescriptions_and_therapies }}</span>
                                    </div>
                                </td>
                                <td style="width:50%;padding:0 0 10px 12px;vertical-align:top;">
                                    <div style="border-top:1px dashed #e0e0e0;padding-top:8px;">
                                        <span style="display:block;font-size:12px;color:#666666;margin-bottom:2px;">Note Aggiuntive</span>
                                        <span style="font-size:14px;color:#333333;">{{ $report->report_notes }}</span>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2" style="padding:0 12px 0 0;vertical-align:top;">
                                    <div style="border-top:1px dashed #e0e0e0;padding-top:8px;">
                                        <span style="display:block;font-size:12px;color:#666666;margin-bottom:2px;">Prossimo Controllo</span>
                                        <span style="font-size:14px;color:#333333;">{{ !empty($report->next_checkup_date) ? \Carbon\Carbon::parse($report->next_checkup_date)->format('d/m/Y') : 'N/A' }}</span>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div> -->
                @endif
                <!-- <div style="margin-top:14px;font-size:13px;color:#333333;text-align:right;">
                    Firma digitale: <span style="font-weight:bold;color:#333333;">{{ $product->doctor ? $product->doctor->first_name . ' ' . $product->doctor->last_name : '' }}</span>
                    <span style="height:56px;width:56px;border:1px solid #e0e0e0;display:inline-block;vertical-align:middle;border-radius:4px;margin-left:8px;background:repeating-linear-gradient(45deg,#eee,#eee 4px,#fff 4px,#fff 8px);" title="QR verifica firma"></span>
                    <div style="font-size:12px;color:#666666;">Referto generato il {{ \Carbon\Carbon::now()->format('d/m/Y') }} alle ore {{ \Carbon\Carbon::now()->format('H:i') }}</div>
                </div> -->
                @endforeach
                @endif

            </div>
        </div>
    </main>

    <!-- FOOTER per STAMPA -->
    <table style="width:100%;border-collapse:collapse;margin-top:20px;">
        <tbody>
            <tr>
                <td>
                    <div style="max-width:1170px;margin:0 auto;padding:6px 15px;border-top:1px solid #e0e0e0;">
                        <div style="font-size:12px;color:#333333;text-align:center;line-height:1.6;">
                            <strong>Via Gerhard Rohlfs, 5 | 85050 Tito Scalo (PZ) — Tel. 0971 485316</strong><br />
                            <span style="font-size:12px;color:#666666;">info@centromedicolucano.it | centromedicolucano@pec.webdec.it | www.centromedicolucano.it</span>
                        </div>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

</body>

</html>
<script>
    @if (isset($action) && $action === 'print')
        window.onload = function() {
            window.print();
        };
    @endif

</script>