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
        @php

            $orari_disponibili = [
                '08:00',
                '08:30',
                '09:00',
                '09:30',
                '10:00',
                '10:30',
                '11:00',
                '11:30',
                '12:00',
                '12:30',
                '14:00',
                '14:30',
                '15:00',
                '15:30',
                '16:00',
                '16:30',
                '17:00',
                '17:30',
                '18:00',
                '18:30',
            ];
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
            @method('PUT')
            <div class="form-sections">
                <!-- Sezione Paziente -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Informazioni Paziente</h4>
                    </div>
                    <div class="card-body">
                        <div class="patient-selection">


                            <div id="existingPatientSection" class="patient-section">
                                <div id="selectedPatientInfo" class="selected-patient" style="">
                                    <div class="patient-card">
                                        <div class="patient-details">
                                            <h5 id="selectedPatientName">{{ $appointment->customer->first_name }}
                                                {{ $appointment->customer->last_name }}</h5>
                                            <p><i class="fas fa-phone"></i> <span
                                                    id="selectedPatientPhone">{{ $appointment->customer->phone1 ?? 'Non specificata' }}</span>
                                            </p>
                                            <p><i class="fas fa-envelope"></i> <span
                                                    id="selectedPatientEmail">{{ $appointment->customer->email_pec ?? 'Non specificata' }}</span>
                                            </p>
                                            <p><i class="fas fa-solid fa-id-card"></i> <span
                                                    id="selectedPatientFiscalCode">{{ $appointment->customer->fiscal_code ?? 'Non specificata' }}</span>
                                            </p>
                                            <p><i class="fas fa-solid fa-location-dot"></i> <span
                                                    id="selectedPatientAddress">{{ $appointment->customer->customerAddress ? $appointment->customer->customerAddress->address_line_1 . ' ' . $appointment->customer->customerAddress->city : 'Non specificata' }}
                                                </span></p>
                                        </div>
                                        <input type="hidden" name="customer_id" id="selectedPatientId"
                                            value="{{ $appointment->customer->id }}">
                                    </div>
                                </div>

                                <div id="selectedPatientInfo" class="selected-patient" style="display: none;">
                                    <div class="patient-card">
                                        <div class="patient-details">
                                            <h5 id="selectedPatientName"></h5>
                                            <p><i class="fas fa-phone"></i> <span id="selectedPatientPhone"></span></p>
                                            <p><i class="fas fa-envelope"></i> <span id="selectedPatientEmail"></span></p>
                                        </div>

                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>

                <!-- Sezione Appuntamento -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Dettagli Appuntamento</h4>
                    </div>
                    <div class="card-body">
                        <div id="appointmentRepeater">
                            @foreach ($appointment->appointmentProducts as $index => $product)
                                <div class="row appointment-products repeater-item align-items-end mt-2">
                                    <input type="hidden" name="appointment_products[{{ $index }}][id]"
                                        value="{{ $product->id }}">
                                    <input type="hidden" name="appointment_products[{{ $index }}][appointment_id]"
                                        value="{{ $appointment->id }}">

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Specializzazione *</label>
                                            <select name="appointment_products[{{ $index }}][specialization_id]"
                                                class="form-control specialization-select">
                                                <option value="">Seleziona una specializzazione</option>
                                                @foreach ($specializations as $specialization)
                                                    <option value="{{ $specialization['id'] }}"
                                                        {{ $product->category_id == $specialization['id'] ? 'selected' : '' }}>
                                                        {{ $specialization['name'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label class="form-label">Dottore *</label>
                                            <select name="appointment_products[{{ $index }}][doctor_id]"
                                                class="form-control doctor-select"
                                                data-selected="{{ $product->doctor_id }}">
                                                <option value="">Seleziona un dottore</option>
                                                {{-- Options will be populated dynamically by JS --}}
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-1 d-flex align-items-end add_btn_colm">
                                        <div class="form-group">
                                            <label class="form-label" style="opacity: 0;">butn</label>
                                            @if ($loop->first)
                                                <button type="button" class="btn btn-outline-danger addAppointmentBtn"
                                                    title="Aggiungi">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-outline-danger removeAppointmentBtn"
                                                    title="Rimuovi">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @php
                            $statusList = [
                                'booked' => 'Prenotato',
                                'present' => 'Presente',
                                'cancelled' => 'Annullato',
                                'completed' => 'Completato',
                                'absent' => 'Assente',
                            ];
                        @endphp

                        <div class="form-row">
                            <div class="form-col-2">
                                <div class="form-group">
                                    <label for="dataAppuntamento" class="form-label">State*</label>
                                    <select name="status" id="" class="form-control form-select">
                                        @foreach ($statusList as $key => $value)
                                            <option @selected($appointment->status == $key) value="{{ $key }}">
                                                {{ $value }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-col-2">
                                <div class="form-group">
                                    <label for="dataAppuntamento" class="form-label">Data Appuntamento *</label>
                                    <input type="text" id="dataAppuntamento"
                                        value="{{ $appointment->appointment_date }}" name="appointment_date"
                                        placeholder="dd/mm/yyyy" class="form-control" min="<?php echo date('Y-m-d'); ?>">
                                </div>
                            </div>
                            <div class="form-col-2">
                                <div class="form-group">
                                    <label for="orarioAppuntamento" class="form-label">Orario *</label>
                                    <select id="orarioAppuntamento" name="appointment_time"
                                        class="form-control form-select">
                                        <option value="">Seleziona un orario</option>
                                        @foreach ($orari_disponibili as $orario)
                                            <option @selected($orario == \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i')) value="{{ $orario }}">
                                                {{ $orario }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="tipoVisita" class="form-label">Tipo di Visita</label>
                            <select id="tipoVisita" name="visit_type" class="form-control form-select">
                                <option @selected($appointment->visit_type == 'primary_visit') value="primary_visit">Prima Visita</option>
                                <option @selected($appointment->visit_type == 'controllo') value="controllo">Controllo</option>
                                <option @selected($appointment->visit_type == 'urgenza') value="urgenza">Urgenza</option>
                                <option @selected($appointment->visit_type == 'consulto') value="consulto">Consulto</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="note" class="form-label">Note</label>
                            <textarea id="note" name="note" class="form-control" rows="3"
                                placeholder="Note aggiuntive sull'appuntamento...">{{ $appointment->notes }}</textarea>
                        </div>
                        <!--
                        <div class="form-group">
                            <label for="costo" class="form-label">Costo (€)</label>
                            <input type="number" id="costo" name="cost" value="{{ $appointment->cost }}" class="form-control" min="0" step="0.01" placeholder="0.00">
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

            $(document).ready(function() {
                const $items = $('.repeater-item');

                $items.each(function() {
                    const $row = $(this);
                    const specializationId = $row.find('.specialization-select').val();
                    const doctorSelect = $row.find('.doctor-select');
                    const selectedDoctorId = doctorSelect.data('selected');

                    if (specializationId) {
                        loadDoctors(specializationId, doctorSelect, selectedDoctorId);
                    }
                });

                bindSpecializationChange($items);
            });

            function bindSpecializationChange(scope) {
                scope.find('.specialization-select').off('change').on('change', function() {
                    const specializationId = $(this).val();
                    const $row = $(this).closest('.repeater-item');
                    const $doctorSelect = $row.find('.doctor-select');

                    if (!specializationId) {
                        $doctorSelect.html('<option value="">Seleziona un dottore</option>').prop('disabled', true);
                        return;
                    }

                    loadDoctors(specializationId, $doctorSelect);
                });
            }

            function loadDoctors(specializationId, $doctorSelect, selectedDoctorId = null) {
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
                                const id = doctor.doctor.id;
                                const label = `${doctor.doctor.first_name} ${doctor.doctor.last_name}`;
                                const selected = selectedDoctorId == id ? 'selected' : '';
                                options += `<option value="${id}" ${selected}>${label}</option>`;
                            });

                            $doctorSelect.html(options).prop('disabled', false);
                        }
                    },
                    error: function() {
                        $doctorSelect.html('<option value="">Errore nella richiesta</option>').prop('disabled',
                            false);
                    }
                });
            }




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

            // Use jQuery event delegation to attach the click handler for dynamically added items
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


            let appointmentIndex = "{{ $appointment->appointmentProducts->count() }}";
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
                    <select name="appointment_products[${appointmentIndex}][doctor_id]" class="form-control doctor-select" >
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
                        $doctorSelect.html('<option value="">Seleziona un dottore</option>').prop('disabled', false);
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
                                'disabled', false);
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
                                '<div class="search-result-item">Errore nella ricerca</div>');
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#searchResults').html(
                            '<div class="search-result-item">Errore nella richiesta</div>');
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
                    url: "{{ route('visit.update', ['visit' => $appointment->id]) }}",
                    type: 'PUT',
                    dataType: 'json',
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
                                } else {
                                    console.warn("Input not found for:", formattedName);
                                }
                            });
                        } else {
                            toastr.options = {
                                closeButton: true,
                                progressBar: true
                            };
                            toastr.error("Errore del server interno.");
                        }
                    }


                });
            });



            // Imposta data minima a oggi
            // document.getElementById('dataAppuntamento').min = new Date().toISOString().split('T')[0];
            $('#dataAppuntamento').on('input', function() {
                let val = $(this).val().replace(/\D/g, '');
                if (val.length >= 2) val = val.substring(0,2) + '/' + val.substring(2);
                if (val.length >= 5) val = val.substring(0,5) + '/' + val.substring(5,9);
                $(this).val(val);
            });
            
  setTimeout(() => {
                    flatpickr("#dataAppuntamento", {
                        dateFormat: "d/m/Y",
                        allowInput: true,
                        minDate: "today",
                        // maxDate: "today"
                    });
                }, 200);        


        </script>
    </div>
@endsection
