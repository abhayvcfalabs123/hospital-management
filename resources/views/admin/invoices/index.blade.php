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
</style>

@section('title')
    {{ __('messages.document_title_Patient') }} | {{ __('messages.title') }}
@endsection
@section('content')
    <div class="dashboard-inner">

        <?php
        // Simulazione dati fatture
        $fatture = [
            [
                'id' => 1,
                'numero' => 'FATT-2025-001',
                'data_emissione' => '2025-06-15',
                'data_scadenza' => '2025-07-15',
                'paziente_nome' => 'Mario Rossi',
                'paziente_id' => 1,
                'paziente_cf' => 'RSSMRA75C15H501Z',
                'paziente_indirizzo' => 'Via Roma 123, 75100 Matera',
                'dottore' => 'Dr. Bianchi',
                'prestazioni' => [['descrizione' => 'Visita Cardiologica', 'quantita' => 1, 'prezzo_unitario' => 80.0], ['descrizione' => 'Elettrocardiogramma', 'quantita' => 1, 'prezzo_unitario' => 25.0]],
                'importo_imponibile' => 105.0,
                'iva_percentuale' => 22,
                'importo_iva' => 23.1,
                'importo_totale' => 128.1,
                'stato' => 'pagata',
                'data_pagamento' => '2025-06-15',
                'metodo_pagamento' => 'Contanti',
                'note' => 'Pagamento immediato',
                'tipo_documento' => 'fattura',
                'regime_fiscale' => 'ordinario',
            ],
            [
                'id' => 2,
                'numero' => 'FATT-2025-002',
                'data_emissione' => '2025-06-16',
                'data_scadenza' => '2025-07-16',
                'paziente_nome' => 'Laura Verdi',
                'paziente_id' => 2,
                'paziente_cf' => 'VRDLRA82L62H501Y',
                'paziente_indirizzo' => 'Via Napoli 456, 75100 Matera',
                'dottore' => 'Dr.ssa Rossi',
                'prestazioni' => [['descrizione' => 'Visita Dermatologica', 'quantita' => 1, 'prezzo_unitario' => 75.0], ['descrizione' => 'Mappatura Nei', 'quantita' => 1, 'prezzo_unitario' => 90.0], ['descrizione' => 'Biopsia cutanea', 'quantita' => 1, 'prezzo_unitario' => 120.0]],
                'importo_imponibile' => 285.0,
                'iva_percentuale' => 22,
                'importo_iva' => 62.7,
                'importo_totale' => 347.7,
                'stato' => 'emessa',
                'data_pagamento' => null,
                'metodo_pagamento' => null,
                'note' => 'Inviata via email',
                'tipo_documento' => 'fattura',
                'regime_fiscale' => 'ordinario',
            ],
            [
                'id' => 3,
                'numero' => 'FATT-2025-003',
                'data_emissione' => '2025-06-17',
                'data_scadenza' => '2025-07-17',
                'paziente_nome' => 'Giuseppe Neri',
                'paziente_id' => 3,
                'paziente_cf' => 'NRIGPP60S08H501X',
                'paziente_indirizzo' => 'Via Bari 789, 75100 Matera',
                'dottore' => 'Dr. Lupoli',
                'prestazioni' => [['descrizione' => 'Visita Ortopedica', 'quantita' => 1, 'prezzo_unitario' => 85.0], ['descrizione' => 'Infiltrazione articolare', 'quantita' => 1, 'prezzo_unitario' => 150.0]],
                'importo_imponibile' => 235.0,
                'iva_percentuale' => 22,
                'importo_iva' => 51.7,
                'importo_totale' => 286.7,
                'stato' => 'pagata',
                'data_pagamento' => '2025-06-17',
                'metodo_pagamento' => 'Carta di Credito',
                'note' => 'Pagamento con POS',
                'tipo_documento' => 'fattura',
                'regime_fiscale' => 'ordinario',
            ],
            [
                'id' => 4,
                'numero' => 'FATT-2025-004',
                'data_emissione' => '2025-06-18',
                'data_scadenza' => '2025-07-18',
                'paziente_nome' => 'Anna Bianchi',
                'paziente_id' => 4,
                'paziente_cf' => 'BNCNNA90T43H501W',
                'paziente_indirizzo' => 'Via Milano 321, 75100 Matera',
                'dottore' => 'Dr.ssa Ferrari',
                'prestazioni' => [['descrizione' => 'Visita Ginecologica', 'quantita' => 1, 'prezzo_unitario' => 70.0], ['descrizione' => 'Pap Test', 'quantita' => 1, 'prezzo_unitario' => 45.0], ['descrizione' => 'Ecografia Pelvica', 'quantita' => 1, 'prezzo_unitario' => 80.0]],
                'importo_imponibile' => 195.0,
                'iva_percentuale' => 22,
                'importo_iva' => 42.9,
                'importo_totale' => 237.9,
                'stato' => 'scaduta',
                'data_pagamento' => null,
                'metodo_pagamento' => null,
                'note' => 'Sollecito inviato',
                'tipo_documento' => 'fattura',
                'regime_fiscale' => 'ordinario',
            ],
            [
                'id' => 5,
                'numero' => 'FATT-2025-005',
                'data_emissione' => '2025-06-19',
                'data_scadenza' => '2025-07-19',
                'paziente_nome' => 'Roberto Gialli',
                'paziente_id' => 5,
                'paziente_cf' => 'GLLRRT85M12H501V',
                'paziente_indirizzo' => 'Via Torino 654, 75100 Matera',
                'dottore' => 'Dr. Bianchi',
                'prestazioni' => [['descrizione' => 'Ecocardiogramma', 'quantita' => 1, 'prezzo_unitario' => 90.0], ['descrizione' => 'Holter ECG 24h', 'quantita' => 1, 'prezzo_unitario' => 120.0]],
                'importo_imponibile' => 210.0,
                'iva_percentuale' => 22,
                'importo_iva' => 46.2,
                'importo_totale' => 256.2,
                'stato' => 'emessa',
                'data_pagamento' => null,
                'metodo_pagamento' => null,
                'note' => null,
                'tipo_documento' => 'fattura',
                'regime_fiscale' => 'ordinario',
            ],
            [
                'id' => 6,
                'numero' => 'RIC-2025-001',
                'data_emissione' => '2025-06-20',
                'data_scadenza' => null,
                'paziente_nome' => 'Elena Blu',
                'paziente_id' => 6,
                'paziente_cf' => 'BLULNE88D47H501U',
                'paziente_indirizzo' => 'Via Firenze 987, 75100 Matera',
                'dottore' => 'Dr.ssa Rossi',
                'prestazioni' => [['descrizione' => 'Visita Dermatologica Privata', 'quantita' => 1, 'prezzo_unitario' => 60.0]],
                'importo_imponibile' => 60.0,
                'iva_percentuale' => 0,
                'importo_iva' => 0.0,
                'importo_totale' => 60.0,
                'stato' => 'pagata',
                'data_pagamento' => '2025-06-20',
                'metodo_pagamento' => 'Contanti',
                'note' => 'Ricevuta fiscale - Regime forfettario',
                'tipo_documento' => 'ricevuta',
                'regime_fiscale' => 'forfettario',
            ],
        ];
        
        function getStatoFatturaBadge($stato)
        {
            switch ($stato) {
                case 'bozza':
                    return '<span class="badge badge-secondary"><i class="fas fa-edit"></i> Bozza</span>';
                case 'emessa':
                    return '<span class="badge badge-info"><i class="fas fa-file-invoice"></i> Emessa</span>';
                case 'inviata':
                    return '<span class="badge badge-primary"><i class="fas fa-paper-plane"></i> Inviata</span>';
                case 'pagata':
                    return '<span class="badge badge-success"><i class="fas fa-check-circle"></i> Pagata</span>';
                case 'scaduta':
                    return '<span class="badge badge-danger"><i class="fas fa-exclamation-triangle"></i> Scaduta</span>';
                case 'stornata':
                    return '<span class="badge badge-warning"><i class="fas fa-undo"></i> Stornata</span>';
                default:
                    return '<span class="badge badge-secondary">Sconosciuto</span>';
            }
        }
        
        // Calcoli per le statistiche
        $totale_fatture = count($fatture);
        $fatture_pagate = count(array_filter($fatture, fn($f) => $f['stato'] == 'pagata'));
        $fatture_scadute = count(array_filter($fatture, fn($f) => $f['stato'] == 'scaduta'));
        $importo_totale_anno = array_sum(array_column($fatture, 'importo_totale'));
        $importo_incassato = array_sum(array_map(fn($f) => $f['stato'] == 'pagata' ? $f['importo_totale'] : 0, $fatture));
        $importo_da_incassare = $importo_totale_anno - $importo_incassato;
        ?>


        <div class="page-header row align-items-center">
            <div class="col-12 col-md-6 leftcolm">
                <div class="page_header_left">
                    <h2 class="page-title">Gestione Fatture</h2>
                    <p class="page-subtitle">Visualizza e gestisci tutte le fatture e ricevute emesse</p>
                </div>
            </div>
            <div class="col-12 col-md-6 rightcolm">
                <div class="page_header_right">
                    <a class="btn btn-primary" href="{{ route('invoices.create') }}">
                        <i class="fas fa-plus"></i>
                        Nuova Fattura
                    </a>
                </div>
            </div>
        </div>


        <div class="filters">
            <div>
                <label class="form-label text-center" for="">Cerca:</label>
                <div class="search-box">
                    <input type="text" class="form-control" placeholder="Cerca per numero, paziente o importo..."
                        id="searchInput">
                    <i class="fas fa-search"></i>
                </div>

            </div>

            <div class="date-filter">
                <label for="filterDateFrom" class="form-label">Da:</label>
                <input type="text" name="filterDateFrom" class="form-control filterdate" id="filterDateFrom" placeholder="dd/mm/yyyy"
                    value="{{ date('d/m/Y') }}">
            </div>

            <div class="date-filter">
                <label for="filterDateTo" class="form-label">A:</label>
                <input type="text" name="filterDateTo" class="form-control filterdate" id="filterDateTo" placeholder="dd/mm/yyyy"
                    value="{{ date('d/m/Y') }}">
            </div>

            <div class="status-filter d-none">
                <label for="filterStatus" class="form-label">Stato:</label>
                <select name="filterStatus" class="form-control form-select" id="filterStatus">
                    <option value="all">Tutti</option>
                    <option value="paid">Pagata</option>
                    <option value="unpaid">Non pagata</option>


                </select>
            </div>

            <div class="type-filter">
                <label for="filterType" class="form-label text-center">Tipo:</label>
                <select class="form-control form-select" id="filterType">
                    <option selected value="1">Fattura</option>
                    <!-- <option value="all">Tutti i tipi</option>
                    @if (!empty($documentTypes))
    @foreach ($documentTypes as $type)
    <option value="{{ $type->id }}">{{ $type->name }}</option>
    @endforeach
    @endif -->

                </select>
            </div>


        </div>

        <!-- Statistiche fatture -->
        <div class="invoices-stats">
            <div class="stats-row">
                <div class="stat-item">
                    <div class="stat-icon bg-primary">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-number">{{ $totalInvoices ?? 'N/A' }}</span>
                        <span class="stat-label">Fatture Totali</span>
                    </div>
                </div>

                <div class="stat-item">
                    <div class="stat-icon bg-success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-number">{{ $paidInvoices ?? 'N/A' }}</span>
                        <span class="stat-label">Fatture Pagate</span>
                    </div>
                </div>

                <div class="stat-item">
                    <div class="stat-icon bg-danger">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-number">{{ $unpaidInvoices ?? 'N/A' }}</span>
                        <span class="stat-label">Fatture Scadute</span>
                    </div>
                </div>

                <div class="stat-item">
                    <div class="stat-icon bg-info">
                        <i class="fas fa-euro-sign"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-number">
                            €{{ is_numeric($totalPaidAmount) ? number_format($totalPaidAmount, 2, '.', ',') : 'N/A' }}
                        </span>

                        <span class="stat-label">Incassato</span>
                    </div>
                </div>

                <div class="stat-item">
                    <div class="stat-icon bg-warning">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-content">

                        <span class="stat-number">
                            €{{ is_numeric($totalDueAmount) ? number_format($totalDueAmount, 2, '.', ',') : 'N/A' }}
                        </span>
                        <span class="stat-label">Da Incassare</span>
                    </div>
                </div>
            </div>
        </div>


        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Elenco Fatture e Ricevute</h4>
                <div class="card-actions">
                    <!-- <button class="btn btn-outline-primary btn-sm" onclick="showBulkActions()">
                            <i class="fas fa-tasks"></i>
                            Azioni Multiple
                        </button> -->
                    <button class="btn btn-outline-success btn-sm" onclick="exportInvoices()">
                        <i class="fas fa-download"></i>
                        Esporta
                    </button>
                    <button class="btn btn-outline-info btn-sm" onclick="generateReport()">
                        <i class="fas fa-chart-bar"></i>
                        Report
                    </button>
                </div>
            </div>
            <div class="card-body">

            </div>
        </div>

        <!-- Modal per nuova fattura -->
        <div class="modal" id="newInvoiceModal">
            <div class="modal-content large-modal">
                <div class="modal-header">
                    <h3 class="modal-title">Nuova Fattura</h3>
                    <button class="modal-close" onclick="closeModal('newInvoiceModal')">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="newInvoiceForm">
                        <div class="form-sections">
                            <!-- Dati intestazione -->
                            <div class="form-section">
                                <h5>Dati Intestazione</h5>
                                <div class="form-row">
                                    <div class="form-col-3">
                                        <div class="form-group">
                                            <label for="tipoDocumento" class="form-label">Tipo Documento *</label>
                                            <select id="tipoDocumento" name="tipo_documento"
                                                class="form-control form-select" required>
                                                <option value="fattura">Fattura</option>
                                                <option value="ricevuta">Ricevuta Fiscale</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-col-3">
                                        <div class="form-group">
                                            <label for="dataEmissione" class="form-label">Data Emissione *</label>
                                            <input type="date" id="dataEmissione" name="data_emissione"
                                                class="form-control disableInput" value="<?php echo date('Y-m-d'); ?>" required>
                                        </div>
                                    </div>
                                    <div class="form-col-3">
                                        <div class="form-group">
                                            <label for="dataScadenza" class="form-label">Data Scadenza</label>
                                            <input type="date" id="dataScadenza" name="data_scadenza"
                                                class="form-control disableInput">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Dati paziente -->
                            <div class="form-section">
                                <h5>Dati Paziente</h5>
                                <div class="form-group">
                                    <label for="pazienteSelect" class="form-label">Paziente *</label>
                                    <select id="pazienteSelect" name="paziente_id" class="form-control form-select"
                                        required>
                                        <option value="">Seleziona paziente</option>
                                        <option value="1">Mario Rossi - RSSMRA75C15H501Z</option>
                                        <option value="2">Laura Verdi - VRDLRA82L62H501Y</option>
                                        <option value="3">Giuseppe Neri - NRIGPP60S08H501X</option>
                                        <option value="4">Anna Bianchi - BNCNNA90T43H501W</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Prestazioni -->
                            <div class="form-section">
                                <h5>Prestazioni</h5>
                                <div id="prestazioniContainer">
                                    <div class="prestazione-row">
                                        <div class="form-row">
                                            <div class="form-col-2">
                                                <input type="text" name="prestazioni[0][descrizione]"
                                                    class="form-control" placeholder="Descrizione prestazione *" required>
                                            </div>
                                            <div class="form-col-4">
                                                <input type="number" name="prestazioni[0][quantita]"
                                                    class="form-control" placeholder="Qtà" value="1" min="1"
                                                    required>
                                            </div>
                                            <div class="form-col-4">
                                                <input type="number" name="prestazioni[0][prezzo_unitario]"
                                                    class="form-control" placeholder="Prezzo €" step="0.01"
                                                    min="0" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="addPrestazione()">
                                    <i class="fas fa-plus"></i>
                                    Aggiungi Prestazione
                                </button>
                            </div>

                            <!-- Totali -->
                            <div class="form-section">
                                <h5>Riepilogo Importi</h5>
                                <div class="totals-summary">
                                    <div class="total-row">
                                        <span>Imponibile:</span>
                                        <span id="totalImponibile">€0.00</span>
                                    </div>
                                    <div class="total-row">
                                        <span>IVA (22%):</span>
                                        <span id="totalIva">€0.00</span>
                                    </div>
                                    <div class="total-row total-final">
                                        <span>Totale:</span>
                                        <span id="totalFattura">€0.00</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Note -->
                            <div class="form-section">
                                <div class="form-group">
                                    <label for="noteFattura" class="form-label">Note</label>
                                    <textarea id="noteFattura" name="note" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" onclick="closeModal('newInvoiceModal')">Annulla</button>
                    <button class="btn btn-outline-primary" onclick="saveAsDraft()">
                        <i class="fas fa-save"></i>
                        Salva Bozza
                    </button>
                    <button class="btn btn-primary" onclick="saveAndEmitInvoice()">
                        <i class="fas fa-check"></i>
                        Emetti Fattura
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal per segnare come pagata -->
        <div class="modal" id="paymentModal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title">Registra Pagamento</h3>
                    <button class="modal-close" onclick="closeModal('paymentModal')">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="paymentForm">
                        <input type="hidden" id="invoiceIdPayment" name="invoice_id">

                        <div class="payment-summary" id="paymentSummary">
                            <!-- Riepilogo fattura -->
                        </div>

                        <div class="form-row">
                            <div class="form-col-2">
                                <div class="form-group">
                                    <label for="dataPagamento" class="form-label">Data Pagamento *</label>
                                    <input type="date" id="dataPagamento" name="data_pagamento"
                                        class="form-control disableInput" required>
                                </div>
                            </div>
                            <div class="form-col-2">
                                <div class="form-group">
                                    <label for="metodoPagamento" class="form-label">Metodo Pagamento *</label>
                                    <select id="metodoPagamento" name="metodo_pagamento" class="form-control form-select"
                                        required>
                                        <option value="">Seleziona metodo</option>
                                        <option value="Contanti">Contanti</option>
                                        <option value="Carta di Credito">Carta di Credito</option>
                                        <option value="Carta di Debito">Carta di Debito</option>
                                        <option value="Bonifico">Bonifico Bancario</option>
                                        <option value="Assegno">Assegno</option>
                                        <option value="Altro">Altro</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="importoPagato" class="form-label">Importo Pagato *</label>
                            <input type="number" id="importoPagato" name="importo_pagato" class="form-control"
                                step="0.01" min="0" required>
                        </div>

                        <div class="form-group">
                            <label for="notePagamento" class="form-label">Note Pagamento</label>
                            <textarea id="notePagamento" name="note_pagamento" class="form-control" rows="2"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" onclick="closeModal('paymentModal')">Annulla</button>
                    <button class="btn btn-success" onclick="confirmPayment()">
                        <i class="fas fa-check"></i>
                        Conferma Pagamento
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal per azioni multiple -->
        <div class="modal" id="bulkActionsModal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title">Azioni Multiple</h3>
                    <button class="modal-close" onclick="closeModal('bulkActionsModal')">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="bulk-actions-content">
                        <p><span id="selectedCount">0</span> fatture selezionate</p>

                        <div class="action-buttons-grid">
                            <button class="btn btn-primary" onclick="bulkSendInvoices()">
                                <i class="fas fa-paper-plane"></i>
                                Invia Selezionate
                            </button>
                            <button class="btn btn-success" onclick="bulkPrintInvoices()">
                                <i class="fas fa-print"></i>
                                Stampa Selezionate
                            </button>
                            <button class="btn btn-info" onclick="bulkDownloadPDF()">
                                <i class="fas fa-file-pdf"></i>
                                Download PDF
                            </button>
                            <button class="btn btn-warning" onclick="bulkSendReminders()">
                                <i class="fas fa-bell"></i>
                                Invia Solleciti
                            </button>
                            <button class="btn btn-outline-primary" onclick="bulkExport()">
                                <i class="fas fa-download"></i>
                                Esporta Dati
                            </button>
                            <button class="btn btn-danger" onclick="bulkDelete()">
                                <i class="fas fa-trash"></i>
                                Elimina Bozze
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" onclick="closeModal('bulkActionsModal')">Chiudi</button>
                </div>
            </div>
        </div>
        <div class="modal fade" id="deleteExamModal" tabindex="-1" aria-labelledby="deleteExamLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered mx-auto">
                <div class="modal-content border-0">
                    <div class="modal-header border-0 justify-content-center"> <!-- Flexbox used -->
                        <h5 class="modal-title text-center w-100">Conferma Eliminazione</h5>
                        <button class="close-exam-modal" style="border:none !important;font-size:19px" type="button"
                            class="" data-bs-dismiss="modal" aria-label="Chiudi">
                            <span aria-hidden="true">&times;</span>
                        </button>

                    </div>

                    <div class="modal-body text-center">
                        Sei sicuro di voler eliminare questa fattura?
                    </div>

                    <div class="modal-footer justify-content-center border-0">
                        <button type="button" class="btn btn-success close-exam-modal"
                            data-bs-dismiss="modal">Annulla</button>
                        <button type="button" id="confirmDeleteBtn" class="btn btn-danger">Elimina</button>
                    </div>
                </div>
            </div>
        </div>



        <style>
            .modal-dialog {
                margin-left: auto !important;
                margin-right: auto !important;
            }

            .invoices-stats {
                margin-bottom: 25px;
            }

            .stats-row {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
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
                font-size: 20px;
                font-weight: 700;
                color: var(--text-color);
            }

            .stat-item .stat-label {
                font-size: 12px;
                color: var(--text-light);
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .overdue-invoice {
                border-left: 4px solid var(--danger-color);
                background: rgba(220, 53, 69, 0.03);
            }

            .invoice-number {
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .invoice-number strong {
                color: var(--primary-color);
                font-family: monospace;
            }

            .overdue-flag {
                color: var(--danger-color);
                font-size: 14px;
                animation: pulse 2s infinite;
            }

            .tipo-doc {
                display: inline-flex;
                align-items: center;
                gap: 4px;
                padding: 4px 8px;
                border-radius: 12px;
                font-size: 12px;
                font-weight: 500;
            }

            .tipo-doc.fattura {
                background: rgba(208, 17, 35, 0.1);
                color: var(--primary-color);
            }

            .tipo-doc.ricevuta {
                background: rgba(23, 162, 184, 0.1);
                color: var(--info-color);
            }

            .tipo-doc.nota-credito {
                background: rgba(255, 193, 7, 0.1);
                color: #856404;
            }

            .patient-info strong {
                display: block;
                margin-bottom: 2px;
            }

            .patient-info small {
                color: var(--text-light);
                font-size: 11px;
                font-family: monospace;
            }

            .amount-info {
                text-align: right;
            }

            .total-amount {
                display: block;
                color: var(--text-color);
                font-size: 16px;
            }

            .net-amount {
                color: var(--text-light);
                font-size: 11px;
            }

            .payment-info {
                display: flex;
                flex-direction: column;
                gap: 2px;
            }

            .payment-date {
                display: flex;
                align-items: center;
                gap: 4px;
                color: var(--success-color);
                font-size: 12px;
                font-weight: 500;
            }

            .payment-method {
                color: var(--text-light);
                font-size: 11px;
            }

            .action-buttons {
                display: flex;
                gap: 4px;
                flex-wrap: wrap;
                align-items: center;
            }

            .dropdown {
                position: relative;
            }

            .dropdown-menu {
                position: absolute;
                top: 100%;
                right: 0;
                background: white;
                min-width: 150px;
                box-shadow: var(--shadow);
                border-radius: var(--border-radius);
                padding: 8px 0;
                display: none;
                z-index: 1001;
            }

            .dropdown-menu.show {
                display: block;
            }

            .dropdown-menu a {
                display: flex;
                align-items: center;
                gap: 8px;
                padding: 8px 16px;
                text-decoration: none;
                color: var(--text-color);
                font-size: 13px;
                transition: var(--transition);
            }

            .dropdown-menu a:hover {
                background: var(--background-color);
            }

            .dropdown-menu a.text-danger {
                color: var(--danger-color);
            }

            .filters {
                flex-wrap: wrap;
                gap: 12px;
            }

            .date-filter,
            .status-filter,
            .type-filter {
                display: flex;
                flex-direction: column;
                gap: 5px;
                min-width: 120px;
            }

            .date-filter label,
            .status-filter label,
            .type-filter label {
                font-size: 12px;
                font-weight: 600;
                color: var(--text-light);
                margin-bottom: 3px;
            }

            .large-modal {
                max-width: 900px;
            }

            .form-sections {
                display: flex;
                flex-direction: column;
                gap: 25px;
            }

            .form-section {
                border: 1px solid var(--border-color);
                border-radius: var(--border-radius);
                padding: 20px;
                background: rgba(248, 249, 250, 0.5);
            }

            .form-section h5 {
                margin: 0 0 15px 0;
                color: var(--primary-color);
                font-weight: 600;
                border-bottom: 1px solid var(--border-color);
                padding-bottom: 8px;
            }

            .prestazione-row {
                margin-bottom: 10px;
                padding: 10px;
                border: 1px solid var(--border-color);
                border-radius: var(--border-radius);
                background: white;
            }

            .totals-summary {
                background: white;
                border: 1px solid var(--border-color);
                border-radius: var(--border-radius);
                padding: 20px;
            }

            .total-row {
                display: flex;
                justify-content: space-between;
                margin-bottom: 8px;
                font-size: 14px;
            }

            .total-final {
                border-top: 1px solid var(--border-color);
                padding-top: 8px;
                margin-top: 8px;
                font-weight: 600;
                font-size: 16px;
                color: var(--primary-color);
            }

            .payment-summary {
                background: rgba(208, 17, 35, 0.05);
                border: 1px solid rgba(208, 17, 35, 0.2);
                border-radius: var(--border-radius);
                padding: 15px;
                margin-bottom: 20px;
            }

            .bulk-actions-content {
                text-align: center;
            }

            .action-buttons-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
                gap: 15px;
                margin-top: 20px;
            }

            .action-buttons-grid .btn {
                padding: 12px;
                font-size: 14px;
                justify-content: center;
            }

            @media (max-width: 768px) {
                .stats-row {
                    grid-template-columns: 1fr 1fr;
                    gap: 10px;
                }

                .action-buttons {
                    flex-direction: column;
                    gap: 3px;
                    align-items: stretch;
                }

                .action-buttons .btn {
                    padding: 4px 8px;
                    font-size: 11px;
                }

                .amount-info,
                .payment-info {
                    font-size: 12px;
                }

                .large-modal {
                    max-width: 95%;
                    margin: 10px;
                }

                .action-buttons-grid {
                    grid-template-columns: 1fr;
                    gap: 10px;
                }

                .dropdown-menu {
                    position: fixed;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    min-width: 200px;
                }
            }

            @keyframes pulse {
                0% {
                    opacity: 1;
                }

                50% {
                    opacity: 0.5;
                }

                100% {
                    opacity: 1;
                }
            }
        </style>

        <script>
            setTimeout(() => {
                    flatpickr(".filterDate", {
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
                    });
                }, 200);
                $('.filterDate').on('input', function() {
                let val = $(this).val().replace(/\D/g, '');
                if (val.length >= 2) val = val.substring(0,2) + '/' + val.substring(2);
                if (val.length >= 5) val = val.substring(0,5) + '/' + val.substring(5,9);
                $(this).val(val);
            });
            let prestazioniCount = 1;
            let selectedInvoices = [];

            // Filtri
            // document.getElementById('searchInput').addEventListener('input', function() {
            //     const searchTerm = this.value.toLowerCase();
            //     const rows = document.querySelectorAll('#fattureTable tbody tr');

            //     rows.forEach(row => {
            //         const text = row.textContent.toLowerCase();
            //         if (text.includes(searchTerm)) {
            //             row.style.display = '';
            //         } else {
            //             row.style.display = 'none';
            //         }
            //     });
            // });



            // Filtro per data



            // Gestione selezione multiple
            function toggleSelectAll() {
                const selectAll = document.getElementById('selectAll');
                const checkboxes = document.querySelectorAll('.invoice-checkbox');

                checkboxes.forEach(checkbox => {
                    checkbox.checked = selectAll.checked;
                });

                updateSelectedInvoices();
            }

            function updateSelectedInvoices() {
                const checkboxes = document.querySelectorAll('.invoice-checkbox:checked');
                selectedInvoices = Array.from(checkboxes).map(cb => parseInt(cb.value));

                // Aggiorna contatore nel modal
                const countElement = document.getElementById('selectedCount');
                if (countElement) {
                    countElement.textContent = selectedInvoices.length;
                }
            }

            // Aggiungi event listener ai checkbox
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('invoice-checkbox')) {
                    updateSelectedInvoices();
                }
            });

            // Funzioni azioni fatture
            function viewInvoice(id) {
                // alert(`Visualizzazione fattura ID: ${id} (simulazione)`);
            }

            function downloadInvoicePDF(id) {
                // alert(`Download PDF fattura ID: ${id} (simulazione)`);
            }

            function printInvoice(id) {
                // alert(`Stampa fattura ID: ${id} (simulazione)`);
            }

            function editInvoice(id) {
                // alert(`Modifica fattura ID: ${id} (simulazione)`);
            }

            function sendInvoice(id) {
                // if (confirm('Vuoi inviare questa fattura via email al paziente?')) {
                //     // alert('Fattura inviata via email (simulazione)');
                // }
            }

            function sendReminder(id) {
                // if (confirm('Vuoi inviare un sollecito di pagamento al paziente?')) {
                //     // alert('Sollecito inviato (simulazione)');
                // }
            }

            function duplicateInvoice(id) {
                // if (confirm('Vuoi creare una copia di questa fattura?')) {
                //     // alert('Fattura duplicata (simulazione)');
                //     location.reload();
                // }
            }

            function createCreditNote(id) {
                // if (confirm('Vuoi creare una nota di credito per questa fattura?')) {
                //     // alert('Nota di credito creata (simulazione)');
                //     location.reload();
                // }
            }

            function deleteInvoice(id) {
                // if (confirm('Sei sicuro di voler eliminare questa bozza di fattura?')) {
                //     // alert('Fattura eliminata (simulazione)');
                //     location.reload();
                // }
            }

            function markAsPaid(id) {
                document.getElementById('invoiceIdPayment').value = id;

                // Simula caricamento dati fattura
                const summaryContent = `
        <h5>Fattura: FATT-2025-002</h5>
        <div class="summary-details">
            <div class="detail-row">
                <span>Paziente:</span>
                <span>Laura Verdi</span>
            </div>
            <div class="detail-row">
                <span>Importo da incassare:</span>
                <span><strong>€347.70</strong></span>
            </div>
        </div>
    `;

                document.getElementById('paymentSummary').innerHTML = summaryContent;
                document.getElementById('dataPagamento').value = new Date().toISOString().split('T')[0];
                document.getElementById('importoPagato').value = '347.70';

                showModal('paymentModal');
            }
            // $(document).ready(function() {
            //     invoiceFilters();
            //     $(document).on('input change',
            //         '#searchInput, #filterDateFrom, #filterDateTo, #filterType, #filterStatus',
            //         function() {
            //             invoiceFilters();
            //         });

            // });
            let debounceTimeout = null;
            $(document).ready(function() {
                invoiceFilters(); // Initial load

                $(document).on('input', '#searchInput', function() {
                    clearTimeout(debounceTimeout);
                    debounceTimeout = setTimeout(() => {
                        invoiceFilters();
                        console.log("on input debounce");
                    }, 300);
                });

                $(document).on('change', '#filterDateFrom, #filterDateTo, #filterType, #filterStatus', function() {
                    invoiceFilters();
                    console.log("on change filterAge");
                });
            });


            function exportInvoices() {
                const searchTerm = $('#searchInput').val().toLowerCase().trim();
                const filterDateFrom = $('#filterDateFrom').val() || '';
                const filterDateTo = $('#filterDateTo').val() || '';
                const filterStatus = $('#filterStatus').val() || 'all';
                const documentType = $('#filterType').val() || 'all';

                const exportUrl = new URL("{{ route('export-invoice') }}", window.location.origin);

                exportUrl.searchParams.append('searchTerm', searchTerm);
                exportUrl.searchParams.append('filterDateFrom', filterDateFrom);
                exportUrl.searchParams.append('filterDateTo', filterDateTo);
                exportUrl.searchParams.append('filterStatus', filterStatus);
                exportUrl.searchParams.append('filterType', documentType);

                // Redirect to URL to download the file
                window.location.href = exportUrl.toString();
            }


            function invoiceFilters(page = 1) {
                const searchTerm = $('#searchInput').val().toLowerCase().trim();
                const filterDateFrom = $('#filterDateFrom').val() || null;
                const filterDateTo = $('#filterDateTo').val() || null;
                const filterStatus = $('#filterStatus').val() || 'all';
                const documentType = $('#filterType').val() || 'all';


                $.ajax({
                    url: "{{ route('invoices.filters') }}",
                    method: 'GET',
                    data: {
                        searchTerm,
                        filterDateFrom,
                        filterDateTo,
                        filterStatus,
                        page,
                        documentType,
                        _token: '{{ csrf_token() }}'
                    },
                    beforeSend: function() {
                        // Optional: fade out table for smooth transition
                        $('.card-body').fadeTo(200, 0.5);

                        // Add a loader (Bootstrap spinner or custom)
                        $('.card-body').html(`
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Caricamento in corso...</p>
                </div>
            `);
                    },
                    success: function(response) {
                        // Smooth transition
                        $('.card-body').fadeTo(200, 0, function() {
                            $(this).html(response.view || '<p class="text-center">No invoices found.</p>')
                                .fadeTo(200, 1);
                        });
                    },
                    error: function(xhr) {
                        console.error('Errore durante il filtraggio:', xhr);
                        $('.card-body').html(
                            '<p class="text-center text-danger">Errore nel caricamento dei dati.</p>');
                    }
                });
            }

            let selectedExamId = null;
            let deleteUrl = null;
            $('.close-exam-modal').on('click', function() {
                $('#deleteExamModal').modal('hide');
            });

            $(document).on('click', '.delete-exam-btn', function() {
                selectedExamId = $(this).data('id');
                deleteUrl = $(this).data('url');

                $('#deleteExamModal').modal('show');
            });
            $('#confirmDeleteBtn').on('click', function() {
                if (!deleteUrl) return;

                $.ajax({
                    url: deleteUrl,
                    type: 'DELETE',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        $('#deleteExamModal').modal('hide');
                        toastr.options = {
                            "closeButton": true,
                            "progressBar": true,
                            "timeOut": 2000
                        };
                        toastr.success('Il record è stato eliminato con successo.');

                        invoiceFilters();
                    },
                    error: function(xhr) {
                        $('#deleteExamModal').modal('hide');
                        toastr.options = {
                            "closeButton": true,
                            "progressBar": true,
                            "timeOut": 2000
                        };
                        toastr.error('Si è verificato un errore durante l\'eliminazione.');

                    }
                });
            });


            function confirmPayment() {
                const form = document.getElementById('paymentForm');
                const formData = new FormData(form);

                if (!formData.get('data_pagamento') || !formData.get('metodo_pagamento') || !formData.get('importo_pagato')) {
                    // alert('Compila tutti i campi obbligatori');
                    return;
                }

                const data = Object.fromEntries(formData);
                console.log('Dati pagamento:', data);

                // alert('Pagamento registrato con successo (simulazione)');
                closeModal('paymentModal');
                location.reload();
            }

            // Gestione dropdown
            function toggleDropdown(id) {
                const dropdown = document.getElementById(`dropdown-${id}`);
                const allDropdowns = document.querySelectorAll('.dropdown-menu');

                // Chiudi tutti gli altri dropdown
                allDropdowns.forEach(dd => {
                    if (dd !== dropdown) {
                        dd.classList.remove('show');
                    }
                });

                dropdown.classList.toggle('show');
            }

            // Chiudi dropdown cliccando fuori
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.dropdown')) {
                    document.querySelectorAll('.dropdown-menu').forEach(dd => {
                        dd.classList.remove('show');
                    });
                }
            });

            // Modal nuova fattura
            function showNewInvoiceModal() {
                // Reset form
                document.getElementById('newInvoiceForm').reset();
                prestazioniCount = 1;

                // Imposta data scadenza a 30 giorni da oggi
                const today = new Date();
                const scadenza = new Date(today.getTime() + (30 * 24 * 60 * 60 * 1000));
                document.getElementById('dataScadenza').value = scadenza.toISOString().split('T')[0];

                calculateTotals();
                showModal('newInvoiceModal');
            }

            function addPrestazione() {
                const container = document.getElementById('prestazioniContainer');
                const newRow = document.createElement('div');
                newRow.className = 'prestazione-row';
                newRow.innerHTML = `
        <div class="form-row">
            <div class="form-col-2">
                <input type="text" name="prestazioni[${prestazioniCount}][descrizione]" class="form-control" placeholder="Descrizione prestazione *" required>
            </div>
            <div class="form-col-4">
                <input type="number" name="prestazioni[${prestazioniCount}][quantita]" class="form-control" placeholder="Qtà" value="1" min="1" required onchange="calculateTotals()">
            </div>
            <div class="form-col-4">
                <input type="number" name="prestazioni[${prestazioniCount}][prezzo_unitario]" class="form-control" placeholder="Prezzo €" step="0.01" min="0" required onchange="calculateTotals()">
            </div>
            <div class="form-col-auto">
                <button type="button" class="btn btn-danger btn-sm" onclick="removePrestazione(this)">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;

                container.appendChild(newRow);
                prestazioniCount++;
            }

            function removePrestazione(button) {
                button.closest('.prestazione-row').remove();
                calculateTotals();
            }

            function calculateTotals() {
                const quantitaInputs = document.querySelectorAll('input[name*="[quantita]"]');
                const prezzoInputs = document.querySelectorAll('input[name*="[prezzo_unitario]"]');

                let imponibile = 0;

                for (let i = 0; i < quantitaInputs.length; i++) {
                    const quantita = parseFloat(quantitaInputs[i].value) || 0;
                    const prezzo = parseFloat(prezzoInputs[i].value) || 0;
                    imponibile += quantita * prezzo;
                }

                const iva = imponibile * 0.22;
                const totale = imponibile + iva;

                document.getElementById('totalImponibile').textContent = `€${imponibile.toFixed(2)}`;
                document.getElementById('totalIva').textContent = `€${iva.toFixed(2)}`;
                document.getElementById('totalFattura').textContent = `€${totale.toFixed(2)}`;
            }

            // Aggiungi event listener per il calcolo automatico
            document.addEventListener('input', function(e) {
                if (e.target.name && (e.target.name.includes('[quantita]') || e.target.name.includes(
                        '[prezzo_unitario]'))) {
                    calculateTotals();
                }
            });

            function saveAsDraft() {
                const form = document.getElementById('newInvoiceForm');
                const formData = new FormData(form);

                // Validazione base
                if (!formData.get('paziente_id')) {
                    // alert('Seleziona un paziente');
                    return;
                }

                const data = Object.fromEntries(formData);
                console.log('Salvataggio bozza fattura:', data);

                // alert('Fattura salvata come bozza (simulazione)');
                closeModal('newInvoiceModal');
                location.reload();
            }

            function saveAndEmitInvoice() {
                const form = document.getElementById('newInvoiceForm');
                const formData = new FormData(form);

                // Validazione completa
                if (!formData.get('paziente_id')) {
                    // alert('Seleziona un paziente');
                    return;
                }

                // Controlla che ci sia almeno una prestazione
                const descrizioni = document.querySelectorAll('input[name*="[descrizione]"]');
                let hasValidPrestazione = false;

                descrizioni.forEach(input => {
                    if (input.value.trim()) {
                        hasValidPrestazione = true;
                    }
                });

                if (!hasValidPrestazione) {
                    // alert('Inserisci almeno una prestazione');
                    return;
                }

                const data = Object.fromEntries(formData);
                console.log('Emissione fattura:', data);

                // alert('Fattura emessa con successo (simulazione)');
                closeModal('newInvoiceModal');
                location.reload();
            }

            // Azioni multiple
            function showBulkActions() {
                updateSelectedInvoices();

                if (selectedInvoices.length === 0) {
                    // alert('Seleziona almeno una fattura');
                    return;
                }

                showModal('bulkActionsModal');
            }

            function bulkSendInvoices() {
                // if (confirm(`Vuoi inviare ${selectedInvoices.length} fatture selezionate?`)) {
                //     // alert('Fatture inviate (simulazione)');
                //     closeModal('bulkActionsModal');
                // }
            }

            function bulkPrintInvoices() {
                // alert(`Stampa di ${selectedInvoices.length} fatture avviata (simulazione)`);
            }

            function bulkDownloadPDF() {
                // alert(`Download PDF di ${selectedInvoices.length} fatture avviato (simulazione)`);
            }

            function bulkSendReminders() {
                if (confirm(`Vuoi inviare solleciti per ${selectedInvoices.length} fatture selezionate?`)) {
                    // alert('Solleciti inviati (simulazione)');
                    closeModal('bulkActionsModal');
                }
            }

            function bulkExport() {
                // alert(`Esportazione di ${selectedInvoices.length} fatture avviata (simulazione)`);
            }

            function bulkDelete() {
                if (confirm(`Sei sicuro di voler eliminare ${selectedInvoices.length} bozze selezionate?`)) {
                    // alert('Bozze eliminate (simulazione)');
                    closeModal('bulkActionsModal');
                    location.reload();
                }
            }

            // // Altre funzioni
            // function exportInvoices() {
            // alert('Esportazione fatture in Excel (simulazione)');
            // }

            function generateReport() {
                // alert('Generazione report fatturazione (simulazione)');
            }

            function showModal(modalId) {
                document.getElementById(modalId).classList.add('show');
            }

            function closeModal(modalId) {
                document.getElementById(modalId).classList.remove('show');
            }

            // Chiudi modal cliccando fuori
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('modal')) {
                    e.target.classList.remove('show');
                }
            });

            // Inizializzazione
            // document.addEventListener('DOMContentLoaded', function() {
            //     // Imposta data corrente nei filtri
            //     const today = new Date().toISOString().split('T')[0];
            //     const firstDayOfMonth = new Date(new Date().getFullYear(), new Date().getMonth(), 1).toISOString().split('T')[0];

            //     document.getElementById('filterDateFrom').value = firstDayOfMonth;
            //     document.getElementById('filterDateTo').value = today;
            // });
        </script>

    </div>
@endsection
