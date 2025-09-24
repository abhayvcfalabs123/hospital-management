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
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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
        // Simulazione dati (in un'applicazione reale questi verrebbero dal database)
        $pazienti_esistenti = [['id' => 1, 'nome' => 'Mario', 'cognome' => 'Rossi', 'telefono' => '333-1234567', 'email' => 'mario.rossi@email.com'], ['id' => 2, 'nome' => 'Laura', 'cognome' => 'Verdi', 'telefono' => '333-7654321', 'email' => 'laura.verdi@email.com'], ['id' => 3, 'nome' => 'Giuseppe', 'cognome' => 'Neri', 'telefono' => '333-9876543', 'email' => 'giuseppe.neri@email.com'], ['id' => 4, 'nome' => 'Anna', 'cognome' => 'Bianchi', 'telefono' => '333-5555555', 'email' => 'anna.bianchi@email.com']];
        
        $categorie_esami_lab = [
            [
                'id' => 1,
                'nome' => 'Analisi del Sangue',
                'esami' => [
                    ['id' => 1, 'nome' => 'Emocromo Completo', 'costo' => 25.0, 'tempo_elaborazione' => '24 ore', 'preparazione' => 'Digiuno da 12 ore'],
                    ['id' => 2, 'nome' => 'Glicemia', 'costo' => 8.0, 'tempo_elaborazione' => '2 ore', 'preparazione' => 'Digiuno da 8 ore'],
                    ['id' => 3, 'nome' => 'Colesterolo Totale', 'costo' => 12.0, 'tempo_elaborazione' => '24 ore', 'preparazione' => 'Digiuno da 12 ore'],
                    ['id' => 4, 'nome' => 'Transaminasi (ALT/AST)', 'costo' => 20.0, 'tempo_elaborazione' => '24 ore', 'preparazione' => 'Digiuno da 8 ore'],
                    ['id' => 5, 'nome' => 'Creatinina e Azotemia', 'costo' => 15.0, 'tempo_elaborazione' => '24 ore', 'preparazione' => 'Nessuna preparazione particolare'],
                    ['id' => 6, 'nome' => 'HbA1c (Emoglobina Glicata)', 'costo' => 22.0, 'tempo_elaborazione' => '48 ore', 'preparazione' => 'Nessuna preparazione particolare'],
                    ['id' => 7, 'nome' => 'Proteina C Reattiva (PCR)', 'costo' => 18.0, 'tempo_elaborazione' => '24 ore', 'preparazione' => 'Nessuna preparazione particolare'],
                ],
            ],
            [
                'id' => 2,
                'nome' => 'Analisi delle Urine',
                'esami' => [['id' => 8, 'nome' => 'Esame Urine Completo', 'costo' => 20.0, 'tempo_elaborazione' => '4 ore', 'preparazione' => 'Raccolta prima urina del mattino'], ['id' => 9, 'nome' => 'Urinocoltura', 'costo' => 35.0, 'tempo_elaborazione' => '72 ore', 'preparazione' => 'Igiene accurata + raccolta mitto intermedio'], ['id' => 10, 'nome' => 'Microalbuminuria', 'costo' => 25.0, 'tempo_elaborazione' => '24 ore', 'preparazione' => 'Raccolta prima urina del mattino'], ['id' => 11, 'nome' => 'Clearance Creatinina (24h)', 'costo' => 30.0, 'tempo_elaborazione' => '48 ore', 'preparazione' => 'Raccolta urine 24 ore']],
            ],
            [
                'id' => 3,
                'nome' => 'Analisi delle Feci',
                'esami' => [['id' => 12, 'nome' => 'Esame Parassitologico', 'costo' => 35.0, 'tempo_elaborazione' => '48 ore', 'preparazione' => 'Raccogliere campione fresco'], ['id' => 13, 'nome' => 'Coprocoltura', 'costo' => 40.0, 'tempo_elaborazione' => '72 ore', 'preparazione' => 'Raccogliere campione fresco in contenitore sterile'], ['id' => 14, 'nome' => 'Sangue Occulto', 'costo' => 15.0, 'tempo_elaborazione' => '24 ore', 'preparazione' => 'Dieta senza carne 3 giorni prima'], ['id' => 15, 'nome' => 'Calprotectina Fecale', 'costo' => 45.0, 'tempo_elaborazione' => '48 ore', 'preparazione' => 'Raccogliere campione fresco']],
            ],
            [
                'id' => 4,
                'nome' => 'Microbiologia',
                'esami' => [['id' => 16, 'nome' => 'Tampone Faringeo', 'costo' => 25.0, 'tempo_elaborazione' => '48 ore', 'preparazione' => 'Non assumere antibiotici da 48 ore'], ['id' => 17, 'nome' => 'Tampone Vaginale', 'costo' => 30.0, 'tempo_elaborazione' => '48 ore', 'preparazione' => 'Non rapporti 24h prima, no lavande'], ['id' => 18, 'nome' => 'Tampone Uretrale', 'costo' => 35.0, 'tempo_elaborazione' => '48 ore', 'preparazione' => 'Astensione urinaria 2 ore'], ['id' => 19, 'nome' => 'Spermiocoltura', 'costo' => 40.0, 'tempo_elaborazione' => '72 ore', 'preparazione' => 'Astinenza sessuale 3-5 giorni']],
            ],
        ];
        
        $medici_richiedenti = ['Dr. Bianchi', 'Dr.ssa Rossi', 'Dr. Lupoli', 'Dr.ssa Ferrari', 'Medico di Base', 'Altro Specialista'];
        ?>

        {{-- <div class="page-header">
            <h2 class="page-title">Nuovo Esame di Laboratorio</h2>
            <p class="page-subtitle">Prenota un nuovo esame di laboratorio per un paziente</p>
        </div> --}}
        <div class="page-header row align-items-center">
            <div class="col-12 col-md-12 leftcolm">
                <div class="page_header_left">
                    <h2 class="page-title">Nuovo Esame di Laboratorio</h2>
                    <p class="page-subtitle">Prenota un nuovo esame di laboratorio per un paziente</p>
                </div>
            </div>
        </div>

        <form id="newExamForm" class="exam-form">
            <div class="form-sections">
                <!-- Sezione Paziente -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Informazioni Paziente</h4>
                    </div>
                    <div class="card-body">
                        <div class="patient-selection">
                            <div class="form-group">
                                <label class="form-label">Seleziona Paziente</label>
                                <div class="patient-options">
                                    <label class="form-check">
                                        <input type="radio" name="patient_type" value="existing" class="form-check-input"
                                            checked>
                                        <span class="form-check-label">Paziente Esistente</span>
                                    </label>
                                    <label class="form-check">
                                        <input type="radio" name="patient_type" value="new" class="form-check-input">
                                        <span class="form-check-label">Nuovo Paziente</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Selezione paziente esistente -->
                            <div id="existingPatientSection" class="patient-section">
                                <div class="form-group">
                                    <label for="existingPatient" class="form-label">Cerca Paziente</label>
                                    <div class="patient-search">
                                        <input type="text" id="patientSearch" class="form-control"
                                            placeholder="Digita nome, cognome, codice fiscale o telefono...">
                                        <div class="search-results" id="searchResults"></div>
                                    </div>
                                    <input type="hidden" id="selectedPatientId" name="customer_id">
                                </div>

                                <div id="selectedPatientInfo" class="selected-patient" style="display: none;">
                                    <div class="patient-card">
                                        <div class="patient-details">
                                            <h5 id="selectedPatientName"></h5>
                                            <p><i class="fas fa-phone"></i> <span id="selectedPatientPhone"></span></p>
                                            <p><i class="fas fa-envelope"></i> <span id="selectedPatientEmail"></span></p>
                                            <p><i class="fas fa-solid fa-id-card"></i> <span
                                                    id="selectedPatientFiscalCode"></span></p>
                                            <p><i class="fas fa-solid fa-location-dot"></i> <span
                                                    id="selectedPatientAddress"></span></p>
                                        </div>
                                        <button type="button" class="btn btn-outline-primary btn-sm"
                                            onclick="clearPatientSelection()">
                                            <i class="fas fa-times"></i>
                                            Cambia Paziente
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div id="newPatientSection" class="patient-section" style="display: none;">
                                <div class="form-row">
                                    <div class="form-col-2">
                                        <div class="form-group">
                                            <label for="newPatientNome" class="form-label">Nome *</label>
                                            <input type="text" id="newPatientNome" name="new_patient_name"
                                                class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-col-2">
                                        <div class="form-group">
                                            <label for="newPatientCognome" class="form-label">Cognome *</label>
                                            <input type="text" id="newPatientCognome" name="new_patient_surname"
                                                class="form-control">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-col-2">
                                        <div class="form-group">
                                            <label for="newPatientTelefono" class="form-label">Telefono *</label>
                                            <input type="tel" id="newPatientTelefono" name="new_patient_phone"
                                                class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-col-2">
                                        <div class="form-group">
                                            <label for="newPatientEmail" class="form-label">Email</label>
                                            <input type="email" id="newPatientEmail" name="new_patient_email"
                                                class="form-control">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-col-3">
                                        <div class="form-group">
                                            <label for="newPatientDataNascita" class="form-label">Data di Nascita</label>
                                            <input type="text" id="newPatientDataNascita"
                                                name="new_patient_date_of_birth" placeholder="dd/mm/yyyy" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-col-3">
                                        <div class="form-group">
                                            <label for="newPatientDataNascita" class="form-label">Luogo di Nascita</label>
                                            <input type="text" id="newPatientDataNascitadd"  placeholder="dd/mm/yyyy"
                                                name="new_patient_place_of_birth" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-col-3">
                                        <div class="form-group">
                                            <label for="newPatientCodiceFiscale" class="form-label">Codice Fiscale</label>
                                            <input type="text" id="newPatientCodiceFiscale"
                                                name="new_patient_tax_code" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-col-3">
                                        <div class="form-group">
                                            <label for="newPatientSesso" class="form-label">Sesso</label>
                                            <select id="newPatientGender" name="new_patient_gender"
                                                class="form-control form-select">
                                                <option value="">Seleziona</option>
                                                <option value="male">Maschio</option>
                                                <option value="female">Femmina</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-col-3">
                                        <div class="form-group">
                                            <label for="newPatientPostalCode" class="form-label">CAP</label>
                                            <input type="text" id="newPatientPostalCode"
                                                name="new_patient_postal_code" maxlength="5" pattern="[0-9]{5}"
                                                class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-col-3">
                                        <div class="form-group">
                                            <label for="newPatientSesso" class="form-label">Citta</label>
                                            <input type="text" id="newPatientSessa" name="new_patient_city"
                                                class="form-control">
                                        </div>
                                    </div>
                                    <!-- <div class="form-col-3">
                                        <div class="form-group">
                                            <label for="newPatientSesso" class="form-label">Provincia (PZ)</label>
                                            <input type="text" id="newPatientSesso" name="new_patient_province"
                                                maxlength="2" pattern="[A-Z]{2}" class="form-control">
                                        </div>
                                    </div> -->
                                    <div class="form-col-3">
                                        <div class="form-group">
                                            <label for="newPatientSesso" class="form-label">Stato (IT)</label>
                                            <input type="text" id="newPatientSesso" value="IT" name="new_patient_country"
                                                maxlength="2" pattern="[A-Z]{2}" class="form-control">
                                        </div>
                                    </div>

                                </div>

                                <div class="form-group">
                                    <label for="newPatientIndirizzo" class="form-label">Indirizzo</label>
                                    <textarea type="text" id="newPatientIndirizzo" name="new_patient_address"
                                        class="form-control">
                                    </textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sezione Esami -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Selezione Esami</h4>
                    </div>
              <div class="card-body">
                      <div id="examRepeaterItem" class="form-col-2">
                        <div class="row appointment-products repeater-item" data-index="0">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Categoria Esami *</label>
                                    <select name="" class="form-control form-select exam-category-select">
                                        <option value="">Seleziona una o più categorie</option>
                                        @foreach ($examCategories as $examCategory)
                                            <option value="{{ $examCategory->id }}">{{ $examCategory->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group add_form_group">
                                    <label class="form-label">Esami *</label>
                                    <div class="add_button_rows d-flex flex-wrap position-relative">
                                        <div class="inputdiv">
                                            <select name="exams[0][exam_type_id]" onchange="checkMultipleMaterial(this)" class="form-control form-select doctor-select">
                                                {{-- <option value="">Seleziona un esami</option> --}}
                                            </select>
                                        </div>
                                        <div class="btndiv add_btn_colm">
                                            <button type="button" class="btn btn-outline-danger addExamBtn remove-service" title="Aggiungi">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
              </div>
                    {{-- <div class="card-body">
                        <div class="exams-selection">
                            <div class="form-row">
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label for="categoria" class="form-label">Categoria Esami *</label>
                                        <select id="categoria" name="" multiple class="form-control form-select">
                                            @foreach ($examCategories as $examCategory)
                                                <option value="{{ $examCategory->id }}">{{ $examCategory->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Esami Disponibili</label>
                                        <div id="esamiDisponibili" class="esami-container">
                                            <p class="text-muted">Seleziona prima una categoria</p>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- Esami selezionati -->
                            <div id="esamiSelezionati" class="selected-exams" style="display: none;">
                                <h5>Esami Selezionati</h5>
                                <div id="esamiSelezionatiList" class="selected-exams-list">
                                    <!-- Lista dinamica -->
                                </div>
                            </div>
                        </div>
                    </div> --}}
                </div>

                <!-- Sezione Dettagli Prenotazione -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Dettagli Prenotazione</h4>
                    </div>
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-col-2">
                                <div class="form-group">
                                    <label for="dataRichiesta" class="form-label">Data Richiesta *</label>
                                    <input type="text" id="dataRichiesta" name="requested_date" placeholder="dd/mm/yyyy"
                                        class="form-control" value="<?php echo date('d/m/Y'); ?>">
                                </div>
                            </div>
                            <!-- <div class="form-col-2">
                                                                                                                                                        <div class="form-group">
                                                                                                                                                            <label for="dataPrelievo" class="form-label">Data Prelievo Programmata</label>
                                                                                                                                                            <input type="date" id="dataPrelievo" name="scheduled_date" class="form-control"
                                                                                                                                                                min="<?php echo date('Y-m-d'); ?>">
                                                                                                                                                        </div>
                                                                                                                                                    </div> -->
                        </div>

                        <div class="form-row">

                        </div>

                        <div class="form-group">
                            <label for="noteClinica" class="form-label">Note Cliniche</label>
                            <textarea id="noteClinica" name="note" class="form-control" rows="3"
                                placeholder="Eventuali note cliniche per il laboratorio..."></textarea>
                        </div>

                        <div class="form-group">
                            <label for="indicazioniPaziente" class="form-label">Indicazioni per il Paziente</label>
                            <textarea id="indicazioniPaziente" name="instructions" class="form-control" rows="2"
                                placeholder="Istruzioni particolari per la preparazione..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Riepilogo e Costi -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Riepilogo e Costi</h4>
                    </div>
                    <div class="card-body">
                        <div id="costRiepilogo" class="cost-summary" style="display: none;">
                            <div class="summary-table">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Esame</th>
                                            <th>Tempo Elaborazione</th>
                                            <th>Costo</th>
                                        </tr>
                                    </thead>
                                    <tbody id="summaryTableBody">
                                        <!-- Contenuto dinamico -->
                                    </tbody>
                                    <tfoot>
                                        <tr class="total-row">
                                            <th colspan="2">Totale</th>
                                            <th id="totalCost">€0.00</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <div class="preparation-instructions" id="preparationInstructions">
                                <h5>Istruzioni per la Preparazione</h5>
                                <div id="preparationList">
                                    <!-- Lista dinamica -->
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" id="creaFatturaImmediata" name="crea_fattura_immediata"
                                    class="form-check-input">
                                <label for="creaFatturaImmediata" class="form-check-label">Crea Fattura
                                    Immediatamente</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" id="inviaPromemoria" name="invia_promemoria"
                                    class="form-check-input" checked>
                                <label for="inviaPromemoria" class="form-check-label">Invia Promemoria SMS/Email al
                                    Paziente</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Azioni -->
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                        <i class="fas fa-arrow-left"></i>
                        Annulla
                    </button>
                    {{-- <button type="button" class="btn btn-outline-primary" onclick="saveAsDraft()">
                        <i class="fas fa-save"></i>
                        Salva come Bozza
                    </button> --}}
                    <button type="button" class="btn btn-primary " id="examFormBtn">
                        <i class="fas fa-check"></i>
                        Prenota Esami
                    </button>
                </div>
            </div>
        </form>

        <style>
            .form-sections {
                display: flex;
                flex-direction: column;
                gap: 25px;
            }

            .patient-options {
                display: flex;
                gap: 20px;
                margin-bottom: 20px;
            }

            .patient-section {
                transition: var(--transition);
            }

            .patient-search {
                position: relative;
            }

            .search-results {
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: white;
                border: 1px solid var(--border-color);
                border-top: none;
                border-radius: 0 0 var(--border-radius) var(--border-radius);
                max-height: 200px;
                overflow-y: auto;
                z-index: 1000;
                display: none;
            }

            .search-result-item {
                padding: 12px 16px;
                cursor: pointer;
                border-bottom: 1px solid var(--border-color);
                transition: var(--transition);
            }

            .search-result-item:hover {
                background: var(--background-color);
            }

            .search-result-item:last-child {
                border-bottom: none;
            }

            .result-name {
                font-weight: 600;
                margin-bottom: 2px;
            }

            .result-info {
                font-size: 12px;
                color: var(--text-light);
            }

            .selected-patient {
                margin-top: 15px;
            }

            .patient-card {
                background: rgba(208, 17, 35, 0.05);
                border: 2px solid rgba(208, 17, 35, 0.2);
                border-radius: var(--border-radius);
                padding: 20px;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .patient-details h5 {
                margin: 0 0 8px 0;
                color: var(--primary-color);
                font-weight: 600;
            }

            .patient-details p {
                margin: 3px 0;
                font-size: 14px;
                color: var(--text-light);
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .patient-details i {
                width: 16px;
                color: var(--primary-color);
            }

            .esami-container {
                border: 1px solid var(--border-color);
                border-radius: var(--border-radius);
                padding: 15px;
                max-height: 300px;
                overflow-y: auto;
            }

            .exam-item {
                display: flex;
                align-items: flex-start;
                gap: 10px;
                padding: 12px;
                border: 1px solid var(--border-color);
                border-radius: var(--border-radius);
                margin-bottom: 10px;
                transition: var(--transition);
            }

            .exam-item:hover {
                border-color: var(--primary-color);
                background: rgba(208, 17, 35, 0.02);
            }

            .exam-item input[type="checkbox"] {
                margin-top: 2px;
            }

            .exam-details {
                flex: 1;
            }

            .exam-name {
                font-weight: 600;
                color: var(--text-color);
                margin-bottom: 4px;
            }

            .exam-info {
                display: flex;
                gap: 15px;
                font-size: 12px;
                color: var(--text-light);
            }

            .exam-info span {
                display: flex;
                align-items: center;
                gap: 4px;
            }

            .exam-cost {
                font-weight: 600;
                color: var(--success-color);
                font-size: 14px;
            }

            .selected-exams {
                margin-top: 20px;
                padding: 20px;
                background: rgba(40, 167, 69, 0.05);
                border: 1px solid rgba(40, 167, 69, 0.2);
                border-radius: var(--border-radius);
            }

            .selected-exams h5 {
                color: var(--success-color);
                margin-bottom: 15px;
            }

            .selected-exam-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 8px 12px;
                background: white;
                border-radius: var(--border-radius);
                margin-bottom: 8px;
                border: 1px solid rgba(40, 167, 69, 0.2);
            }

            .selected-exam-info {
                display: flex;
                flex-direction: column;
            }

            .selected-exam-name {
                font-weight: 600;
                color: var(--text-color);
            }

            .selected-exam-details {
                font-size: 12px;
                color: var(--text-light);
            }

            .remove-exam-btn {
                background: var(--danger-color);
                color: white;
                border: none;
                width: 24px;
                height: 24px;
                border-radius: 50%;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 12px;
            }

            .cost-summary {
                background: var(--background-color);
                border-radius: var(--border-radius);
                padding: 20px;
                border: 1px solid var(--border-color);
            }

            .summary-table {
                margin-bottom: 20px;
            }

            .total-row {
                background: var(--primary-color);
                color: white;
            }

            .total-row th {
                font-size: 16px;
                font-weight: 600;
            }

            .preparation-instructions {
                background: rgba(255, 193, 7, 0.1);
                border: 1px solid rgba(255, 193, 7, 0.3);
                border-radius: var(--border-radius);
                padding: 15px;
            }

            .preparation-instructions h5 {
                color: #856404;
                margin-bottom: 10px;
            }

            .preparation-item {
                background: white;
                padding: 10px;
                border-radius: var(--border-radius);
                margin-bottom: 8px;
                border-left: 4px solid var(--warning-color);
            }

            .form-actions {
                display: flex;
                justify-content: flex-end;
                gap: 15px;
                padding: 25px;
                background: white;
                border-radius: var(--border-radius);
                box-shadow: var(--shadow);
            }

            @media (max-width: 768px) {
                .patient-options {
                    flex-direction: column;
                    gap: 10px;
                }

                .patient-card {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 15px;
                }

                .exam-info {
                    flex-direction: column;
                    gap: 4px;
                }

                .selected-exam-item {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 8px;
                }

                .form-actions {
                    flex-direction: column;
                }

                .form-actions .btn {
                    width: 100%;
                }
            }
        </style>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var sessoInput = document.getElementById('newPatientSesso');
                if (sessoInput) {
                    sessoInput.addEventListener('input', function() {
                        if (this.value.length > 2) {
                            this.value = this.value.slice(0, 2);
                        }
                    });
                }
                setTimeout(() => {
                    flatpickr("#dataRichiesta", {
                        dateFormat: "d/m/Y",
                        allowInput: true,
                        minDate: "01/01/1900",
                        maxDate: ""
                    });
                }, 200);
                $('#dataRichiesta').on('input', function() {
                let val = $(this).val().replace(/\D/g, '');
                if (val.length >= 2) val = val.substring(0,2) + '/' + val.substring(2);
                if (val.length >= 5) val = val.substring(0,5) + '/' + val.substring(5,9);
                $(this).val(val);
            });
            });
            $('#newPatientDataNascita').on('input', function() {
                            let val = $(this).val().replace(/\D/g, '');
                            if (val.length >= 2) val = val.substring(0,2) + '/' + val.substring(2);
                            if (val.length >= 5) val = val.substring(0,5) + '/' + val.substring(5,9);
                            $(this).val(val);
                        });
                        
            setTimeout(() => {
                                flatpickr("#newPatientDataNascita", {
                                    dateFormat: "d/m/Y",
                                    allowInput: true,
                                    minDate: "01/01/1900",
                                    maxDate: "today"
                                });
                            }, 200);

            // Gestione selezione paziente
            document.querySelectorAll('input[name="patient_type"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    const existingSection = document.getElementById('existingPatientSection');
                    const newSection = document.getElementById('newPatientSection');

                    if (this.value === 'existing') {
                        existingSection.style.display = 'block';
                        newSection.style.display = 'none';
                        clearNewPatientForm();
                    } else {
                        existingSection.style.display = 'none';
                        newSection.style.display = 'block';
                        clearPatientSelection();
                    }
                });
            });


            let esamiSelezionati = [];

            $('#patientSearch').on('input', function() {
                // Mostra i risultati se il campo di ricerca è attivo
                if (this.value.length >= 2) {
                    document.getElementById('searchResults').style.display = 'block';
                }
                $.ajax({
                    url: "{{ route('patient-search') }}",
                    type: 'GET',
                    data: {
                        search_text: this.value
                    },
                    success: function(response) {
                        if (response.success) {
                            displaySearchResults(response.data);
                        } else {
                            $('#searchResults').html(
                                '<div class="search-result-item no-item">Paziente non trovato</div>');
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#searchResults').html(
                            '<div class="search-result-item no-item">Errore nella richiesta</div>');
                    }
                });
            });

            function displaySearchResults(patients) {
                const $resultsContainer = $('#searchResults');

                if (patients.length === 0) {
                    $resultsContainer.html('<div class="search-result-item">Nessun paziente trovato</div>').show();
                    return;
                }

                const html = $.map(patients, function(patient) {
                    const address = patient.customer_address || {};
                    const addressLine1 = address.address_line_1 ?? '';
                    const city = address.city ?? '';
                    const province = address.state ?? '';
                    const country = address.country ?? '';
                    const postalCode = address.zip ?? '';

                    const fullAddress = [addressLine1, city, province, country, postalCode]
                        .filter(part => part.trim() !== '')
                        .join(', ');
                    return `
        <div class="search-result-item" data-id="${patient.id}">
            <div class="result-name">${patient.first_name} ${patient.last_name}</div>
            <div class="result-info">Tel: ${patient.phone1 ?? ''} | Email: ${patient.email_pec ?? 'Non specificata'}</div>
            <div class="result-fiscal">Codice Fiscale: ${patient.fiscal_code ?? 'Non specificata'}</div>
            <div class="result-address">Indirizzo: ${fullAddress || 'Non specificata'}</div>
        </div>
    `;
                }).join('');


                $resultsContainer.html(html).show();
            }
            //             $('#categoria').select2({
            //     placeholder: 'Seleziona una o più categorie',
            //     width: '100%',
            //     theme: 'default' // or use 'bootstrap-5' if using Bootstrap 5
            // });



            $(document).on('click', '.search-result-item', function() {
                if ($(this).hasClass('no-item')) {
                    $('#searchResults').hide();
                    return;
                }
                const $item = $(this);

                const fullName = $item.find('.result-name').text().trim();
                const [nome, ...lastParts] = fullName.split(' ');
                const cognome = lastParts.join(' ');

                const infoText = $item.find('.result-info').text();
                const [telPart, emailPart] = infoText.split('|');

                const telefono = telPart?.replace('Tel: ', '').trim() ?? '';
                const email = emailPart?.replace('Email: ', '').trim() ?? 'Non specificata';

                const fiscalCode = $item.find('.result-fiscal').text().replace('Fiscal Code: ', '').trim();
                const address = $item.find('.result-address').text().replace('Address: ', '').trim();

                const patient = {
                    id: $item.data('id'),
                    nome,
                    cognome,
                    telefono,
                    email,
                    fiscal_code: fiscalCode,
                    address
                };

                // Hide search results and fill in the selected patient's info
                $('#searchResults').hide();
                $('#patientSearch').val('');
                $('#selectedPatientId').val(patient.id);
                $('#selectedPatientName').text(`${patient.nome} ${patient.cognome}`);
                $('#selectedPatientPhone').text(patient.telefono);
                $('#selectedPatientEmail').text(patient.email);
                $('#selectedPatientAddress').text(patient.address);
                $('#selectedPatientFiscalCode').text(patient.fiscal_code);
                $('#selectedPatientInfo').show();
            });




            $('#examFormBtn').on('click', function(e) {
                e.preventDefault();
                let isValid = true;
                $(".error-message").hide();
                let errors = [];

                // Clear previous errors
                document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                document.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

                const patientType = document.querySelector('input[name="patient_type"]:checked').value;



                // If all valid, submit the form
                if (!isValid) {
                    return;
                }



                var $form = $('#newExamForm');
                var data = $form.serialize();
                $form.find('.is-invalid').removeClass('is-invalid');
                $form.find('.invalid-feedback').remove();

                $.ajax({
                    url: "{{ route('exams.store') }}",
                    type: 'POST',
                    data: data,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {

                        if (response.success) {
                            toastr.options = {
                                "closeButton": true,
                                "progressBar": true
                            }
                            toastr.success(response.message);
                            setTimeout(() => {
                                window.location.href = "{{ route('exams.index') }}";
                            }, 200);

                        } else {
                            // Show error message from response
                            toastr.options = {
                                "closeButton": true,
                                "progressBar": true
                            }
                            toastr.error(response.message);
                        }
                    },
                    error: function(xhr) {
                        const message = xhr.responseJSON?.errors;

                        if (xhr.status === 422 && typeof message === 'object') {
                            toastr.options = {
                                "closeButton": true,
                                "progressBar": true
                            }
                            toastr.error("Si prega di compilare i campi obbligatori.");
                            // Handle validation errors from message object
                            $.each(message, function(fieldName, messages) {
                                let $input = $form.find(`[name="${fieldName}"]`);
                                console.log($input);

                                if ($input.length === 0) {
                                    const convertedName = fieldName.replace(/\./g, '_');
                                    $input = $form.find(`[name="${convertedName}"]`);
                                }
                                if (fieldName === 'exam_types') {
                                    const $selects = $form.find('.doctor-select');

                                    $selects.each(function() {
                                        const $select = $(this);

                                        // Add error only if this one is empty
                                        if (!$select.val() || $select.val().length === 0) {
                                            $select.addClass('is-invalid');

                                            const $formGroup = $select.closest(
                                                '.form-group');
                                            // Add message only if not already added
                                            if ($formGroup.find('.invalid-feedback')
                                                .length === 0) {
                                                $formGroup.append(
                                                    $(
                                                        '<div class="invalid-feedback d-block mt-1"></div>')
                                                    .text(messages[0])
                                                );
                                            }
                                        }
                                    });
                                }


                                if ($input.length > 0) {
                                    $input.addClass('is-invalid');
                                    const $error = $('<div class="invalid-feedback"></div>').text(
                                        messages[0]);

                                    if ($input.next('.invalid-feedback').length === 0) {
                                        $input.after($error);
                                    }
                                }

                                if (fieldName === 'customer_id') {
                                    const $visibleField = $('#patientSearch');
                                    $visibleField.addClass('is-invalid');

                                    if ($visibleField.next('.invalid-feedback').length === 0) {
                                        $visibleField.after(
                                            $('<div class="invalid-feedback"></div>').text(
                                                messages[0])
                                        );
                                    }
                                }
                            });
                        } else {
                            toastr.options = {
                                "closeButton": true,
                                "progressBar": true
                            }
                            toastr.error("Internal Server Error");
                        }
                    }
                });
            });

        
          



            function selectPatient(patientId) {
                const patient = pazientiData.find(p => p.id === patientId);
                if (!patient) return;

                document.getElementById('searchResults').style.display = 'none';
                document.getElementById('patientSearch').value = '';

                document.getElementById('selectedPatientId').value = patient.id;
                document.getElementById('selectedPatientName').textContent = `${patient.nome} ${patient.cognome}`;
                document.getElementById('selectedPatientPhone').textContent = patient.telefono;
                document.getElementById('selectedPatientEmail').textContent = patient.email_pec || 'Non specificata';
                document.getElementById('selectedPatientInfo').style.display = 'block';
            }

            function clearPatientSelection() {
                document.getElementById('selectedPatientInfo').style.display = 'none';
                document.getElementById('selectedPatientId').value = '';
                document.getElementById('patientSearch').value = '';
                document.getElementById('searchResults').style.display = 'none';
            }

            function clearNewPatientForm() {
                const newPatientInputs = document.querySelectorAll('#newPatientSection input, #newPatientSection select');
                newPatientInputs.forEach(input => input.value = '');
            }

            // // Gestione categorie ed esami
            // $('#categoria').on('change', function() {
            //     const categoryId = $(this).val();
            //     const esamiContainer = $('#esamiDisponibili');

            //     if (!categoryId) {
            //         esamiContainer.html('<p class="text-muted">Seleziona prima una categoria</p>');
            //         return;
            //     }

            //     esamiContainer.html('<p class="text-muted">Caricamento esami...</p>');

            //     var url = "{{ route('exams.type-by-category') }}";
            //     $.ajax({
            //         url: url, // Adjust this route as needed
            //         type: 'GET',
            //         data: {
            //             category_id: categoryId
            //         },
            //         success: function(response) {
            //             if (response.success && response.data.length > 0) {
            //                 const esami = response.data;
            //                 const html = esami.map(esame => `
    //         <div class="exam-item">
    //             <input type="checkbox" name="exam_type[]" id="esame_${esame.id}" value="${esame.id}" onchange="toggleEsame(${esame.id})">
    //             <div class="exam-details">
    //                 <div class="exam-name">${esame.name}</div>
    //                 <div class="exam-info">
    //                     <span><i class="fas fa-euro-sign"></i> €${parseFloat(esame.price).toFixed(2)}</span>
    //                     <span><i class="fas fa-clock"></i> ${esame.duration_hours} ore</span>
    //                 </div>
    //                 <div class="exam-preparation">
    //                     <small><i class="fas fa-info-circle"></i> ${esame.instructions ?? ''}</small>
    //                 </div>
    //             </div>
    //         </div>
    //     `).join('');
            //                 esamiContainer.html(html);
            //             } else {
            //                 esamiContainer.html(
            //                     '<p class="text-muted">Nessun esame disponibile per questa categoria</p>'
            //                 );
            //             }
            //         },
            //         error: function() {
            //             esamiContainer.html('<p class="text-danger">Errore nel recupero degli esami.</p>');
            //         }
            //     });
            // });

            // function toggleEsame(esameId) {
            //     const checkbox = document.getElementById(`esame_${esameId}`);
            //     const categoriaSelect = document.getElementById('categoria');
            //     const selectedOption = categoriaSelect.options[categoriaSelect.selectedIndex];
            //     const esami = JSON.parse(selectedOption.getAttribute('data-esami') || '[]');
            //     const esame = esami.find(e => e.id === esameId);

            //     if (!esame) return;

            //     if (checkbox.checked) {
            //         // Aggiungi esame
            //         esamiSelezionati.push(esame);
            //     } else {
            //         // Rimuovi esame
            //         esamiSelezionati = esamiSelezionati.filter(e => e.id !== esameId);
            //     }

            //     updateSelectedExams();
            //     updateCostSummary();
            // }

            $('#categoria').select2({
                placeholder: 'Seleziona una o più categorie',
                width: '100%',
                theme: 'default'
            });

            const selectedExamsPerCategory = {}; // { categoryId: [examIds] }
            let currentCategories = [];

            // $('#categoria').on('change', function() {
            //     const selectedCategories = $(this).val() || [];

            //     // Remove exams of unselected categories
            //     const removed = currentCategories.filter(id => !selectedCategories.includes(id));
            //     removed.forEach(categoryId => delete selectedExamsPerCategory[categoryId]);

            //     currentCategories = selectedCategories;

            //     if (selectedCategories.length > 0) {
            //         loadMultipleCategoryExams(selectedCategories);
            //     } else {
            //         $('#esamiDisponibili').html('<p class="text-muted">Seleziona prima una categoria</p>');
            //     }
            // });
       
        

