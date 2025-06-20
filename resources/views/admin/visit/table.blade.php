@php
    function getStatoVisitaBadge($stato) {
    switch($stato) {
        case 'booked':
            return '<span class="badge badge-info"><i class="fas fa-calendar"></i> Booked</span>';
        case 'present':
            return '<span class="badge badge-warning"><i class="fas fa-user-check"></i> Present</span>';
        case 'completed':
            return '<span class="badge badge-success"><i class="fas fa-check-circle"></i> Completed</span>';
        case 'canceled':
            return '<span class="badge badge-danger"><i class="fas fa-times-circle"></i> Canceled</span>';
        case 'no_show':
            return '<span class="badge badge-secondary"><i class="fas fa-user-times"></i> No Show</span>';
        default:
            return '<span class="badge badge-secondary">Unknown</span>';
    }
}
@endphp
<div class="table-container">
    <table class="table table-striped" id="visiteTable">
        <thead>
            <tr>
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
                @foreach($appointments as $appointment)
                    <tr data-date="{{ $appointment->appointment_date }}"
                        data-status="{{ $appointment->status }}"
                        data-doctor="{{ $appointment->doctor->id }}">
                        <td>
                            <div class="patient-info">
                                <strong>{{ $appointment->customer->first_name }} {{ $appointment->customer->last_name }}</strong>
                            </div>
                        </td>
                        <td>
                            <div class="doctor-info">
                                <strong>{{ $appointment->doctor->first_name }} {{ $appointment->doctor->last_name }}</strong>
                            </div>
                        </td>
                        <td>
                            <span class="specialization-tag">
                                {{ $appointment->specialization->name }}
                            </span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y') }}</td>
                        <td>
                            <strong class="time-display">{{ $appointment->appointment_time }}</strong>
                        </td>
                        <td>{!! getStatoVisitaBadge($appointment->status) !!}</td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn btn-info btn-sm" onclick="viewVisitDetails({{ $appointment->id }})" title="Dettagli">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @if($appointment->status == 'booked')
                                    <button class="btn btn-warning btn-sm" onclick="markAsPresent({{ $appointment->id }})" title="Segna Presente">
                                        <i class="fas fa-user-check"></i>
                                    </button>
                                @endif
                                @if($appointment->status == 'present')
                                    <button class="btn btn-success btn-sm" onclick="completeVisit({{ $appointment->id }})" title="Completa Visita">
                                        <i class="fas fa-check"></i>
                                    </button>
                                @endif
                                @if($appointment->status == 'canceled')
                                    <button class="btn btn-danger btn-sm" onclick="cancelVisit({{ $appointment->id }})" title="Disdici">
                                        <i class="fas fa-times"></i>
                                    </button>
                                @endif
                                <button class="btn btn-primary btn-sm" onclick="editVisit({{ $appointment->id }})" title="Modifica">
                                    <i class="fas fa-edit"></i>
                                </button>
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

</div>
