<!DOCTYPE html>
<html lang="en">

<head>
    <title>CML</title>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0" />
    <meta name="description" content="" />


</head>

<body style="margin:0;">
    <div class="temp_mainwrap" style="">
        <div class="pdf_container"
            style="max-width: 100%; margin: 0 auto;padding: 20px;font-size: 14px;font-weight: 400;background: #fff;font-family: arial;">

            <table style="border: none; border-collapse: collapse; width: 100%;" class="heading_table">
                <tr>
                    <td style="padding: 0px;border:none;padding-top: 25px;">
                        <img src="https://www.centromedicolucano.it/images/LOGO_sito_cml_ok.png"
                            alt="Centro Medico Lucano" alt="" height="60">
                    </td>
                </tr>
            </table>
            <table style="border: none; border-collapse: collapse; width: 100%;" class="heading_table">
                <tr>
                    <td style="padding: 0px;border:none;padding-top: 25px;">
                        <h4
                            style="font-size:18px;line-height:22px;margin:0;border-bottom: 2px solid #e0e0e0;color:#d01123;">
                            Dati Paziente</h3>
                    </td>
                </tr>
            </table>
            <table style="border: none; border-collapse: collapse; width: 100%;margin: 0px;" class="infotable">
                <tr>
                    <td style="padding: 0px;border:none;">
                        <table style="border: none; border-collapse: collapse; width: 100%;margin: 0px;">
                            <tr>
                                <td
                                    style="border: none;padding: 10px 0;color:#333333;font-size:14px;line-height:16px;padding-right:10px;">
                                    <strong class="labels" style="font-weight:bold;">Nome:
                                    </strong>{{ $appointment->customer->first_name }}

                                </td>
                                <td
                                    style="border: none; padding: 10px 0;color:#333333;font-size:14px;line-height:16px;">
                                    <strong class="labels" style="font-weight:bold;">Cognome:
                                    </strong>{{ $appointment->customer->last_name }}
                                </td>
                            </tr>
                            <tr>
                                <td
                                    style="border: none; padding:0;color:#333333;font-size:14px;line-height:16px;padding-right:10px;">
                                    <strong class="labels" style="font-weight:bold;">Codice Fiscale:</strong>
                                </td>
                                <td style="border: none; padding:0;color:#333333;font-size:14px;line-height:16px;">
                                    <strong class="labels" style="font-weight:bold;">Data di Nascita: </strong>
                                </td>
                            </tr>
                            <tr>
                                <td
                                    style="border: none; padding:0;color:#333333;font-size:14px;line-height:16px;padding-right:10px;">
                                    {{ $appointment->customer->fiscal_code ?? '' }}</td>
                                <td style="border: none; padding:0;color:#333333;font-size:14px;line-height:16px;">
                                    {{  !empty( $appointment->customer->date_of_birth) ? \Carbon\Carbon::parse( $appointment->customer->date_of_birth)->format('d/m/Y') : 'N/A' }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
            <table style="border: none; border-collapse: collapse; width: 100%;" class="heading_table">
                <tr>
                    <td style="padding: 0px;border:none;padding-top: 25px;">
                        <h4
                            style="font-size:18px;line-height:22px;margin:0;border-bottom: 2px solid #e0e0e0;color:#d01123;">
                            Dettagli Visita</h3>
                    </td>
                </tr>
            </table>
            <table style="border: none; border-collapse: collapse; width: 100%;margin: 0px;" class="infotable">
                @if (!empty($appointment?->appointmentProducts) && count($appointment?->appointmentProducts) > 0)
                @foreach ($appointment->appointmentProducts as $appointmentProduct)

                <tr style="border-bottom: 1px solid #e0e0e0;color:#d01123">
                    <td style="padding: 0px;border:none;">
                        <table style="border: none; border-collapse: collapse; width: 100%;margin: 0px;">
                            <tr>
                                <td
                                    style="border: none;padding: 10px 0 5px 0;color:#333333;font-size:14px;line-height:16px;padding-right:10px;width:80%">
                                    <strong class="labels" style="font-weight:bold;">Tipologia:
                                    </strong>{{ $appointmentProduct->category->name }}
                                </td>
                                <td
                                    style="border: none;padding: 10px 0 5px 0;color:#333333;font-size:14px;line-height:16px;width:20%">
                                    <strong class="labels" style="font-weight:bold;">Data:
                                    </strong>{{  !empty($appointment->appointment_date) ? \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y') : 'N/A' }}
                                </td>
                            </tr>
                            <tr>
                                <td
                                    style="border: none; padding: 5px 0;color:#333333;font-size:14px;line-height:16px;padding-right:10px;">
                                    <strong class="labels" style="font-weight:bold;">Ora:
                                    </strong>{{ $appointment->appointment_time ?? '' }}
                                </td>
                                <td style="border: none; padding: 5px 0;color:#333333;font-size:14px;line-height:16px;">
                                    {{-- <strong class="labels" style="font-weight:bold;">Ambulatorio: </strong> 3 --}}
                                </td>
                            </tr>
                            <tr>
                                <td
                                    style="border: none; padding: 5px 0;color:#333333;font-size:14px;line-height:16px;padding-right:10px;">
                                    <strong class="labels" style="font-weight:bold;">Medico:</strong>
                                    {{ $appointmentProduct->doctor ? $appointmentProduct->doctor->first_name . ' ' . $appointmentProduct->doctor->last_name : '' }}
                                </td>
                                <td style="border: none; padding:0;color:#333333;font-size:14px;line-height:16px;"></td>
                            </tr>
                            @if (!empty($appointmentProduct->report) )
                            <tr>
                                <td
                                    style="border: none; padding: 5px 0;color:#333333;font-size:14px;line-height:16px;padding-right:10px;">
                                    <strong class="labels" style="font-weight:bold;">Descrizione della Visita:</strong>
                                    {{ $appointmentProduct->report->description ?? 'N/A' }}
                                </td>
                                <td style="border: none; padding:0;color:#333333;font-size:14px;line-height:16px;"></td>
                            </tr>
                            <tr>
                                <td
                                    style="border: none; padding: 5px 0;color:#333333;font-size:14px;line-height:16px;padding-right:10px;">
                                    <strong class="labels" style="font-weight:bold;">Diagnosi:</strong>
                                    {{ $appointmentProduct->report->diagnosis ?? 'N/A' }}
                                </td>
                                <td style="border: none; padding:0;color:#333333;font-size:14px;line-height:16px;"></td>
                            </tr>
                            <tr>
                                <td
                                    style="border: none; padding: 5px 0;color:#333333;font-size:14px;line-height:16px;padding-right:10px;">
                                    <strong class="labels" style="font-weight:bold;">Prescrizioni e Terapie:</strong>
                                    {{ $appointmentProduct->report->prescriptions_and_therapies ?? 'N/A' }}
                                </td>
                                <td style="border: none; padding:0;color:#333333;font-size:14px;line-height:16px;"></td>
                            </tr>
                            <tr>
                                <td
                                    style="border: none; padding: 5px 0;color:#333333;font-size:14px;line-height:16px;padding-right:10px;">
                                    <strong class="labels" style="font-weight:bold;">Note Aggiuntive:</strong>
                                    {{ $appointmentProduct->report->report_notes ?? 'N/A' }}
                                </td>
                                <td style="border: none; padding:0;color:#333333;font-size:14px;line-height:16px;"></td>
                            </tr>
                            <tr>
                                <td
                                    style="border: none; padding: 5px 0;color:#333333;font-size:14px;line-height:16px;padding-right:10px;">
                                    <strong class="labels" style="font-weight:bold;">Prossimo Controllo:</strong>
                                    {{ !empty($appointmentProduct->report->next_checkup_date) ? \Carbon\Carbon::parse($appointmentProduct->report->next_checkup_date)->format('d/m/Y') : 'N/A' }}
                                </td>
                                <td style="border: none; padding:0;color:#333333;font-size:14px;line-height:16px;"></td>
                            </tr>
                            @endif
                        </table>
                    </td>
                </tr>
                @endforeach

                @endif
            </table>

            {{-- <table style="border: none; border-collapse: collapse; width: 100%;" class="heading_table">
                <tr>
                    <td style="padding: 0px;border:none;padding-top: 25px;">
                        <h4
                            style="font-size:18px;line-height:22px;margin:0;border-bottom: 2px solid #e0e0e0;color:#d01123;">
                            Esito e Note Cliniche</h3>
                    </td>
                </tr>
            </table>
            <table style="border: none; border-collapse: collapse; width: 100%;margin: 0px;" class="textboxtable">
                <tr>
                    <td style="padding: 0px;border:none;padding-top:10px;">
                        <div class="note_box" style="padding:10px;background-color:#f6f6f6;border-radius:8px;">
                            <p style="color:#666666;font-size:14px;line-height:16px;">
                                {{ $description }}
                            </p>
                        </div>
                    </td>
                </tr>
            </table> --}}
            <!-- <table style="border: none; border-collapse: collapse; width: 100%;margin: 0px;" class="footertable">
                <tr>
                    <td style="padding: 0px;border:none;padding-top:30px;text-align:right;">
                        <div class="footer_box" style="">
                            <p style="color:#666666;font-size:14px;line-height:16px;margin:0;text-align:right;">
                                Referto generato il {{ \Carbon\Carbon::now('Europe/Rome')->format('d/m/Y') }} alle ore
                                {{ \Carbon\Carbon::now('Europe/Rome')->format('H:i') }}
                            </p>
                            <p style="color:#666666;font-size:14px;line-height:16px;margin:0;text-align:right;">
                                Firma digitale:
                                {{ $appointmentProduct->doctor ? $appointmentProduct->doctor->first_name . ' ' . $appointmentProduct->doctor->last_name : '' }}
                            </p>
                        </div>
                    </td>
                </tr>
            </table> -->
        </div>
    </div>
</body>

</html>
<script>
    @if (isset($action) && $action == 'print')
        window.onload = function() {
            window.print();
        }
    @endif
</script>