let examUUID = 0;

// -------------------- GENERATE HTML --------------------
function generateExamHTML(uuid) {
    return `
    <div class="row appointment-products repeater-item" data-uuid="${uuid}">
        <div class="col-md-6">
            <div class="form-group">
                <label class="form-label">Categoria Esami *</label>
                <select name="exams[${uuid}][categories][]" 
                        class="form-control form-select exam-category-select" 
                        id="exam_category_${uuid}" multiple>
                    <option value="">Seleziona una o più categorie</option>
                    @foreach ($examCategories as $examCategory)
                        <option value="{{ $examCategory->id }}">{{ $examCategory->title }}</option>
                    @endforeach
                </select>
                <div class="exam-status small mt-1" id="exam_status_${uuid}"></div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group add_form_group">
                <label class="form-label">Esami *</label>
                <div class="add_button_rows d-flex flex-wrap position-relative">
                    <div class="inputdiv">
                        <select name="exams[${uuid}][exam_type]" 
                                class="form-control form-select doctor-select" 
                                id="doctor_${uuid}">
                            <option value="">Seleziona un esami</option>
                        </select>
                    </div>
                    <div class="btndiv add_btn_colm">
                        <button type="button" class="btn btn-outline-danger removeExamBtn" onclick="removeExam(${uuid})" title="Rimuovi">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    `;
}

