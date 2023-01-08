<!DOCTYPE html>
<html lang="en">
   <head>
      <title>{{__('messages.invoice')}}</title>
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
   <body>
         <div class="grid_invoice_design">
            <div class="container" style="max-width: 1100px; margin: 0 auto;">
                  <table style="width: 100%; border-collapse: collapse; border:1px solid #e6e6e6;">
                     <tbody>
                        <tr>
                           <td style="border:none; padding: 25px 15px 0px;" colspan="2">
                             <img src="{{ public_path('admin/images/main_logo.png') }}" alt="logo" height="35">
                           </td>
                        </tr>
                        <tr>
                           <td style="border:none; padding: 10px 15px; border-bottom:1px solid #e6e6e6;">
                              <div style="max-width:250px;">
                                 <h3 style="margin: 0;font-size: 18px;color:#666666;font-weight: 600;">{{__('messages.invoice_Document_Name_and_Number')}} {{$document_type->name ?? ''}} # {{$document_type->id ?? ''}}</h3>
                              </div>
                           </td>
                           <td style="border:none; padding: 10px 15px; border-bottom:1px solid #e6e6e6;text-align: right;">
                             <h3 style="margin: 0; font-size: 18px;color:#666666;font-weight: 600;">{{__('messages.invoice_Date_of_invoice')}}</h3>
                             <p style="margin-top: 0px; margin-bottom: 0;padding: 0;">{{ date('d-m-Y', strtotime( $document->document_create_date)) ?? '' }}</p>
                           </td>
                        </tr>
                        <tr>
                           <td></td>
                           <td></td>
                        </tr>
                        <tr>
                           <td style="border:none; padding: 10px 15px; vertical-align: top;" valign="top">
                             <h5 style="margin: 0;font-size: 16px;color:#666666;font-weight: 600;margin-bottom: 4px;">{{__('messages.invoice_Company_Infomation')}}:</h5>
                              <p style="margin: 0; color:#666666;font-size: 15px; line-height: 22px;padding: 0;"><span>{{__('messages.invoice_Name')}} : </span> {{ $company->name ?? ''}}</p>
                              <p style="margin: 0; color:#666666;font-size: 15px; line-height: 22px;padding: 0;"><span>{{__('messages.invoice_Sub_title')}} : </span>{{ $company->subtitle ?? '' }}</p>
                              <p style="margin: 0; color:#666666;font-size: 15px; line-height: 22px;padding: 0;"><span>{{__('messages.invoice_address')}} : </span>{{ $companyaddress->address_line_2 ?? '' }}</p>
                              <p style="margin: 0; color:#666666;font-size: 15px; line-height: 22px;padding: 0;"><span>{{__('messages.invoice_city')}} : </span>{{ $companyaddress->city ?? '' }}</p>
                              <p style="margin: 0; color:#666666;font-size: 15px; line-height: 22px;padding: 0;"><span>{{__('messages.invoice_state')}} : </span>{{ $companyaddress->state ?? '' }}</p>
                              <p style="margin: 0; color:#666666;font-size: 15px; line-height: 22px;padding: 0;"><span>{{__('messages.invoice_zip')}} : </span>{{ $companyaddress->zip ?? '' }}</p>
                              <p style="margin: 0; color:#666666;font-size: 15px; line-height: 22px;v"><span>{{__('messages.invoice_Website')}} : </span> <a href="#" style="text-decoration: none; color:#666666;">{{ $company->website ?? ''}}</a></p>
                              <h5 style="font-size: 16px;color:#666666;font-weight: 600;margin-bottom: 4px; margin-top: 10px;">{{__('messages.invoice_Payment_Mode')}}:</h5>
                              <p style="margin: 0; color:#666666;font-size: 15px; line-height: 22px;padding: 0;">{{$payment_mode->name ?? ''}}</p>
                              <p style="margin: 0; color:#666666;font-size: 15px; line-height: 22px;padding: 0;">{{ $payment_mode->sdi_modality ?? ''}}</p>
                           </td>
                           <td style="border:none; padding: 10px 15px;text-align: right;vertical-align: top;" valign="top">
                             <h5 style="margin: 0;font-size: 16px;color:#666666;font-weight: 600;margin-bottom: 4px;">{{__('messages.invoice_Customer_information')}}:</h5>
                              <p style="margin: 0; color:#666666;font-size: 15px; line-height: 22px;padding: 0;"><span>{{__('messages.invoice_Name')}}:</span>{{ $document->customer_name ?? ''}}</p>
                              <p style="margin: 0; color:#666666;font-size: 15px; line-height: 22px;padding: 0;"><span>{{__('messages.invoice_Address')}}:</span> {{ $document->customer_address ?? ''}}</p>
                              <p style="margin: 0; color:#666666;font-size: 15px; line-height: 22px;padding: 0;"><span>{{__('messages.invoice_City')}}:</span>{{ $document->customer_city ?? '' }}</p>
                              <p style="margin: 0; color:#666666;font-size: 15px; line-height: 22px;padding: 0;"><span>{{__('messages.invoice_State')}}:</span>{{$document->customer_state ?? ''}}</p>
                              <p style="margin: 0; color:#666666;font-size: 15px; line-height: 22px;padding: 0;"><span>{{__('messages.invoice_Zip')}}:</span> {{$document->customer_zip ?? ''}} </p>
                           </td>
                        </tr>
                        <tr>
                           <td colspan="2" style="padding: 10px 15px;">
                              <h3 style="margin-top:0; font-size: 24px; color:#666666; font-weight: 600; margin-bottom: 4px;text-transform: uppercase;">{{__('messages.invoice_ORDER_SUMMARY')}}</h3>
                           </td>
                        </tr>
                        <!-- table row -->
                        <tr>
                           <td colspan="2" style="padding: 10px 15px;">
                              <table style="width: 100%; border-collapse: collapse; border:none;">
                                 <thead>
                                    <tr>
                                       
                                       <td style="font-weight: 600; color: #000000;padding: 10px;font-weight: 600;">{{__('messages.invoice_DOCTOR')}}</td>
                                       <td style="font-weight: 600; color: #000000;padding: 10px;font-weight: 600;">{{__('messages.invoice_SERVICE')}}</td>
                                       <td style="font-weight: 600; color: #000000;padding: 10px;font-weight: 600;">{{__('messages.invoice_PRICE')}}</td>
                                       <td style="font-weight: 600; color: #000000;padding: 10px;font-weight: 600;">{{__('messages.invoice_SUBTOTAL')}}</td>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    @if(count($documentproduct) ==  0)
                                       <tr>
                                          
                                          <td></td>
                                          <td></td>
                                          <td></td>
                                          <td></td>
                                       </tr>
                                    @endif
                                    @foreach ($documentproduct as $item)
                                    <tr>
                                       
                                       <td style="color:#000000; font-size: 15px;padding: 10px;background: #f5f5f5;">
                                          <strong>{{ $item->doctor_name??''}}</strong>
                                          <p style="margin: 0; line-height: 22px;"> </p>
                                       </td>
                                       <td style="padding: 10px;color:#000000; font-size: 15px;background: #f5f5f5;">{{ $item->service_name ??'' }}</td>
                                       <td style="padding: 10px;color:#000000; font-size: 15px;background: #f5f5f5;">
                                          <?php $price = number_format((float)$item->price, 2, '.', ''); ?>
                                          {{ $price ?? '' }}</td>
                                       <td style="padding: 10px;color:#000000; font-size: 15px;background: #f5f5f5;">
                                          <?php $total = number_format((float)$item->total, 2, '.', ''); ?>
                                          {{ $total ?? '0' }}</td>
                                    </tr>
									@endforeach
                                   
                                 </tbody>
                              </table>
                           </td>
                        </tr>
                        <!-- table row -->
                        <!-- spacing -->
                        <tr>
                           <td colspan="2" style="height:10px;"></td>
                        </tr>
                        <!-- spacing -->
                        <tr>
                           <td colspan="2" style="padding: 10px 15px">
                              <p style="margin: 0; font-size: 15px; line-height: 22px;padding: 0;">Esenzione da IVA ex D.P.R 663/72 Art.10 n 18 n 19;es Art.2 = Esenzione da IVA Art.2 Comma 3 DRP663/72</p>
                           </td>
                        </tr>
                        <!-- spacing -->
                        <tr>
                           <td colspan="2" style="height:10px;"></td>
                        </tr>
                        <!-- spacing -->
                        <!-- table row -->
                        <tr>
                           <td colspan="2" style="padding: 10px 15px;">
                              <table style="width: 100%; border-collapse: collapse; border:none;">
                                 <thead>
                                    <tr>
                                       <th style="padding: 10px;font-weight: 600;"></th>
                                       <th style="padding: 10px;font-weight: 600;"></th>
                                       <td style="padding: 10px; ">{{__('messages.invoice_Without_vat')}}</td>
                                       <td style="padding: 10px; text-align:right ">
                                          @if ($amountproduct == null)
                                          <?php echo '0'; ?>
                                          @else
                                          <?php $totalWithoutvat = number_format((float)$wthoutvat, 2, '.', ''); ?>
                                          {{ $totalWithoutvat ?? ''}}</td>
                                           @endif
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <tr>
                                       <td style="padding: 10px;">{{__('messages.invoice_Amount_paid_from_customer')}} = 
                                          @if ($documentstatol == null)
                                           <?php echo '0'; ?>
                                           @else
                                           <?php $totalDocument = number_format((float)$documentstatol->TotalDocument, 2, '.', ''); ?>
                                           {{ $totalDocument}}
                                          @endif
                                          </td>
                                       <td style="padding: 10px;"></td>
                                       <td style="padding: 10px; ">{{__('messages.invoice_Vat')}}</td>
                                       <td style="padding: 10px; text-align:right ">
                                          @if ($amountproduct == null)
                                          <?php echo '0'; ?>
                                          @else
                                          <?php $totalvats = number_format((float)$totalvat, 2, '.', ''); ?>
                                          {{ $totalvats ?? ''}}
                                          @endif
                                       </td>
                                    </tr>
                                    <tr>
                                       <td style="padding: 10px;"> {{__('messages.invoice_Amount_paid_from_insurance')}}= 
                                          @if ($documentinsurance == null)
                                          <?php echo '0'; ?>
                                          @else
                                          <?php $amount_inc = number_format((float) $documentinsurance->amount, 2, '.', ''); ?>
                                          {{  $amount_inc ?? ' '  }}
                                          @endif
                                       </td>
                                       <td style="padding: 10px;"></td>
                                       <td style="padding: 10px;"></td>
                                       <td style="padding: 10px;"></td>
                                    </tr>
                                 </tbody>
                                 <tfoot>
                                    <tr>
                                       <td style="padding: 10px;"></td>
                                       <td style="padding: 10px;"></td>
                                       <td style="padding: 10px;"><strong>{{__('messages.invoice_Total')}}</strong></td>
                                       <td style="padding: 10px; text-align:right "><strong>
                                          @if ($amountproduct == null)
                                          <?php echo '0'; ?>
                                          @else
                                          <?php $amount_Total = number_format((float) $totalvalue, 2, '.', ''); ?>
                                          {{  $amount_Total ?? ''}}
                                          @endif
                                       </strong></td>
                                    </tr>
                                 </tfoot>
                              </table>
                           </td>
                        </tr>
                        <!-- table row -->
                        <tr>
                           <td></td>
                           <td style="padding: 10px 15px; text-align: right;">
                              <p style="margin: 0; color:#666666;font-size: 15px; line-height: 22px;padding: 0;"> </p>
                              <p style="margin: 0; color:#666666;font-size: 15px; line-height: 22px;font-weight: 600;padding: 0;"> </p>
                           </td>
                        </tr>
                     </tbody>
                  </table>
            </div>
         </div>
   </body>
</html>