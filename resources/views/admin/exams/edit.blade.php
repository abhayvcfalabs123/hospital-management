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
                @method('PUT')
                <!-- Sezione Paziente -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Informazioni Paziente</h4>
                    </div>
                    <div class="card-body">
                        <div class="patient-selection">
                            <div id="selectedPatientInfo" class="selected-patient" style="">
                                <div class="patient-card">
                                    <input type="hidden" name="customer_id" value="{{ $exam->customer->id }}">
                                    <div class="patient-details">
                                        <h5 id="selectedPatientName">{{ $exam->customer->first_name }}
                                            {{ $exam->customer->last_name }}</h5>
                                        <p><i class="fas fa-phone"></i> <span
                                                id="selectedPatientPhone">{{ $exam->customer->phone1 }}</span></p>
                                        <p><i class="fas fa-envelope"></i> <span
                                                id="selectedPatientEmail">{{ $exam->customer->email_pec }}</span></p>
                                        <p><i class="fas fa-solid fa-id-card"></i> <span
                                                id="selectedPatientFiscalCode">{{ $exam->customer->fiscal_code ?? 'Non specificata' }}</span>
                                        </p>
                                        <p><i class="fas fa-solid fa-location-dot"></i> <span
                                                id="selectedPatientAddress">{{ $exam->customer->customerAddress ? $exam->customer->customerAddress->address_line_1 . ' ' . $exam->customer->customerAddress->city : 'Non specificata' }}
                                            </span></p>
                                    </div>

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
                            @foreach ($examTypes as $index => $newExam)
                                <div class="row appointment-products repeater-item">
                                    {{-- Categoria Esami --}}
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Categoria Esami *</label>
                                            <select name="exam_categories[]"
                                                class="form-control form-select exam-category-select">
                                                <option value="">Seleziona una o più categorie</option>
                                                @foreach ($examCategories as $examCategory)
                                                    <option value="{{ $examCategory->id }}"
                                                        {{ $newExam->examCategory->id == $examCategory->id ? 'selected' : '' }}>
                                                        {{ $examCategory->title }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    {{-- Esami --}}
                                    <div class="col-md-6">
                                        <div class="form-group add_form_group">
                                            <label class="form-label">Esami *</label>
                                            <div class="add_button_rows d-flex flex-wrap position-relative">
                                                <div class="inputdiv">
                                                    <select name="exam_types[]"
                                                        class="form-control form-select doctor-select">
                                                        @php
                                                            $categoryId = $newExam->examCategory->id;
                                                            $examTypeOptions = $examTypes->filter(function ($type) use (
                                                                $categoryId,
                                                            ) {
                                                                return $type->examCategory->id == $categoryId;
                                                            });
                                                        @endphp

                                                        @foreach ($examTypeOptions as $type)
                                                            <option value="{{ $type->id }}"
                                                                {{ $type->id == $newExam->id ? 'selected' : '' }}>
                                                                {{ $type->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="btndiv add_btn_colm">
                                                    <button type="button"
                                                        class="btn btn-outline-danger remove-service {{ $loop->first ? 'addExamBtn' : 'removeExamBtn' }}"
                                                        title="{{ $loop->first ? 'Aggiungi' : 'Rimuovi' }}">
                                                        <i class="fas fa-{{ $loop->first ? 'plus' : 'minus' }}"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                    </div>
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
                                    <input type="text" id="dataRichiesta"  placeholder="dd/mm/yyyy" name="requested_date"
                                        class="form-control" value="{{ $exam->requested_date }}">
                                </div>
                            </div>
                            <div class="form-col-2">
                                <div class="form-group">
                                    <label for="status" class="form-label">Stata</label>
                                    <select id="status" name="status" class="form-control form-select">
                                        <option @selected($exam->status == 'ready') value="ready">Pronoto</option>
                                        <option @selected($exam->status == 'in_progress') value="in_progress">In Elaborazione</option>
                                        <option @selected($exam->status == 'delivered') value="delivered">Consegneto</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="noteClinica" class="form-label">Note Cliniche</label>
                            <textarea id="noteClinica" name="note" class="form-control" rows="3"
                                placeholder="Eventuali note cliniche per il laboratorio...">{{ $exam->note }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="indicazioniPaziente" class="form-label">Indicazioni per il Paziente</label>
                            <textarea id="indicazioniPaziente" name="instructions" class="form-control" rows="2"
                                placeholder="Istruzioni particolari per la preparazione...">{{ $exam->instructions }}</textarea>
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
                                    class="form-check-input" @if ($exam->is_instant_invoice) checked @endif>
                                <label for="creaFatturaImmediata" class="form-check-label">Crea Fattura
                                    Immediatamente</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" id="inviaPromemoria" name="invia_promemoria"
                                    class="form-check-input" @if ($exam->send_reminder) checked @endif>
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
                    <button type="button" class="btn btn-primary " id="updateExamFormBTn">
                        <i class="fas fa-check"></i>
                        Aggiorna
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
            setTimeout(() => {
                    flatpickr("#dataRichiesta", {
                        dateFormat: "d/m/Y",
                        allowInput: true,
                        minDate: "01/01/1900",
                        // maxDate: "today"
                    });
                }, 200);
                $('#dataRichiesta').on('input', function() {
                let val = $(this).val().replace(/\D/g, '');
                if (val.length >= 2) val = val.substring(0,2) + '/' + val.substring(2);
                if (val.length >= 5) val = val.substring(0,5) + '/' + val.substring(5,9);
                $(this).val(val);
            });
            const selectedExamsPerCategory = {};
            let currentCategories = [];
            $(document).on('change', '.exam-category-select', function() {
                var selectedCategory = $(this).val();
                const wrapper = $(this).closest('.repeater-item');
                const $doctorSelect = wrapper.find('.doctor-select');
                const esamiContainer = wrapper.find('#esamiDisponibili');
                esamiContainer.html('<p class="text-muted">Caricamento esami...</p>');

                $.ajax({
                    url: "{{ route('exams.type-by-category') }}",
                    type: 'GET',
                    data: {
                        category_ids: selectedCategory
                    },
                    success: function(response) {
                        esamiContainer.html(''); // Clear loader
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
                        esamiContainer.html('<p class="text-danger">Errore nel recupero degli esami.</p>');
                    }
                });
            });

            $(document).on('click', '.addExamBtn', function() {
                const $current = $(this).closest('.repeater-item');
                const $clone = $current.clone();

                // Get the select in the clone
                const $clonedDoctorSelect = $clone.find('.doctor-select');
                const $examCategorySelect = $clone.find('.exam-category-select');


                // Clean old select2 UI if cloned from an initialized one
                $clonedDoctorSelect.next('.select2').remove(); // remove select2 UI
                $clonedDoctorSelect.removeClass('select2-hidden-accessible'); // remove select2 tracking class
                $clonedDoctorSelect.removeAttr('data-select2-id').removeAttr('aria-hidden'); // optional cleanup

                // Reset options in the cloned select
                $clonedDoctorSelect
                    .empty()
                    .append('<option value="">Seleziona un esami</option>');

                $examCategorySelect.val('');

                $clone.find('.text-danger, .text-muted,.invalid-feedback').remove();

                const $btn = $clone.find('.addExamBtn');
                $btn.removeClass('addExamBtn')
                    .addClass('removeExamBtn')
                    .attr('id', 'removeBtn')
                    .attr('title', 'Rimuovi')
                    .html('<i class="fas fa-minus"></i>');

                $('#examRepeaterItem').append($clone);

                // ✅ Safely re-init Select2 on new clone
                $clonedDoctorSelect.select2({
                    placeholder: "Seleziona un esami",
                    allowClear: false,
                    language: {
                        noResults: function() {
                            return "Nessun risultato trovato";
                        }
                    }
                });
            });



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

            function loadMultipleCategoryExams(categoryIds) {
                const esamiContainer = $('#esamiDisponibili');
                esamiContainer.html('<p class="text-muted">Caricamento esami...</p>');

                $.ajax({
                    url: "{{ route('exams.type-by-category') }}",
                    type: 'GET',
                    data: {
                        category_ids: categoryIds
                    },
                    success: function(response) {
                        if (response.success && response.data.length > 0) {
                            const grouped = groupExamsByCategory(response.data);
                            let html = '';

                            for (const categoryId in grouped) {
                                const exams = grouped[categoryId];

                                const selected = selectedExamsPerCategory[categoryId] || [];


                                html += exams.map(exam => {
                                    const isChecked = selected.includes(String(exam.id)) ? 'checked' : '';
                                    return `
                                    <div class="exam-item border rounded p-2 mb-2 position-relative">
                                        <input type="checkbox" name="exam_types[]" id="esame_${exam.id}"
                                            value="${exam.id}" ${isChecked}
                                            onchange="toggleEsame(${exam.id}, '${categoryId}')">
                                        <div class="exam-details ms-2">
                                            <div class="exam-name fw-bold">${exam.name}</div>
                                            <span class="badge bg-primary position-absolute top-0 end-0 m-2">
                                                ${exam.category_title}
                                            </span>
                                            <div class="exam-info text-muted">
                                                <span><i class="fas fa-euro-sign"></i> €${parseFloat(exam.price).toFixed(2)}</span>
                                                <span class="ms-3"><i class="fas fa-clock"></i> ${exam.duration_hours} ore</span>
                                            </div>
                                            <div class="exam-preparation small mt-1">
                                                <i class="fas fa-info-circle"></i> ${exam.instructions ?? ''}
                                            </div>
                                        </div>
                                    </div>`;
                                }).join('');
                            }

                            esamiContainer.html(html);
                        } else {
                            esamiContainer.html(
                                '<p class="text-muted">Nessun esame disponibile per le categorie selezionate</p>'
                            );
                        }
                    },
                    error: function() {
                        esamiContainer.html('<p class="text-danger">Errore nel recupero degli esami.</p>');
                    }
                });
            }

            function groupExamsByCategory(exams) {
                const grouped = {};
                exams.forEach(exam => {
                    const categoryId = exam.category_id;
                    if (!grouped[categoryId]) {
                        grouped[categoryId] = [];
                    }
                    grouped[categoryId].push(exam);
                });
                return grouped;
            }

            function toggleEsame(examId, categoryId) {
                const catId = String(categoryId);
                if (!selectedExamsPerCategory[catId]) {
                    selectedExamsPerCategory[catId] = [];
                }

                const checkbox = document.getElementById(`esame_${examId}`);
                if (checkbox.checked) {
                    if (!selectedExamsPerCategory[catId].includes(String(examId))) {
                        selectedExamsPerCategory[catId].push(String(examId));
                    }
                } else {
                    selectedExamsPerCategory[catId] = selectedExamsPerCategory[catId].filter(id => id !== String(examId));
                }
            }
        </script>

        <script>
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

            // Dati pazienti
            const pazientiData = <?php echo json_encode($pazienti_esistenti); ?>;
            let esamiSelezionati = [];






            // $('#updateExamFormBTn').on('click', function(e) {
            //     e.preventDefault();
            //     let isValid = true;
            //     $(".error-message").hide();
            //     let errors = [];

            //     // Clear previous errors
            //     document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            //     document.querySelectorAll('.invalid-feedback').forEach(el => el.remove());



            //     // Validate exam category
            //     const categoria = document.getElementById('categoria');
            //     if (!categoria.value) {
            //         isValid = false;
            //         showError('categoria', 'Seleziona una categoria');
            //     }

            //     // Validate at least one exam is selected
            //     const selectedExams = document.querySelectorAll('#esamiDisponibili input[type="checkbox"]:checked');
            //     if (selectedExams.length === 0) {
            //         isValid = false;
            //         showGeneralError('esamiDisponibili', 'Seleziona almeno un esame');
            //     }





            //     // If all valid, submit the form
            //     if (!isValid) {
            //         return;
            //     }

            //     // Helper: show field-specific error
            //     function showError(id, message) {
            //         const input = document.getElementById(id);
            //         input.classList.add('is-invalid');
            //         const errorDiv = document.createElement('div');
            //         errorDiv.className = 'invalid-feedback';
            //         errorDiv.innerText = message;
            //         input.parentNode.appendChild(errorDiv);
            //     }

            //     // Helper: show general error (for checkboxes etc.)
            //     function showGeneralError(containerId, message) {
            //         const container = document.getElementById(containerId);
            //         const errorDiv = document.createElement('div');
            //         errorDiv.className = 'text-danger mt-2 error-message';
            //         errorDiv.innerText = message;
            //         container.appendChild(errorDiv);
            //     }



            //     var $form = $('#newExamForm');
            //     var data = $form.serialize();

            //     // Clear previous validation errors
            //     $form.find('.is-invalid').removeClass('is-invalid');
            //     $form.find('.invalid-feedback').remove();

            //     $.ajax({
            //         url: "{{ route('exams.update', $exam->id) }}",
            //         type: 'PUT',
            //         data: data,
            //         headers: {
            //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            //         },
            //         success: function(response) {

            //             if (response.success) {
            //                 toastr.options = {
            //                     "closeButton": true,
            //                     "progressBar": true
            //                 }
            //                 toastr.success(response.message);
            //                 window.location.href = "{{ route('exams.index') }}";
            //             } else {
            //                 // Show error message from response
            //                 toastr.options = {
            //                     "closeButton": true,
            //                     "progressBar": true
            //                 }
            //                 toastr.error(response.message);
            //             }
            //         },
            //         error: function(xhr) {
            //             const message = xhr.responseJSON?.message;

            //             if (xhr.status === 400 && typeof message === 'object') {
            //                 toastr.options = {
            //                     "closeButton": true,
            //                     "progressBar": true
            //                 }
            //                 toastr.error("Si prega di compilare i campi obbligatori.");
            //                 // Handle validation errors from message object
            //                 $.each(message, function(fieldName, messages) {
            //                     let $input = $form.find(`[name="${fieldName}"]`);
            //                     console.log($input);

            //                     if ($input.length === 0) {
            //                         const convertedName = fieldName.replace(/\./g, '_');
            //                         $input = $form.find(`[name="${convertedName}"]`);
            //                     }

            //                     if ($input.length > 0) {
            //                         $input.addClass('is-invalid');
            //                         const $error = $('<div class="invalid-feedback"></div>').text(
            //                             messages[0]);

            //                         if ($input.next('.invalid-feedback').length === 0) {
            //                             $input.after($error);
            //                         }
            //                     }
            //                 });
            //             } else {
            //                 toastr.options = {
            //                     "closeButton": true,
            //                     "progressBar": true
            //                 }
            //                 toastr.error("Internal Server Error");
            //             }
            //         }
            //     });
            // });



            $('#updateExamFormBTn').on('click', function(e) {

                e.preventDefault();
                let isValid = true;
                $(".error-message").hide();

                // Clear previous errors
                const $form = $('#newExamForm');
                $form.find('.is-invalid').removeClass('is-invalid');
                $form.find('.invalid-feedback').remove();

                // Validate patient type (if applicable)
                // const patientType = document.querySelector('input[name="patient_type"]:checked');
                // if (!patientType) {
                //     isValid = false;
                //     const $el = $('[name="patient_type"]');
                //     $el.addClass('is-invalid');
                //     if ($el.next('.invalid-feedback').length === 0) {
                //         $el.after('<div class="invalid-feedback d-block mt-1">Seleziona tipo paziente</div>');
                //     }
                // }

                if (!isValid) return;

                const data = $form.serialize();

                $.ajax({
                    url: "{{ route('exams.update', $exam->id) }}",
                    type: 'PUT',
                    data: data,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        toastr.options = {
                            "closeButton": true,
                            "progressBar": true
                        }

                        if (response.success) {
                            toastr.success(response.message);
                            setTimeout(() => {
                                window.location.href = "{{ route('exams.index') }}";
                            }, 200);

                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(xhr) {
                        const message = xhr.responseJSON?.errors;

                        if (xhr.status === 422 && typeof message === 'object') {
                            toastr.error("Si prega di compilare i campi obbligatori.");

                            $.each(message, function(fieldName, messages) {
                                let $input = $form.find(`[name="${fieldName}"]`);

                                if ($input.length === 0) {
                                    const convertedName = fieldName.replace(/\./g, '_');
                                    $input = $form.find(`[name="${convertedName}"]`);
                                }

                                // Handle exam_types as array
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
                                                        '<div class="invalid-feedback d-block mt-1"></div>'
                                                    )
                                                    .text(messages[0])
                                                );
                                            }
                                        }
                                    });
                                }
                                // Handle customer_id (search field)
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

                                if ($input.length > 0) {
                                    $input.addClass('is-invalid');
                                    const $error = $('<div class="invalid-feedback"></div>').text(
                                        messages[0]);
                                    if ($input.next('.invalid-feedback').length === 0) {
                                        $input.after($error);
                                    }
                                }
                            });
                        } else {
                            toastr.error("Internal Server Error");
                        }
                    }
                });
            });




            function clearPatientSelection() {
                document.getElementById('selectedPatientInfo').style.display = 'none';
                document.getElementById('selectedPatientId').value = '';
                document.getElementById('patientSearch').value = '';
                // document.getElementById('searchResults').style.display = 'none';
            }

            function clearNewPatientForm() {
                const newPatientInputs = document.querySelectorAll('#newPatientSection input, #newPatientSection select');
                newPatientInputs.forEach(input => input.value = '');
            }



            // Gestione categorie ed esami
            $('#categoria').on('change', function() {
                const categoryId = $(this).val();
                const esamiContainer = $('#esamiDisponibili');

                if (!categoryId) {
                    esamiContainer.html('<p class="text-muted">Seleziona prima una categoria</p>');
                    return;
                }

                esamiContainer.html('<p class="text-muted">Caricamento esami...</p>');

                var url = "{{ route('exams.type-by-category') }}";
                $.ajax({
                    url: url, // Adjust this route as needed
                    type: 'GET',
                    data: {
                        category_ids: categoryId
                    },
                    success: function(response) {
                        if (response.success && response.data.length > 0) {
                            const esami = response.data;
                            const selectedExamTypes = @json($selectedExamTypeIds);
                            console.log(selectedExamTypes);
                            const html = esami.map(esame => `
                    <div class="exam-item">
                        <input  ${selectedExamTypes.includes(esame.id) ? 'checked' : ''} type="checkbox" name="exam_types[]" id="esame_${esame.id}" value="${esame.id}" onchange="toggleEsame(${esame.id})">
                        <div class="exam-details">
                            <div class="d-flex justify-content-between">
                                 <div class="exam-name fw-bold">${esame.name}</div>
                                <div>
                                        <span class="badge bg-primary text-white ">
                                    ${esame.category_title}
                                </span></div>
                                </div>
                            <div class="exam-info">
                                <span><i class="fas fa-euro-sign"></i> €${parseFloat(esame.price).toFixed(2)}</span>
                                <span><i class="fas fa-clock"></i> ${esame.duration_hours} ore</span>
                            </div>
                            <div class="exam-preparation">
                                <small><i class="fas fa-info-circle"></i> ${esame.instructions ?? ''}</small>
                            </div>
                        </div>
                    </div>
                `).join('');
                            esamiContainer.html(html);
                        } else {
                            esamiContainer.html(
                                '<p class="text-muted">Nessun esame disponibile per questa categoria</p>'
                            );
                        }
                    },
                    error: function() {
                        esamiContainer.html('<p class="text-danger">Errore nel recupero degli esami.</p>');
                    }
                });
            });

            function toggleEsame(esameId) {
                const checkbox = document.getElementById(`esame_${esameId}`);
                const categoriaSelect = document.getElementById('categoria');
                const selectedOption = categoriaSelect.options[categoriaSelect.selectedIndex];
                const esami = JSON.parse(selectedOption.getAttribute('data-esami') || '[]');
                const esame = esami.find(e => e.id === esameId);

                if (!esame) return;

                if (checkbox.checked) {
                    // Aggiungi esame
                    esamiSelezionati.push(esame);
                } else {
                    // Rimuovi esame
                    esamiSelezionati = esamiSelezionati.filter(e => e.id !== esameId);
                }

                updateSelectedExams();
                updateCostSummary();
            }

            function updateSelectedExams() {
                const container = document.getElementById('esamiSelezionati');
                const list = document.getElementById('esamiSelezionatiList');

                if (esamiSelezionati.length === 0) {
                    container.style.display = 'none';
                    return;
                }

                container.style.display = 'block';

                const html = esamiSelezionati.map(esame => `
            <div class="selected-exam-item">
                <div class="selected-exam-info">
                    <div class="selected-exam-name">${esame.nome}</div>
                    <div class="selected-exam-details">€${esame.costo.toFixed(2)} - ${esame.tempo_elaborazione}</div>
                </div>
                <button type="button" class="remove-exam-btn" onclick="removeEsame(${esame.id})" title="Rimuovi">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            `).join('');

                list.innerHTML = html;
            }

            function removeEsame(esameId) {
                // Deseleziona checkbox
                const checkbox = document.getElementById(`esame_${esameId}`);
                if (checkbox) {
                    checkbox.checked = false;
                }

                // Rimuovi dalla lista
                esamiSelezionati = esamiSelezionati.filter(e => e.id !== esameId);
                updateSelectedExams();
                updateCostSummary();
            }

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
        </script>
    </div>
@endsection
