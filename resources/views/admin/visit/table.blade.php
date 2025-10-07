@php
    function getStatoVisitaBadge($stato)
    {
        switch ($stato) {
            case 'booked':
                return '<span class="badge badge-info"><i class="fas fa-calendar"></i> Prenotato</span>';
            case 'present':
                return '<span class="badge badge-warning"><i class="fas fa-user-check"></i> Presente</span>';
            case 'completed':
                return '<span class="badge badge-success"><i class="fas fa-check-circle"></i> Completato</span>';
            case 'cancelled':
                return '<span class="badge badge-danger"><i class="fas fa-times-circle"></i> Disdetto</span>';
            case 'absent':
                return '<span class="badge badge-secondary"><i class="fas fa-user-times"></i> Assente</span>';
            default:
                return '<span class="badge badge-secondary">Unknown</span>';
        }
    }
@endphp
<div class="table-container">
    <table class="table table-striped" id="visiteTable">
        <thead>
            <tr>
                <th>Numero.</th>
                <th>Paziente</th>
                <th>Dottore</th>
                <th>Specializzazione</th>
                <th>Data</th>
                <th>Orario</th>
                <th>Stato</th>
                <th>Azioni</th>
            </tr>
        </thead>
        <tbody>
            @if ($appointments->isNotEmpty())
                @foreach ($appointments as $index=> $appointment)
                    <tr data-date="{{ $appointment->appointment_date }}" data-status="{{ $appointment->status }}"
                        >
                        <td>{{ ($appointments->currentPage() - 1) * $appointments->perPage() + $index + 1 }}</td>
                        <td>
                            <div class="patient-info">
                                <strong>{{ $appointment->customer->first_name }}
                                    {{ $appointment->customer->last_name }}</strong>
                            </div>
                        </td>
                        <td>
    <div class="doctor-info d-flex gap-1 flex-column text-white">
        @foreach ($appointment->appointmentProducts as $product)
            @if ($product->doctor)
                <span class="badge bg-primary">
                    {{ $product->doctor->first_name }} {{ $product->doctor->last_name }}
                </span>
            @endif
        @endforeach
    </div>
</td>

                       
<td>
    <div class="specialization-tags d-flex gap-1 flex-column text-white">
        @foreach ($appointment->appointmentProducts as $product)
            @if ($product->category)
                <span class="badge bg-info">
                    {{ $product->category->name }}
                </span>
            @endif
        @endforeach
    </div>
</td>
                        <td>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y') }}</td>
                        <td>
                            <strong class="time-display">{{ $appointment->appointment_time }}</strong>
                        </td>
                        <td>{!! getStatoVisitaBadge($appointment->status) !!}</td>
                        <td>
                            <div class="action-buttons">
                                <a class="btn btn-info btn-sm" href="{{ route('visit.show', $appointment->id) }}"
                                    title="Dettagli">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if ($appointment->status == 'booked')
                                    <a class="btn btn-warning btn-sm" onclick="markAsPresent({{ $appointment->id }})"
                                        title="Segna Presente">
                                        <i class="fas fa-user-check"></i>
                                    </a>
                                @endif
                                @if ($appointment->status == 'present')
                                    <a class="btn btn-success btn-sm" onclick="completeVisit({{ $appointment->id }})"
                                        title="Completa Visita">
                                        <i class="fas fa-check"></i>
                                    </a>
                                @endif
                                @if ($appointment->status == 'canceled')
                                    <a class="btn btn-danger btn-sm" onclick="cancelVisit({{ $appointment->id }})"
                                        title="Disdici">
                                        <i class="fas fa-times"></i>
                                        </button>
                                @endif
                                <a class="btn btn-danger btn-sm"
                                    href="{{ route('download-appointment', ['appointment_id' => $appointment->id,'action'=>'print']) }}"
                                    target="_blank" title="Stampa">
                                    <i class="fa-solid fa-print"></i>
                                </a>
                                <a class="btn btn-danger btn-sm"
                                    href="{{ route('download-appointment', ['appointment_id' => $appointment->id,'action'=>'download']) }}"
                                    target="_blank" title="Download">
                                    <i class="fa-solid fa-download"></i>
                                </a>
                                <a class="btn btn-danger btn-sm"
                                    href="{{ route('invoices.create', ['type'=>'appointment','type_id'=>$appointment->id]) }}"
                                    target="_blank" title="Genera Fattura">
                                    <!-- <i class="fas fa-file-invoice"></i> -->
                                     <img src="{{asset('admin/fonts/new_invoice_icon.png')}}" alt="">
</span>
                                </a>
                              
                                <a class="btn btn-primary btn-sm"
                                    href="{{ route('visit.edit', ['visit' => $appointment->id]) }}" title="Modifica">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a class="btn btn-danger btn-sm deleteAppointmentBtn" 
                                    data-id="{{ $appointment->id }}" href="javascript:void(0)" title="Cancella">
                                    <i class="fas fa-trash"></i>
                                </a>

                            </div>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="7" class="text-center">Nessuna visita trovata.</td>
                </tr>
            @endif
        </tbody>
    </table>
    @if ($appointments->hasPages())
        <div class="pagination-wrapper d-flex justify-content-center mt-3">
            <ul class="pagination">
                <li class="page-item {{ $appointments->onFirstPage() ? 'disabled' : '' }}">
                    <a class="page-link" href="javascript:void(0)"
                        onclick="filterResults({{ $appointments->currentPage() - 1 }})">Precedente</a>
                </li>

                @for ($i = 1; $i <= $appointments->lastPage(); $i++)
                    <li class="page-item {{ $appointments->currentPage() == $i ? 'active' : '' }}">
                        <a class="page-link" href="javascript:void(0)"
                            onclick="filterResults({{ $i }})">{{ $i }}</a>
                    </li>
                @endfor

                <li class="page-item {{ !$appointments->hasMorePages() ? 'disabled' : '' }}">
                    <a class="page-link" href="javascript:void(0)"
                        onclick="filterResults({{ $appointments->currentPage() + 1 }})">Successivo</a>
                </li>
            </ul>
        </div>
    @endif


</div>
