@php
function getEta($data_nascita)
    {
        $today = new DateTime();
        $nascita = new DateTime($data_nascita);
        return $nascita->diff($today)->y;
    }


@endphp
<div class="table-container">
    <table class="table table-striped" id="fattureTable">
        <thead>
            <tr>
                <th>Numero</th>
                <th>Paziente</th>
                <th>Età</th>
                <th>Sesso</th>
                <th>Telefono</th>
                <th>Email</th>
                <th>Codice Fiscale</th>
                <th>Ultima Visita</th>
            
                <th>Azioni</th>
            </tr>
        </thead>
        <tbody>
    @if ($customers->isNotEmpty())
        @foreach ($customers as $index=>$customer)
            <tr>
            <td>{{ ($customers->currentPage() - 1) * $customers->perPage() + $index + 1 }}</td>

                <td>
                    <div class="customer-number">
                        <strong>{{$customer->first_name && $customer->last_name ? $customer->first_name . " " . $customer->last_name:'N/A' }}</strong>
                    </div>
                </td>
                <td>
                    @if (!empty($customer->date_of_birth))
                      
                        <strong>{{ getEta($customer->date_of_birth) }} anni</strong>
                        <small>({{ \Carbon\Carbon::parse($customer->date_of_birth)->format('d/m/Y') }})</small>
                    @else
                        <span class="text-muted">N/A</span>
                    @endif
                </td>

                <td>
                    @if ($customer->gender && $customer->gender=="male" )
                    <span class="gender-badge gender-m">
                                        <i class="fas fa-mars"></i>
                                        Maschio
                                    </span>
                    
                    @elseif ($customer->gender && $customer->gender=="female")
                    <span class="gender-badge gender-f">
                                        <i class="fas fa-mars"></i>
                                        Femmina
                                    </span>
                    @else
                      <span>N/A</span>
                     @endif 
              
                </td>

                <td>{{ $customer->phone1 ??'N/A'}}</td>
                <td>{{ $customer->email_pec??'N/A' }}</td>
                <td>{{ $customer->fiscal_code??'N/A' }}</td>

                <td>
                    @if ($customer->lastAppointment && $customer->lastAppointment->appointment_date)
                        {{ \Carbon\Carbon::parse($customer->lastAppointment->appointment_date)->format('d/m/Y') }}
                    @else
                        <span class="text-muted">Mai</span>
                    @endif
                </td>


                <td>
                    <div class="action-buttons">
                        <button class="btn btn-info btn-sm"  onclick="viewPatient({{ $customer->id }})" href="javascript:void(0)" title="Dettagli">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn btn-primary btn-sm" onclick="editPatient({{ $customer->id }})" title="Modifica">
                            <i class="fas fa-edit"></i>
                        </button>
                        <a href="javascript:void(0)" class="btn btn-danger btn-sm delete-customer-btn"
   data-id="{{ $customer->id }}"
   data-url="{{ route('delete-customer', ['id' => $customer->id]) }}"
                          
                            title="Cancella">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </td>
            </tr>
        @endforeach
    @else
        <tr>
            <td colspan="9" class="text-center">Nessuna fattura trovata</td>
        </tr>
    @endif
</tbody>

    </table>
    @if ($customers->hasPages())
    <div class="pagination-wrapper d-flex justify-content-center mt-3">
        <ul class="pagination">

            {{-- Previous Page Link --}}
            <li class="page-item {{ $customers->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="javascript:void(0)" onclick="filterCustomers({{ $customers->currentPage() - 1 }})">
                    ‹
                </a>
            </li>

            {{-- Dynamic Pagination Links --}}
            @php
            $currentPage = $customers->currentPage();
            $lastPage = $customers->lastPage();
            $start = max(1, $currentPage - 4);
            $end = min($lastPage, $start + 9);

            if ($end - $start < 9) {
                $start=max(1, $end - 9);
                }
                @endphp

                @for ($i=$start; $i <=$end; $i++)
                <li class="page-item {{ $currentPage == $i ? 'active' : '' }}">
                <a class="page-link" href="javascript:void(0)" onclick="filterCustomers({{ $i }})">
                    {{ $i }}
                </a>
                </li>
                @endfor

                {{-- Next Page Link --}}
                <li class="page-item {{ !$customers->hasMorePages() ? 'disabled' : '' }}">
                    <a class="page-link" href="javascript:void(0)" onclick="filterCustomers({{ $customers->currentPage() + 1 }})">
                        ›
                    </a>
                </li>

        </ul>
    </div>
    @endif
  

</div>