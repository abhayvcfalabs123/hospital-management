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
            <div class="col-12 col-md-6 leftcolm">
                <div class="page_header_left">
                    <h2 class="page-title mb-0">Appuntamento Dettagli</h2>
                </div>
            </div>
            <div class="col-12 col-md-6 rightcolm">
                <div class="page_header_right">
                    <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                        <i class="fas fa-arrow-left"></i>
                        Torna Indietro
                    </button>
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


                            <!-- Selezione paziente esistente -->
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
                        @if ($appointment->appointmentProducts->isNotEmpty())
                            @foreach ($appointment->appointmentProducts as $product)
                                <div class="form-row">
                                    <div class="form-col-2">
                                        <div class="form-group">
                                            <label for="doctor" class="form-label">Dottore *</label>
                                            <input readonly type="text" id="doctor" name="doctor"
                                                value="{{ $product->doctor->first_name }} {{ $product->doctor->last_name }}"
                                                class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="form-col-2">
                                        <div class="form-group">
                                            <label for="specializzazione" class="form-label">Specializzazione *</label>
                                            <input readonly type="text" id="specializzazione" name="specialization"
                                                value="{{ $product->category->name }}" class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <h2>Not Found</h2>
                        @endif


                        <div class="form-row">
                            <div class="form-col-2">
                                <div class="form-group">
                                    <label for="dataAppuntamento" class="form-label">Data Appuntamento *</label>
                                    <input readonly type="text" id="dataAppuntamento"
                                        name="appointment_date disableInput" value="{{ $appointment->appointment_date }}"
                                        class="form-control" min="<?php echo date('Y-m-d'); ?>">
                                </div>
                            </div>
                            <div class="form-col-2">
                                <div class="form-group">
                                    <label for="orarioAppuntamento" class="form-label">Orario *</label>
                                    <input readonly type="text" id="orarioAppuntamento" name="appointment_time"
                                        value="{{ $appointment->appointment_time }}" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="tipoVisita" class="form-label">Tipo di Visita</label>
                            @php
                                $visitTypeLabels = [
                                    'primary_visit' => 'Prima Visita',
                                    'controllo' => 'Controllo',
                                    'urgenza' => 'Urgenza',
                                    'consulto' => 'Consulto',
                                ];

                                $visitTypeText =
                                    $visitTypeLabels[$appointment->visit_type] ??
                                    ucfirst(str_replace('_', ' ', $appointment->visit_type));
                            @endphp

                            <input readonly type="text" id="tipoVisita" name="visit_type" value="{{ $visitTypeText }}"
                                class="form-control" placeholder="Tipo di visita (es. Controllo, Urgenza, etc.)">
                        </div>

                        <div class="form-group">
                            <label for="note" class="form-label">Note</label>
                            <textarea readonly id="note" name="note" class="form-control" rows="3"
                                placeholder="Note aggiuntive sull'appuntamento...">{{ $appointment->notes }}</textarea>
                        </div>

                        <!-- <div class="form-group">
                        <label for="costo" class="form-label">Costo (€)</label>
                        <input readonly type="number" id="costo" name="cost" value="{{ $appointment->cost }}" class="form-control" min="0" step="0.01" placeholder="0.00">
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
                <div class="result-info">Tel: ${patient.phone1 ?? ''} | Email: ${patient.email_pec ?? 'Non specificata'}</div>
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





            function clearNewPatientForm() {
                const newPatientInputs = document.querySelectorAll('#newPatientSection input, #newPatientSection select');
                newPatientInputs.forEach(input => input.value = '');
            }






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



            // Imposta data minima a oggi
            document.getElementById('dataAppuntamento').min = new Date().toISOString().split('T')[0];
        </script>
    </div>
@endsection