// -------------------- ADD --------------------
function addExam() {
    const uuid = examUUID++;
    const html = generateExamHTML(uuid);
    const container = $('#examRepeaterItem');

    container.append(html);
    initializeExamSelects(uuid);
}

// -------------------- REMOVE --------------------
function removeExam(uuid) {
    $(`.repeater-item[data-uuid="${uuid}"]`).remove();
}

// -------------------- INIT SELECT2 + EVENTS --------------------
function initializeExamSelects(uuid) {
    const $categorySelect = $(`#exam_category_${uuid}`);
    const $doctorSelect = $(`#doctor_${uuid}`);

    $categorySelect.select2({
        placeholder: "Seleziona una o più categorie",
        allowClear: true,
        width: '100%',
        language: { noResults: () => "Nessun risultato trovato" }
    });

    $doctorSelect.select2({
        placeholder: "Seleziona un esami",
        allowClear: false,
        width: '100%',
        language: { noResults: () => "Nessun risultato trovato" }
    });

    // On change of category -> load exams
    $categorySelect.on('change', function () {
        const selected = $(this).val() || [];
        loadExamsByCategory(uuid, selected);
    });
}

// -------------------- AJAX LOAD --------------------
function loadExamsByCategory(uuid, selectedCategory) {
    const $doctorSelect = $(`#doctor_${uuid}`);
    const $status = $(`#exam_status_${uuid}`);

    if (!selectedCategory || selectedCategory.length === 0) {
        $doctorSelect.html('<option value="">Seleziona un esami</option>').trigger('change');
        $status.text('');
        return;
    }

    $status.removeClass('text-danger').addClass('text-muted').text('Caricamento esami...');
    $doctorSelect.prop('disabled', true).html('<option>Caricamento...</option>');

    $.ajax({
        url: "{{ route('exams.type-by-category') }}",
        type: "GET",
        data: { category_ids: selectedCategory },
        success: function (response) {
            $doctorSelect.prop('disabled', false).empty();
            $status.text('');

            if (response.success && response.data.length > 0) {
                $doctorSelect.append('<option value="">Seleziona un esami</option>');
                response.data.forEach(function (exam) {
                    $doctorSelect.append(
                        $('<option>', { value: exam.id, text: exam.name })
                    );
                });
            } else {
                $doctorSelect.html('<option value="">Nessun esami disponibile</option>');
                $status.addClass('text-danger').text('Nessun esami disponibile.');
            }

            $doctorSelect.trigger('change'); // refresh Select2
        },
        error: function () {
            $doctorSelect.prop('disabled', false)
                .html('<option value="">Errore nel recupero degli esami</option>');
            $status.addClass('text-danger').text('Errore nel recupero degli esami.');
        }
    });
}



            $(document).on('click', '.removeExamBtn', function() {
                const $current = $(this).closest('.repeater-item');
                if ($('#examRepeaterItem .repeater-item').length > 1) {
                    $current.remove();
                }
            });

            $('.doctor-select').select2({
                placeholder: "Seleziona un esami",
                allowClear: false,
                language: {
                    noResults: function() {
                        return "Nessun risultato trovato";
                    }
                }
            });
            $(document).on('change', '.exam-category-select', function () {
                var selectedCategory = $(this).val();
                const wrapper = $(this).closest('.repeater-item');
                const $doctorSelect = wrapper.find('.doctor-select');

                if (!selectedCategory) {
                    $doctorSelect.html('<option value="">Seleziona prima una categoria</option>');
                    return;
                }

                $.ajax({
                    url: "{{ route('exams.type-by-category') }}",
                    type: 'GET',
                    data: {
                        category_ids: selectedCategory
                    },
                    success: function(response) {
                        if (response.success && response.data.length > 0) {
                            $doctorSelect.empty();
                            $doctorSelect.append('<option value="">Seleziona un esami</option>');
                            response.data.forEach(function(exam) {
                                $doctorSelect.append($('<option>', {
                                    value: exam.id,
                                    text: exam.name
                                }));
                            });
                        } else {
                            $doctorSelect.html('<option value="">Nessun esami disponibile</option>');
                        }
                    },
                    error: function() {
                        $doctorSelect.html('<option value="">Errore nel caricamento</option>');
                    }
                });
            });
            let examIndex = 1;         
            $(document).on('click', '.addExamBtn', function () {
                    const index = examIndex++;
                    const $clone = $(`
                        <div class="row appointment-products repeater-item" data-index="${index}">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Categoria Esami *</label>
                                    <select onchange="loadMultipleCategoryExams(this)" name="category_ids" class="form-control form-select exam-category-select" >
                                        <option value="">Seleziona una o più categorie</option>
                                        @foreach ($examCategories as $examCategory)
                                            <option value="{{ $examCategory->id }}">{{ $examCategory->title }}</option>
                                        @endforeach
                                    </select>
                                    <div class="exam-status small mt-1"></div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group add_form_group">
                                    <label class="form-label">Esami *</label>
                                    <div class="add_button_rows d-flex flex-wrap position-relative">
                                        <div class="inputdiv">
                                            <select name="exams[${index}][exam_type_id]"  onchange="checkMultipleMaterial(this)" class="form-control form-select doctor-select">
                                                <option value="">Seleziona un esami</option>
                                            </select>
                                        </div>
                                        <div class="btndiv add_btn_colm">
                                            <button type="button" class="btn btn-outline-danger remove-service removeExamBtn" title="Rimuovi">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `);

                    $('#examRepeaterItem').append($clone);

                    // Init new row selects
                    $clone.find('.exam-category-select').select2({
                        placeholder: "Seleziona una categoria",
                        allowClear: false,
                        width: '100%'
                    });
                    
                    $clone.find('.doctor-select').select2({
                        placeholder: "Seleziona un esami",
                        allowClear: false,
                        width: '100%'
                    });
                });
