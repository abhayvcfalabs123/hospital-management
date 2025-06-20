@extends('layout.master')
<link rel="stylesheet" href={{ asset('admin/css/delete-confirm-popup.css') }}>
<link rel="stylesheet" href="{{ asset('admin/css/custom2.css') }}">
<style>
    .invoices-no-gutter .column-9 {
        width: calc(100% - 410px);
        flex: 0 0 auto;
    }
</style>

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

        <div class="page-header">
            <h2 class="page-title">Gestione Referti</h2>
            <p class="page-subtitle">Visualizza e gestisci tutti i referti medici</p>
        </div>

        <div class="filters">
            <div class="search-box">
                <input type="text" class="form-control" placeholder="Cerca per numero referto, paziente o tipo esame..."
                    id="searchInput">
                <i class="fas fa-search"></i>
            </div>

            <div class="date-filter">
                <label for="filterDate" class="form-label">Data:</label>
                <input type="date" class="form-control" id="filterDate">
            </div>

            <div class="status-filter">
                <label for="filterStatus" class="form-label">Stato:</label>
                <select class="form-control form-select" id="filterStatus">
                    <option value="">Tutti gli stati</option>
                    <option value="in_elaborazione">In Elaborazione</option>
                    <option value="pronto">Pronto</option>
                    <option value="consegnato">Consegnato</option>
                </select>
            </div>

            <div class="urgency-filter">
                <label for="filterUrgency" class="form-label">Urgenza:</label>
                <select class="form-control form-select" id="filterUrgency">
                    <option value="">Tutti</option>
                    <option value="urgente">Solo Urgenti</option>
                    <option value="normale">Solo Normali</option>
                </select>
            </div>

            <div class="delivery-filter">
                <label for="filterDelivery" class="form-label">Consegna:</label>
                <select class="form-control form-select" id="filterDelivery">
                    <option value="">Tutti</option>
                    <option value="da_consegnare">Da Consegnare</option>
                    <option value="consegnati">Consegnati</option>
                </select>
            </div>

            <div class="actions">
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
                        <span class="stat-number"><?php echo $totali_referti; ?></span>
                        <span class="stat-label">Referti Totali</span>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon bg-success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-number"><?php echo $referti_pronti; ?></span>
                        <span class="stat-label">Referti Pronti</span>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon bg-danger">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-number"><?php echo $referti_urgenti; ?></span>
                        <span class="stat-label">Urgenti</span>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon bg-warning">
                        <i class="fas fa-hand-holding"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-number"><?php echo $referti_da_consegnare; ?></span>
                        <span class="stat-label">Da Consegnare</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Elenco Referti</h4>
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
                <div class="table-container">
                    <table class="table table-striped" id="refertiTable">
                        <thead>
                            <tr>
                                <th>Numero</th>
                                <th>Paziente</th>
                                <th>Dottore</th>
                                <th>Tipo Esame</th>
                                <th>Data Esame</th>
                                <th>Data Referto</th>
                                <th>Stato</th>
                                <th>Urgenza</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($exams->isNotEmpty())
                                @foreach ($exams as $exam)
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $exam->customer->first_name . ' ' . $exam->customer->last_name }}</td>
                                    <td>{{ $exam->doctor->first_name . ' ' . $exam->doctor->last_name }}</td>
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
                                    <td>{{ $exam->schedule_date }}</td>
                                    <td>{{ $exam->status }}</td>
                                    <td>{{ $exam->priority }}</td>
                                @endforeach
                            @endif
                            <td></td>

                        </tbody>
                        {{-- <tbody>
                    <?php foreach($referti as $referto): ?>
                    <tr data-status="<?php echo $referto['stato']; ?>"
                        data-urgent="<?php echo $referto['urgente'] ? 'true' : 'false'; ?>"
                        data-delivered="<?php echo $referto['consegnato'] ? 'true' : 'false'; ?>"
                        data-date="<?php echo $referto['data_esame']; ?>"
                        class="<?php echo $referto['urgente'] ? 'urgent-report' : ''; ?>">
                        <td>
                            <strong class="report-number"><?php echo $referto['numero']; ?></strong>
                            <?php if($referto['urgente']): ?>
                                <span class="urgent-badge">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    URGENTE
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="patient-info">
                                <strong><?php echo $referto['paziente_nome']; ?></strong>
                            </div>
                        </td>
                        <td><?php echo $referto['dottore']; ?></td>
                        <td>
                            <span class="exam-type"><?php echo $referto['tipo_esame']; ?></span>
                        </td>
                        <td><?php echo date('d/m/Y', strtotime($referto['data_esame'])); ?></td>
                        <td>
                            <?php if($referto['data_referto']): ?>
                                <?php echo date('d/m/Y', strtotime($referto['data_referto'])); ?>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo getStatoRefertosBadge($referto['stato']); ?></td>
                        <td>
                            <?php if($referto['urgente']): ?>
                                <span class="priority-high">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    Alta
                                </span>
                            <?php else: ?>
                                <span class="priority-normal">
                                    <i class="fas fa-minus"></i>
                                    Normale
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($referto['consegnato']): ?>
                                <div class="delivery-info">
                                    <span class="delivered-badge">
                                        <i class="fas fa-check"></i>
                                        Consegnato
                                    </span>
                                    <small><?php echo date('d/m/Y', strtotime($referto['data_consegna'])); ?></small>
                                    <small>a: <?php echo $referto['ritirato_da']; ?></small>
                                </div>
                            <?php else: ?>
                                <?php if($referto['stato'] == 'pronto'): ?>
                                    <button class="btn btn-warning btn-sm" onclick="markAsDelivered(<?php echo $referto['id']; ?>)">
                                        <i class="fas fa-hand-holding"></i>
                                        Segna Consegnato
                                    </button>
                                <?php else: ?>
                                    <span class="text-muted">Non disponibile</span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <?php if($referto['file_path']): ?>
                                    <button class="btn btn-info btn-sm" onclick="viewReport(<?php echo $referto['id']; ?>)" title="Visualizza">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-primary btn-sm" onclick="downloadReport(<?php echo $referto['id']; ?>)" title="Download">
                                        <i class="fas fa-download"></i>
                                    </button>
                                    <button class="btn btn-success btn-sm" onclick="printReport(<?php echo $referto['id']; ?>)" title="Stampa">
                                        <i class="fas fa-print"></i>
                                    </button>
                                <?php endif; ?>
                                <button class="btn btn-warning btn-sm" onclick="editReport(<?php echo $referto['id']; ?>)" title="Modifica">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <?php if($referto['stato'] == 'pronto' && !$referto['consegnato']): ?>
                                    <button class="btn btn-info btn-sm" onclick="sendReportNotification(<?php echo $referto['id']; ?>)" title="Notifica Paziente">
                                        <i class="fas fa-bell"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody> --}}
                    </table>
                </div>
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
                                    <input type="date" id="dataEsame" name="data_esame" class="form-control"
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
            // Filtri
            document.getElementById('searchInput').addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = document.querySelectorAll('#refertiTable tbody tr');

                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    if (text.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });

            document.getElementById('filterStatus').addEventListener('change', function() {
                const filterStatus = this.value;
                const rows = document.querySelectorAll('#refertiTable tbody tr');

                rows.forEach(row => {
                    const rowStatus = row.getAttribute('data-status');
                    if (!filterStatus || rowStatus === filterStatus) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });

            document.getElementById('filterUrgency').addEventListener('change', function() {
                const filterUrgency = this.value;
                const rows = document.querySelectorAll('#refertiTable tbody tr');

                rows.forEach(row => {
                    const isUrgent = row.getAttribute('data-urgent') === 'true';
                    let showRow = true;

                    if (filterUrgency === 'urgente' && !isUrgent) showRow = false;
                    if (filterUrgency === 'normale' && isUrgent) showRow = false;

                    row.style.display = showRow ? '' : 'none';
                });
            });

            document.getElementById('filterDelivery').addEventListener('change', function() {
                const filterDelivery = this.value;
                const rows = document.querySelectorAll('#refertiTable tbody tr');

                rows.forEach(row => {
                    const isDelivered = row.getAttribute('data-delivered') === 'true';
                    let showRow = true;

                    if (filterDelivery === 'da_consegnare' && isDelivered) showRow = false;
                    if (filterDelivery === 'consegnati' && !isDelivered) showRow = false;

                    row.style.display = showRow ? '' : 'none';
                });
            });

            document.getElementById('filterDate').addEventListener('change', function() {
                const filterDate = this.value;
                const rows = document.querySelectorAll('#refertiTable tbody tr');

                rows.forEach(row => {
                    const rowDate = row.getAttribute('data-date');
                    if (!filterDate || rowDate === filterDate) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });

            // Funzioni azioni
            function viewReport(id) {
                alert(`Visualizzazione referto ID: ${id} (simulazione)`);
            }

            function downloadReport(id) {
                alert(`Download referto ID: ${id} (simulazione)`);
            }

            function printReport(id) {
                alert(`Stampa referto ID: ${id} (simulazione)`);
            }

            function editReport(id) {
                alert(`Modifica referto ID: ${id} (simulazione)`);
            }

            function sendReportNotification(id) {
                if (confirm('Vuoi inviare una notifica al paziente che il referto è pronto?')) {
                    alert('Notifica inviata al paziente (simulazione)');
                }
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
                    alert('Compila tutti i campi obbligatori');
                    return;
                }

                const data = Object.fromEntries(formData);
                console.log('Dati consegna:', data);

                alert('Referto segnato come consegnato (simulazione)');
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
                    alert('Compila tutti i campi obbligatori');
                    return;
                }

                const data = Object.fromEntries(formData);
                console.log('Dati referto:', data);

                alert('Referto salvato con successo! (simulazione)');
                closeModal('uploadReportModal');
                location.reload();
            }

            function exportReferti() {
                alert('Esportazione referti (simulazione)');
            }

            function printElenco() {
                window.print();
            }
        </script>
    </div>
@endsection
