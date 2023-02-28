

<table width="100%" class="table table-payments">
                
                    <thead>
                    <tr>
		<td colspan=8 height="17" align="center"><b><font face="Liberation Serif">CENTRO MEDICO LUCANO S.R.L.</font></b></td>
		</tr>
	<tr>
		<td colspan=8 height="32" align="center"><font face="Liberation Serif">Via Gerhard Rohlfs, 5 - 85050 Tito (PZ)<br> P.IVA 01749550768 - CODICE UNIVOCO: 5RUO82D</font></td>
		</tr>

        <tr>
		<td colspan=8 height="32" align="center"><b><font face="Liberation Serif">ELENCO ACCETTAZIONI dal {{$xlsFromDate}} al {{$xlsToDate}}</font></b></td>
		</tr>


        <tr>
		<td colspan=8 height="32" align="center"><b><font face="Liberation Serif">Esecutore: Dott. {{$xlsDoctorName}}</font></b></td>
		</tr>
                        <tr>
                            <th>{{__('messages.payment_table_Numero')}}</th>
                            <th>{{__('messages.payment_table_Data')}}</th>
                            <th>{{__('messages.payment_table_Soggetto')}}</th>
                            <th style="width: 250px; word-break: break-all;">{{__('messages.payment_table_doctor_name')}}</th>
                            <th style="width: 250px; word-break: break-all;">{{__('messages.payment_table_service_name')}}</th>
                            <th style="width: 100px; word-break: break-all;">{{__('messages.payment_table_doctor_commision')}}</th>
                            <th style="width: 100px; word-break: break-all;">{{__('messages.payment_table_Totale')}}</th>
                            <th style="width: 100px; word-break: break-all;">{{__('messages.payment_table_stamp')}}</th>
                            
                     
                        </tr>
                    </thead>
                    <tbody class="doc_table">
                     @foreach($documentsData as $d)
                     <tr class="active div documentRow" data-id="{{$d->id}}" style="cursor: pointer;">
                        <td > {{$d->document_number}} / {{$d->document_suffix}}</td>
                        <td >{{date('d.m.Y', strtotime($d->document_create_date))}}</td>
                        <td >
                        {{$d->customer_name}}
                        </td>
                        <td colspan="4" style="padding: 0; height: inherit;">
                           <table height="100%">
                            
                            @foreach($d->services as $s)
                            <tr style="border-bottom: 1px solid #d4d5d5;">
                            <td style="width: 250px; border: none; border-right: 1px solid #d4d5d5;word-break: break-all;">{{$s->doctor_name}}</td>
                            <td style="width: 250px; border: none; border-right: 1px solid #d4d5d5;word-break: break-all;">{{$s->service_name}}</td>
                            <td style="width: 100px; border: none; border-right: 1px solid #d4d5d5;word-break: break-all;">{{number_format($s->com_val, 2, ',', '.')}}</td>
                            <td style="width: 100px; border: none; border-right: 1px solid #d4d5d5;word-break: break-all;">{{number_format($s->total, 2, ',', '.')}}</td>
                            
                            </tr>

                            @endforeach
                        
                           </table>
                        </td>
                        <td >
                           <a class="doc_customer_custom">{{number_format($d->stamp_amount, 2, ',', '.')}}</a>
                        </td>
                     </tr>
                     @endforeach
                     @if(count($documentsData) == 0)
                     <tr class="active div">
                        <td colspan="8"  style="
                        text-align: center !important;
                    ">{{__('messages.No_records_found')}}</td>
                     </tr>
                     @endif
                

                
                    <tr >
                        <td  colspan="4" class="blank-td"></td>
                        <td  class="color-o-btn text-center text-center" style="word-break: break-all;">{{__('messages.payment_table_total_summery')}}</td>
                        <td  class="bg-gray">
                             <div  class="d-flex align-items-center justify-content-center text-success">
                                <span >{{number_format($commisionSum, 2, ',', '.')}} </span>
                            </div>
                        </td>
                        <td  class="bg-gray">
                             <div  class="d-flex align-items-center justify-content-center text-success">
                                <span >{{number_format($totalSum, 2, ',', '.')}}</span>
                            </div>
                        </td>
                        <td  class="bg-gray">
                            <div  class="d-flex align-items-center justify-content-center text-success">
                                <span >{{number_format($stampSum, 2, ',', '.')}}</span>
                            </div>
                        </td>
</tr>
                 
</tbody>
                </table>

