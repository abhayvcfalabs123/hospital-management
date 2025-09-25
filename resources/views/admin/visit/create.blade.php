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
    +{{ __('messages.document_title_Patient') }} | {{ __('messages.title') }}
@endsection
@section('content')
    <div class="dashboard-inner">
        @php
            $clientTimezone = 'Europe/Rome';

            $orari_disponibili = [];
            for ($h = 0; $h < 24; $h++) {
                foreach ([0, 30] as $m) {
                    $orari_disponibili[] = str_pad($h, 2, '0', STR_PAD_LEFT) . ':' . str_pad($m, 2, '0', STR_PAD_LEFT);
                }
            }
            $now = \Carbon\Carbon::now($clientTimezone);
            $minutes = $now->minute <= 30 ? 30 : 60;
            $nextTime = $now->copy()->setMinutes(0)->addMinutes($minutes)->format('H:i');
        @endphp





        <div class="page-header row align-items-center">
            <div class="col-12 col-md-12 leftcolm">
                <div class="page_header_left">
                    <h2 class="page-title">Nuovo Appuntamento</h2>
                    <p class="page-subtitle">Crea un nuovo appuntamento per un paziente</p>
                </div>
            </div>
        </div>

        <form id="nuovoAppuntamentoForm" class="appointment-form">
            @csrf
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
                                    <input type="hidden" id="selectedPatientId" name="patient_id">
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

                            <!-- Creazione nuovo paziente -->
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
                                                name="new_patient_date_of_birth" class="form-control" placeholder="dd/mm/yyyy">
                                        </div>
                                    </div>
                                    <div class="form-col-3">
                                        <div class="form-group">
                                            <label for="newPatientDataNascita" class="form-label">Luogo di Nascita</label>
                                            <input type="text" id="newPatientDataNascitasss" placeholder="dd/mm/yyyy"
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
                                            <select id="newPatientSesso" name="new_patient_gender"
                                                class="form-control form-select">
                                                <option value="">Seleziona</option>
                                                <option value="male">Maschio</option>
                                                <option value="female">Femmina</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-col-3">
                                        <div class="form-group">
                                            <label for="newPatientSesso" class="form-label">CAP</label>
                                            <input type="text" id="newPatientSesso" name="new_patient_postal_code"
                                                maxlength="5" pattern="\d{5}" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-col-3">
                                        <div class="form-group">
                                            <label for="newPatientSesso" class="form-label">Citta</label>
                                            <input type="text" id="newPatientSesso" name="new_patient_city"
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
                                            <input type="text" id="newPatientSesso" name="new_patient_country"
                                            value="IT"  maxlength="2" pattern="[A-Z]{2}" class="form-control">
                                        </div>
                                    </div>

                                </div>

                                <div class="form-group">
                                    <label for="newPatientIndirizzo" class="form-label">Indirizzo</label>
                                    <input type="text" id="newPatientIndirizzo" name="new_patient_address"
                                        class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sezione Appuntamento -->
                <div class="card">
                    <div class="card-header ">
                        <h4 class="card-title">Dettagli Appuntamento</h4>
                    </div>
                    <div class="card-body">

                        <div id="appointmentRepeater">
                            <div class="row appointment-products repeater-item align-items-end">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Specializzazione *</label>
                                        <select name="appointment_products[0][specialization_id]"
                                            class="form-control form-select specialization-select">
                                            <option value="">Seleziona una specializzazione</option>
                                            @foreach ($specializations as $specialization)
                                                <option value="{{ $specialization['id'] }}">{{ $specialization['name'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label class="form-label">Dottore *</label>
                                        <select name="appointment_products[0][doctor_id]"
                                            class="form-control form-select doctor-select" disabled>
                                            <option value="">Seleziona un dottore</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-1 d-flex align-items-end mb-3 add_btn_colm">
                                    <!-- Add button with plus icon -->
                                    <button type="button" class="btn btn-outline-danger addAppointmentBtn"
                                        title="Aggiungi">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>



                        <div class="form-row">
                            <div class="form-col-2">
                                <div class="form-group">
                                    <label for="dataAppuntamento" class="form-label">Data Appuntamento *</label>
                                    <input type="text" id="dataAppuntamento" name="appointment_date"
                                        value="{{ date('d/m/Y') }}" class="form-control" placeholder="dd/mm/yyyy" >
                                </div>
                            </div>
                            <div class="form-col-2">
                                <div class="form-group">
                                    <label for="orarioAppuntamento" class="form-label">Orario *</label>
                                    <select id="orarioAppuntamento" name="appointment_time"
                                        class="form-control form-select">
                                        <option value="">Seleziona un orario</option>
                                        @foreach ($orari_disponibili as $orario)
                                            <option value="{{ $orario }}"
                                                {{ $orario === $nextTime ? 'selected' : '' }}>
                                                {{ $orario }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="tipoVisita" class="form-label">Tipo di Visita</label>
                            <select id="tipoVisita" name="visit_type" class="form-control form-select">
                                <option value="primary_visit">Prima Visita</option>
                                <option value="controllo">Controllo</option>
                                <option value="urgenza">Urgenza</option>
                                <option value="consulto">Consulto</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="note" class="form-label">Note</label>
                            <textarea id="note" name="note" class="form-control" rows="3"
                                placeholder="Note aggiuntive sull'appuntamento..."></textarea>
                        </div>

                        <!-- <div class="form-group">
                                    <label for="costo" class="form-label">Costo (€)</label>
                                    <input type="number" id="costo" name="cost" class="form-control" min="0"
                                        step="0.01" placeholder="0.00">
                                </div> -->
                    </div>
                </div>

                <!-- Azioni -->
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                        <i class="fas fa-arrow-left"></i>
                        Annulla
                    </button>
                    <button type="button" id="saveAppointmentBtn" class="btn btn-primary">
                        <i class="fas fa-check"></i>
                        Salva Appuntamento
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

            .result-info,
            .result-fiscal,
            .result-address {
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

                .form-actions {
                    flex-direction: column;
                }

                .form-actions .btn {
                    width: 100%;
                }
            }
        </style>

        <script>
            // document.getElementById('dataAppuntamento').addEventListener('keydown', function(e) {
            //     e.preventDefault();
            // });

            // Gestione della selezione del tipo di paziente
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

            // Use jQuery event delegation to attach the click handler for dynamically added items
            $(document).on('click', '.search-result-item', function() {
                const $item = $(this);
                if ($item.hasClass('no-item')) {
                    $('#searchResults').hide();
                    return;
                }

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
                       // Initialize Flatpickr for appointment date
setTimeout(() => {
    const fp = flatpickr("#dataAppuntamento", {
        dateFormat: "d/m/Y",
        allowInput: true,
        minDate: "today",
        disableMobile: true,
        errorHandler: () => {},
        onReady: function(selectedDates, dateStr, instance) {
            instance.input.addEventListener('input', function(e) {
                e.stopImmediatePropagation();
                let val = this.value.replace(/\D/g, '');
                if (val.length >= 2) val = val.substring(0,2) + '/' + val.substring(2);
                if (val.length >= 5) val = val.substring(0,5) + '/' + val.substring(5,9);
                this.value = val;
            });
            
            instance.input.addEventListener('blur', function(e) {
                const val = this.value;
                if (val.length === 10) {
                    const parts = val.split('/');
                    const day = parseInt(parts[0], 10);
                    const month = parseInt(parts[1], 10);
                    const year = parseInt(parts[2], 10);
                    
                    const date = new Date(year, month - 1, day);
                    const isValidDate = date.getFullYear() === year && 
                                       date.getMonth() === month - 1 && 
                                       date.getDate() === day &&
                                       month >= 1 && month <= 12 &&
                                       day >= 1 && day <= 31;
                    
                    if (!isValidDate) {
                        setTimeout(() => {
                            this.value = '';
                            fp.clear();
                        }, 0);
                    }
                }
            });
        }
    });
}, 200);

            function clearPatientSelection() {
                $('#selectedPatientInfo').hide();
                $('#selectedPatientId').val('');
                $('#patientSearch').val('');
                $('#searchResults').hide();
            }

            function clearNewPatientForm() {
                const newPatientInputs = document.querySelectorAll('#newPatientSection input, #newPatientSection select');
                newPatientInputs.forEach(input => input.value = '');
            }
            let appointmentIndex = 1;
            const specializations = @json($specializations);

            $(document).ready(function() {
                bindSpecializationChange($('.repeater-item'));
            });

            // Add new appointment row
            $(document).on('click', '.addAppointmentBtn', function() {
                let specializationOptions = `<option value="">Seleziona una specializzazione</option>`;
                specializations.forEach(function(s) {
                    specializationOptions += `<option value="${s.id}">${s.name}</option>`;
                });

                const html = `
        <div class="row appointment-products repeater-item align-items-end mt-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Specializzazione *</label>
                    <select name="appointment_products[${appointmentIndex}][specialization_id]" class="form-control specialization-select">
                        ${specializationOptions}
                    </select>
                </div>
            </div>
            <div class="col-md-5">
                <div class="form-group">
                    <label class="form-label">Dottore *</label>
                    <select name="appointment_products[${appointmentIndex}][doctor_id]" class="form-control doctor-select" disabled>
                        <option value="">Seleziona un dottore</option>
                    </select>
                </div>
            </div>
            <div class="col-md-1 d-flex align-items-end add_btn_colm">
                <button type="button" class="btn btn-outline-danger removeAppointmentBtn mb-3" title="Rimuovi">
                    <i class="fas fa-minus"></i>
                </button>
            </div>
        </div>`;

                const $newItem = $(html).appendTo('#appointmentRepeater');
                bindSpecializationChange($newItem);
                appointmentIndex++;
            });

            // Bind change handler for specialization dropdown
            function bindSpecializationChange(scope) {
                scope.find('.specialization-select').off('change').on('change', function() {
                    const specializationId = $(this).val();
                    const $row = $(this).closest('.repeater-item');
                    const $doctorSelect = $row.find('.doctor-select');

                    if (!specializationId) {
                        $doctorSelect.html('<option value="">Seleziona un dottore</option>').prop('disabled', true);
                        return;
                    }

                    $.ajax({
                        url: "{{ route('specialization-doctors') }}",
                        type: 'GET',
                        data: {
                            specialization_id: specializationId
                        },
                        success: function(response) {
                            if (response.status === 200) {
                                let options = '<option value="">Seleziona un dottore</option>';
                                $.each(response.data, function(index, doctor) {
                                    const value = doctor.doctor.id;
                                    const label =
                                        `${doctor.doctor.first_name} ${doctor.doctor.last_name}`;
                                    options += `<option value="${value}">${label}</option>`;
                                });

                                $doctorSelect.html(options).prop('disabled', false);
                            }
                        },
                        error: function() {
                            $doctorSelect.html('<option value="">Errore nella richiesta</option>').prop(
                                'disabled', true);
                        }
                    });
                });
            }

            // Remove a row
            $(document).on('click', '.removeAppointmentBtn', function() {
                $(this).closest('.repeater-item').remove();
            });





            // Nascondi risultati ricerca quando si clicca fuori
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.patient-search')) {
                    document.getElementById('searchResults').style.display = 'none';
                }
            });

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


            $('#saveAppointmentBtn').on('click', function(e) {
                e.preventDefault();

                var $form = $('#nuovoAppuntamentoForm');
                var data = $form.serialize();

                // Clear previous validation errors
                $form.find('.is-invalid').removeClass('is-invalid');
                $form.find('.invalid-feedback').remove();

                $.ajax({
                    url: "{{ route('visit.store') }}",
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
                            window.location.href = "{{ route('visit.index') }}";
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
                            };
                            toastr.error("Si prega di compilare tutti i campi obbligatori.");

                            // Clear previous errors
                            $form.find('.is-invalid').removeClass('is-invalid');
                            $form.find('.invalid-feedback').remove();

                            $.each(message, function(fieldName, messages) {
                                let $input;

                                // Handle repeater fields like "appointment_products.0.specialization_id"
                                if (fieldName.startsWith('appointment_products')) {
                                    const match = fieldName.match(
                                        /^appointment_products\.(\d+)\.(\w+)$/);
                                    if (match) {
                                        const index = match[1];
                                        const field = match[2];
                                        const name = `appointment_products[${index}][${field}]`;
                                        $input = $form.find(`[name="${name}"]`);
                                    }
                                }

                                // Fallback for direct fields
                                if (!$input || $input.length === 0) {
                                    $input = $form.find(`[name="${fieldName}"]`);
                                }

                                // Fallback for field with dot converted to underscore
                                if ($input.length === 0) {
                                    const convertedName = fieldName.replace(/\./g, '_');
                                    $input = $form.find(`[name="${convertedName}"]`);
                                }

                                // Handle Select2 and normal fields
                                if ($input.length > 0) {
                                    $input.addClass('is-invalid');
                                    const $error = $('<div class="invalid-feedback"></div>').text(
                                        messages[0]);

                                    if ($input.hasClass('select2-hidden-accessible')) {
                                        const $select2Container = $input.next('.select2');
                                        if ($select2Container.length && $select2Container.next(
                                                '.invalid-feedback').length === 0) {
                                            $select2Container.after($error);
                                        }
                                    } else {
                                        if ($input.next('.invalid-feedback').length === 0) {
                                            $input.after($error);
                                        }
                                    }
                                }

                                // Special handling for patient_id visible field
                                if (fieldName === 'patient_id') {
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
                            };
                            toastr.error("Errore interno del server");
                        }
                    }


                });
            });



            // Imposta data minima a oggi
            // document.getElementById('dataAppuntamento').min = new Date().toISOString().split('T')[0];
        </script>
    </div>
@endsection
