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
        <?php
        
        $medici = [['id' => 1, 'nome' => 'Dr. Bianchi'], ['id' => 2, 'nome' => 'Dr.ssa Rossi'], ['id' => 3, 'nome' => 'Dr. Lupoli']];
        
        $assicurazioni = [['id' => 1, 'nome' => 'UniSalute'], ['id' => 2, 'nome' => 'Generali'], ['id' => 3, 'nome' => 'Allianz Care'], ['id' => 4, 'nome' => 'AXA'], ['id' => 5, 'nome' => 'Cattolica Assicurazioni']];
        
        $conti = [['id' => 1, 'nome' => 'Cassa'], ['id' => 2, 'nome' => 'Banca Intesa'], ['id' => 3, 'nome' => 'Banca Unicredit'], ['id' => 4, 'nome' => 'Banca Sella']];
        ?>

        <div class="page-header row align-items-center">
            <div class="col-12 col-md-12 leftcolm">
                <div class="page_header_left">
                    <h2 class="page-title">Nuova Fattura</h2>
                    <p class="page-subtitle">Crea una nuova fattura per le prestazioni mediche</p>
                </div>
            </div>
        </div>

        <!-- Select2 CDN -->
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

        <form id="newInvoiceForm" class="fattura-form">
            @csrf

            <!-- Informazioni Generali -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fas fa-info-circle"></i> Informazioni Generali</h4>
                </div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-col-3">
                            <div class="form-group">
                                <label class="form-label">Tipologia</label>
                                <select class="form-control form-select" name="document_type">
                                    {{-- <option value=""></option> --}}
                                    <option selected value="{{ $documentTypes->id }}">{{ $documentTypes->name }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-col-3">
                            <div class="form-group">
                                <label class="form-label">Data</label>
                                <input type="date" class="form-control" name="document_create_date"
                                    value="<?php echo date('Y-m-d'); ?>">
                            </div>
                        </div>

                        <div class="form-col-3">
                            @php
                                $year = date('Y');
                                $newTotalInvoices = $totalInvoices + 1;
                                $newInvoiceNumber = $year . '-' . $newTotalInvoices;

                            @endphp
                            <div class="form-group">
                                <label class="form-label">Numero</label>
                                <input type="text" class="form-control" name="document_number"
                                    value="{{ $newInvoiceNumber }}" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cliente -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fas fa-user"></i> Cliente</h4>
                </div>
                <div class="card-body">
                    <div class="cliente-section">
                        <div class="form-row">
                            <div class="form-col-3">
                                <div class="form-group">
                                    <label class="form-label">Codice Fiscale</label>
                                    <div class="input-group">
                                        <input type="text" id="codiceFiscaleInput" name="fiscal_code"
                                            class="form-control" placeholder="Inserisci CF..." maxlength="16"
                                            style="text-transform:uppercase">
                                        <button type="button" class="btn btn-primary" onclick="cercaPerCodiceFiscale()">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="cliente-buttons">
                            <button type="button" class="btn btn-outline-primary" onclick="mostraClienti()">
                                <i class="fas fa-search"></i> Seleziona Cliente
                            </button>
                            <button type="button" class="btn btn-primary" onclick="nuovoCliente()">
                                <i class="fas fa-user-plus"></i> Nuovo Cliente
                            </button>
                        </div>

                        <div id="clienteSelezionato" class="cliente-card" style="display: none;">
                            <div class="cliente-info">
                                <h5 id="nomeCliente"></h5>
                                <p><i class="fas fa-id-card"></i> <span id="cfCliente"></span></p>
                                <p><i class="fas fa-phone"></i> <span id="telCliente"></span></p>
                                <p><i class="fas fa-solid fa-location-dot"></i><span id="addressCliente"></span></p>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="cambiaCliente()">
                                <i class="fas fa-edit"></i> Cambia
                            </button>
                        </div>
                        <input type="hidden" id="clienteId" name="customer_id">
                        <input type="hidden" id="fiscalCode" name="fiscal_code_hidden">
                    </div>
                </div>
            </div>

            <!-- Prestazioni -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fas fa-clipboard-list"></i> Prestazioni</h4>
                    <button type="button" class="btn btn-primary btn-sm" onclick="addService()">
                        <i class="fas fa-plus"></i> Aggiungi
                    </button>
                </div>
                <div class="card-body">
                    <div id="prestazioniContainer">
                        <div class="prestazioni-vuoto">
                            <i class="fas fa-clipboard-list"></i>
                            <p>Nessuna prestazione aggiunta</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagamento -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fas fa-credit-card"></i> Pagamento</h4>
                </div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-col-4">
                            <div class="form-group">
                                <label class="form-label">Modalità di Pagamento</label>
                                <select class="form-control form-select" name="payment_mode">
                                    <!-- <option value="">Seleziona</option> -->
                                    @if (!empty($payment_mode))
                                        @foreach ($payment_mode as $mode)
                                            <option @selected($mode->id == 10) value="{{ $mode->id }}">
                                                {{ $mode->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="form-col-4">
                            <div class="form-group">
                                <label class="form-label">Data Pagamento</label>
                                <input type="date" class="form-control" name="payment_date"
                                    value="<?php echo date('Y-m-d'); ?>">
                            </div>
                        </div>
                        <div class="form-col-4">
                            <div class="form-group">
                                <label class="form-label">Conto</label>
                                <select class="form-control form-select" name="account_type_id">
                                    <!-- <option value="">Seleziona conto</option> -->
                                    @if (!empty($wallets))
                                        @foreach ($wallets as $wallet)
                                            <option @selected($wallet->id == 1) value="{{ $wallet->id }}">
                                                {{ $wallet->payment }}</option>
                                        @endforeach
                                    @endif

                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Assicurazione -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fas fa-shield-alt"></i> Assicurazione</h4>
                </div>
                <div class="card-body">
                    <div class="form-check">
                        <input type="checkbox" id="hasAssicurazione" name="has_insurance" value="1"
                            class="form-check-input" onchange="toggleAssicurazione()">
                        <label for="hasAssicurazione" class="form-check-label">Cliente coperto da assicurazione</label>
                    </div>

                    <div id="assicurazioneDetails" class="assicurazione-details" style="display: none;">
                        <div class="form-row">
                            <div class="form-col-2">
                                <div class="form-group">
                                    <label class="form-label">Assicurazione</label>
                                    <select class="form-control form-select" name="insurance_id">
                                        <!-- <option value="">Seleziona assicurazione</option> -->
                                        @if (!empty($insurances))
                                            @foreach ($insurances as $insurance)
                                                <option value="{{ $insurance->id }}">{{ $insurance->name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="form-col-2">
                                <div class="form-group">
                                    <label class="form-label">Numero Assicurazione</label>
                                    <input type="text" class="form-control" name="insurance_number"
                                        placeholder="Es. POL123456789">
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-col-2">
                                <div class="form-group">
                                    <label class="form-label">Franchigia Paziente(€)</label>
                                    <input type="number" class="form-control" name="deductible_amount" step="0.01"
                                        min="0" value="0" oninput="calculateTotals()">
                                </div>
                            </div>
                            <div class="form-col-2">
                                <div class="form-group">
                                       <label for="">
                                       <div class="form-check" style="margin-bottom: 0px;padding-left:0px" >
                                            <input type="checkbox" id="copreBollo" name="is_stamp" class="form-check-input"
                                                onchange="calculateTotals()">
                                            <label for="copreBollo" class="form-check-label">L'assicurazione copre il
                                                bollo</label>
                                        </div>
                                       </label>
                                       <input type="text" class="form-control d-none" id="stamp_number"  placeholder="Numero bollo" name="stamp_number" 
                                      >
                                       
                                       
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Riepilogo Totali -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fas fa-calculator"></i> Riepilogo Totali</h4>
                </div>
                <div class="card-body">
                    <div id="riepilogoCompleto" class="riepilogo-completo">
                        <div class="totali-grid">
                            <div class="totale-item">
                                <span class="totale-label">Imponibile:</span>
                                <span class="totale-value" id="imponibile">€0.00</span>
                            </div>
                            <div class="totale-item">
                                <span class="totale-label">Non Imponibile:</span>
                                <span class="totale-value" id="nonImponibile">€0.00</span>
                            </div>
                            <div class="totale-item">
                                <span class="totale-label">Totale IVA:</span>
                                <span class="totale-value" id="totaleIva">€0.00</span>
                            </div>
                            <div class="totale-item">
                                <span class="totale-label">Bollo:</span>
                                <span class="totale-value" id="bollo">€2.00</span>
                            </div>
                            <div class="totale-item separator">
                                <span class="totale-label">Totale Documento:</span>
                                <span class="totale-value" id="totaleDocumento">€0.00</span>
                            </div>
                            <div class="totale-item assicurazione-item" id="caricoAssicurazione" style="display: none;">
                                <span class="totale-label">A carico Assicurazione:</span>
                                <span class="totale-value" id="importoAssicurazione">€0.00</span>
                                <input type="hidden" name="final_amount" id="final_amount">
                                <input type="hidden" name="total_amount" id="total_amount" value="0">

                            </div>
                            <div class="totale-item finale">
                                <span class="totale-label">Totale da Pagare:</span>
                                <span class="totale-value" id="totaleDaPagare">€0.00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Azioni -->
            <div class="form-actions">
                <button type="button" class="btn btn-secondary" onclick="history.back()">
                    <i class="fas fa-times"></i> Annulla
                </button>
                <button type="button" id="save-invoice-btn" class="btn btn-primary">
                    <i class="fas fa-save"></i> Salva Fattura
                </button>
            </div>
        </form>

        <!-- Modal Selezione Cliente -->
        <div class="modal" id="modalClienti">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Seleziona Cliente</h3>
                    <button class="modal-close" onclick="chiudiModal('modalClienti')">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="text" id="cercaCliente" class="form-control" placeholder="Cerca cliente..."
                        style="margin-bottom: 20px;">
                    <div class="clienti-lista">
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Nuovo Cliente -->
        <div class="modal" id="modalNuovoCliente">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Nuovo Cliente</h3>
                    <button class="modal-close" onclick="chiudiModal('modalNuovoCliente')">&times;</button>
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
                                    <input type="date" class="form-control" name="date_of_birth">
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
                            <label class="form-label">Genere</label>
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
                            <input type="text" class="form-control" name="state" maxlength="2" pattern="[A-Z]{2}"
                                value="IT">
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
                    <button class="btn btn-secondary" onclick="chiudiModal('modalNuovoCliente')">Annulla</button>
                    <button class="btn btn-primary" onclick="saveCustomer()">Salva</button>
                </div>
                <div id="customerFormAlert" class="alert alert-danger mt-2 d-none" role="alert"></div>
            </div>
        </div>

        <style>
            /* Rimuovo il layout centrato e i margini eccessivi */
            .fattura-form {
                width: 100%;
                margin: 0;
                padding: 0;
            }

            .card {
                margin-bottom: 25px;
            }

            .card-title {
                display: flex;
                align-items: center;
                gap: 10px;
                margin: 0;
            }

            .card-title i {
                color: var(--primary-color);
            }

            /* Cliente */
            .cliente-buttons {
                display: flex;
                gap: 15px;
                margin-bottom: 20px;
            }

            .cliente-card {
                background: rgba(208, 17, 35, 0.05);
                border: 2px solid rgba(208, 17, 35, 0.2);
                border-radius: var(--border-radius);
                padding: 20px;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .cliente-info h5 {
                margin: 0 0 10px 0;
                color: var(--primary-color);
            }

            .cliente-info p {
                margin: 5px 0;
                display: flex;
                align-items: center;
                gap: 8px;
                color: var(--text-light);
            }

            /* Prestazioni */
            .prestazioni-vuoto {
                text-align: center;
                padding: 40px;
                color: var(--text-muted);
            }

            .prestazioni-vuoto i {
                font-size: 48px;
                margin-bottom: 10px;
                color: var(--border-color);
            }

            .prestazione-item {
                border: 1px solid var(--border-color);
                border-radius: var(--border-radius);
                padding: 20px;
                margin-bottom: 15px;
                background: white;
            }

            .service-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 15px;
            }

            .service-number {
                background: var(--primary-color);
                color: white;
                width: 30px;
                height: 30px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 600;
            }

            .remove-service {
                background: var(--danger-color);
                color: white;
                border: none;
                width: 30px;
                height: 30px;
                border-radius: 50%;
                cursor: pointer;
            }

            /* Assicurazione */
            .assicurazione-details {
                background: rgba(23, 162, 184, 0.05);
                border: 1px solid rgba(23, 162, 184, 0.2);
                border-radius: var(--border-radius);
                padding: 20px;
                margin-top: 15px;
            }

            /* Riepilogo Completo */
            .riepilogo-completo {
                background: var(--background-color);
                border: 1px solid var(--border-color);
                border-radius: var(--border-radius);
                padding: 25px;
            }

            .totali-grid {
                display: grid;
                gap: 12px;
            }

            .totale-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 12px 0;
                border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            }

            .totale-item.separator {
                border-top: 2px solid var(--border-color);
                border-bottom: 2px solid var(--border-color);
                margin: 10px 0;
                font-weight: 600;
            }

            .totale-item.finale {
                background: var(--primary-color);
                color: white;
                padding: 15px 20px;
                border-radius: var(--border-radius);
                font-size: 18px;
                font-weight: 700;
                margin-top: 15px;
                border: none;
            }

            .totale-item.assicurazione-item {
                background: rgba(23, 162, 184, 0.1);
                color: var(--info-color);
                padding: 12px 15px;
                border-radius: var(--border-radius);
                font-weight: 600;
                border: 1px solid rgba(23, 162, 184, 0.3);
            }

            .totale-label {
                font-weight: 500;
            }

            .totale-value {
                font-weight: 600;
                font-size: 16px;
            }

            /* Modal */
            #modalClienti .modal-content {
                width: 500px;
                max-width: 95vw;
                height: 450px;
                max-height: 95vh;
                display: flex;
                flex-direction: column;
                overflow: hidden;
            }

            #modalClienti .modal-body {
                flex: 1 1 auto;
                display: flex;
                flex-direction: column;
                height: 100%;
                overflow: hidden;
            }

            #modalClienti .clienti-lista {
                flex: 1 1 auto;
                min-height: 0;
                max-height: 320px;
                height: 320px;
                overflow-y: auto;
                border: 1px solid var(--border-color);
                border-radius: var(--border-radius);
                background: #fff;
                padding: 8px;
                margin-bottom: 0;
            }

            /* Nascondi scrollbar per tutti i browser SOLO nella lista */
            #modalClienti .clienti-lista::-webkit-scrollbar {
                display: none;
            }

            #modalClienti .clienti-lista {
                -ms-overflow-style: none;
                scrollbar-width: none;
            }

            .cliente-item {
                padding: 15px;
                border: 1px solid var(--border-color);
                border-radius: var(--border-radius);
                margin-bottom: 10px;
                cursor: pointer;
                transition: var(--transition);
            }

            .cliente-item:hover {
                border-color: var(--primary-color);
                background: rgba(208, 17, 35, 0.05);
            }

            .cliente-item h5 {
                margin: 0 0 5px 0;
            }

            .cliente-item p {
                margin: 3px 0;
                font-size: 13px;
                color: var(--text-light);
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
                .cliente-buttons {
                    flex-direction: column;
                }

                .cliente-card {
                    flex-direction: column;
                    text-align: center;
                    gap: 15px;
                }

                .form-actions {
                    flex-direction: column;
                }

                .totali-grid {
                    gap: 8px;
                }

                .totale-item {
                    padding: 8px 0;
                }
            }

            .searchable-select {
                position: relative;
            }

            .searchable-select .search-input {
                width: 100%;
                margin-bottom: 4px;
                padding: 8px 12px;
                border: 1px solid var(--border-color);
                border-radius: var(--border-radius);
                font-size: 14px;
                background: white;
            }

            .searchable-select select {
                width: 100%;
                min-height: 38px;
                max-height: 150px;
                overflow-y: auto;
                border: 1px solid var(--border-color);
                border-radius: var(--border-radius);
                padding: 8px;
                background: white;
            }

            .searchable-select select option {
                padding: 8px;
                border-bottom: 1px solid #f0f0f0;
            }

            .searchable-select select option:hover {
                background-color: #f8f9fa;
            }

            .prestazione-item .form-row {
                display: flex;
                gap: 12px;
            }

            .iva-group {
                margin-top: 0 !important;
                display: flex;
                flex-direction: column;
                justify-content: flex-end;
                height: 100%;
            }
        </style>

        <script>
           
            const specializations = @json($specializations);
            const vats = @json($vats);
            // console.log(prestazioni);
            const medici = <?php echo json_encode($medici); ?>;

            // Gestione clienti
            function mostraClienti() {
                document.getElementById('modalClienti').classList.add('show');
            }

            function nuovoCliente() {
                document.getElementById('modalNuovoCliente').classList.add('show');
            }

            function selezionaCliente(id, nome, cf, tel, address) {
                document.getElementById('clienteId').value = id;
                document.getElementById('nomeCliente').textContent = nome;
                document.getElementById('cfCliente').textContent = cf;
                document.getElementById('telCliente').textContent = tel;
                document.getElementById('fiscalCode').value = cf;
                document.getElementById('addressCliente').textContent = address ?? 'N/A';
                document.getElementById('clienteSelezionato').style.display = 'flex';
                chiudiModal('modalClienti');
            }

            function cambiaCliente() {
                document.getElementById('clienteSelezionato').style.display = 'none';
                document.getElementById('clienteId').value = '';
            }


            function buildSearchableSelect(id, options, placeholder, onChange) {
                return `
        <div class="searchable-select" data-select-id="${id}">
            <input type="text" class="search-input" placeholder="Search..." onkeyup="filterSelectOptions(this)">
            <select class="form-control form-select" onchange="${onChange}" size="5">
                <option value="">${placeholder}</option>
                ${options.map(opt => `<option value="${opt.id}" data-price="${opt.name}">${opt.name}</option>`).join('')}
            </select>
        </div>
    `;
            }

            function filterSelectOptions(input) {
                const $select = $(input).siblings('select');
                const filter = $(input).val().toLowerCase();
                $select.find('option').each(function(index) {
                    if (index === 0) return; // Keep first option
                    const text = $(this).text().toLowerCase();
                    $(this).toggle(text.includes(filter));
                });
            }
            $(document).ready(function() {
                calculateTotals();
            });
            


            function updateDoctorOptions(serviceId, specializationId) {
                const $doctorSelect = $(`#doctor_${serviceId}`);
                $doctorSelect.html('<option>Loading...</option>');

                $.ajax({
                    url: "{{ route('doctor.by.category') }}",
                    method: 'GET',
                    data: {
                        category_id: specializationId
                    },
                    success: function(response) {
                        if (!response.data || response.data.length === 0) {
                            $doctorSelect.html('<option value="">No doctors found</option>');
                            return;
                        }

                        const options = response.data.map(item => {

                            const doctor = item.doctor;
                            if (!doctor) return '';
                            return `<option data-amount="${item.amount}"  data-service-id="${item.id}" value="${doctor.id}">${doctor.first_name} ${doctor.last_name}</option>`;
                        }).join('');

                        $doctorSelect.html(`<option value="">Select</option>${options}`);
                    },
                    error: function() {
                        $doctorSelect.html('<option value="">Error loading doctors</option>');
                    }
                });
            }
            let serviceCounter = 0;
            function renumberServices() {
    $('#prestazioniContainer .service-item').each(function(index) {
        const newIndex = index + 1;
        $(this).attr('data-id', newIndex);
        $(this).find('.service-number').text(newIndex);

        // Update all name and id attributes
        $(this).find('[name], [id]').each(function() {
            if (this.name) {
                this.name = this.name.replace(/services\[\d+\]/, `services[${newIndex}]`);
            }
            if (this.id) {
                this.id = this.id.replace(/_(\d+)$/, `_${newIndex}`);
            }
        });
    });

    serviceCounter = $('#prestazioniContainer .service-item').length;
}