$('.exam-category-select').select2({
    placeholder: "Seleziona un esami",
    allowClear: false,
    width: '100%'
});
function checkMultipleMaterial(selectElement) {
    
    let examId = $(selectElement).val();
    if (!examId) return;

    var url = "{{ route('get-exam-materials', ['id' => 'EXAM_ID']) }}";
    url = url.replace('EXAM_ID', examId);
    const $row = $(selectElement).closest('.repeater-item');
    const rowIndex = $row.data('index');

    $.ajax({
        url: url,
        method: 'GET',
        success: function(result) {
            let $parentDiv = $(selectElement).closest('.col-md-6');

            // Remove any previously added material-section next to this select
            $parentDiv.siblings('.material-section[data-exam="'+examId+'"]').remove();

            if (!result.success || result.count === 0) {
                // Case: no materials → do nothing
                return;
            }

            if (result.count === 1) {
                // Case: one material → hidden input inside parent
                let material = result.data[0];
                let hiddenInput = `
                    <input type="hidden" 
                           name="exams[${rowIndex}][material_id]" 
                           value="${material.id}" 
                           class="material-section" 
                           data-exam="${examId}">
                `;
                $parentDiv.append(hiddenInput);
            } else {
                // Case: multiple materials → radio group
                let radiosHtml = result.data.map((material, matIndex) => {
                        return `
                            <div class="form-check">
                                <input class="form-check-input" type="radio" 
                                    name="exams[${rowIndex}][material_id]" 
                                    value="${material.id}" 
                                    id="material_${examId}_${matIndex}" 
                                    ${matIndex === 0 ? 'checked' : ''}>
                                <label class="form-check-label" for="material_${examId}_${matIndex}">
                                    ${material.material_title ?? material.name}
                                </label>
                            </div>
                        `;
                    }).join('');


                let wrapper = `
                    <div class="col-md-6 material-section" data-exam="${examId}">
                        <div class="form-group">
                            <label class="form-label">Seleziona Materiale *</label>
                            ${radiosHtml}
                        </div>
                    </div>
                `;
                // Insert right after the select’s column
                $parentDiv.after(wrapper);
            }
        },
        error: function(xhr, status, error) {
            console.error("Error fetching materials:", error);
        }
    });
}

