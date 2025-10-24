@extends('layout.master')
<link rel="stylesheet" href={{ asset('admin/css/delete-confirm-popup.css') }}>
<link rel="stylesheet" href="{{ asset('admin/css/custom2.css') }}">
<!-- Flatpickr CSS -->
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
        // Simulazione dati pazienti
        $pazienti = [
            [
                'id' => 1,
                'nome' => 'Mario',
                'cognome' => 'Rossi',
                'data_nascita' => '1975-03-15',
                'telefono' => '333-1234567',
                'email' => 'mario.rossi@email.com',
                'codice_fiscale' => 'RSSMRA75C15H501Z',
                'sesso' => 'M',
                'indirizzo' => 'Via Roma 123, 75100 Matera',
                'ultima_visita' => '2025-05-15',
                'stato' => 'attivo',
                'note' => 'Paziente diabetico',
            ],
            [
                'id' => 2,
                'nome' => 'Laura',
                'cognome' => 'Verdi',
                'data_nascita' => '1982-07-22',
                'telefono' => '333-7654321',
                'email' => 'laura.verdi@email.com',
                'codice_fiscale' => 'VRDLRA82L62H501Y',
                'sesso' => 'F',
                'indirizzo' => 'Via Napoli 456, 75100 Matera',
                'ultima_visita' => '2025-06-10',
                'stato' => 'attivo',
                'note' => null,
            ],
            [
                'id' => 3,
                'nome' => 'Giuseppe',
                'cognome' => 'Neri',
                'data_nascita' => '1960-11-08',
                'telefono' => '333-9876543',
                'email' => 'giuseppe.neri@email.com',
                'codice_fiscale' => 'NRIGPP60S08H501X',
                'sesso' => 'M',
                'indirizzo' => 'Via Bari 789, 75100 Matera',
                'ultima_visita' => '2025-04-20',
                'stato' => 'attivo',
                'note' => 'Ipertensione arteriosa',
            ],
            [
                'id' => 4,
                'nome' => 'Anna',
                'cognome' => 'Bianchi',
                'data_nascita' => '1990-12-03',
                'telefono' => '333-5555555',
                'email' => 'anna.bianchi@email.com',
                'codice_fiscale' => 'BNCNNA90T43H501W',
                'sesso' => 'F',
                'indirizzo' => 'Via Milano 321, 75100 Matera',
                'ultima_visita' => '2025-06-01',
                'stato' => 'attivo',
                'note' => null,
            ],
        ];
        
        function getEta($data_nascita)
        {
            $today = new DateTime();
            $nascita = new DateTime($data_nascita);
            return $nascita->diff($today)->y;
        }
        
        function getStatoPazienteBadge($stato)
        {
            switch ($stato) {
                case 'attivo':
                    return '<span class="badge badge-success"><i class="fas fa-check-circle"></i> Attivo</span>';
                case 'inattivo':
                    return '<span class="badge badge-warning"><i class="fas fa-pause-circle"></i> Inattivo</span>';
                case 'deceduto':
                    return '<span class="badge badge-danger"><i class="fas fa-times-circle"></i> Deceduto</span>';
                default:
                    return '<span class="badge badge-secondary">Sconosciuto</span>';
            }
        }
        ?>


        <div class="page-header row align-items-center">
            <div class="col-12 col-md-12 leftcolm">
                <div class="page_header_left">
                    <h2 class="page-title">Gestione Pazienti</h2>
                    <p class="page-subtitle">Visualizza e gestisci l'anagrafica dei pazienti</p>
                </div>
            </div>
        </div>

        <div class="filters">
            <div class="search-box">
                <label class="form-label text-center" for="">Cerca:</label>
                <div class="search-box">
                    <input type="text" class="form-control"
                        placeholder="Cerca per nome, cognome, telefono o codice fiscale..." id="searchInput">
                    <i class="fas fa-search"></i>
                </div>
            </div>

            <!-- <div class="status-filter">
                                                            <label for="filterStatus" class="form-label">Stato:</label>
                                                            <select class="form-control form-select" id="filterStatus">
                                                                <option value="">Tutti gli stati</option>
                                                                <option value="attivo">Attivo</option>
                                                                <option value="inattivo">Inattivo</option>
                                                                <option value="deceduto">Deceduto</option>
                                                            </select>
                                                        </div> -->

            <div class="age-filter">
                <label for="filterAge" class="form-label text-center">Età:</label>
                <select class="form-control form-select" id="filterAge" name="filter_age">
                    <option value="all">Tutte le età</option>
                    <option value="0-18">0 - 18 anni</option>
                    <option value="19-30">19 - 30 anni</option>
                    <option value="31-50">31 - 50 anni</option>
                    <option value="51-70">51 - 70 anni</option>
                    <option value="71-150">Oltre 70 anni</option>
                </select>
            </div>


            <div class="actions">
                <h2 style="visibility:hidden;text-align:left">New</h2>
                <button class="btn btn-primary mb-3" onclick="showAddPatientModal()">
                    <i class="fas fa-user-plus"></i>
                    Nuovo Paziente
                </button>
            </div>
        </div>

        <!-- Statistiche pazienti -->
        <div class="patient-stats">
            <div class="stats-row">
                <div class="stat-item">
                    <div class="stat-icon bg-primary">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-number">{{ $totalCustomers }}</span>
                        <span class="stat-label">Pazienti Totali</span>
                    </div>
                </div>
                <div class="stat-item d-none">
                    <div class="stat-icon bg-success">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-number"><?php echo count(array_filter($pazienti, fn($p) => $p['stato'] == 'attivo')); ?></span>
                        <span class="stat-label">Pazienti Attivi</span>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon bg-info">
                        <i class="fas fa-venus-mars"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-number">
                            {{ ($femaleCustomers ?? 'N/A') . 'F / ' . ($maleCustomers ?? 'N/A') . 'M' }}
                        </span>

                        <span class="stat-label">Distribuzione Sesso</span>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon bg-warning">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-number">{{ $todayAppointmentPatients }}</span>
                        <span class="stat-label">Visite Oggi</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Elenco Pazienti</h4>
                <div class="card-actions">
                    <a href="{{ route('patient_export')}}"><button class="btn btn-outline-success btn-sm" >
                        <i class="fas fa-download"></i>
                        Esporta
                    </button></a>
                    <button class="btn btn-outline-info btn-sm" onclick="printElenco()">
                        <i class="fas fa-print"></i>
                        Stampa
                    </button>
                </div>
            </div>
            <div class="card-body">

            </div>
        </div>

        <!-- Modal per aggiungere nuovo paziente -->
        {{-- <div class="modal fade" id="addPatientModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg mx-auto" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title">Nuovo Paziente</h3>
                        <button class="modal-close" onclick="closeModal('addPatientModal')">&times;</button>
                    </div>
                    <div class="modal-body">
                        <form id="addPatientForm">
                            <div class="form-row">
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label for="modalNome" class="form-label">Nome *</label>
                                        <input type="text" id="modalNome" name="nome" class="form-control"
                                            required>
                                    </div>
                                </div>
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label for="modalCognome" class="form-label">Cognome *</label>
                                        <input type="text" id="modalCognome" name="cognome" class="form-control"
                                            required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-col-3">
                                    <div class="form-group">
                                        <label for="modalDataNascita" class="form-label">Data di Nascita *</label>
                                        <input type="text" id="modalDataNascita" name="data_nascita"
                                            class="form-control" >
                                    </div>
                                </div>
                                <div class="form-col-3">
                                    <div class="form-group">
                                        <label for="modalSesso" class="form-label">Sesso *</label>
                                        <select id="modalSesso" name="sesso" class="form-control form-select" required>
                                            <option value="">Seleziona</option>
                                            <option value="male">Maschio</option>
                                            <option value="female">Femmina</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-col-3">
                                    <div class="form-group">
                                        <label for="modalCodiceFiscale" class="form-label">Codice Fiscale</label>
                                        <input type="text" id="modalCodiceFiscale" name="codice_fiscale"
                                            class="form-control" style="text-transform: uppercase;">
                                    </div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label for="modalTelefono" class="form-label">Telefono *</label>
                                        <input type="tel" id="modalTelefono" name="telefono" class="form-control"
                                            required>
                                    </div>
                                </div>
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label for="modalEmail" class="form-label">Email</label>
                                        <input type="email" id="modalEmail" name="email" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="modalIndirizzo" class="form-label">Indirizzo</label>
                                <input type="text" id="modalIndirizzo" name="indirizzo" class="form-control">
                            </div>

                            <div class="form-group">
                                <label for="modalNote" class="form-label">Note</label>
                                <textarea id="modalNote" name="note" class="form-control" rows="3"></textarea>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" onclick="closeModal('addPatientModal')">Annulla</button>
                        <button class="btn btn-primary" onclick="savePatient()">
                            <i class="fas fa-save"></i>
                            Salva Paziente
                        </button>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="modal" id="addPatientModal"role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3>Nuovo Cliente</h3>
                        <button class="modal-close" onclick="closeModal('addPatientModal')">&times;</button>
                    </div>
                    <div class="modal-body">
                        <form id="formNuovoCliente">
                            @csrf
                            <div class="form-row">
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Nome</label>
                                        <input type="text" class="form-control" name="first_name">
                                    </div>
                                </div>
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Cognome</label>
                                        <input type="text" class="form-control" name="last_name">
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Codice Fiscale</label>
                                        <input type="text" class="form-control modal_fiscal_code" name="fiscal_code">

                                    </div>
                                </div>
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Data di Nascita</label>
                                        <input type="text" class="form-control date_of_birth"  name="date_of_birth" placeholder="dd/mm/yyyy">
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Luogo di Nascita</label>
                                        <input type="text" class="form-control" name="place_of_birth">
                                    </div>
                                </div>
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Provincia di Nascita</label>
                                        <input type="text" class="form-control" name="province_of_birth">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Sesso</label>
                                <select class="form-control form-select" name="gender">
                                    <option value="">Seleziona</option>
                                    <option value="male">Maschio</option>
                                    <option value="female">Femmina</option>
                                </select>
                            </div>
                            <div class="form-row">
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Indirizzo Residenza</label>
                                        <input type="text" class="form-control" name="address">
                                    </div>
                                </div>
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Città Residenza</label>
                                        <input type="text" class="form-control" name="city">
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Provincia Residenza (PZ)</label>
                                        <input type="text" class="form-control" name="province" maxlength="2"
                                            pattern="[A-Z]{2}" style="text-transform:uppercase">
                                    </div>
                                </div>
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">CAP Residenza</label>
                                        <input type="text" class="form-control" name="postal_code" maxlength="5"
                                            pattern="\d{5}">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Stato Residenza (IT)</label>
                                <input type="text" class="form-control" name="state" maxlength="2"
                                    pattern="[A-Z]{2}" value="IT">
                            </div>
                            <div class="form-row">
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Telefono</label>
                                        <input type="tel" class="form-control" name="phone">
                                    </div>
                                </div>
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" onclick="closeModal('addPatientModal')">Annulla</button>
                        <button class="btn btn-primary" onclick="saveCustomer()">Salva</button>
                    </div>
                    <div id="customerFormAlert" class="alert alert-danger mt-2 d-none" role="alert"></div>
                </div>
            </div>
        </div>

        <div class="modal" id="editPatientModal">
            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">

                <div class="modal-content">
                    <div class="modal-header">
                        <h3>Modifica Cliente</h3>
                        <button class="modal-close" onclick="closeModal('editPatientModal')">&times;</button>
                    </div>
                    <div class="modal-body">
                        <form id="formEditCliente">
                            @csrf
                            <div class="form-row">
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Nome</label>
                                        <input type="text" class="form-control" name="first_name">
                                    </div>
                                </div>
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Cognome</label>
                                        <input type="text" class="form-control" name="last_name">
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Codice Fiscale</label>
                                        <input type="text" class="form-control modal_fiscal_code" name="fiscal_code">

                                    </div>
                                </div>
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Data di Nascita</label>
                                        <input type="text" class="form-control date_of_birth"  name="date_of_birth" placeholder="dd/mm/yyyy">
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Luogo di Nascita</label>
                                        <input type="text" class="form-control" name="place_of_birth">
                                    </div>
                                </div>
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Provincia di Nascita</label>
                                        <input type="text" class="form-control" name="province_of_birth">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Sesso</label>
                                <select class="form-control form-select" name="gender">
                                    <option value="">Seleziona</option>
                                    <option value="male">Maschio</option>
                                    <option value="female">Femmina</option>
                                </select>
                            </div>
                            <div class="form-row">
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Indirizzo Residenza</label>
                                        <input type="text" class="form-control" name="address">
                                    </div>
                                </div>
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Città Residenza</label>
                                        <input type="text" class="form-control" name="city">
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Provincia Residenza (PZ)</label>
                                        <input type="text" class="form-control" name="province"
                                            style="text-transform:uppercase">
                                    </div>
                                </div>
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">CAP Residenza</label>
                                        <input type="text" class="form-control" name="postal_code">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Stato Residenza (IT)</label>
                                <input type="text" class="form-control" name="state" value="IT">
                            </div>
                            <div class="form-row">
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Telefono</label>
                                        <input type="tel" class="form-control" name="phone">
                                    </div>
                                </div>
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" onclick="closeModal('editPatientModal')">Annulla</button>
                        <button class="btn btn-primary" onclick="saveEditedCustomer()">Salva</button>
                    </div>
                    <div id="customerFormAlert" class="alert alert-danger mt-2 d-none" role="alert"></div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="deleteCustomerModal" tabindex="-1" aria-labelledby="deleteExamLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0">
                    <div class="modal-header border-0 justify-content-center"> <!-- Flexbox used -->
                        <h5 class="modal-title text-center w-100">Conferma Eliminazione</h5>
                        <button class="close-customer-modal" style="border:none !important;font-size:19px" type="button"
                            class="" data-bs-dismiss="modal" aria-label="Chiudi">
                            <span aria-hidden="true">&times;</span>
                        </button>

                    </div>

                    <div class="modal-body text-center">
                        Sei sicuro di voler eliminare questa paziente?
                    </div>

                    <div class="modal-footer justify-content-center border-0">
                        <button type="button" class="btn btn-success close-customer-modal"
                            data-bs-dismiss="modal">Annulla</button>
                        <button type="button" id="confirmDeleteBtn" class="btn btn-danger">Elimina</button>
                    </div>
                </div>
            </div>
        </div>

        <style>
            .patient-stats {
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

            .patient-info {
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .patient-avatar {
                font-size: 32px;
                color: var(--primary-color);
            }

            .patient-details strong {
                display: block;
                margin-bottom: 2px;
            }

            .patient-details small {
                color: var(--text-light);
                font-size: 12px;
            }

            .gender-badge {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                padding: 4px 8px;
                border-radius: 12px;
                font-size: 12px;
                font-weight: 500;
            }

            .gender-m {
                background: rgba(54, 162, 235, 0.1);
                color: #0066cc;
            }

            .gender-f {
                background: rgba(255, 99, 132, 0.1);
                color: #cc0066;
            }

            .phone-link,
            .email-link {
                color: var(--primary-color);
                text-decoration: none;
                display: flex;
                align-items: center;
                gap: 5px;
            }

            .phone-link:hover,
            .email-link:hover {
                text-decoration: underline;
            }

            .cf-code {
                background: var(--background-color);
                padding: 4px 6px;
                border-radius: 4px;
                font-family: 'Courier New', monospace;
                font-size: 12px;
            }

            .last-visit {
                font-weight: 500;
            }

            .large-modal {
                max-width: 800px;
            }

            .filters {
                flex-wrap: wrap;
                gap: 15px;
            }

            .status-filter,
            .age-filter {
                display: flex;
                flex-direction: column;
                gap: 5px;
                min-width: 150px;
            }

            .status-filter label,
            .age-filter label {
                font-size: 12px;
                font-weight: 600;
                color: var(--text-light);
                margin-bottom: 3px;
            }

            /* .modal-dialog {
                            margin-left: auto !important;
                            margin-right: auto !important;
                        } */




            @media (max-width: 768px) {
                .patient-info {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 8px;
                }

                .patient-avatar {
                    font-size: 24px;
                }

                .action-buttons {
                    flex-direction: column;
                    gap: 3px;
                }

                .action-buttons .btn {
                    padding: 4px 8px;
                    font-size: 11px;
                }

                .stats-row {
                    grid-template-columns: 1fr 1fr;
                    gap: 10px;
                }

                .large-modal {
                    max-width: 95%;
                    margin: 10px;
                }
            }
        </style>

        <script>
            let selectedExamId = null;
            let deleteUrl = null;
            $('.close-customer-modal').on('click', function() {
                $('#deleteCustomerModal').modal('hide');
            });

            function closeModal(modalId) {
                $('#' + modalId).modal('hide');
            }

            $(document).on('click', '.delete-customer-btn', function() {
                selectedExamId = $(this).data('id');
                deleteUrl = $(this).data('url');

                $('#deleteCustomerModal').modal('show');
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
                        $('#deleteCustomerModal').modal('hide');
                        toastr.options = {
                            "closeButton": true,
                            "progressBar": true,
                            "timeOut": 2000
                        };
                        toastr.success('Il record è stato eliminato con successo.');

                        filterCustomers();
                    },
                    error: function(xhr) {
                        $('#deleteCustomerModal').modal('hide');
                        toastr.options = {
                            "closeButton": true,
                            "progressBar": true,
                            "timeOut": 2000
                        };
                        toastr.error('Si è verificato un errore durante l\'eliminazione.');

                    }
                });
            });

            // $(document).ready(function() {
            //     filterCustomers();
            //     $(document).on('input change', '#searchInput, #filterAge', function() {
            //         filterCustomers();
            //     });
            // });
            let debounceTimeout = null;
            $(document).ready(function() {
                filterCustomers(); // Initial load

                $(document).on('input', '#searchInput', function() {
                    clearTimeout(debounceTimeout);
                    debounceTimeout = setTimeout(() => {
                        filterCustomers();
                        console.log("on input debounce");
                    }, 300);
                });

                $(document).on('change', '#filterAge', function() {
                    filterCustomers();
                    console.log("on change filterAge");
                });
            });




            function saveCustomer() {
                const form = $('#formNuovoCliente');
                const formData = form.serialize();
                const alertBox = $('#customerFormAlert');


                form.find('.text-danger').remove();
                alertBox.addClass('d-none').empty();


                $.ajax({
                    url: "{{ route('customer_store') }}",
                    method: "POST",
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        alertBox
                            .removeClass('d-none')
                            .addClass('alert alert-success')
                            .html('Paziente registrato con successo!');

                        // Append data via your saveCustomerhelper

                        // Close modal after short delay
                        closeModal('addPatientModal');
                        toastr.success("Paziente registrato con successo!");
                        filterCustomers();
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;

                            // Inline errors
                            for (const field in errors) {
                                const input = form.find(`[name="${field}"]`);
                                if (input.length) {
                                    input.after(`<div class="text-danger">${errors[field][0]}</div>`);
                                }
                            }

                            alertBox
                                .removeClass('d-none')
                                .addClass('alert-danger')
                                .html('Per favore compila i campi necessari');

                        } else {
                            alertBox
                                .removeClass('d-none')
                                .addClass('alert-danger')
                                .html('Qualcosa è andato storto. Per favore riprova più tardi.');

                        }
                    }
                });
            }

            function filterCustomers(page = 1) {
                const searchTerm = $('#searchInput').val().trim();
                const filterAge = $('#filterAge').val() ?? 'all';
                // const filterStatus = $('#filterStatus').val() ?? 'all';
                // const priority = $('#filterUrgency').val() ?? 'all';
                $.ajax({
                    url: "{{ route('patient.filters') }}",
                    method: 'GET',
                    data: {
                        searchText: searchTerm,
                        filterAge: filterAge,
                        // status: filterStatus,
                        page: page,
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


                        $('.card-body').fadeTo(200, 0, function() {
                            $(this).html(response.view || '<p class="text-center">No invoices found.</p>')
                                .fadeTo(200, 1);
                        });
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


            // Funzioni azioni
            $('.date_of_birth').on('input', function() {
                               let val = $(this).val().replace(/\D/g, '');
                               if (val.length >= 2) val = val.substring(0,2) + '/' + val.substring(2);
                               if (val.length >= 5) val = val.substring(0,5) + '/' + val.substring(5,9);
                               $(this).val(val);
                           });
                           
               setTimeout(() => {
                                   flatpickr(".date_of_birth", {
                                       dateFormat: "d/m/Y",
                                       allowInput: true,
                                       minDate: "01/01/1900",
                                       maxDate: "today"
                                   });
                               }, 200);
            function viewPatient(id) {
                $.ajax({
                    url: "{{ route('customer_show', '') }}/" + id, // Adjust route name if needed
                    method: "GET",
                    success: function(response) {
                        // Assuming response contains patient data in JSON format
                        const data = response.data;
                        console.log(data);

                        const modal = $('#addPatientModal');
                        const form = modal.find('#formNuovoCliente');

                        // Fill form fields with data
                        form.find('[name="first_name"]').val(data.first_name || '');
                        form.find('[name="last_name"]').val(data.last_name || '');
                        form.find('[name="fiscal_code"]').val(data.fiscal_code || '');
                        form.find('[name="date_of_birth"]').val(data.date_of_birth || '');
                        form.find('[name="place_of_birth"]').val(data.place_of_birth || '');
                        form.find('[name="province_of_birth"]').val(data.province_of_birth || '');
                        if (data.gender === 'F' || data.gender === 'female') {
                            form.find('[name="gender"]').val('F');
                        } else if (data.gender === 'M' || data.gender === 'male') {
                            form.find('[name="gender"]').val('M');
                        } else {
                            form.find('[name="gender"]').val('');
                        }

                        // Address fields from CustomerAddress
                        if (data.customer_address) {
                            form.find('[name="address"]').val(data.customer_address.address_line_1 || '');
                            form.find('[name="postal_code"]').val(data.customer_address.zip || '');
                            form.find('[name="city"]').val(data.customer_address.city || '');
                            form.find('[name="province"]').val(data.customer_address.state || '');
                            form.find('[name="state"]').val(data.customer_address.country || 'IT');
                        } else {
                            form.find('[name="address"]').val('');
                            form.find('[name="postal_code"]').val('');
                            form.find('[name="city"]').val('');
                            form.find('[name="province"]').val('');
                            form.find('[name="state"]').val('IT');
                        }

                        form.find('[name="phone"]').val(data.phone1 || '');
                        form.find('[name="email"]').val(data.email_pec || '');

                        // Disable all fields for view-only
                        form.find('select, textarea').prop('disabled', true);

                        // Hide save button, show only close
                        modal.find('.btn-primary').hide();
                        modal.find('.btn-secondary').text('Chiudi');

                        // Show modal
                        modal.modal('show');
                    },
                    error: function(xhr) {
                        toastr.error('Errore nel recupero dei dati del paziente.');
                    }
                });
            }

            function editPatient(id) {
                $.ajax({
                    url: "{{ route('customer_show', '') }}/" + id,
                    method: "GET",
                    success: function(response) {
                        const data = response.data;
                        const modal = $('#editPatientModal');
                        const form = modal.find('#formEditCliente');

                        // Remove previous error messages
                        form.find('.text-danger').remove();

                        // Fill form fields with data
                        form.find('[name="first_name"]').val(data.first_name || '');
                        form.find('[name="last_name"]').val(data.last_name || '');
                        form.find('[name="fiscal_code"]').val(data.fiscal_code || '');
                        form.find('[name="date_of_birth"]').val(data.date_of_birth || '');
                        form.find('[name="place_of_birth"]').val(data.place_of_birth || '');
                        form.find('[name="province_of_birth"]').val(data.province_of_birth || '');
                        if (data.gender === 'F' || data.gender === 'female') {
                            form.find('[name="gender"]').val('female');
                        } else if (data.gender === 'M' || data.gender === 'male') {
                            form.find('[name="gender"]').val('male');
                        } else {
                            form.find('[name="gender"]').val('');
                        }

                        if (data.customer_address) {
                            form.find('[name="address"]').val(data.customer_address.address_line_1 || '');
                            form.find('[name="postal_code"]').val(data.customer_address.zip || '');
                            form.find('[name="city"]').val(data.customer_address.city || '');
                            form.find('[name="province"]').val(data.customer_address.state || '');
                            form.find('[name="state"]').val(data.customer_address.country || 'IT');
                        } else {
                            form.find('[name="address"]').val('');
                            form.find('[name="postal_code"]').val('');
                            form.find('[name="city"]').val('');
                            form.find('[name="province"]').val('');
                            form.find('[name="state"]').val('IT');
                        }

                        form.find('[name="phone"]').val(data.phone1 || '');
                        form.find('[name="email"]').val(data.email_pec || '');

                        // Enable fields for editing
                        form.find('input, select, textarea').prop('disabled', false);

                        // Store id for update
                        form.data('customer-id', id);

                        // Show modal
                        modal.modal('show');
                    },
                    error: function(xhr) {
                        toastr.error('Errore nel recupero dei dati del paziente.');
                    }
                });
            }

            // Save edited patient
            function saveEditedCustomer() {
                const modal = $('#editPatientModal');
                const form = modal.find('#formEditCliente');
                const customerId = form.data('customer-id');
                const formData = form.serialize();
                const alertBox = $('#editCustomerFormAlert');

                form.find('.text-danger').remove();
                alertBox.addClass('d-none').empty();

                $.ajax({
                    url: "{{ route('customer_update', '') }}/" + customerId,
                    method: "POST",
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'X-HTTP-Method-Override': 'PUT'
                    },
                    success: function(response) {
                        alertBox
                            .removeClass('d-none')
                            .addClass('alert alert-success')
                            .html('Paziente aggiornato con successo!');
                        modal.modal('hide');
                        toastr.success("Paziente aggiornato con successo!");
                        filterCustomers();
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            for (const field in errors) {
                                const input = form.find(`[name="${field}"]`);
                                if (input.length) {
                                    input.after(`<div class="text-danger">${errors[field][0]}</div>`);
                                }
                            }
                            alertBox
                                .removeClass('d-none')
                                .addClass('alert-danger')
                                .html('Per favore compila i campi necessari');
                        } else {
                            alertBox
                                .removeClass('d-none')
                                .addClass('alert-danger')
                                .html('Qualcosa è andato storto. Per favore riprova più tardi.');
                        }
                    }
                });
            }

            function newAppointment(id) {
                window.location.href = `index.php?page=nuovo-appuntamento&patient=${id}`;
            }

            function patientHistory(id) {
                // alert(`Storico paziente ID: ${id} (simulazione)`);
            }

            function showAddPatientModal() {
                $('#formNuovoCliente').find('.text-danger').remove();
                $("#customerFormAlert").remove();
                $('#formNuovoCliente')[0].reset();
                $('#addPatientModal').modal('show');
            }

            function savePatient() {
                const form = document.getElementById('addPatientForm');
                const formData = new FormData(form);

                // Validazione base
                if (!formData.get('nome') || !formData.get('cognome') || !formData.get('telefono')) {
                    // alert('Compila tutti i campi obbligatori');
                    return;
                }

                const data = Object.fromEntries(formData);
                console.log('Dati paziente:', data);

                // alert('Paziente salvato con successo! (simulazione)');
                closeModal('addPatientModal');
                location.reload();
            }

            function exportPazienti() {
                // alert('Esportazione pazienti (simulazione)');
            }

            function printElenco() {
                window.print();
            }

            // Validazione codice fiscale automatica (semplificata)
            document.getElementById('modalCodiceFiscale').addEventListener('input', function() {
                this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
                if (this.value.length > 16) {
                    this.value = this.value.substring(0, 16);
                }
            });
        </script>
    </div>
@endsection
