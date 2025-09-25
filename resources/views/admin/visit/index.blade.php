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
    @endsection @section('content')
    <div class="dashaboard-inner">
        @php
            $visite = [
                [
                    'id' => 1,
                    'paziente_nome' => 'Mario',
                    'paziente_cognome' => 'Rossi',
                    'paziente_id' => 1,
                    'dottore' => 'Dr. Bianchi',
                    'dottore_id' => 1,
                    'specializzazione' => 'Cardiologia',
                    'prestazioni' => ['Visita Cardiologica', 'ECG'],
                    'data_visita' => '2025-06-17',
                    'orario' => '09:00',
                    'stato' => 'prenotato',
                    'fattura_id' => null,
                    'referto_presente' => false,
                    'referto_testo' => null,
                    'note_accettazione' => null,
                    'costo_totale' => 105.0,
                ],
                [
                    'id' => 2,
                    'paziente_nome' => 'Laura',
                    'paziente_cognome' => 'Verdi',
                    'paziente_id' => 2,
                    'dottore' => 'Dr.ssa Rossi',
                    'dottore_id' => 2,
                    'specializzazione' => 'Dermatologia',
                    'prestazioni' => ['Visita Dermatologica', 'Mappatura Nei'],
                    'data_visita' => '2025-06-17',
                    'orario' => '10:30',
                    'stato' => 'presente',
                    'fattura_id' => 'FAT-2025-002',
                    'referto_presente' => true,
                    'referto_testo' =>
                        'Controllo dermatologico generale. Presenza di nevo atipico in zona lombare sinistra. Consigliata biopsia.',
                    'note_accettazione' => 'Paziente arrivato in orario',
                    'costo_totale' => 150.0,
                ],
                [
                    'id' => 3,
                    'paziente_nome' => 'Giuseppe',
                    'paziente_cognome' => 'Neri',
                    'paziente_id' => 3,
                    'dottore' => 'Dr. Lupoli',
                    'dottore_id' => 3,
                    'specializzazione' => 'Ortopedia',
                    'prestazioni' => ['Visita Ortopedica', 'Infiltrazione'],
                    'data_visita' => '2025-06-17',
                    'orario' => '11:15',
                    'stato' => 'completato',
                    'fattura_id' => 'FAT-2025-003',
                    'referto_presente' => true,
                    'referto_testo' =>
                        'Gonalgia destra da artrosi. Eseguita infiltrazione con acido ialuronico. Terapia antinfiammatoria per 7 giorni.',
                    'note_accettazione' => 'Visita completata regolarmente',
                    'costo_totale' => 120.0,
                ],
                [
                    'id' => 4,
                    'paziente_nome' => 'Anna',
                    'paziente_cognome' => 'Bianchi',
                    'paziente_id' => 4,
                    'dottore' => 'Dr.ssa Ferrari',
                    'dottore_id' => 4,
                    'specializzazione' => 'Ginecologia',
                    'prestazioni' => ['Visita Ginecologica', 'Pap Test'],
                    'data_visita' => '2025-06-18',
                    'orario' => '14:00',
                    'stato' => 'prenotato',
                    'fattura_id' => null,
                    'referto_presente' => false,
                    'referto_testo' => null,
                    'note_accettazione' => null,
                    'costo_totale' => 80.0,
                ],
                [
                    'id' => 5,
                    'paziente_nome' => 'Roberto',
                    'paziente_cognome' => 'Gialli',
                    'paziente_id' => 5,
                    'dottore' => 'Dr. Bianchi',
                    'dottore_id' => 1,
                    'specializzazione' => 'Cardiologia',
                    'prestazioni' => ['Ecocardiogramma'],
                    'data_visita' => '2025-06-17',
                    'orario' => '15:30',
                    'stato' => 'disdetto',
                    'fattura_id' => null,
                    'referto_presente' => false,
                    'referto_testo' => null,
                    'note_accettazione' => 'Disdetta per motivi familiari',
                    'costo_totale' => 90.0,
                ],
            ];

            function getStatoVisitaBadge($stato)
            {
                switch ($stato) {
                    case 'booked':
                        return '<span class="badge badge-info"><i class="fas fa-calendar"></i> Prenotato</span>';
                    case 'present':
                        return '<span class="badge badge-warning"><i class="fas fa-user-check"></i> Presente</span>';
                    case 'completed':
                        return '<span class="badge badge-success"><i class="fas fa-check-circle"></i> Completato</span>';
                    case 'canceled':
                        return '<span class="badge badge-danger"><i class="fas fa-times-circle"></i> Disdetto</span>';
                    case 'absent':
                        return '<span class="badge badge-secondary"><i class="fas fa-user-times"></i> Assente</span>';
                    default:
                        return '<span class="badge badge-secondary">Unknown</span>';
                }
            }
        @endphp



        <div class="page-header row align-items-center">
            <div class="col-12 col-md-6 leftcolm">
                <div class="page_header_left">
                    <h2 class="page-title">Prenotazioni Visite Specialistiche</h2>
                    <p class="page-subtitle">Gestisci tutte le visite specialistiche prenotate</p>
                </div>
            </div>
            <div class="col-12 col-md-6 rightcolm">
                <div class="page_header_right">
                    <a href="{{ route('visit.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        Nuova Visita
                    </a>
                </div>
            </div>
        </div>


        <div class="filters">
            <div>
                <label class="form-label text-center" for="">Cerca:</label>
                <div class="search-box">
                    <input type="text" class="form-control" placeholder="Cerca paziente, dottore o specializzazione..."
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
                    <!-- <option selected value="all">All</option> -->
                    <option value="all">Tutti gli stati</option>
                    <option value="booked">Prenotato</option>
                    <option value="present">Presente</option>
                    <option value="completed">Completato</option>
                    <option value="cancelled">Disdetto</option>
                    <option value="absent">Non Presentato</option>

                </select>
            </div>

            <div class="doctor-filter">
                <label for="filterDoctor" class="form-label text-center">Dottore:</label>
                <select class="form-control form-select" id="filterDoctor">
                    <option selected value="all">Tutti</option>
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}">{{ $doctor->first_name . ' ' . $doctor->last_name }}</option>
                    @endforeach
                </select>
            </div>


        </div>

        <div class="date-navigation">
            <button class="date-nav-btn" onclick="changeDate(-1)">

                <i class="fas fa-chevron-left"></i>

                Giorno Precedente
                <i class="fas fa-calendar-day"></i>
            </button>

            <div class="date-display" id="currentDateDisplay">
                {{ date('d/m/Y') }}
            </div>

            <button class="date-nav-btn" onclick="changeDate(1)">
                <i class="fas fa-calendar-day"></i>
                Giorno Successivo
                <i class="fas fa-chevron-right"></i>
            </button>

            <button class="btn btn-outline-primary filterTodayBtn" onclick="goToToday()">
                <i class="fas fa-calendar-day"></i>
                Oggi
            </button>
        </div>

        <!-- Statistiche visite -->
        <div class="visits-stats">
            <div class="stats-row">
                <div class="stat-item">
                    <div class="stat-icon bg-info">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-number">{{ $BookedTodayCount }}</span>
                        <span class="stat-label">Prenotate Oggi</span>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon bg-warning">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="stat-content">
                        <span {{-- class="stat-number">{{ count(array_filter($visite, fn($v) => $v['stato'] == 'presente')) }}</span> --}} class="stat-number">{{ $presentCount }}</span>

                        <span class="stat-label">Presenti</span>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon bg-success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-number">{{ $completedCount }}</span>
                        <span class="stat-label">Completato</span>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon bg-primary">
                        <i class="fas fa-file-medical"></i>
                    </div>
                    <div class="stat-content">
                        <span
                            class="stat-number">{{ count(array_filter($visite, fn($v) => $v['referto_presente'])) }}</span>
                        <span class="stat-label">Con Referto</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Elenco Visite</h4>
                <div class="card-actions">
                    <button class="btn btn-outline-success btn-sm" onclick="exportVisite()">
                        <i class="fas fa-download"></i>
                        Esporta
                    </button>
                </div>
            </div>
            <div class="card-body">


            </div>
        </div>
        <!-- Confirm Presence Modal -->
        <div class="modal fade" id="confirmPresenceModal" tabindex="-1" aria-labelledby="confirmPresenceLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0">
                    <div class="modal-header border-0 justify-content-center">
                        <h5 class="modal-title text-center w-100" id="confirmPresenceLabel">Conferma Presenza</h5>
                        <button type="button" class="close btn btn-close" data-bs-dismiss="modal" aria-label="Chiudi">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body text-center">
                        Confermi che il paziente è presente?
                    </div>
                    <div class="modal-footer justify-content-center border-0">
                        <button type="button" class="btn btn-secondary btn-close"
                            data-bs-dismiss="modal">Annulla</button>
                        <button type="button" class="btn btn-success" id="confirmPresenceBtn">Conferma</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Complete Visit Modal -->
        <div class="modal fade" id="completeVisitModal" tabindex="-1" aria-labelledby="completeVisitLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0">
                    <div class="modal-header border-0 justify-content-center">
                        <h5 class="modal-title text-center w-100" id="completeVisitLabel">Conferma Completamento</h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Chiudi">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body text-center">
                        Confermi che la visita è stata completata?
                    </div>
                    <div class="modal-footer justify-content-center border-0">
                        <button type="button" class="btn btn-secondary btn-close"
                            data-bs-dismiss="modal">Annulla</button>
                        <button type="button" class="btn btn-success" id="confirmCompleteVisitBtn">Conferma</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cancel Visit Modal -->
        <div class="modal fade" id="cancelVisitModal" tabindex="-1" aria-labelledby="cancelVisitLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0">
                    <div class="modal-header border-0 justify-content-center">
                        <h5 class="modal-title text-center w-100" id="cancelVisitLabel">Conferma Disdetta</h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Chiudi">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body text-center">
                        Sei sicuro di voler disdire questa visita?
                    </div>
                    <div class="modal-footer justify-content-center border-0">
                        <button type="button" class="btn btn-secondary btn-close"
                            data-bs-dismiss="modal">Annulla</button>
                        <button type="button" class="btn btn-danger" id="confirmCancelVisitBtn">Disdici</button>
                    </div>
                </div>
            </div>
        </div>



        <!-- Modal per visualizzare referto -->
        <div class="modal" id="refertoModal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title">Referto Visita</h3>
                    <button class="modal-close" onclick="closeModal('refertoModal')">&times;</button>
                </div>
                <div class="modal-body">
                    <div id="refertoContent">
                        <!-- Contenuto dinamico -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" onclick="closeModal('refertoModal')">Chiudi</button>
                    <button class="btn btn-primary" onclick="printReferto()">
                        <i class="fas fa-print"></i>
                        Stampa Referto
                    </button>
                </div>
            </div>
        </div>
        <div class="modal fade" id="deleteAppointmentModal" tabindex="-1" aria-labelledby="deleteAppointmentLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered"> <!-- Ensures it's vertically and horizontally centered -->
                <div class="modal-content border-0">
                    <div class="modal-header border-0 justify-content-center">
                        <h5 class="modal-title text-center w-100">Conferma Eliminazione</h5>
                        <button style="border: none;background:transparent;font-size:19px" type="button"
                            class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi">
                            &times;
                        </button>

                    </div>

                    <div class="modal-body text-center">
                        Sei sicuro di voler eliminare questo appuntamento?
                    </div>

                    <div class="modal-footer justify-content-center border-0">
                        <button type="button" class="btn btn-success btn-close" data-bs-dismiss="modal">Annulla</button>
                        <button type="button" id="confirmAppointmentDeleteBtn" class="btn btn-danger">Elimina</button>
                    </div>
                </div>
            </div>
        </div>




        <script>

                $('#filterDate').on('input', function() {
                let val = $(this).val().replace(/\D/g, '');
                if (val.length >= 2) val = val.substring(0,2) + '/' + val.substring(2);
                if (val.length >= 5) val = val.substring(0,5) + '/' + val.substring(5,9);
                $(this).val(val);
            });
            $('#deleteAppointmentModal .btn-close').click(function() {
                $('#deleteAppointmentModal').modal('hide');
            });
            $('#confirmPresenceModal .btn-close').click(function() {
                $('#confirmPresenceModal').modal('hide');
            });
            $('#completeVisitModal .btn-close').click(function() {
                $('#completeVisitModal').modal('hide');
            });
            $('#cancelVisitModal .btn-close').click(function() {
                $('#cancelVisitModal').modal('hide');
            });
            $(document).ready(function() {

                $("#filterDoctor").select2({
                    width: '100%',
                    placeholder: 'Seleziona'
                });

                let selectedAppointmentId = null;

                // Show modal when delete button is clicked
                $(document).on('click', '.deleteAppointmentBtn', function() {
                    selectedAppointmentId = $(this).data('id');
                    $('#deleteAppointmentModal').modal('show');
                });

                // On confirm delete
                $('#confirmAppointmentDeleteBtn').on('click', function() {
                    if (!selectedAppointmentId) return;

                    $.ajax({
                        url: "{{ route('visit.destroy', ':id') }}".replace(':id',
                            selectedAppointmentId),
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            $('#deleteAppointmentModal').modal('hide');

                            toastr.options = {
                                "closeButton": true,
                                "progressBar": true,
                                "timeOut": 2000
                            };

                            if (response.success) {
                                toastr.success(response.message);
                                setTimeout(() => filterResults(), 2000); // Refresh appointment list
                            } else {
                                toastr.error(response.message);
                            }
                        },
                        error: function() {
                            $('#deleteAppointmentModal').modal('hide');
                            toastr.error("Si è verificato un errore. Riprova.");
                        }
                    });
                });
            });

            // document.addEventListener('DOMContentLoaded', function() {
            //     // Inizializza la data corrente
            //     filterResults();

            //     $(document).on('input change', '#searchInput, #filterDate, #filterStatus, #filterDoctor', function() {
            //         filterResults();
            //     });
            // });

            let debounceTimeout = null;
            $(document).ready(function() {
                filterResults(); // Initial load

                $(document).on('input', '#searchInput', function() {
                    clearTimeout(debounceTimeout);
                    debounceTimeout = setTimeout(() => {
                        filterResults();
                        console.log("on input debounce");
                    }, 300);
                });

                $(document).on('change', '#filterDate, #filterStatus, #filterDoctor', function() {
                    filterResults();
                    console.log("on change filterAge");
                });
            });

            let currentDate = new Date();
            let fp; // flatpickr instance

            setTimeout(() => {
                fp = flatpickr("#filterDate", {
                    dateFormat: "d/m/Y",
                    defaultDate: currentDate,
                    allowInput: true,
                    minDate: "01/01/1900",
                    onChange: function (selectedDates, dateStr) {
                        if (selectedDates.length > 0) {
                            currentDate = selectedDates[0];
                            updateDateDisplay();
                            filterResults();
                        }
                    },
                    onReady: function(selectedDates, dateStr, instance) {
        const clearBtn = document.createElement("button");
        clearBtn.textContent = "Clear";
        clearBtn.type = "button";
        clearBtn.classList.add("flatpickr-clear", "btn", "btn-primary");
        clearBtn.addEventListener("click", function() {
            instance.clear();
            currentDate = new Date();
            updateDateDisplay();
            instance.close();
        });
        instance.calendarContainer.appendChild(clearBtn);
    }
                });
            }, 200);

            function changeDate(days) {
                currentDate.setDate(currentDate.getDate() + days);
                updateDateDisplay();
                if (fp) fp.setDate(currentDate, true);
                filterResults();
            }

            function goToToday() {
                currentDate = new Date();
                updateDateDisplay();
                if (fp) fp.setDate(currentDate, true);
                filterResults();
            }
            var selectedVisitId = null;

            // Trigger the modal when button is clicked
            function markAsPresent(id) {
                selectedVisitId = id;
                $('#confirmPresenceModal').modal('show');
            }

            // When user confirms
            $('#confirmPresenceBtn').on('click', function() {
                if (!selectedVisitId) return;

                $.ajax({
                    url: "{{ route('visit.update-status', ':id') }}".replace(':id', selectedVisitId),
                    type: "PUT",
                    data: {
                        _token: "{{ csrf_token() }}",
                        status: 'present'
                    },
                    success: function(response) {
                        $('#confirmPresenceModal').modal('hide');
                        toastr.success('Presenza confermata!');
                        setTimeout(() => filterResults(), 1500);

                    },
                    error: function() {
                        $('#confirmPresenceModal').modal('hide');
                        // alert('Errore durante l\'aggiornamento dello stato.');
                    }
                });
            });
            var selectedVisitId = null;

            // Complete Visit
            function completeVisit(id) {
                selectedVisitId = id;
                $('#completeVisitModal').modal('show');
            }

            $('#confirmCompleteVisitBtn').on('click', function() {
                if (!selectedVisitId) return;

                $.ajax({
                    url: "{{ route('visit.update-status', ':id') }}".replace(':id', selectedVisitId),
                    type: "PUT",
                    data: {
                        _token: "{{ csrf_token() }}",
                        status: 'completed'
                    },
                    success: function(response) {
                        $('#completeVisitModal').modal('hide');
                        toastr.success('Visita completata!');
                        setTimeout(() => filterResults(), 1500);
                    },
                    error: function() {
                        $('#completeVisitModal').modal('hide');
                        toastr.error("Errore durante il completamento della visita.");
                    }
                });
            });

            // Cancel Visit
            function cancelVisit(id) {
                selectedVisitId = id;
                $('#cancelVisitModal').modal('show');
            }

            $('#confirmCancelVisitBtn').on('click', function() {
                if (!selectedVisitId) return;

                $.ajax({
                    url: "{{ route('visit.update-status', ':id') }}".replace(':id', selectedVisitId),
                    type: "PUT",
                    data: {
                        _token: "{{ csrf_token() }}",
                        status: 'cancelled'
                    },
                    success: function(response) {
                        $('#cancelVisitModal').modal('hide');
                        toastr.success('Visita disdetta!');
                        setTimeout(() => filterResults(), 1500);
                    },
                    error: function() {
                        $('#cancelVisitModal').modal('hide');
                        toastr.error("Errore durante la disdetta della visita.");
                    }
                });
            });


            function updateDateDisplay() {
                const dateStr = currentDate.toLocaleDateString('it-IT');
                document.getElementById('currentDateDisplay').textContent = dateStr;
                document.getElementById('filterDate').value = dateStr;
            }

           

            // Filtri
            document.getElementById('searchInput').addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = document.querySelectorAll('#visiteTable tbody tr');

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
                const rows = document.querySelectorAll('#visiteTable tbody tr');

                rows.forEach(row => {
                    const rowStatus = row.getAttribute('data-status');
                    if (!filterStatus || rowStatus === filterStatus) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });

            document.getElementById('filterDoctor').addEventListener('change', function() {
                const filterDoctor = this.value;
                const rows = document.querySelectorAll('#visiteTable tbody tr');

                rows.forEach(row => {
                    const rowDoctor = row.getAttribute('data-doctor');
                    if (!filterDoctor || rowDoctor === filterDoctor) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });

           

            // Funzioni azioni
            function viewVisitDetails(id) {
                // alert(`Visualizzazione dettagli visita ID: ${id} (simulazione)`);
            }



            function filterResults(page = 1) {
                const searchTerm = $('#searchInput').val().toLowerCase().trim();
                const filterDate = $('#filterDate').val() ?? 'all';
                const filterStatus = $('#filterStatus').val() ?? 'all';
                const filterDoctor = $('#filterDoctor').val() ?? 'all';
                $.ajax({
                    url: '{{ route('visit-filter') }}',
                    method: 'GET',
                    data: {
                        searchText: searchTerm,
                        appointment_date: filterDate,
                        status: filterStatus,
                        page: page,
                        doctor_id: filterDoctor,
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

            // function completeVisit(id) {
            //     if (confirm('Confermi che la visita è stata completata?')) {
            //         $.ajax({
            //             url: "{{ route('visit.update-status', ':id') }}".replace(':id', id),
            //             type: "PUT",
            //             data: {
            //                 _token: "{{ csrf_token() }}",
            //                 status: 'completed'
            //             },
            //             success: function(response) {
            //                 location.reload();
            //             }
            //         });
            //     }
            // }

            // function cancelVisit(id) {
            //     if (confirm('Sei sicuro di voler disdire questa visita?')) {
            //         $.ajax({
            //             url: "{{ route('visit.update-status', ':id') }}".replace(':id', id),
            //             type: "PUT",
            //             data: {
            //                 _token: "{{ csrf_token() }}",
            //                 status: 'cancelled'
            //             },
            //             success: function(response) {
            //                 location.reload();
            //             }
            //         });
            //     }
            // }

            function editVisit(id) {
                window.location.href = `index.php?page=nuovo-appuntamento&edit=${id}`;
            }

            function createFattura(id) {
                // if (confirm('Vuoi creare una fattura per questa visita?')) {
                //     // alert('Fattura creata (simulazione)');
                //     location.reload();
                // }
            }

            function viewFattura(fatturaId) {
                // alert(`Visualizzazione fattura: ${fatturaId} (simulazione)`);
            }

            function viewReferto(id) {
                // Simula caricamento referto
                const content = `
        @php
            $visita = collect($visite)->firstWhere('id', 2);
        @endphp
        <div class="referto-content">
            <div class="referto-header">
                <h4>Referto Visita Specialistica</h4>
                <p><strong>Data:</strong> {{ \Carbon\Carbon::parse($visita['data_visita'])->format('d/m/Y') }}</p>
                <p><strong>Paziente:</strong> {{ $visita['paziente_nome'] }} {{ $visita['paziente_cognome'] }}</p>
                <p><strong>Dottore:</strong> {{ $visita['dottore'] }}</p>
            </div>
            <div class="referto-body">
                <h5>Descrizione della Visita:</h5>
                <p>{{ $visita['referto_testo'] }}</p>

                <h5>Prescrizioni:</h5>
                <ul>
                    <li>Biopsia escissionale nevo lombare sx</li>
                    <li>Controllo dermatologico tra 6 mesi</li>
                    <li>Protezione solare SPF 50+</li>
                </ul>

                <h5>Note:</h5>
                <p>{{ $visita['note_accettazione'] ?? 'Paziente informata sulla procedura. Fissare appuntamento per biopsia.' }}</p>
            </div>
        </div>
    `;

                document.getElementById('refertoContent').innerHTML = content;
                showModal('refertoModal');
            }

            function printReferto() {
                window.print();
            }

            function exportVisite() {
                // alert('Esportazione visite (simulazione)');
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

            // Inizializza
            document.addEventListener('DOMContentLoaded', function() {
                // updateDateDisplay();
            });
        </script>
    </div>
@endsection
