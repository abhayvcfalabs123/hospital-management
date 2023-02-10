<table class="table table-bordered table-hover table-product-services">
                                    <thead
                                        style="
                            background: #f6f6f6;
                            color:black;
                        ">

                                        <tr>

                                        <th>
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.surname') }}</div>
                                            </th> 

                                            
                                            <th>
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.name') }}</div>
                                            </th> 

                                            

                                            <th>
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.address') }}</div>
                                            </th>
                                            <th>
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.postal_code') }}</div>
                                            </th>
                                            <th>
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.city') }}</div>
                                            </th>
                                            <th>
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.province') }}
                                                </div>
                                            </th>


                                            <th>
                                                <div class="d-flex align-items-center justify-content-center">{{ __('messages.fiscal_Code') }}</div>
                                            </th>
                                            
                                           
                                           
                                        </tr>
                                    </thead>
                                    @if (count($patient) > 0)
                                        <tbody>
                                            @foreach ($patient as $patients)

                                                <tr class="edit" data-id={{ $patients->id }} style="cursor: pointer;">

                                                       <td >
                                                            <!-- <a href="{{route('patient_payment',[1,$patients->id,date('m'),date('Y')])}}"> -->
                                                            <div class="d-flex align-items-center justify-content-center">
                                                               <a href="/admin/customer_detail/{{$patients->id}}">{{ $patients->last_name }}</a> 
                                                            </div>
                                                            <!-- </a> -->
                                                        </td>


                                                        <td >
                                                            <!-- <a href="{{route('patient_payment',[1,$patients->id,date('m'),date('Y')])}}"> -->
                                                            <div class="d-flex align-items-center justify-content-center">
                                                            <a href="/admin/customer_detail/{{$patients->id}}"> {{ $patients->first_name }} </a> </div>
                                                            <!-- </a> -->
                                                        </td>

                                                     

                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            {{ $patients->address_line_1 }}</div>
                                                    </td>
                                                    <td >
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            {{ $patients->zip }}</div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            {{ $patients->city }}</div>
                                                    </td>
                                                    <td >
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            {{ $patients->state }}</div>
                                                    </td>


                                                    <td >
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            {{ $patients->fiscal_code }}</div>
                                                    </td>
                                                  
                                                    
                                                </tr>

                                            @endforeach
                                        </tbody>
                                    @else
                                    <tbody>
                                        <tr>
                                            <td colspan="12">
                                                <div class="d-flex align-items-center justify-content-center">
                                                    <p style="margin-top:0.5rem !important; margin-bottom:0.5rem !important">{{ __('messages.No_records_found') }}</p>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                    @endif

                                </table>