function loadMultipleCategoryExams(categorySelectEl) {
    const $categorySelect = $(categorySelectEl);
    const categoryIds = $categorySelect.val();
    const $wrapper = $categorySelect.closest('.repeater-item'); // <-- row wrapper
    const $doctorSelect = $wrapper.find('.doctor-select');
    const $status = $wrapper.find('.exam-status');

    $status.removeClass('text-danger').addClass('text-muted').text('Caricamento esami...');
    $doctorSelect.prop('disabled', true).html('<option>Caricamento...</option>').trigger('change');

    $.ajax({
        url: "{{ route('exams.type-by-category') }}",
        type: "GET",
        data: { category_ids: categoryIds },
        success: function (response) {
            $doctorSelect.prop('disabled', false).empty();
            $status.text('');

            if (response.success && response.data.length > 0) {
                $doctorSelect.append('<option value="">Seleziona un esami</option>');
                response.data.forEach(function (exam) {
                    $doctorSelect.append(
                        $('<option>', { value: exam.id, text: exam.name })
                    );
                });
            } else {
                $doctorSelect.html('<option value="">Nessun esami disponibile</option>');
                $status.addClass('text-danger').text('Nessun esami disponibile.');
            }

            $doctorSelect.trigger('change'); // refresh Select2
        },
        error: function () {
            $doctorSelect.prop('disabled', false)
                .html('<option value="">Errore nel recupero degli esami</option>')
                .trigger('change');
            $status.addClass('text-danger').text('Errore nel recupero degli esami.');
        }
    });
}

            // function groupExamsByCategory(exams) {
            //     const grouped = {};
            //     exams.forEach(exam => {
            //         const categoryId = exam.category_id;
            //         if (!grouped[categoryId]) {
            //             grouped[categoryId] = [];
            //         }
            //         grouped[categoryId].push(exam);
            //     });
            //     return grouped;
            // }

            function toggleEsame(examId, categoryId) {
                if (!selectedExamsPerCategory[categoryId]) {
                    selectedExamsPerCategory[categoryId] = [];
                }

                const examList = selectedExamsPerCategory[categoryId];
                const checkbox = $(`#esame_${examId}`);

                if (checkbox.is(':checked')) {
                    if (!examList.includes(String(examId))) {
                        examList.push(String(examId));
                    }
                } else {
                    const index = examList.indexOf(String(examId));
                    if (index !== -1) {
                        examList.splice(index, 1);
                    }
                }
            }


            // You may also update your backend controller to support category_ids[] instead of category_id
            // and return the correct exam data with category_title per exam from relation


            function updateCostSummary() {
                const container = document.getElementById('costRiepilogo');

                if (esamiSelezionati.length === 0) {
                    container.style.display = 'none';
                    return;
                }

                container.style.display = 'block';

                // Aggiorna tabella costi
                const tbody = document.getElementById('summaryTableBody');
                const html = esamiSelezionati.map(esame => `
        <tr>
            <td>${esame.nome}</td>
            <td>${esame.tempo_elaborazione}</td>
            <td>€${esame.costo.toFixed(2)}</td>
        </tr>
    `).join('');
                tbody.innerHTML = html;

                // Calcola totale
                const totale = esamiSelezionati.reduce((sum, esame) => sum + esame.costo, 0);
                document.getElementById('totalCost').textContent = `€${totale.toFixed(2)}`;

                // Aggiorna istruzioni preparazione
                updatePreparationInstructions();
            }

            function updatePreparationInstructions() {
                const container = document.getElementById('preparationList');
                const preparazioni = [...new Set(esamiSelezionati.map(e => e.preparazione))];

                const html = preparazioni.map(prep => `
        <div class="preparation-item">
            <i class="fas fa-exclamation-triangle"></i>
            ${prep}
        </div>
    `).join('');

                container.innerHTML = html;
            }

            // Nascondi risultati ricerca quando si clicca fuori
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.patient-search')) {
                    document.getElementById('searchResults').style.display = 'none';
                }
            });

            // Gestione form submission
            // document.getElementById('newExamForm').addEventListener('submit', function(e) {
            //     e.preventDefault();

            //     if (!validateExamForm()) {
            //         return;
            //     }

            //     const formData = new FormData(this);
            //     const data = Object.fromEntries(formData);

            //     // Aggiungi esami selezionati
            //     data.esami_selezionati = esamiSelezionati;

            //     console.log('Dati esame:', data);
            //     alert('Esami prenotati con successo! (simulazione)');

            //     window.location.href = 'index.php?page=esami';
            // });

            // function validateExamForm() {
            //     const patientType = document.querySelector('input[name="patient_type"]:checked').value;

            //     if (patientType === 'existing') {
            //         if (!document.getElementById('selectedPatientId').value) {
            //             alert('Seleziona un paziente esistente');
            //             return false;
            //         }
            //     } else {
            //         const requiredFields = ['newPatientNome', 'newPatientCognome', 'newPatientTelefono'];
            //         for (let fieldId of requiredFields) {
            //             if (!document.getElementById(fieldId).value.trim()) {
            //                 alert('Compila tutti i campi obbligatori del nuovo paziente');
            //                 document.getElementById(fieldId).focus();
            //                 return false;
            //             }
            //         }
            //     }

            //     if (esamiSelezionati.length === 0) {
            //         alert('Seleziona almeno un esame');
            //         return false;
            //     }

            //     const requiredFields = ['dataRichiesta', 'medicoRichiedente'];
            //     for (let fieldId of requiredFields) {
            //         if (!document.getElementById(fieldId).value) {
            //             alert('Compila tutti i campi obbligatori');
            //             document.getElementById(fieldId).focus();
            //             return false;
            //         }
            //     }

            //     return true;
            // }

            document.querySelectorAll('input[name="patient_type"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    const existingSection = document.getElementById('existingPatientSection');
                    const newSection = document.getElementById('newPatientSection');

                    if (this.value === 'existing') {
                        existingSection.style.display = 'block';
                        newSection.style.display = 'none';
                        clearNewPatientForm();
                    } else {
                        existingSection.style.display = 'none';
                        newSection.style.display = 'block';
                        clearPatientSelection();
                    }
                });
            });

            function saveAsDraft() {
                alert('Esami salvati come bozza (simulazione)');
            }

            // Imposta data minima a oggi
            // document.getElementById('dataRichiesta').min = new Date().toISOString().split('T')[0];
            // document.getElementById('dataPrelievo').min = new Date().toISOString().split('T')[0];
      

        </script>
    </div>
@endsection
