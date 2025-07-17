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


                            <div id="selectedPatientInfo" class="selected-patient" style="">
                                <div class="patient-card">
                                    <div class="patient-details">
                                        <h5 id="selectedPatientName">{{ $exam->customer->first_name }}
                                            {{ $exam->customer->last_name }}</h5>
                                        <p><i class="fas fa-phone"></i> <span
                                                id="selectedPatientPhone">{{ $exam->customer->phone1 ?? 'Non specificata' }}</span>
                                        </p>
                                        <p><i class="fas fa-envelope"></i> <span
                                                id="selectedPatientEmail">{{ $exam->customer->email_pec ?? 'Non specificata' }}</span>
                                        </p>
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
                        <div class="exams-selection">
                            <div class="form-row">
                                <div class="form-col-2">
                                    <div class="form-group">
                                        @php
                                            // Collect unique category titles from the exam types
                                            $categoryTitles = collect($exam->examTypes, [])
                                                ->pluck('examCategory.title')
                                                ->unique()
                                                ->values();
                                        @endphp
                                        <label for="categoria" class="form-label">Categoria Esami *</label>
                                        <select id="categoria" name="" multiple class="form-control form-select"
                                            disabled>
                                            @foreach ($examCategories as $examCategory)
                                                <option value="{{ $examCategory->id }}"
                                                    @if (in_array($examCategory->id, $selectedExamCategories)) selected @endif>
                                                    {{ $examCategory->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Esami Disponibili</label>
                                        <div id="esamiDisponibili" class="esami-container">
                                            @if ($exam->examTypes->isNotEmpty())
                                                @foreach ($exam->examTypes as $esame)
                                                    <div class="exam-item">

                                                        <div class="exam-details">
                                                            <div class="d-flex justify-content-between">
                                                                <div class="exam-name fw-bold">{{$esame->name}}</div>
                                                                <div>
                                                                    <span class="badge bg-primary text-white ">
                                                                        {{$esame->examCategory->title}}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <div class="exam-info">
                                                                <span><i class="fas fa-euro-sign"></i>
                                                                    €{{ number_format($esame->price, 2) }}</span>
                                                                <span><i class="fas fa-clock"></i>
                                                                    {{ $esame->duration_hours }} ore</span>
                                                            
                                                            </div>
                                                            <div class="exam-preparation">
                                                                <small><i class="fas fa-info-circle"></i>
                                                                    {{ $esame->instructions ?? '' }}</small>
                                                            </div>

                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <p>Exam Types Not Found</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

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
                                    <input readonly type="date" id="dataRichiesta" name="data_richiesta"
                                        class="form-control disableInput" value="{{ $exam->requested_date }}">
                                </div>
                            </div>
                        </div>


                        <div class="form-group">
                            <label for="noteClinica" class="form-label">Note Cliniche</label>
                            <textarea readonly value="" id="noteClinica" name="note_clinica" class="form-control" rows="3"
                                placeholder="Eventuali note cliniche per il laboratorio...">{{ $exam->note }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="indicazioniPaziente" class="form-label">Indicazioni per il Paziente</label>
                            <textarea readonly id="indicazioniPaziente" name="indicazioni_paziente" class="form-control" rows="2"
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

                        <!-- <div class="form-group">
                                                                <div class="form-check">
                                                                    <input type="checkbox" id="creaFatturaImmediata" name="crea_fattura_immediata"
                                                                        class="form-check-input">
                                                                    <label for="creaFatturaImmediata" class="form-check-label">Crea Fattura
                                                                        Immediatamente</label>
                                                                </div>
                                                            </div> -->

                        <!-- <div class="form-group">
                                                                <div class="form-check">
                                                                    <input type="checkbox" id="inviaPromemoria" name="invia_promemoria"
                                                                        class="form-check-input" checked>
                                                                    <label for="inviaPromemoria" class="form-check-label">Invia Promemoria SMS/Email al
                                                                        Paziente</label>
                                                                </div>
                                                            </div> -->
                    </div>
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
            $('#categoria').select2({
                placeholder: 'Seleziona una o più categorie',
                width: '100%',
                theme: 'default'
            });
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
                                '<div class="search-result-item">Errore nella ricerca</div>');
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#searchResults').html(
                            '<div class="search-result-item">Errore nella richiesta</div>');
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
                    return `
            <div class="search-result-item" data-id="${patient.customer_id}">
                <div class="result-name">${patient.first_name} ${patient.last_name}</div>
                <div class="result-info">Tel: ${patient.phone1 ?? ''} | Email: ${patient.email ?? 'Non specificata'}</div>
            </div>
        `;
                }).join('');

                $resultsContainer.html(html).show();
            }

            $(document).on('click', '.search-result-item', function() {
                // Assuming patient data is available in the clicked element's data attributes
                // If not, you might need to fetch it separately or modify the HTML structure to include it
                const patient = {
                    id: $(this).data('id'),
                    nome: $(this).find('.result-name').text().split(' ')[0],
                    cognome: $(this).find('.result-name').text().split(' ')[1],
                    telefono: $(this).find('.result-info').text().split('|')[0].replace('Tel: ', '').trim(),
                    email: $(this).find('.result-info').text().split('|')[1]?.replace('Email: ', '').trim() ||
                        'Non specificata'
                };
                $('#searchResults').hide();
                $('#patientSearch').val('');
                $('#selectedPatientId').val(patient.id);
                $('#selectedPatientName').text(`${patient.nome} ${patient.cognome}`);
                $('#selectedPatientPhone').text(patient.telefono);
                $('#selectedPatientEmail').text(patient.email || 'Non specificata');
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

                // Validate patient fields
                if (patientType === 'existing') {
                    const patientId = document.getElementById('selectedPatientId').value;
                    if (!patientId) {
                        isValid = false;
                        showError('patientSearch', 'Seleziona un paziente esistente');
                    }
                } else if (patientType === 'new') {
                    ['newPatientNome', 'newPatientCognome', 'newPatientTelefono'].forEach(id => {
                        const input = document.getElementById(id);
                        if (!input.value.trim()) {
                            isValid = false;
                            showError(id, 'Questo campo è obbligatorio');
                        }
                    });
                }

                // Validate exam category
                const categoria = document.getElementById('categoria');
                if (!categoria.value) {
                    isValid = false;
                    showError('categoria', 'Seleziona una categoria');
                }

                // Validate at least one exam is selected
                const selectedExams = document.querySelectorAll('#esamiDisponibili input[type="checkbox"]:checked');
                if (selectedExams.length === 0) {
                    isValid = false;
                    showGeneralError('esamiDisponibili', 'Seleziona almeno un esame');
                }

                // Validate request date
                const dataRichiesta = document.getElementById('dataRichiesta');
                if (!dataRichiesta.value) {
                    isValid = false;
                    showError('dataRichiesta', 'Data richiesta è obbligatoria');
                }

                // Validate requesting doctor
                const medico = document.getElementById('medicoRichiedente');
                if (!medico.value) {
                    isValid = false;
                    showError('medicoRichiedente', 'Seleziona un medico');
                }

                // If all valid, submit the form
                if (!isValid) {
                    return;
                }

                // Helper: show field-specific error
                function showError(id, message) {
                    const input = document.getElementById(id);
                    input.classList.add('is-invalid');
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'invalid-feedback';
                    errorDiv.innerText = message;
                    input.parentNode.appendChild(errorDiv);
                }

                // Helper: show general error (for checkboxes etc.)
                function showGeneralError(containerId, message) {
                    const container = document.getElementById(containerId);
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'text-danger mt-2 error-message';
                    errorDiv.innerText = message;
                    container.appendChild(errorDiv);
                }



                var $form = $('#newExamForm');
                var data = $form.serialize();

                // Clear previous validation errors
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
                            window.location.href = "{{ route('exams.index') }}";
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
                        const message = xhr.responseJSON?.message;

                        if (xhr.status === 400 && typeof message === 'object') {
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
                        category_id: categoryId
                    },
                    success: function(response) {
                        if (response.success && response.data.length > 0) {
                            const esami = response.data;
                            const html = esami.map(esame => `
                    <div class="exam-item">
                        <input type="checkbox" name="exam_type[]" id="esame_${esame.id}" value="${esame.id}" onchange="toggleEsame(${esame.id})">
                        <div class="exam-details">
                            <div class="exam-name">${esame.name}</div>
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
                // alert('Esami salvati come bozza (simulazione)');
            }

            // Imposta data minima a oggi
            document.getElementById('dataRichiesta').min = new Date().toISOString().split('T')[0];
            document.getElementById('dataPrelievo').min = new Date().toISOString().split('T')[0];
        </script>
    </div>
@endsection
