@extends('layout.master')
<link rel="stylesheet" href={{ asset('admin/css/delete-confirm-popup.css') }}>
<link rel="stylesheet" href="{{ asset('admin/css/custom2.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<!-- jQuery (required by Bootstrap Datepicker) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap JS (make sure you already have this) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<style>
    .invoices-no-gutter .column-9 {
        width: calc(100% - 410px);
        flex: 0 0 auto;
    }

    .modal-header,
    .modal-footer {
        border: none;
    }
</style>
</>

@section('title')
    {{ __('messages.document_title_Patient') }} | {{ __('messages.title') }}
@endsection
@section('content')
    <div class="dashboard-inner">
        <?php
        // Simulazione dati referti
        $referti = [
            [
                'id' => 1,
                'numero' => 'REF-2025-001',
                'paziente_nome' => 'Mario Rossi',
                'paziente_id' => 1,
                'dottore' => 'Dr. Bianchi',
                'tipo_esame' => 'Elettrocardiogramma',
                'data_esame' => '2025-06-15',
                'data_referto' => '2025-06-15',
                'stato' => 'pronto',
                'urgente' => false,
                'consegnato' => false,
                'data_consegna' => null,
                'ritirato_da' => null,
                'file_path' => '/uploads/referti/ref_001.pdf',
                'note_mediche' => 'ECG nella norma',
                'conclusioni' => 'Ritmo sinusale regolare, non alterazioni significative del tracciato.',
            ],
            [
                'id' => 2,
                'numero' => 'REF-2025-002',
                'paziente_nome' => 'Laura Verdi',
                'paziente_id' => 2,
                'dottore' => 'Dr.ssa Rossi',
                'tipo_esame' => 'Biopsia cutanea',
                'data_esame' => '2025-06-14',
                'data_referto' => '2025-06-16',
                'stato' => 'pronto',
                'urgente' => true,
                'consegnato' => true,
                'data_consegna' => '2025-06-17',
                'ritirato_da' => 'Paziente',
                'file_path' => '/uploads/referti/ref_002.pdf',
                'note_mediche' => 'Lesione benigna',
                'conclusioni' => 'Istologia compatibile con nevo displastico. Controllo dermatologico a 6 mesi.',
            ],
            [
                'id' => 3,
                'numero' => 'REF-2025-003',
                'paziente_nome' => 'Giuseppe Neri',
                'paziente_id' => 3,
                'dottore' => 'Dr. Lupoli',
                'tipo_esame' => 'Radiografia Torace',
                'data_esame' => '2025-06-16',
                'data_referto' => null,
                'stato' => 'in_elaborazione',
                'urgente' => false,
                'consegnato' => false,
                'data_consegna' => null,
                'ritirato_da' => null,
                'file_path' => null,
                'note_mediche' => null,
                'conclusioni' => null,
            ],
            [
                'id' => 4,
                'numero' => 'REF-2025-004',
                'paziente_nome' => 'Anna Bianchi',
                'paziente_id' => 4,
                'dottore' => 'Dr.ssa Ferrari',
                'tipo_esame' => 'Ecografia Addome',
                'data_esame' => '2025-06-17',
                'data_referto' => '2025-06-17',
                'stato' => 'pronto',
                'urgente' => false,
                'consegnato' => false,
                'data_consegna' => null,
                'ritirato_da' => null,
                'file_path' => '/uploads/referti/ref_004.pdf',
                'note_mediche' => 'Ecografia addome superiore',
                'conclusioni' => 'Fegato, colecisti, pancreas e milza nei limiti della norma.',
            ],
            [
                'id' => 5,
                'numero' => 'REF-2025-005',
                'paziente_nome' => 'Elena Gialli',
                'paziente_id' => 5,
                'dottore' => 'Dr. Bianchi',
                'tipo_esame' => 'Holter ECG 24h',
                'data_esame' => '2025-06-16',
                'data_referto' => '2025-06-18',
                'stato' => 'pronto',
                'urgente' => true,
                'consegnato' => false,
                'data_consegna' => null,
                'ritirato_da' => null,
                'file_path' => '/uploads/referti/ref_005.pdf',
                'note_mediche' => 'Aritmie sporadiche',
                'conclusioni' => 'Episodi sporadici di extrasistolia ventricolare. Controllo cardiologico.',
            ],
        ];
        
        function getStatoRefertosBadge($stato)
        {
            switch ($stato) {
                case 'in_elaborazione':
                    return '<span class="badge badge-warning"><i class="fas fa-hourglass-half"></i> In Elaborazione</span>';
                case 'pronto':
                    return '<span class="badge badge-success"><i class="fas fa-check-circle"></i> Pronto</span>';
                case 'consegnato':
                    return '<span class="badge badge-info"><i class="fas fa-hand-holding"></i> Consegnato</span>';
                case 'ritirato':
                    return '<span class="badge badge-primary"><i class="fas fa-user-check"></i> Ritirato</span>';
                default:
                    return '<span class="badge badge-secondary">Sconosciuto</span>';
            }
        }
        
        // Calcoli per le statistiche
        $totali_referti = count($referti);
        $referti_pronti = count(array_filter($referti, fn($r) => $r['stato'] == 'pronto'));
        $referti_urgenti = count(array_filter($referti, fn($r) => $r['urgente'] == true));
        $referti_da_consegnare = count(array_filter($referti, fn($r) => $r['stato'] == 'pronto' && !$r['consegnato']));
        ?>

        <div class="page-header row align-items-center">
            <div class="col-12 col-md-12 leftcolm">
                <div class="page_header_left">
                    <h2 class="page-title">Gestione Esami</h2>
                    <p class="page-subtitle">Visualizza e gestisci tutti gli esami</p>
                </div>
            </div>
        </div>

        <div class="filters">
            <div>
                <label class="form-label text-center" for="">Cerca:</label>
                <div class="search-box">
                    <input type="text" class="form-control" placeholder="Cerca per  paziente o tipo esame..."
                        id="searchInput">
                    <i class="fas fa-search"></i>
                </div>

            </div>


            <div class="date-filter">
                <label for="filterDate" class="form-label">Data:</label>
                <input type="text" class="form-control" id="filterDate"  placeholder="dd/mm/yyyy" value="{{ date('d/m/Y') }}">

            </div>

            <div class="status-filter">
                <label for="filterStatus" class="form-label text-center">Stato:</label>
                <select class="form-control form-select" id="filterStatus">
                    <option value="all">Tutti gli stati</option>
                    <option value="in_progress">In Elaborazione</option>
                    <option value="ready">Pronto</option>
                    <option value="delivered">Consegnato</option>

                </select>
            </div>

            <!-- <div class="urgency-filter">
                    <label for="filterUrgency" class="form-label">Urgenza:</label>
                    <select class="form-control form-select" id="filterUrgency">
                        <option value="all">Tutti</option>
                        <option value="urgent">Solo Urgenti</option>
                        <option value="normal">Solo Normali</option>
                    </select>
                </div> -->


            <div class="actions ml-3 d-none">
                <label for="" style="visibility: hidden;">Report Upload</label>
                <br>
                <button class="btn btn-primary" onclick="showUploadReportModal()">
                    <i class="fas fa-upload"></i>
                    Carica Referto
                </button>
            </div>
        </div>

        <!-- Statistiche referti -->
        <div class="reports-stats">
            <div class="stats-row">
                <div class="stat-item">
                    <div class="stat-icon bg-primary">
                        <i class="fas fa-file-medical"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-number">{{ $exams->count() ?? 0 }}</span>
                        <span class="stat-label">Esami Totali</span>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon bg-success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-number">{{ $readyCounts ?? 0 }}</span>
                        <span class="stat-label">Esami Pronti</span>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon bg-danger">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-number">{{ $urgentCount ?? 0 }}</span>

                        <span class="stat-label">Urgenti</span>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon bg-warning">
                        <i class="fas fa-hand-holding"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-number">{{ $toBeDeliveredCount ?? 0 }}</span>

                        <span class="stat-label">Da Consegnare</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Elenco Esami</h4>
                <div class="card-actions">
                    <button class="btn btn-outline-success btn-sm" onclick="exportReferti()">
                        <i class="fas fa-download"></i>
                        Esporta
                    </button>
                    <button class="btn btn-outline-info btn-sm" onclick="printElenco()">
                        <i class="fas fa-print"></i>
                        Stampa
                    </button>
                </div>
            </div>
            <div class="card-body">

            </div>
        </div>

        <!-- Modal per caricare nuovo referto -->
        <div class="modal" id="uploadReportModal">
            <div class="modal-content large-modal">
                <div class="modal-header">
                    <h3 class="modal-title">Carica Nuovo Referto</h3>
                    <button class="modal-close" onclick="closeModal('uploadReportModal')">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="uploadReportForm">
                        <div class="form-row">
                            <div class="form-col-2">
                                <div class="form-group">
                                    <label for="pazienteSelect" class="form-label">Paziente *</label>
                                    <select id="pazienteSelect" name="paziente_id" class="form-control form-select"
                                        required>
                                        <option value="">Seleziona paziente</option>
                                        <option value="1">Mario Rossi</option>
                                        <option value="2">Laura Verdi</option>
                                        <option value="3">Giuseppe Neri</option>
                                        <option value="4">Anna Bianchi</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-col-2">
                                <div class="form-group">
                                    <label for="dottoreSelect" class="form-label">Dottore *</label>
                                    <select id="dottoreSelect" name="dottore" class="form-control form-select" required>
                                        <option value="">Seleziona dottore</option>
                                        <option value="Dr. Bianchi">Dr. Bianchi</option>
                                        <option value="Dr.ssa Rossi">Dr.ssa Rossi</option>
                                        <option value="Dr. Lupoli">Dr. Lupoli</option>
                                        <option value="Dr.ssa Ferrari">Dr.ssa Ferrari</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-col-2">
                                <div class="form-group">
                                    <label for="tipoEsame" class="form-label">Tipo Esame *</label>
                                    <input type="text" id="tipoEsame" name="tipo_esame" class="form-control"
                                        required>
                                </div>
                            </div>
                            <div class="form-col-2">
                                <div class="form-group">
                                    <label for="dataEsame" class="form-label">Data Esame *</label>
                                    <input type="date" id="dataEsame" name="data_esame" class="form-control disableInput"
                                        required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" id="urgente" name="urgente" class="form-check-input">
                                <label for="urgente" class="form-check-label">Referto Urgente</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="noteMediche" class="form-label">Note Mediche</label>
                            <textarea id="noteMediche" name="note_mediche" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="conclusioni" class="form-label">Conclusioni *</label>
                            <textarea id="conclusioni" name="conclusioni" class="form-control" rows="4" required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="fileReferto" class="form-label">File Referto (PDF)</label>
                            <input type="file" id="fileReferto" name="file_referto" class="form-control"
                                accept=".pdf">
                            <small class="form-text text-muted">Carica il file PDF del referto (opzionale)</small>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" onclick="closeModal('uploadReportModal')">Annulla</button>
                    <button class="btn btn-primary" onclick="saveReport()">
                        <i class="fas fa-save"></i>
                        Salva Referto
                    </button>
                </div>
            </div>
        </div>
        <div class="modal fade" id="deleteExamModal" tabindex="-1" aria-labelledby="deleteExamLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered mx-auto">
                <div class="modal-content border-0">
                    <div class="modal-header border-0 justify-content-center"> <!-- Flexbox used -->
                        <h5 class="modal-title text-center w-100">Conferma Eliminazione</h5>
                        <button style="border:none !important;font-size:19px" type="button" class="btn-close"
                            aria-label="Chiudi">
                            <span aria-hidden="true">&times;</span>
                        </button>

                    </div>

                    <div class="modal-body text-center">
                        Sei sicuro di voler eliminare questa esami?
                    </div>

                    <div class="modal-footer justify-content-center border-0">
                        <button type="button" class="btn btn-success close-exam-modal btn-close"
                            data-bs-dismiss="modal">Annulla</button>
                        <button type="button" id="confirmDeleteBtn" class="btn btn-danger">Elimina</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal per segnare come consegnato -->
        <div class="modal" id="deliveryModal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title">Consegna Referto</h3>
                    <button class="modal-close" onclick="closeModal('deliveryModal')">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="deliveryForm">
                        <input type="hidden" id="reportIdDelivery" name="report_id">

                        <div class="form-group">
                            <label for="dataConsegna" class="form-label">Data Consegna *</label>
                            <input type="datetime-local" id="dataConsegna" name="data_consegna" class="form-control"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="ritiratoDa" class="form-label">Ritirato da *</label>
                            <select id="ritiratoDa" name="ritirato_da" class="form-control form-select" required>
                                <option value="">Seleziona</option>
                                <option value="Paziente">Paziente</option>
                                <option value="Familiare">Familiare</option>
                                <option value="Delegato">Delegato</option>
                                <option value="Corriere">Corriere</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="noteConsegna" class="form-label">Note Consegna</label>
                            <textarea id="noteConsegna" name="note_consegna" class="form-control" rows="2"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" onclick="closeModal('deliveryModal')">Annulla</button>
                    <button class="btn btn-primary" onclick="confirmDelivery()">
                        <i class="fas fa-check"></i>
                        Conferma Consegna
                    </button>
                </div>
            </div>
        </div>






        <style>
            .reports-stats {
                margin-bottom: 25px;
            }

            .stats-row {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 15px;
            }

            .stat-item {
                background: white;
                border-radius: var(--border-radius);
                padding: 20px;
                box-shadow: var(--shadow);
                display: flex;
                align-items: center;
                gap: 15px;
                transition: var(--transition);
            }

            .stat-item:hover {
                transform: translateY(-3px);
                box-shadow: var(--shadow-hover);
            }

            .stat-item .stat-icon {
                width: 50px;
                height: 50px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 20px;
            }

            .stat-item .stat-content {
                display: flex;
                flex-direction: column;
            }

            .stat-item .stat-number {
                font-size: 22px;
                font-weight: 700;
                color: var(--text-color);
            }

            .stat-item .stat-label {
                font-size: 12px;
                color: var(--text-light);
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .urgent-report {
                border-left: 4px solid var(--danger-color);
                background: rgba(220, 53, 69, 0.03);
            }

            .report-number {
                color: var(--primary-color);
                font-family: monospace;
                display: block;
                margin-bottom: 4px;
            }

            .urgent-badge {
                display: inline-flex;
                align-items: center;
                gap: 4px;
                background: var(--danger-color);
                color: white;
                padding: 2px 6px;
                border-radius: 12px;
                font-size: 9px;
                font-weight: 600;
                animation: pulse 2s infinite;
            }

            .exam-type {
                background: rgba(208, 17, 35, 0.1);
                color: var(--primary-color);
                padding: 4px 8px;
                border-radius: 12px;
                font-size: 12px;
                font-weight: 500;
            }

            .priority-high {
                color: var(--danger-color);
                font-weight: 600;
                display: flex;
                align-items: center;
                gap: 4px;
            }

            .priority-normal {
                color: var(--text-light);
                display: flex;
                align-items: center;
                gap: 4px;
            }

            .delivery-info {
                display: flex;
                flex-direction: column;
                gap: 2px;
            }

            .delivered-badge {
                display: inline-flex;
                align-items: center;
                gap: 4px;
                background: var(--success-color);
                color: white;
                padding: 2px 6px;
                border-radius: 12px;
                font-size: 10px;
                font-weight: 500;
            }

            .delivery-info small {
                color: var(--text-light);
                font-size: 11px;
            }

            .filters {
                flex-wrap: wrap;
                gap: 12px;
            }

            .date-filter,
            .status-filter,
            .urgency-filter,
            .delivery-filter {
                display: flex;
                flex-direction: column;
                gap: 5px;
                min-width: 130px;
            }

            .date-filter label,
            .status-filter label,
            .urgency-filter label,
            .delivery-filter label {
                font-size: 12px;
                font-weight: 600;
                color: var(--text-light);
                margin-bottom: 3px;
            }

            @media (max-width: 768px) {
                .stats-row {
                    grid-template-columns: 1fr 1fr;
                    gap: 10px;
                }

                .action-buttons {
                    flex-direction: column;
                    gap: 3px;
                }

                .action-buttons .btn {
                    padding: 4px 8px;
                    font-size: 11px;
                }

                .delivery-info {
                    font-size: 11px;
                }

                .filters {
                    gap: 8px;
                }

                .date-filter,
                .status-filter,
                .urgency-filter,
                .delivery-filter {
                    min-width: 100px;
                }
            }
        </style>

        <script>
            $('#deleteExamModal .btn-close').click(function() {
                $('#deleteExamModal').modal('hide');
            });
            // $(document).ready(function() {

            //     filterExamResults();
            //     $(document).on('input change', '#searchInput, #filterDate, #filterStatus', function() {
            //         filterExamResults();
            //     });
            // });

               let debounceTimeout = null;
            $(document).ready(function() {
                filterExamResults(); // Initial load

                $(document).on('input', '#searchInput', function() {
                    clearTimeout(debounceTimeout);
                    debounceTimeout = setTimeout(() => {
                        filterExamResults();
                        console.log("on input debounce");
                    }, 300);
                });

                $(document).on('change', '#filterDate, #filterStatus', function() {
                    filterExamResults();
                    console.log("on change filterAge");
                });
            });

            let selectedExamId = null;
            setTimeout(() => {
                    flatpickr("#filterDate", {
                        dateFormat: "d/m/Y",
                        allowInput: true,
                        minDate: "01/01/1900",
                        onReady: function(selectedDates, dateStr, instance) {
                                            const clearBtn = document.createElement("button");
                                            clearBtn.textContent = "Clear";
                                            clearBtn.type = "button";
                                            clearBtn.classList.add("flatpickr-clear", "btn", "btn-primary");
                                            clearBtn.addEventListener("click", function() {
                                                instance.clear();
                                                instance.close();
                                            });
                                            instance.calendarContainer.appendChild(clearBtn);
                                }
                        // maxDate: "today",
                        // defaultDate: "today"
                    });
                }, 200);
                $('#filterDate').on('input', function() {
                let val = $(this).val().replace(/\D/g, '');
                if (val.length >= 2) val = val.substring(0,2) + '/' + val.substring(2);
                if (val.length >= 5) val = val.substring(0,5) + '/' + val.substring(5,9);
                $(this).val(val);
            });

            $(document).on('click', '.delete-exam-btn', function() {
                selectedExamId = $(this).data('id');
                $('#deleteExamModal').modal('show'); // Show confirmation modal
            });

            $('#confirmDeleteBtn').on('click', function() {
                if (!selectedExamId) return;

                $.ajax({
                    url: "{{ route('exams.destroy', ':id') }}".replace(':id', selectedExamId),
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        $('#deleteExamModal').modal('hide');

                        toastr.options = {
                            "closeButton": true,
                            "progressBar": true,
                            "timeOut": 2000
                        };

                        if (response.success) {
                            toastr.success(response.message);
                            setTimeout(() => filterExamResults(), 2000);
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function() {
                        $('#deleteExamModal').modal('hide');
                        toastr.error("Something went wrong.");
                    }
                });
            });

            function filterExamResults(page = 1) {
                const searchTerm = $('#searchInput').val().trim();
                const filterDate = $('#filterDate').val() ?? 'all';
                const filterStatus = $('#filterStatus').val() ?? 'all';
                // const priority = $('#filterUrgency').val() ?? 'all';
                $.ajax({
                    url: "{{ route('exam.filters') }}",
                    method: 'GET',
                    data: {
                        searchText: searchTerm,
                        exam_date: filterDate,
                        status: filterStatus,
                        page: page,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {


                        $('.card-body').html(response.view);
                    },
                    error: function(xhr) {
                        console.error('Errore durante il filtraggio:', xhr);
                    }
                });
                const rows = document.querySelectorAll('#visiteTable tbody tr');

                rows.forEach(row => {
                    const rowText = row.textContent.toLowerCase();
                    const rowDate = row.getAttribute('data-date');
                    const rowStatus = row.getAttribute('data-status');
                    const rowDoctor = row.getAttribute('data-doctor');

                    if (rowText.includes(searchTerm) &&
                        (!filterDate || rowDate === filterDate) &&
                        (!filterStatus || rowStatus === filterStatus) &&
                        (!filterDoctor || rowDoctor === filterDoctor)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }




            // Funzioni azioni
            function viewReport(id) {
                // alert(`Visualizzazione referto ID: ${id} (simulazione)`);
            }
            function toastReportStatus(status) {
                if (status === 0) {
                    toastr.info('Il referto è ancora in fase di elaborazione.');
                } else if (status === 1) {
                    toastr.success('Il referto è pronto per il download.');
                } else {
                    toastr.error('Errore durante la generazione del referto.');
                }
            }
           

            function printReport(pdfUrl) {
                const win = window.open(pdfUrl, '_blank');
                win.addEventListener('load', () => {
                    win.focus();
                    win.print();
                });
            }

            function editReport(id) {
                // alert(`Modifica referto ID: ${id} (simulazione)`);
            }

            function sendReportNotification(id) {
                // if (confirm('Vuoi inviare una notifica al paziente che il referto è pronto?')) {
                    // alert('Notifica inviata al paziente (simulazione)');
                // }
            }

            function markAsDelivered(id) {
                document.getElementById('reportIdDelivery').value = id;

                // Imposta data e ora corrente
                const now = new Date();
                const localDateTime = new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 16);
                document.getElementById('dataConsegna').value = localDateTime;

                showModal('deliveryModal');
            }

            function confirmDelivery() {
                const form = document.getElementById('deliveryForm');
                const formData = new FormData(form);

                if (!formData.get('data_consegna') || !formData.get('ritirato_da')) {
                    // alert('Compila tutti i campi obbligatori');
                    return;
                }

                const data = Object.fromEntries(formData);
                console.log('Dati consegna:', data);

                // alert('Referto segnato come consegnato (simulazione)');
                closeModal('deliveryModal');
                location.reload();
            }

            function showUploadReportModal() {
                // Imposta data esame a oggi
                document.getElementById('dataEsame').value = new Date().toISOString().split('T')[0];
                showModal('uploadReportModal');
            }

            function saveReport() {
                const form = document.getElementById('uploadReportForm');
                const formData = new FormData(form);

                // Validazione base
                if (!formData.get('paziente_id') || !formData.get('dottore') || !formData.get('tipo_esame') || !formData.get(
                        'conclusioni')) {
                    // alert('Compila tutti i campi obbligatori');
                    return;
                }

                const data = Object.fromEntries(formData);
                console.log('Dati referto:', data);

                // alert('Referto salvato con successo! (simulazione)');
                closeModal('uploadReportModal');
                location.reload();
            }

            function exportReferti() {
                // alert('Esportazione referti (simulazione)');
            }

            function printElenco() {
                window.print();
            }
        </script>
    </div>
@endsection