function removeService(id) {
    $(`.service-item[data-id="${id}"]`).remove();
    renumberServices();
    calculateTotals();
}

            function addService() {
    serviceCounter = $('#prestazioniContainer .service-item').length + 1;

    const $container = $('#prestazioniContainer');
    $container.find('.prestazioni-vuoto').remove();

    const html = `
        <div class="service-item" data-id="${serviceCounter}">
            <div class="service-header">
                <span class="service-number">${serviceCounter}</span>
                <button type="button" class="remove-service" onclick="removeService(${serviceCounter})">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="form-row">
                <div class="form-col-2">
                    <div class="form-group">
                        <label class="form-label">Specializzazione</label>
                        <select class="form-control specialization-select" 
                                name="services[${serviceCounter}][specialization]" 
                                id="specialization_${serviceCounter}" 
                                onchange="updateDoctorOptions(${serviceCounter}, this.value)">
                            <option value="">Select</option>
                            ${specializations.map(s => `<option value="${s.id}">${s.name}</option>`).join('')}
                        </select>
                    </div>
                </div>
                <div class="form-col-4">
                    <div class="form-group">
                        <label class="form-label">Medico</label>
                        <select class="form-control doctor-select" 
                                name="services[${serviceCounter}][doctor]" 
                                id="doctor_${serviceCounter}">
                            <option value="">Select</option>
                        </select>
                    </div>
                </div>
                <div class="form-col-2">
                    <div class="form-group">
                        <label class="form-label">Prezzo (€)</label>
                        <input type="number" class="form-control price-input" 
                               name="services[${serviceCounter}][price]" 
                               step="0.01" onchange="calculateTotals()">
                    </div>
                </div>
                <div class="form-col-2">
                    <div class="form-group">
                        <label class="form-label">IVA</label>
                        <select class="form-control vat-select" 
                                name="services[${serviceCounter}][vat]" 
                                onchange="calculateTotals()">
                            <option value="">Seleziona</option>    
                            ${vats.map(s => `<option ${s.id==35 ? 'selected' : ''} value="${s.value}">${s.name}</option>`).join('')}
                        </select>
                    </div>
                </div>
            </div>
        </div>
    `;

    $container.append(html);

    // Apply Select2
    $(`#specialization_${serviceCounter}`).select2({ width: '100%', placeholder: 'Seleziona' });

    $(`#doctor_${serviceCounter}`).select2({ width: '100%', placeholder: 'Seleziona' })
    .on('select2:select', function(e) {
        const selectedOption = $(this).find('option:selected');
        const amount = selectedOption.data('amount');
        const serviceId = selectedOption.data('service-id');
        const $formRow = $(this).closest('.form-row');

        // Set price
        const $priceInput = $formRow.find('.price-input');
        if (amount) {
            $priceInput.val(amount).trigger('change');
        }

        // Get current index from the ID of the select box
        const rowIndex = $(this).attr('id').match(/\d+$/)[0];

        // Create or update hidden input for service_id
        let $serviceIdInput = $formRow.find(`#service_id_${rowIndex}`);
        if ($serviceIdInput.length === 0) {
            $(`<input type="hidden" name="services[${rowIndex}][service_id]" id="service_id_${rowIndex}">`)
                .appendTo($formRow)
                .val(serviceId);
        } else {
            $serviceIdInput.val(serviceId);
        }
    });

}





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
                        selezionaCliente(response.data.id, response.data.full_name, response.data.fiscal_code,
                            response.data.phone, response.data.full_address);

                        // Close modal after short delay
                        setTimeout(() => {
                            chiudiModal('modalNuovoCliente')
                            form[0].reset();
                        }, 150);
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


            // Gestione assicurazione
            function toggleAssicurazione() {
                const checkbox = document.getElementById('hasAssicurazione');
                const details = document.getElementById('assicurazioneDetails');
                const caricoAssicurazione = document.getElementById('caricoAssicurazione');

                if (checkbox.checked) {
                    details.style.display = 'block';
                    caricoAssicurazione.style.display = 'flex';
                } else {
                    details.style.display = 'none';
                    caricoAssicurazione.style.display = 'none';
                    // Reset campi assicurazione
                    document.querySelector('[name="deductible_amount"]').value = 0;
                    $("input[name='insurance_id']").trigger('input');
                    document.getElementById('copreBollo').checked = false;
                }

                calculateTotals();
            }
            $('#copreBollo').on('change', function () {
    if ($(this).is(':checked')) {
        $('#stamp_number').removeClass('d-none').show(); // Show and remove d-none
        // $('#bollo').text('€0.00');
    } else {
        $('#stamp_number').addClass('d-none').hide().val('');
    }
});


            function calculateTotals() {
    const $prestazioniItems = $('.service-item');

    let imponibile = 0;
    let nonImponibile = 0;
    let totaleIva = 0;

    $prestazioniItems.each(function () {
        const $item = $(this);
        const prezzo = parseFloat($item.find('.price-input').val()) || 0;
        const ivaPerc = parseFloat($item.find('.vat-select').val()) || 0;

        if (ivaPerc === 0) {
            nonImponibile += prezzo;
        } else {
            imponibile += prezzo;
            totaleIva += prezzo * (ivaPerc / 100);
        }
    });

    const totalAmount = imponibile + nonImponibile + totaleIva;
    const shouldApplyBollo = totalAmount > 77.47;
    const defaultBollo = shouldApplyBollo ? 2.00 : 0.00;

    const hasAssicurazione = $('#hasAssicurazione').is(':checked');
    const copreBollo = $('#copreBollo').is(':checked');

    const franchigia = parseFloat($('[name="deductible_amount"]').val()) || 0;

    // If insurance covers bollo, bollo is not included in patient's total
    const bollo = defaultBollo;
    const bolloACaricoAssicurazione = (hasAssicurazione && copreBollo) ? bollo : 0;

    const totaleDocumento = totalAmount + bollo;

    let importoAssicurazione = 0;
    let totaleDaPagare = totaleDocumento;

    if (hasAssicurazione && franchigia > 0 && franchigia <= totaleDocumento) {
        // Assicurazione copre il resto (including bollo if coperto)
        totaleDaPagare = franchigia;
        importoAssicurazione = totaleDocumento - franchigia;
        $('#caricoAssicurazione').show();
    } else {
        $('#caricoAssicurazione').hide();
    }

    // Final adjustment: subtract bollo from patient if coperto da assicurazione
    if (bolloACaricoAssicurazione > 0) {
        totaleDaPagare -= bollo;
        importoAssicurazione += bollo;
    }

    // Format Euro values
    const formatEuro = (value) =>
        '€' + value.toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');

    // Update UI
    $('#imponibile').text(formatEuro(imponibile));
    $('#nonImponibile').text(formatEuro(nonImponibile));
    $('#totaleIva').text(formatEuro(totaleIva));
    $('#bollo').text(formatEuro(bollo));
    $('#totaleDocumento').text(formatEuro(totaleDocumento));
    $('#importoAssicurazione').text(formatEuro(importoAssicurazione));
    $('#totaleDaPagare').text(formatEuro(totaleDaPagare));

    // Update hidden fields
    $('#final_amount').val(totaleDaPagare.toFixed(2));
    $('#total_amount').val(totalAmount.toFixed(2));
}







            $(document).on('click', '#save-invoice-btn', function(e) {
                e.preventDefault();

                const form = $('#newInvoiceForm');
                const invoiceData = form.serialize();

                // Clear old errors
                form.find('.text-danger').remove();
                $('.form-control').removeClass('is-invalid');

                $.ajax({
                    url: "{{ route('invoices.store') }}",
                    method: 'POST',
                    data: invoiceData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.options = {
                                "closeButton": true,
                                "progressBar": true
                            }
                            toastr.success('Fattura salvata con successo!');

                            setTimeout(() => {
                                window.location.href = `{{ route('invoices.index') }}`;
                            }, 2000);
                        } else {
                            toastr.options = {
                                "closeButton": true,
                                "progressBar": true
                            }
                            toastr.error('Errore durante il salvataggio della fattura. Riprova più tardi.');
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;

                            for (const fieldName in errors) {
                                const errorMessage = errors[fieldName][0];

                                // Try exact match
                                let $field = form.find(`[name="${fieldName}"]`);

                                // If not found, convert dot to bracket notation
                                if (!$field.length) {
                                    const bracketName = fieldName
                                        .replace(/\.(\d+)\./g,
                                            '[$1][') // services.1.price -> services[1][price]
                                        .replace(/\.(\d+)/g, '[$1]') // services.1 -> services[1]
                                        .replace(/\./g, '][') + ']'; // services.test -> services][test]
                                    $field = form.find(`[name="${bracketName}"]`);
                                }

                                if ($field.length) {
                                    $field.addClass('is-invalid');
                                    $field.after(`<div class="text-danger">${errorMessage}</div>`);
                                }
                            }

                            // Show general alert
                            toastr.options = {
                                "closeButton": true,
                                "progressBar": true
                            }
                            toastr.error('Si prega di compilare i campi obbligatori.');

                        } else {
                            toastr.options = {
                                "closeButton": true,
                                "progressBar": true
                            }
                            toastr.error('Errore durante il salvataggio della fattura. Riprova più tardi.');
                        }
                    }
                });
            });

            // Gestione modals
            function chiudiModal(id) {
                $('.modal_fiscal_code').val('');
                document.getElementById(id).classList.remove('show');
            }
            $(document).on('change', '.price-input, .vat-select, #hasAssicurazione, #copreBollo, [name="deductible_amount"]',
                function() {
                    calculateTotals();
                });

            // Ricerca clienti
            // Sostituito con ricerca AJAX
            $('#cercaCliente').on('input', function() {
                const termine = $.trim($(this).val());
                const $lista = $('.clienti-lista');

                if (termine.length === 0) {
                    $lista.html('');
                    return;
                }

                $lista.html('<p>Ricerca in corso...</p>');

                $.ajax({
                    url: "{{ route('patient-search') }}",
                    method: 'GET',
                    data: {
                        search_text: termine
                    },
                    dataType: 'json',
                    success: function(data) {

                        if (!data || data.length === 0) {
                            $lista.html('');
                            return;
                        }
                        $('input[name="customer_id"]').next('.text-danger').empty();
                        var data = data.data
                        const html = data.map(function(p) {
                            const fullName = p.first_name + " " + p.last_name;
                            const fiscalCode = p.fiscal_code || 'Non specificata';
                            const phoneNo = p.phone1 || 'Non specificato';
                            const address = p.customer_address || {};
                            const addressLine1 = address.address_line_1 ?? '';
                            const city = address.city ?? '';
                            const province = address.state ?? '';
                            const country = address.country ?? '';
                            const postalCode = address.zip ?? '';

                            const fullAddress = [addressLine1, city, province, country, postalCode]
                                .filter(part => part.trim() !== '')
                                .join(', ');

                            // console.log(fullName, fiscalCode, phoneNo);
                            return `
                    <div class="cliente-item" onclick="selezionaCliente(${p.id}, '${fullName}', '${fiscalCode}', '${phoneNo}','${fullAddress}')">
                        <h5>${fullName}</h5>
                        <p>CF: ${fiscalCode}</p>
                        <p>Tel: ${phoneNo}</p>
                    </div>
                `;
                        }).join('');

                        $lista.html(html);
                    },
                    error: function() {
                        $lista.html('<p>Errore nella ricerca</p>');
                    }
                });
            });




            // Chiudi modal cliccando fuori
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('modal')) {
                    e.target.classList.remove('show');
                }
            });

            // Inizializza calcoli
            document.addEventListener('DOMContentLoaded', function() {
                calculateTotals();
            });

            function creaSelectConRicerca(id, options, placeholder, onChange, extraClass = '') {
                return `
        <div class="searchable-select ${extraClass}" data-select-id="${id}">
            <input type="text" class="search-input" placeholder="Cerca..." onkeyup="filtraOpzioniSelect(this)">
            <select class="form-control form-select" onchange="${onChange}" size="5">
                <option value="">${placeholder}</option>
                ${options.map(opt => `<option value="${opt.id}" data-prezzo="${opt.name}">${opt.name}</option>`).join('')}
            </select>
        </div>
    `;
            }

            function filtraOpzioniSelect(input) {
                const select = input.parentElement.querySelector('select');
                const filter = input.value.toLowerCase();
                Array.from(select.options).forEach((opt, i) => {
                    if (i === 0) return; // lascia sempre la prima opzione
                    opt.style.display = opt.text.toLowerCase().includes(filter) ? '' : 'none';
                });
            }

            function cercaPerCodiceFiscale() {
                const cf = $('#codiceFiscaleInput').val().trim().toUpperCase();
                // Always remove previous error first
                $('#codiceFiscaleInput').closest('.input-group').next('.text-danger').remove();
                if (!cf) {
                    // Show error after input group
                    $('#codiceFiscaleInput').closest('.input-group').after(
                        '<div class="text-danger">Inserisci un codice fiscale</div>');
                    return;
                }

                $.ajax({
                    url: "{{ route('patient-search') }}",
                    method: 'GET',
                    data: {
                        search_text: cf,
                        only_fiscal_code: true
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('input[name="customer_id"]').next('.text-danger').empty();
                        if (!response || !response.data || response.data.length === 0) {
                            // Cliente non trovato, apri popup nuovo cliente con autocompilazione
                            compilaDatiDaCodiceFiscale(cf);
                            $('.modal_fiscal_code').val(cf);
                            nuovoCliente();
                            return;
                        }

                        // Cliente trovato, seleziona automaticamente il primo
                        const cliente = response.data[0];
                        const fullName = cliente.first_name + " " + cliente.last_name;
                        const fiscalCode = cliente.fiscal_code || 'Non specificato';
                        const phoneNo = cliente.phone1 || 'Non specificato';
                        const address = cliente.customer_address || {};
                        const addressLine1 = address.address_line_1 ?? '';
                        const city = address.city ?? '';
                        const province = address.state ?? '';
                        const country = address.country ?? '';
                        const postalCode = address.zip ?? '';

                        const fullAddress = [addressLine1, city, province, country, postalCode]
                            .filter(part => part.trim() !== '')
                            .join(', ');

                        selezionaCliente(cliente.id, fullName, fiscalCode, phoneNo, fullAddress);
                        $('#codiceFiscaleInput').val('');
                    },
                    error: function() {
                        // alert('Errore nella ricerca');
                    }
                });
            }

            function compilaDatiDaCodiceFiscale(cf) {
    if (cf.length !== 16) {
        console.error('Invalid fiscal code (must be 16 characters)');
        return;
    }

    const yearPart = parseInt(cf.substring(6, 8), 10);
    const monthLetter = cf.charAt(8).toUpperCase();
    let day = parseInt(cf.substring(9, 11), 10);

    const monthMap = {
        'A': '01', 'B': '02', 'C': '03', 'D': '04',
        'E': '05', 'H': '06', 'L': '07', 'M': '08',
        'P': '09', 'R': '10', 'S': '11', 'T': '12',
    };

    if (!monthMap[monthLetter]) {
        console.error('Invalid month letter in fiscal code');
        return;
    }

    const month = monthMap[monthLetter];

    // Determine gender
    let gender = 'M';
    if (day > 40) {
        gender = 'F';
        day -= 40;
    }

    // Determine full year
    const currentYear = new Date().getFullYear();
    let fullYear = 1900 + yearPart;
    if (fullYear > currentYear) {
        fullYear -= 100;
    }

    const birthDate = `${fullYear}-${month}-${String(day).padStart(2, '0')}`;
    var data= {
        cf: cf,
        dataNascita: birthDate,
        genere: gender 
    }
    console.log("Autocompleted data:",data);

    // Save data globally (or return it if you prefer)
    window.datiAutocompilati = {
    cf: cf,
    dataNascita: birthDate,
    genere: gender === 'M' ? 'male' : 'female'
};

}

            

            // Modifica la funzione nuovoCliente per autocompilare
            function nuovoCliente() {
                document.getElementById('modalNuovoCliente').classList.add('show');

                // Se ci sono dati autocompilati, compila i campi
                if (window.datiAutocompilati) {
                    document.querySelector('#formNuovoCliente [name="fiscal_code"]').value = window.datiAutocompilati.cf;
                    document.querySelector('#formNuovoCliente [name="date_of_birth"]').value = window.datiAutocompilati
                        .dataNascita;
                    document.querySelector('#formNuovoCliente [name="gender"]').value = window.datiAutocompilati.genere;

                    // Pulisci i dati autocompilati
                    window.datiAutocompilati = null;
                }
            }

            // Gestione Enter nel campo codice fiscale
            document.addEventListener('DOMContentLoaded', function() {
                document.getElementById('codiceFiscaleInput').addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        cercaPerCodiceFiscale();
                    }
                });
            });

            // Funzione per recuperare informazioni dal codice fiscale
            function recuperaInfoDaCodiceFiscale() {
                const cf = document.querySelector('#formNuovoCliente [name="cf"]').value.trim().toUpperCase();
                if (!cf || cf.length !== 16) {
                    // alert('Inserisci un codice fiscale valido (16 caratteri)');
                    return;
                }

                // Mostra indicatore di caricamento
                const btn = event.target;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Caricamento...';
                btn.disabled = true;

                fetch('pages/ajax_recupera_info_cf.php?cf=' + encodeURIComponent(cf))
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            // Compila automaticamente i campi
                            document.querySelector('#formNuovoCliente [name="nome"]').value = data.data.nome;
                            document.querySelector('#formNuovoCliente [name="cognome"]').value = data.data.cognome;
                            document.querySelector('#formNuovoCliente [name="data_nascita"]').value = data.data
                                .data_nascita;
                            document.querySelector('#formNuovoCliente [name="luogo_nascita"]').value = data.data
                                .luogo_nascita;
                            document.querySelector('#formNuovoCliente [name="prov_nascita"]').value = data.data
                                .provincia_nascita;
                            document.querySelector('#formNuovoCliente [name="genere"]').value = data.data.genere;

                            // alert('Informazioni recuperate con successo!');
                        } else {
                            // alert('Errore: ' + data.error);
                        }
                    })
                    .catch(() => {
                        // alert('Errore nella connessione');
                    })
                    .finally(() => {
                        // Ripristina il pulsante
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    });
            }
        </script>
    </div>

@endsection
