@php
    function getStatoRefertosBadge($stato)
    {
        switch ($stato) {
            case 'in_progress':
                return '<span class="badge badge-warning"><i class="fas fa-hourglass-half"></i> In Elaborazione</span>';
            case 'ready':
                return '<span class="badge badge-success"><i class="fas fa-check-circle"></i> Pronto</span>';
            case 'completed':
                return '<span class="badge badge-info"><i class="fas fa-hand-holding"></i> Consegnato</span>';
            case 'ritirato':
                return '<span class="badge badge-primary"><i class="fas fa-user-check"></i> Ritirato</span>';
            default:
                return '<span class="badge badge-secondary">Sconosciuto</span>';
        }
    }
@endphp
<div class="table-container">
    <table class="table table-striped" id="refertiTable">
        <thead>
            <tr>
                <th>Numero</th>
                <th>Paziente</th>
                <th>Tipo Esame</th>
                <th>Data Referto</th>
                <th>Stato</th>
                <th>Azione</th>
            </tr>
        </thead>
        <tbody>
            @if ($exams->isNotEmpty() && count($exams) > 0)
                @foreach ($exams as $index=>$exam)
                    <tr>
                    <td>{{ ($exams->currentPage() - 1) * $exams->perPage() + $index + 1 }}</td>
                        <td>

                            <div class="patient-info d-flex flex-column">
                                <strong>{{ $exam?->customer?->first_name && $exam?->customer?->last_name ? $exam->customer->first_name . ' ' . $exam->customer->last_name : 'N/A' }}</strong>
                                <small>{{ $exam?->customer?->fiscal_code }}</small>

                            </div>
                        </td>
                        <td>
                            @foreach ($exam->examTypes as $type)
                                <span class="exam-type">
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;">{{ $type->name }}</font>
                                    </font>
                                </span>
                            @endforeach
                        </td>
                        <td>{{ $exam->requested_date }}</td>
                        <td>{!! getStatoRefertosBadge($exam->status) !!}</td>

                        <td>
                            <div class="action-buttons">
                                <a class="btn btn-info btn-sm" href="{{ route('exams.show', $exam->id) }}"
                                    title="Visualizza">
                                    <i class="fas fa-eye"></i>
                                </a>

                                @if (!empty($exam->examReport) && (int)$exam->examReport->status === 1 && !empty($exam->examReport->filepath))
                                    <a class="btn btn-primary btn-sm"
                                    download
                                    href="{{ asset('pdf_files/' . $exam->examReport->filepath) }}" target="_blank"
                                    title="Download">
                                        <i class="fas fa-download"></i>
                                    </a>
                                @elseif (!empty($exam->examReport) && !empty($exam->examReport->status))
                                    <button class="btn btn-primary btn-sm"
                                            onclick="toastReportStatus({{ $exam->examReport->status }})"
                                            >
                                        <i class="fas fa-download"></i>
                                    </button>
                                @else
                                    <button class="btn btn-primary btn-sm"
                                            onclick="toastReportStatus(2)"
                                            >
                                        <i class="fas fa-download"></i>
                                    </button>
                                @endif

                                @if (!empty($exam->examReport) && (int)$exam->examReport->status === 1 && !empty($exam->examReport->filepath))
                                    <button class="btn btn-success btn-sm" 
                                            onclick="printReport('{{ asset('pdf_files/' . $exam->examReport->filepath) }}')" 
                                            title="Stampa">
                                        <i class="fas fa-print"></i>
                                    </button>
                                @else
                                    <button class="btn btn-success btn-sm" onclick="toastReportStatus(2)" title="Stampa">
                                        <i class="fas fa-print"></i>
                                    </button>
                                @endif

                                <a class="btn btn-warning btn-sm" href="{{ route('exams.edit', $exam->id) }}"
                                    title="Modifica">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button class="btn btn-info btn-sm" onclick="sendReportNotification(4)"
                                    title="Notifica Paziente">
                                    <i class="fas fa-bell"></i>
                                </button>
                                <a class="btn btn-danger btn-sm"
                                    href="{{ route('invoices.create', ['type'=>'exam','type_id'=>$exam->id]) }}"
                                    target="_blank" title="Genera Fattura">
                                    <!-- <i class="fas fa-file-invoice"></i> -->
                                     <img src="{{asset('admin/fonts/new_invoice_icon.png')}}" alt="">
</span>
                                </a>
                                <a class="btn btn-danger btn-sm delete-exam-btn" data-id="{{ $exam->id }}"
                                    title="Cancella Esame">
                                    <i style="color:#fff" class="fas fa-trash"></i>
                                </a>

                            </div>
                        </td>
                        </td>

                    </tr>
                @endforeach
            
            @else
                    
                <tr>
                    <td colspan="6" class="text-center">Nessun esame trovato.</td>
                </tr>
                @endif


        </tbody>

    </table>
    @if ($exams->hasPages())
        <div class="pagination-wrapper d-flex justify-content-center mt-3">
            <ul class="pagination">
                <li class="page-item {{ $exams->onFirstPage() ? 'disabled' : '' }}">
                    <a class="page-link" href="javascript:void(0)"
                        onclick="filterExamResults({{ $exams->currentPage() - 1 }})">Precedente</a>
                </li>

                @for ($i = 1; $i <= $exams->lastPage(); $i++)
                    <li class="page-item {{ $exams->currentPage() == $i ? 'active' : '' }}">
                        <a class="page-link" href="javascript:void(0)"
                            onclick="filterExamResults({{ $i }})">{{ $i }}</a>
                    </li>
                @endfor

                <li class="page-item {{ !$exams->hasMorePages() ? 'disabled' : '' }}">
                    <a class="page-link" href="javascript:void(0)"
                        onclick="filterExamResults({{ $exams->currentPage() + 1 }})">Successivo</a>
                </li>
            </ul>
        </div>
    @endif
</div>
