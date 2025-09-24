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
        // Simulazione dati visite per medici
        $dottori = [
            1 => 'Dr. Bianchi',
            2 => 'Dr.ssa Rossi',
            3 => 'Dr. Lupoli',
            4 => 'Dr.ssa Ferrari',
        ];
        
        // Ottieni dottore corrente (in un'app reale da sessione/login)
        $dottore_corrente_id = isset($_GET['dottore']) ? (int) $_GET['dottore'] : 1;
        $dottore_corrente = $dottori[$dottore_corrente_id];
        
        // Simulazione visite del dottore corrente
        $visite_dottore = [
            [
                'id' => 1,
                'paziente_nome' => 'Mario Rossi',
                'paziente_id' => 1,
                'data_visita' => '2025-06-17',
                'orario' => '09:00',
                'durata' => 30,
                'specializzazione' => 'Cardiologia',
                'prestazioni' => ['Visita Cardiologica', 'ECG'],
                'stato' => 'booked',
                'telefono_paziente' => '333-1234567',
                'note_prenotazione' => 'Prima visita - dolore al petto',
                'referto_presente' => false,
                'referto_testo' => null,
            ],
            [
                'id' => 2,
                'paziente_nome' => 'Elena Bianchi',
                'paziente_id' => 2,
                'data_visita' => '2025-06-17',
                'orario' => '09:30',
                'durata' => 45,
                'specializzazione' => 'Cardiologia',
                'prestazioni' => ['Ecocardiogramma'],
                'stato' => 'present',
                'telefono_paziente' => '333-2222222',
                'note_prenotazione' => 'Controllo post-intervento',
                'referto_presente' => false,
                'referto_testo' => null,
            ],
            [
                'id' => 3,
                'paziente_nome' => 'Giuseppe Verdi',
                'paziente_id' => 3,
                'data_visita' => '2025-06-17',
                'orario' => '10:15',
                'durata' => 30,
                'specializzazione' => 'Cardiologia',
                'prestazioni' => ['Visita di Controllo'],
                'stato' => 'completed',
                'telefono_paziente' => '333-3333333',
                'note_prenotazione' => 'Controllo terapia anticoagulante',
                'referto_presente' => true,
                'referto_testo' => 'Paziente in buone condizioni. Terapia anticoagulante ben tollerata. INR nei range terapeutici. Controllo tra 3 mesi.',
            ],
            [
                'id' => 4,
                'paziente_nome' => 'Anna Rossi',
                'paziente_id' => 4,
                'data_visita' => '2025-06-17',
                'orario' => '11:00',
                'durata' => 30,
                'specializzazione' => 'Cardiologia',
                'prestazioni' => ['Visita Cardiologica'],
                'stato' => 'booked',
                'telefono_paziente' => '333-4444444',
                'note_prenotazione' => 'Paziente ipertesa - controllo pressione',
                'referto_presente' => false,
                'referto_testo' => null,
            ],
            [
                'id' => 5,
                'paziente_nome' => 'Roberto Neri',
                'paziente_id' => 5,
                'data_visita' => '2025-06-18',
                'orario' => '14:00',
                'durata' => 60,
                'specializzazione' => 'Cardiologia',
                'prestazioni' => ['Visita Cardiologica', 'Holter ECG'],
                'stato' => 'booked',
                'telefono_paziente' => '333-5555555',
                'note_prenotazione' => 'Prima visita - palpitazioni',
                'referto_presente' => false,
                'referto_testo' => null,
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
                case 'cancelled':
                    return '<span class="badge badge-danger"><i class="fas fa-times-circle"></i> Disdetto</span>';
                default:
                    return '<span class="badge badge-secondary">Sconosciuto</span>';
            }
        }
        ?>



        <div class="page-header row align-items-center">
            <div class="col-12 col-md-12 leftcolm">
                <div class="page_header_left">
                    <h2 class="page-title">Calendario Visite </h2>
                    <p class="page-subtitle">Gestisci le tue visite e inserisci i referti</p>
                </div>
            </div>
        </div>
        <div class="calendar-controls">
            <div class="doctor-selector">
                <label for="selectDoctor" class="form-label">Dottore:</label>
                <select id="selectDoctor" class="form-control form-select" onchange="changeDottore(this.value)">

                    @if ($doctors->isNotEmpty())
                        @foreach ($doctors as $doctor)
                            <option value="{{ $doctor->id }}">{{ $doctor->first_name . ' ' . $doctor->last_name }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>

            <div class="calendar-navigation">
                <button class="btn btn-outline-primary" onclick="changeMonth(-1)">

                    <i class="fas fa-chevron-left"></i>
                    Mese Precedente
                    <i class="fas fa-calendar-day"></i>
                </button>

                <div class="current-month" id="currentMonth">
                    Giugno 2025
                </div>

                <button class="btn btn-outline-primary" onclick="changeMonth(1)">
                    <i class="fas fa-calendar-day"></i>
                    Mese Successivo
                    <i class="fas fa-chevron-right"></i>
                </button>

                <button class="btn btn-outline-primary" onclick="goToToday()">
                    <i class="fas fa-calendar-day"></i>
                    Oggi
                </button>
            </div>
        </div>

        <!-- Calendario mensile -->
        <div class="calendar-container">
            <div class="calendar-grid">
                <!-- Header giorni della settimana -->
                <div class="calendar-header">
                    <div class="day-header">Lun</div>
                    <div class="day-header">Mar</div>
                    <div class="day-header">Mer</div>
                    <div class="day-header">Gio</div>
                    <div class="day-header">Ven</div>
                    <div class="day-header">Sab</div>
                    <div class="day-header">Dom</div>
                </div>

                <!-- Giorni del mese -->
                <div class="calendar-days" id="calendarDays">
                    <!-- Generato dinamicamente da JavaScript -->
                </div>
            </div>
        </div>

        <!-- Dettaglio giorno selezionato -->
        <div class="day-detail" id="dayDetail" style="display: none;">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Visite del <span id="selectedDate"></span></h4>
                    <button class="btn btn-outline-secondary btn-sm" onclick="closeDayDetail()">
                        <i class="fas fa-times"></i>
                        Chiudi
                    </button>
                </div>
                <div class="card-body">
                    <div id="dayVisits">
                        <!-- Contenuto dinamico -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal per gestire visita -->
        <div class="modal" id="visitModal">
            <div class="modal-content large-modal">
                <div class="modal-header">
                    <h3 class="modal-title">Gestione Visita</h3>
                    <button class="modal-close" onclick="closeModal('visitModal')">&times;</button>
                </div>
                <div class="modal-body">
                    <div id="visitContent">
                        <!-- Contenuto dinamico -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" onclick="closeModal('visitModal')">Chiudi</button>
                    <div id="visitActions">
                        <!-- Pulsanti dinamici -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal per inserire/modificare referto -->
        <div class="modal" id="refertoModal">
            <div class="modal-content large-modal">
                <div class="modal-header">
                    <h3 class="modal-title">Referto Visita</h3>
                    <button class="modal-close" onclick="closeModal('refertoModal')">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="refertoForm">
                        <input type="hidden" id="visitId" name="appointment_id">

                        <div class="patient-summary" id="patientSummary">
                            <!-- Info paziente -->
                        </div>

                        <div class="form-group">
                            <label for="descrizioneVisita" class="form-label">Descrizione della Visita *</label>
                            <textarea id="descrizioneVisita" name="description" class="form-control" rows="4" required
                                placeholder="Descrivi l'esito della visita..."></textarea>
                        </div>

                        <div class="form-group">
                            <label for="diagnosi" class="form-label">Diagnosi</label>
                            <textarea id="diagnosi" name="diagnosis" class="form-control" rows="3"
                                placeholder="Diagnosi o impressione clinica..."></textarea>
                        </div>

                        <div class="form-group">
                            <label for="prescrizioni" class="form-label">Prescrizioni e Terapie</label>
                            <textarea id="prescrizioni" name="prescriptions_and_therapies" class="form-control" rows="4"
                                placeholder="Farmaci prescritti, terapie consigliate, esami da effettuare..."></textarea>
                        </div>

                        <div class="form-group">
                            <label for="noteAggiuntive" class="form-label">Note Aggiuntive</label>
                            <textarea id="noteAggiuntive" name="report_notes" class="form-control" rows="2"
                                placeholder="Eventuali note aggiuntive..."></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-col-2">
                                <div class="form-group">
                                    <label for="prossimoControllo" class="form-label">Prossimo Controllo</label>
                                    <input type="text" id="next_check" placeholder="dd/mm/yyyy" name="next_checkup_date" class="form-control">
                                </div>
                            </div>
                            <div class="form-col-2">
                                <div class="form-group">
                                    <label for="urgenzaControllo" class="form-label">Urgenza Controllo</label>
                                    <select id="urgenzaControllo" name="urgency" class="form-control form-select">
                                        <option value="normale">Normale</option>
                                        <option value="importante">Importante</option>
                                        <option value="urgente">Urgente</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" onclick="closeModal('refertoModal')">Annulla</button>
                    <button class="btn btn-success" id="saveRefertoBtn"  style="font-size:13px" onclick="saveReferto()">
                        <i class="fas fa-save"></i>
                        Salva Referto
                    </button>
                    <button class="btn btn-primary" onclick="saveAndPrint()">
                        <i class="fas fa-print"></i>
                        Salva e Stampa
                    </button>
                </div>
            </div>
        </div>

        <style>
            .calendar-controls {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 25px;
                padding: 20px;
                background: white;
                border-radius: var(--border-radius);
                box-shadow: var(--shadow);
            }

            .doctor-selector {
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .doctor-selector label {
                font-weight: 600;
                color: var(--text-color);
                margin-bottom: 0;
            }

            .calendar-navigation {
                display: flex;
                align-items: center;
                gap: 15px;
            }

            .calendar-navigation button {
                border-radius: var(--border-radius);
            }

            .current-month {
                font-size: 20px;
                font-weight: 600;
                color: var(--primary-color);
                min-width: 150px;
                text-align: center;
            }

            .calendar-container {
                background: white;
                border-radius: var(--border-radius);
                box-shadow: var(--shadow);
                padding: 20px;
                margin-bottom: 25px;
            }

            .calendar-grid {
                display: grid;
                grid-template-columns: repeat(7, 1fr);
                gap: 1px;
                background: var(--border-color);
                border-radius: var(--border-radius);
                overflow: hidden;
            }

            .calendar-header {
                display: contents;
            }

            .day-header {
                background: var(--primary-color);
                color: white;
                padding: 15px 10px;
                text-align: center;
                font-weight: 600;
                font-size: 14px;
            }

            .calendar-days {
                display: contents;
            }

            .calendar-day {
                background: white;
                min-height: 100px;
                padding: 8px;
                cursor: pointer;
                transition: var(--transition);
                position: relative;
                border: 2px solid transparent;
            }

            .calendar-day:hover {
                background: rgba(208, 17, 35, 0.05);
            }

            .calendar-day.today {
                border-color: var(--primary-color);
                background: rgba(208, 17, 35, 0.1);
            }

            .calendar-day.selected {
                background: var(--primary-color);
                color: white;
            }

            .calendar-day.other-month {
                background: #f8f9fa;
                color: var(--text-muted);
            }

            .day-number {
                font-weight: 600;
                font-size: 16px;
                margin-bottom: 5px;
            }

            .day-visits {
                display: flex;
                flex-direction: column;
                gap: 2px;
            }

            .visit-indicator {
                background: var(--primary-color);
                color: white;
                padding: 2px 4px;
                border-radius: 3px;
                font-size: 10px;
                text-align: center;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .visit-indicator.present {
                background: var(--warning-color);
                color: #212529;
            }

            .visit-indicator.completed {
                background: var(--success-color);
            }

            .day-detail {
                margin-bottom: 25px;
            }

            .visit-card {
                border: 1px solid var(--border-color);
                border-radius: var(--border-radius);
                padding: 20px;
                margin-bottom: 15px;
                transition: var(--transition);
            }

            .visit-card:hover {
                border-color: var(--primary-color);
                box-shadow: var(--shadow);
            }

            .visit-header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                margin-bottom: 15px;
            }

            .visit-time {
                background: var(--primary-color);
                color: white;
                padding: 8px 12px;
                border-radius: var(--border-radius);
                font-weight: 600;
                font-size: 16px;
            }

            .visit-patient {
                flex: 1;
                margin-left: 15px;
            }

            .visit-patient h5 {
                margin: 0 0 5px 0;
                color: var(--text-color);
            }

            .visit-patient .patient-details {
                color: var(--text-light);
                font-size: 14px;
            }

            .visit-body {
                margin-bottom: 15px;
            }

            .prestazioni-tags {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
                margin-bottom: 10px;
            }

            .prestazione-tag {
                background: rgba(23, 162, 184, 0.1);
                color: var(--info-color);
                padding: 4px 8px;
                border-radius: 12px;
                font-size: 12px;
                font-weight: 500;
            }

            .visit-actions {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }

            .patient-summary {
                background: var(--background-color);
                border-radius: var(--border-radius);
                padding: 15px;
                margin-bottom: 20px;
            }

            .patient-summary h5 {
                color: var(--primary-color);
                margin-bottom: 10px;
            }

            .patient-summary .summary-row {
                display: flex;
                justify-content: space-between;
                margin-bottom: 5px;
            }

            .large-modal {
                max-width: 800px;
            }

            @media (max-width: 768px) {
                .calendar-controls {
                    flex-direction: column;
                    gap: 15px;
                }

                .calendar-navigation {
                    flex-wrap: wrap;
                    justify-content: center;
                    gap: 10px;
                }

                .current-month {
                    min-width: auto;
                }

                .calendar-day {
                    min-height: 80px;
                    padding: 5px;
                }

                .day-number {
                    font-size: 14px;
                }

                .visit-indicator {
                    font-size: 9px;
                    padding: 1px 3px;
                }

                .visit-header {
                    flex-direction: column;
                    gap: 10px;
                }

                .visit-patient {
                    margin-left: 0;
                }

                .visit-actions {
                    justify-content: center;
                }
            }
        </style>

        <script>
            let currentDate = new Date();
            let selectedDate = null;
            let visiteData = null;

            document.addEventListener('DOMContentLoaded', function() {
                doctorId = $("#selectDoctor").val();
                changeDottore(doctorId);
            });
            setTimeout(() => {
                    flatpickr("#next_check", {
                        dateFormat: "d/m/Y",
                        allowInput: true,
                        minDate: "01/01/1900",
                        // maxDate: "today"
                    });
                }, 200);
                $('#next_check').on('input', function() {
                let val = $(this).val().replace(/\D/g, '');
                if (val.length >= 2) val = val.substring(0,2) + '/' + val.substring(2);
                if (val.length >= 5) val = val.substring(0,5) + '/' + val.substring(5,9);
                $(this).val(val);
            });

            function changeDottore(doctorId) {
                fetchDoctorAppointmentDetail(doctorId, currentDate);
            }

            function fetchDoctorAppointmentDetail(doctorId, currentDate) {
                var url = "{{ route('doctor.appointments') }}";
                var formattedDate = currentDate.toISOString().split('T')[0];
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        doctor_id: doctorId,
                        current_date: formattedDate
                    },
                    success: function(response) {
                        visiteData = response.data;

                        console.log("Visite Data", visiteData);
                        generateCalendar(response.data);

                    }
                });

            }


            function changeMonth(direction) {
                currentDate.setMonth(currentDate.getMonth() + direction);
                doctorId = $("#selectDoctor").val();
                fetchDoctorAppointmentDetail(doctorId, currentDate);
            }

            function goToToday() {
                currentDate = new Date();
                doctorId = $("#selectDoctor").val();
                // generateCalendar();
                fetchDoctorAppointmentDetail(doctorId, currentDate);
            }

            function generateCalendar(cellData) {
                closeDayDetail();
                const year = currentDate.getFullYear();
                const month = currentDate.getMonth();

                // Aggiorna header mese
                const monthNames = [
                    'Gennaio', 'Febbraio', 'Marzo', 'Aprile', 'Maggio', 'Giugno',
                    'Luglio', 'Agosto', 'Settembre', 'Ottobre', 'Novembre', 'Dicembre'
                ];
                document.getElementById('currentMonth').textContent = `${monthNames[month]} ${year}`;

                // Genera i giorni
                const firstDay = new Date(year, month, 1);
                const lastDay = new Date(year, month + 1, 0);
                const startDate = new Date(firstDay);
                startDate.setDate(startDate.getDate() - (firstDay.getDay() || 7) + 1);

                const calendarDays = document.getElementById('calendarDays');
                calendarDays.innerHTML = '';

                for (let i = 0; i < 42; i++) {
                    const cellDate = new Date(startDate.getTime()); // Clone the original date correctly
                    cellDate.setDate(cellDate.getDate() + i); // Now increment from the base

                    const formattedDate = cellDate.getFullYear() + '-' +
                        String(cellDate.getMonth() + 1).padStart(2, '0') + '-' +
                        String(cellDate.getDate()).padStart(2, '0');

                    const dayData = visiteData[formattedDate] || [];

                    const dayElement = createDayElement(cellDate, month, dayData);
                    calendarDays.appendChild(dayElement);
                }

            }

            // function createDayElement(date, currentMonth,appointments = []) {
            //     const dayElement = document.createElement('div');
            //     dayElement.className = 'calendar-day';

            //     const isCurrentMonth = date.getMonth() === currentMonth;
            //     const isToday = isDateToday(date);

            //     if (!isCurrentMonth) {
            //         dayElement.classList.add('other-month');
            //     }

            //     if (isToday) {
            //         dayElement.classList.add('today');
            //     }

            //     const dateStr = date.toISOString().split('T')[0];
            //     dayElement.setAttribute('data-date', dateStr);

            //     // Numero del giorno
            //     const dayNumber = document.createElement('div');
            //     dayNumber.className = 'day-number';
            //     dayNumber.textContent = date.getDate();
            //     dayElement.appendChild(dayNumber);

            //     // Visite del giorno
            //     const dayVisits = document.createElement('div');
            //     dayVisits.className = 'day-visits';

            //     const visiteGiorno = visiteData.filter(v => v.data_visita === dateStr);
            //     visiteGiorno.forEach(visita => {
            //         const visitIndicator = document.createElement('div');
            //         visitIndicator.className = `visit-indicator ${visita.stato}`;
            //         visitIndicator.textContent = `${visita.orario} ${visita.paziente_nome}`;
            //         dayVisits.appendChild(visitIndicator);
            //     });

            //     dayElement.appendChild(dayVisits);

            //     // Click handler
            //     dayElement.addEventListener('click', () => selectDay(date, dayElement));

            //     return dayElement;
            // }
            function createDayElement(date, currentMonth, appointments = []) {
                const dayElement = document.createElement('div');
                dayElement.className = 'calendar-day';

                const isCurrentMonth = date.getMonth() === currentMonth;
                const isToday = isDateToday(date);

                if (!isCurrentMonth) {
                    dayElement.classList.add('other-month');
                }

                if (isToday) {
                    dayElement.classList.add('today');
                }

                const dateStr = date.toISOString().split('T')[0];
                dayElement.setAttribute('data-date', dateStr);

                // Day number
                const dayNumber = document.createElement('div');
                dayNumber.className = 'day-number';
                dayNumber.textContent = date.getDate();
                dayElement.appendChild(dayNumber);

                // Appointments
                const dayVisits = document.createElement('div');
                dayVisits.className = 'day-visits';

                appointments.forEach(visita => {
                    const visitIndicator = document.createElement('div');
                    visitIndicator.className = `visit-indicator ${visita.status}`;
                    const customerName = visita.customer ?
                        `${visita.customer.first_name} ${visita.customer.last_name}` :
                        '';
                    visitIndicator.textContent = `${visita.appointment_time} - ${customerName}`;
                    dayVisits.appendChild(visitIndicator);
                });

                dayElement.appendChild(dayVisits);

                dayElement.addEventListener('click', () => selectDay(date, dayElement));

                return dayElement;
            }


            function isDateToday(date) {
                const today = new Date();
                return date.toDateString() === today.toDateString();
            }

            function selectDay(date, dayElement) {
                // Rimuovi selezione precedente
                document.querySelectorAll('.calendar-day.selected').forEach(el => {
                    el.classList.remove('selected');
                });

                // Seleziona nuovo giorno
                dayElement.classList.add('selected');
                selectedDate = date;

                showDayDetail(date);
            }

            function showDayDetail(date) {
                const dateStr = date.getFullYear() + '-' +
                    String(date.getMonth() + 1).padStart(2, '0') + '-' +
                    String(date.getDate()).padStart(2, '0');

                const dayData = visiteData[dateStr] || [];

                console.log("dayData", dayData);

                document.getElementById('selectedDate').textContent = date.toLocaleDateString('it-IT', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });

                const dayVisitsContainer = document.getElementById('dayVisits');

                if (dayData.length === 0) {
                    dayVisitsContainer.innerHTML = '<p class="text-muted">Nessuna visita programmata per questo giorno.</p>';
                } else {
                    dayVisitsContainer.innerHTML = dayData.map(visita => createVisitCard(visita)).join('');
                }

                document.getElementById('dayDetail').style.display = 'block';
            }


            function createVisitCard(visita) {

                var fullName = visita.customer.first_name + " " + visita.customer.last_name;
                return `
        <div class="visit-card">
            <div class="visit-header">
                <div class="visit-time">${visita.appointment_time}</div>
                <div class="visit-patient">
                    <h5>${fullName}</h5>
                    <div class="patient-details">
                        Tel: ${visita.customer.phone1} | Durata: ${30}min
                    </div>
                </div>
                <div class="visit-status">
                    ${getStatoVisitaBadge(visita.status)}
                </div>
            </div>
            <div class="visit-body">
                <div class="prestazioni-tags">
                    ${ visita.exams ? visita.exams.map(p => `<span class="prestazione-tag">${p}</span>`).join('') : ''}
                </div>
                ${visita.note ? `<p><strong>Note:</strong> ${visita.note}</p>` : ''}
                ${visita.referto_presente ? `<p class="text-success"><i class="fas fa-file-medical"></i> Referto presente</p>` : ''}
            </div>
            <div class="visit-actions">
                <button class="btn btn-info btn-sm" onclick="viewVisitDetails(${visita.id})">
                    <i class="fas fa-eye"></i> Dettagli
                </button>
                ${visita.status === 'prenotato' ? `
                                                                                                                                                        <button class="btn btn-warning btn-sm" onclick="markPresent(${visita.id})">
                                                                                                                                                            <i class="fas fa-user-check"></i> Segna Presente
                                                                                                                                                        </button>
                                                                                                                                                    ` : ''}
                ${visita.status === 'presente' ? `
                                                                                                                                                        <button class="btn btn-success btn-sm" onclick="completeVisit(${visita.id})">
                                                                                                                                                            <i class="fas fa-check"></i> Completa
                                                                                                                                                        </button>
                                                                                                                                                    ` : ''}
                ${visita.referto_presente ? `
                                                                                                                                                        <button class="btn btn-primary btn-sm" onclick="editReferto(${visita.id})">
                                                                                                                                                            <i class="fas fa-edit"></i> Modifica Referto
                                                                                                                                                        </button>
                                                                                                                                                    ` : `
                                                                                                                                                        <button class="btn btn-primary btn-sm" id="createReportBtn" onclick="createReferto(${visita.id})" ${visita.status == 'completed' ? 'disabled' : ''}>
                                                                                                                                                            <i class="fas fa-file-medical"></i> Crea Referto
                                                                                                                                                        </button>
                                                                                                                                                         <a class="btn btn-primary btn-sm" target="_blank"
                                                                                                                                                            href="download-appointment/${visita.id}?action=print">
                                                                                                                                                                <i class="fas fa-file-medical"></i> Stampa Visita
                                                                                                                                                            </a>        
                                                                                                                                                    `}
            </div>
        </div>
    `;
            }

            function closeDayDetail() {
                document.getElementById('dayDetail').style.display = 'none';
                document.querySelectorAll('.calendar-day.selected').forEach(el => {
                    el.classList.remove('selected');
                });
            }

            function viewVisitDetails(visitId) {
                const visita = getVisitById(visitId);

                var fullName = visita.customer.first_name + " " + visita.customer.last_name;
                var doctorName=visita?.product?.doctor?.first_name + " " + visita?.product?.doctor?.last_name || 'N/A';
                var childCategoryName=visita?.product?.category?.name || '';
                var parentCategoryName=visita?.product?.category?.parent?.name || '';

                if (!visita) return;

                const content = `
        <div class="visit-details">
            <h4>Dettagli Visita</h4>
            <div class="details-grid">
                <div class="detail-row">
                    <strong>Paziente:</strong> ${fullName}
                </div>
                <div class="detail-row">
                    <strong>Medico:</strong> ${doctorName}
                </div>
                <div class="detail-row">
                    <strong>Nome della visita:</strong> ${childCategoryName+ (parentCategoryName==''?'': '('+parentCategoryName+')')}
                </div>
                <div class="detail-row">
                    <strong>Data e Ora:</strong> ${new Date(visita.appointment_date).toLocaleDateString('it-IT')} alle ${visita.appointment_time}
                </div>
                <div class="detail-row">
                    <strong>Durata:</strong> ${30} minuti
                </div>
                <div class="detail-row">
                    <strong>Telefono:</strong> ${visita.customer.phone1}
                </div>
                <div class="detail-row">
                    <strong>Prestazioni:</strong> ${visita.exams ? visita.exams.join(', '):''}
                </div>
                <div class="detail-row">
                    <strong>Note:</strong> ${visita.note || 'Nessuna nota'}
                </div>
                <div class="detail-row">
                    <strong>Stato:</strong> ${getStatoVisitaBadge(visita.status)}
                </div>
            </div>
        </div>
    `;

                document.getElementById('visitContent').innerHTML = content;
                document.getElementById('visitActions').innerHTML = '';
                showModal('visitModal');
            }

            function getVisitById(visitId) {
                for (const date in visiteData) {
                    const visit = visiteData[date].find(v => v.id === visitId);
                    if (visit) return visit;
                }
                return null; // not found
            }

            function markPresent(visitId) {
                // if (confirm('Confermi che il paziente è presente?')) {
                //     // Aggiorna i dati locali (in un'app reale faresti una chiamata AJAX)
                //     const visita = visiteData.find(v => v.id === visitId);
                //     if (visita) {
                //         visita.stato = 'present';
                //     }

                //     // alert('Paziente segnato come presente');
                //     generateCalendar();
                //     if (selectedDate) {
                //         showDayDetail(selectedDate);
                //     }
                // }
            }

            function completeVisit(visitId) {
                // if (confirm('Confermi che la visita è stata completata?')) {
                //     const visita = visiteData.find(v => v.id === visitId);
                //     if (visita) {
                //         visita.stato = 'completed';
                //     }

                //     // alert('Visita completata');
                //     generateCalendar();
                //     if (selectedDate) {
                //         showDayDetail(selectedDate);
                //     }
                // }
            }

            function createReferto(visitId) {
                const allVisits = Object.values(visiteData).flat();
                const visita = allVisits.find(v => v.id === visitId);


                if (!visita) return;

                // Popola form referto
                document.getElementById('visitId').value = visitId;
                document.getElementById('patientSummary').innerHTML = `
        <h5>Paziente: ${visita.customer.first_name}</h5>
        <div class="summary-row">
            <span>Data Visita:</span>
            <span>${new Date(visita.appointment_date).toLocaleDateString('it-IT')} - ${visita.appointment_time}</span>
        </div>
        <div class="summary-row">
            <span>Note Prenotazione:</span>
            <span>${visita.notes || 'Nessuna'}</span>
        </div>
    `;

                // Reset form
                document.getElementById('refertoForm').reset();
                document.getElementById('visitId').value = visita.product.id;
               document.getElementById('descrizioneVisita').value = visita?.product?.report?.description || '';
                document.getElementById('diagnosi').value = visita?.product?.report?.diagnosis || '';
                document.getElementById('prescrizioni').value = visita?.product?.report?.prescriptions_and_therapies || '';
                document.getElementById('noteAggiuntive').value = visita?.product?.report?.report_notes || '';
                document.getElementById('next_check').value = visita?.product?.report?.next_checkup_date || '';
                document.getElementById('urgenzaControllo').value = visita?.product?.report?.urgent_checkup || 'normale';


                showModal('refertoModal');
            }

            function editReferto(visitId) {

                console.log("VISIT ID ", visitId);
                return;

                // const visita = visiteData.find(v => v.id === visitId);
                // if (!visita) return;

                createReferto(visitId);

                // Popola con dati esistenti
                if (visita.referto_testo) {
                    document.getElementById('descrizioneVisita').value = visita.referto_testo;
                }
            }

            function saveReferto() {
                const form = document.getElementById('refertoForm');
                const formData = new FormData(form);

                $(".error-message").remove();
                // Clear previous errors
                document.querySelectorAll('.error-msg').forEach(el => el.textContent = '');

                let hasError = false;

                // Get all form values
                const appointmentId = parseInt(formData.get('appointment_id'));
                const description = formData.get('description')?.trim();
                const diagnosis = formData.get('diagnosis')?.trim();
                const prescriptions = formData.get('prescriptions_and_therapies')?.trim();
                const notes = formData.get('report_notes')?.trim();
                const nextCheckup = formData.get('next_checkup_date');
                const urgency = formData.get('urgency');

                // Validate appointment ID
                if (isNaN(appointmentId)) {
                    // alert("Errore: visita non selezionata.");
                    return;
                }

                // Validate required fields
                if (!description) {
                    showError('descrizioneVisita', 'La descrizione è obbligatoria.');
                    hasError = true;
                }

                // if (nextCheckup && !/^\d{4}-\d{2}-\d{2}$/.test(nextCheckup)) {
                //     showError('nextCheckup', 'Data non valida.');
                //     hasError = true;
                // }

                if (urgency && !['normale', 'importante', 'urgente'].includes(urgency)) {
                    showError('urgency', 'Urgenza non valida.');
                    hasError = true;
                }

                if (hasError) return;

                // Prepare data for POST
                const data = {
                    appointmentId: appointmentId,
                    description: description,
                    diagnosis: diagnosis,
                    prescriptions_and_therapies: prescriptions,
                    report_notes: notes,
                    next_checkup_date: nextCheckup,
                    urgent_checkup: urgency
                };

                // AJAX post to reports.store
                $.ajax({
                    url: "{{ route('reports.store') }}",
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    contentType: 'application/json',
                    data: JSON.stringify({
                        appointment_product_id: appointmentId,
                        description: description,
                        diagnosis: diagnosis,
                        prescriptions_and_therapies: prescriptions,
                        report_notes: notes,
                        next_checkup_date: nextCheckup,
                        urgent_checkup: urgency
                    }),
                    success: function(response) {
                        toastr.success('Referto salvato con successo.');
                        $(".error-message").remove();
                        closeModal('refertoModal');
                        const doctorId = $("#selectDoctor").val();
                        fetchDoctorAppointmentDetail(doctorId, currentDate);
                        if (selectedDate) {
                            showDayDetail(selectedDate);
                        }

                        const allVisits = Object.values(visiteData).flat();
                        const visita = allVisits.find(v => v.id === visitId);
                        if (visita) {
                            visita.referto_presente = true;
                            visita.referto_testo = data.description;
                        }


                        if (typeof selectedDate !== 'undefined' && selectedDate) {
                            showDayDetail(selectedDate);
                        }

                        // alert('Referto salvato con successo.');
                    },
                    error: function(xhr) {
                        $('.error-message').remove(); // Clear previous errors

                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            const errors = xhr.responseJSON.errors;

                            for (const field in errors) {
                                const input = document.querySelector('[name="report[' + field + ']"]');
                                if (input) {
                                    const error = document.createElement('div');
                                    error.className = 'error-message';
                                    error.style.color = 'red';
                                    error.style.fontSize = '0.85em';
                                    error.textContent = errors[field][0];
                                    input.parentNode.insertBefore(error, input.nextSibling);
                                }
                            }
                        } else {
                            alert('Errore durante il salvataggio del referto.');
                        }
                    }
                });

            }

            function showError(inputId, message) {
                const input = document.getElementById(inputId);

                // Remove existing error message if any
                const existingError = input.nextElementSibling;
                if (existingError && existingError.classList.contains('error-message')) {
                    existingError.remove();
                }

                // Create new error element
                const error = document.createElement('div');
                error.classList.add('error-message');
                error.style.color = 'red';
                error.style.fontSize = '0.85em';
                error.textContent = message;

                // Insert after the input field
                input.parentNode.insertBefore(error, input.nextSibling);
            }



            function saveAndPrint() {
                saveReferto();
            }

            function getStatoVisitaBadge(stato) {
                switch (stato) {
                    case 'booked':
                        return '<span class="badge badge-info"><i class="fas fa-calendar"></i> Prenotato</span>';
                    case 'present':
                        return '<span class="badge badge-warning"><i class="fas fa-user-check"></i> Presente</span>';
                    case 'completed':
                        return '<span class="badge badge-success"><i class="fas fa-check-circle"></i> Completato</span>';
                    default:
                        return '<span class="badge badge-secondary">Sconosciuto</span>';
                }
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
        </script>
    </div>
@endsection
