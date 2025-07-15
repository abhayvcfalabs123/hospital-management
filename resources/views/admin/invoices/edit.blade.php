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

        <form id="newInvoiceForm" action="{{ route('invoices.update', ['invoice' => $invoice->id]) }}" class="fattura-form">
            @csrf
            @method('PUT')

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
                                    <option value=""></option>
                                    <option value="{{ $documentTypes->id }}" @selected($invoice?->document_type == $documentTypes->id)>
                                        {{ $documentTypes->name }}</option>

                                </select>
                            </div>
                        </div>
                        <div class="form-col-3">
                            <div class="form-group">
                                <label class="form-label">Data</label>
                                <input type="date" class="form-control" name="document_create_date"
                                    value="{{ old('document_create_date', $invoice?->document_create_date) }}">
                            </div>
                        </div>

                        <div class="form-col-3">
                            <div class="form-group">
                                <label class="form-label">Numero</label>
                                <input type="text" class="form-control" name="document_number"
                                    value="{{ old('document_number', $invoice?->document_number ?? $newInvoiceNumber) }}"
                                    readonly>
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



                        <div id="clienteSelezionato" class="cliente-card">
                            <div class="cliente-info">
                                <h5 id="nomeCliente">
                                    {{ $invoice?->customer?->first_name && $invoice?->customer?->last_name ? $invoice->customer->first_name . ' ' . $invoice->customer->last_name : 'N/A' }}
                                </h5>
                                <p><i class="fas fa-id-card"></i> <span
                                        id="cfCliente">{{ $invoice->customer->fiscal_code ?? 'N/A' }}</span></p>
                                <p><i class="fas fa-phone"></i> <span
                                        id="telCliente">{{ $invoice?->customer?->phone1 ?? 'N/A' }}</span></p>
                            </div>

                        </div>
                        <input type="hidden" id="clienteId" name="customer_id" value="{{ $invoice->customer->id }}">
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
                        @if (!empty($invoice->products) && count($invoice->products) > 0)
                            @php $serviceCounter = 0; @endphp
                            @foreach ($invoice->products as $index => $product)
                                @php $serviceCounter++; @endphp
                                <div class="service-item" data-id="{{ $serviceCounter }}">
                                    <div class="service-header">
                                        <span class="service-number">{{ $serviceCounter }}</span>
                                        <button type="button" class="remove-service {{ $index == 0 ? 'd-none' : '' }}"
                                            onclick="removeService({{ $serviceCounter }})">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                    <input type="hidden" name="services[{{ $serviceCounter }}][product_id]"
                                        value="{{ $product->id }}">
                                    <div class="form-row">
                                        <div class="form-col-2">
                                            <div class="form-group">
                                                <label class="form-label">Specializzazione</label>
                                                <select class="form-control specialization-select"
                                                    name="services[{{ $serviceCounter }}][specialization]"
                                                    id="specialization_{{ $serviceCounter }}"
                                                    onchange="updateDoctorOptions({{ $serviceCounter }}, this.value)">
                                                    <option value="">Select</option>
                                                    @foreach ($specializations as $specialization)
                                                        <option value="{{ $specialization->id }}"
                                                            {{ $specialization?->id == $product?->service?->specialization?->id ? 'selected' : '' }}>
                                                            {{ $specialization?->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-col-4">
                                            <div class="form-group">
                                                @php
                                                    $doctors = [];
                                                    if ($product?->service?->sub_specialization) {
                                                        $doctors = \App\Models\DoctorService::where(
                                                            'sub_specialization',
                                                            $product?->service?->sub_specialization,
                                                        )
                                                            ->with('doctor')
                                                            ->get();
                                                    }
                                                @endphp
                                                <label class="form-label">Medico</label>
                                                <select class="form-control doctor-select"
                                                    name="services[{{ $serviceCounter }}][doctor]"
                                                    data-counter="{{ $serviceCounter }}"
                                                    id="doctor_{{ $serviceCounter }}">
                                                    @foreach ($doctors as $doctorService)
                                                        <option data-amount="{{ $doctorService->amount }}"
                                                            data-service-id="{{ $doctorService->id }}"
                                                            @selected($doctorService?->doctor?->id == $product?->service?->doctor?->id)
                                                            value="{{ $doctorService?->doctor?->id }}">
                                                            {{ $doctorService?->doctor?->first_name }}
                                                            {{ $doctorService?->doctor?->last_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-col-2">
                                            <div class="form-group">
                                                <label class="form-label">Prezzo (€)</label>
                                                <input type="number" class="form-control price-input"
                                                    name="services[{{ $serviceCounter }}][price]"
                                                    value="{{ $product->price }}" step="0.01"
                                                    onchange="calculateTotals()">
                                            </div>
                                        </div>
                                        <div class="form-col-2">
                                            <div class="form-group">
                                                <label class="form-label">IVA</label>
                                                <select class="form-control vat-select"
                                                    name="services[{{ $serviceCounter }}][vat]"
                                                    onchange="calculateTotals()">
                                                    <option value="{{ (int) ($product->total_vat ?? 0) }}">
                                                        {{ (int) ($product->total_vat ?? 0) }}%
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <input type="hidden" name="services[{{ $serviceCounter }}][service_id]"
                                            id="service_id_{{ $serviceCounter }}" value="{{ $product->service_id }}">

                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="prestazioni-vuoto">
                                <i class="fas fa-clipboard-list"></i>
                                <p>Nessuna prestazione aggiunta</p>
                            </div>
                        @endif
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
                            <input type="hidden" name="document_payment_id"
                                value="{{ $invoice?->documentPayments?->id }}">
                            <div class="form-group">
                                <label class="form-label">Modalità di Pagamento</label>
                                <select class="form-control form-select" name="payment_mode">
                                    <option value="">Seleziona</option>
                                    @if (!empty($payment_mode))
                                        @foreach ($payment_mode as $mode)
                                            <option @selected($mode->id == $invoice?->documentPayments?->payment_mode_id) value="{{ $mode->id }}">
                                                {{ $mode->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="form-col-4">
                            <input type="hidden" name="document_payment_transaction_id"
                                value="{{ $invoice?->documentPaymentTransactions?->id }}">
                            <div class="form-group">
                                <label class="form-label">Data Pagamento</label>
                                <input type="date" class="form-control" name="payment_date"
                                    value="{{ $invoice?->documentPaymentTransactions?->payment_date ? \Carbon\Carbon::parse($invoice->documentPaymentTransactions->payment_date)->format('Y-m-d') : '' }}">

                            </div>
                        </div>
                        <div class="form-col-4">
                            <div class="form-group">
                                <label class="form-label">Conto</label>
                                <select class="form-control form-select" name="account_type_id">
                                    <option value="">Seleziona conto</option>
                                    @if (!empty($wallets))
                                        @foreach ($wallets as $wallet)
                                            <option @selected($wallet->id == $invoice?->documentPayments?->wallet_id) value="{{ $wallet->id }}">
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
                        <input type="checkbox" @checked($invoice->insurance) id="hasAssicurazione" name="has_insurance"
                            value="1" class="form-check-input" onchange="toggleAssicurazione()">
                        <label for="hasAssicurazione" class="form-check-label">Cliente coperto da assicurazione</label>
                    </div>


                    <div id="assicurazioneDetails" class="assicurazione-details {{ $invoice->insurance ? '' : 'd-none' }}">
                        <div class="form-row">
                            <div class="form-col-2">
                                <div class="form-group">
                                    <input type="hidden" name="document_insurance_id"
                                        value="{{ $invoice?->insurance?->id }}">
                                    <label class="form-label">Assicurazione</label>
                                    <select class="form-control form-select" name="insurance_id">
                                        <option value="">Seleziona assicurazione</option>
                                        @if (!empty($insurances))
                                            @foreach ($insurances as $insurance)
                                                <option @selected($insurance->id == $invoice?->insurance?->insurance_id) value="{{ $insurance->id }}">
                                                    {{ $insurance->name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="form-col-2">
                                <div class="form-group">
                                    <label class="form-label">Numero Assicurazione</label>
                                    <input type="text" class="form-control" name="insurance_number"
                                        value="{{ $invoice?->insurance?->insurance_number }}"
                                        placeholder="Es. POL123456789">
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-col-2">
                                <div class="form-group">
                                    <label class="form-label">Franchigia (€)</label>
                                    <input type="number" class="form-control" name="deductible_amount"
                                        value="{{ $invoice?->insurance?->amount }}" step="0.01" min="0"
                                        value="0" oninput="calculateTotals()">
                                </div>
                            </div>
                            <div class="form-col-2 d-none">
                                <div class="form-group">
                                    <div class="form-check" style="margin-top: 25px;">
                                        <input type="checkbox" id="copreBollo" name="is_stamp" class="form-check-input"
                                            onchange="calculateTotals()">
                                        <label for="copreBollo" class="form-check-label">L'assicurazione copre il
                                            bollo</label>
                                    </div>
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
                <button type="button" id="update-invoice-btn" class="btn btn-primary">
                    <i class="fas fa-save"></i> Aggiorna Fattura
                </button>
            </div>
        </form>

        <!-- Modal Selezione Cliente -->
        <!-- <div class="modal" id="modalClienti">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Seleziona Cliente</h3>
                <button class="modal-close" onclick="chiudiModal('modalClienti')">&times;</button>
            </div>
            <div class="modal-body">
                <input type="text" id="cercaCliente" class="form-control" placeholder="Cerca cliente..." style="margin-bottom: 20px;">
                <div class="clienti-lista">
                </div>
            </div>
        </div>
    </div> -->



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
            // let serviceCounter = 0;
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

            function selezionaCliente(id, nome, cf, tel) {
                document.getElementById('clienteId').value = id;
                document.getElementById('nomeCliente').textContent = nome;
                document.getElementById('cfCliente').textContent = cf;
                document.getElementById('telCliente').textContent = tel;
                document.getElementById('fiscalCode').value = cf;
                document.getElementById('clienteSelezionato').style.display = 'flex';
                // chiudiModal('modalClienti');
            }

            function cambiaCliente() {
                document.getElementById('clienteSelezionato').style.display = 'none';
                document.getElementById('clienteId').value = '';
            }

            // function salvaCliente() {
            //     const form = document.getElementById('formNuovoCliente');
            //     const formData = new FormData(form);

            //     if (!formData.get('nome') || !formData.get('cognome') || !formData.get('cf')) {
            //         alert('Compila tutti i campi obbligatori');
            //         return;
            //     }

            //     const nome = formData.get('nome') + ' ' + formData.get('cognome');
            //     const cf = formData.get('cf');
            //     const tel = formData.get('telefono');
            //     const id = Date.now();

            //     selezionaCliente(id, nome, cf, tel);
            //     form.reset();
            //     chiudiModal('modalNuovoCliente');
            //     alert('Cliente salvato!');
            // }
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
                $('.doctor-select').each(function() {
                    const counter = $(this).data('counter');

                    $(this).on('change', function() {
                        const selectedOption = $(this).find('option:selected');
                        const amount = selectedOption.data('amount');
                        const serviceId = selectedOption.data('service-id');

                        const $formRow = $(this).closest('.form-row');

                        // Set price
                        const $priceInput = $formRow.find('.price-input');
                        if (amount) {
                            $priceInput.val(amount).trigger('change');
                        }

                        // Set or update hidden service_id input
                        let $serviceIdInput = $formRow.find(`#service_id_${counter}`);
                        if ($serviceIdInput.length) {
                            $serviceIdInput.val(serviceId);
                        } else {
                            $('<input>')
                                .attr({
                                    type: 'hidden',
                                    name: `services[${counter}][service_id]`,
                                    id: `service_id_${counter}`,
                                    value: serviceId
                                })
                                .appendTo($formRow);
                        }
                    });
                });
            });

            function removeService(id) {
                $(`.service-item[data-id="${id}"]`).remove();
                calculateTotals();
            }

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

            @php$serviceCounter = count($invoice->products);
            @endphp

            let serviceCounter = "{{ $serviceCounter }}";

            function addService() {
                serviceCounter++;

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
                           id="price_${serviceCounter}"
                           step="0.01"
                           onchange="calculateTotals()">
                </div>
            </div>

            <div class="form-col-2">
                <div class="form-group">
                    <label class="form-label">IVA</label>
                    <select class="form-control vat-select"
                            name="services[${serviceCounter}][vat]"
                            onchange="calculateTotals()">
                        <option value="">Selezonia</option>
                        ${vats.map(v => `<option value="${v.value}" ${v.id == 43 ? 'selected' : ''}>${v.name}</option>`).join('')}
                    </select>
                </div>
            </div>

            <input type="hidden" name="services[${serviceCounter}][service_id]" id="service_id_${serviceCounter}">
        </div>
    </div>`;

                $container.append(html);

                // Apply Select2 to new selects
                $(`#specialization_${serviceCounter}`).select2({
                    width: '100%',
                    placeholder: 'Seleziona'
                });
                $(`#doctor_${serviceCounter}`).select2({
                    width: '100%',
                    placeholder: 'Seleziona'
                });

                // Handle doctor change
                $(`#doctor_${serviceCounter}`).on('select2:select', function(e) {
                    const selected = $(this).find('option:selected');
                    const price = selected.data('amount');
                    const serviceId = selected.data('service-id');

                    // Set price if available
                    if (price !== undefined) {
                        $(`#price_${serviceCounter}`).val(price).trigger('change');
                    }

                    // Set hidden service_id
                    $(`#service_id_${serviceCounter}`).val(serviceId);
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
                    document.querySelector('[name="franchigia"]').value = 0;
                    document.getElementById('copreBollo').checked = false;
                }

                calculateTotals();
            }

            function calculateTotals() {
                const $prestazioniItems = $('.service-item');

                let imponibile = 0;
                let nonImponibile = 0;
                let totaleIva = 0;

                $prestazioniItems.each(function() {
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

                const baseAmount = imponibile + nonImponibile + totaleIva;
                let bollo = baseAmount > 77.47 ? 2.00 : 0.00;

                let totaleDocumento = baseAmount + bollo;
                let importoAssicurazione = 0;
                let totaleDaPagare = totaleDocumento;

                const hasAssicurazione = $('#hasAssicurazione').is(':checked');
                const $assItem = $('#caricoAssicurazione');

                if (hasAssicurazione) {
                    const franchigia = parseFloat($('[name="deductible_amount"]').val()) || 0;

                    // Since copreBollo does NOT exist, assume bollo is NOT covered
                    importoAssicurazione = Math.max(0, totaleDocumento - franchigia - bollo);
                    totaleDaPagare = totaleDocumento - importoAssicurazione;

                    $assItem.show();
                } else {
                    $assItem.hide();
                }

                // Format Euro with comma decimal and thousand separator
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
                $('#final_amount').val(totaleDaPagare.toFixed(2));
            }




            $(document).on('click', '#update-invoice-btn', function(e) {
                // e.preventDefault();

                const form = $('#newInvoiceForm');
                const invoiceData = form.serialize();

                // Clear old errors
                form.find('.text-danger').remove();
                $('.form-control').removeClass('is-invalid');

                $.ajax({
                    url: "{{ route('invoices.update', ['invoice' => $invoice->id]) }}",
                    method: 'PUT',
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
                                let $field = form.find(`[name="${fieldName}"]`).closest('.form-group');

                                // If not found, convert dot to bracket notation
                                if (!$field.length) {
                                    const bracketName = fieldName
                                        .replace(/\.(\d+)\./g,
                                        '[$1][') // services.1.price -> services[1][price]
                                        .replace(/\.(\d+)/g, '[$1]') // services.1 -> services[1]
                                        .replace(/\./g, '][') + ']'; // services.test -> services][test]
                                    $field = form.find(`[name="${bracketName}"]`).closest('.form-group');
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
                            toastr.warning('Si prega di compilare i campi obbligatori.');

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
                        var data = data.data
                        const html = data.map(function(p) {
                            const fullName = p.first_name + " " + p.last_name;
                            const fiscalCode = p.fiscal_code || 'Non specificata';
                            const phoneNo = p.phone1 || 'Non specificato';
                            // console.log(fullName, fiscalCode, phoneNo);
                            return `
                    <div class="cliente-item" onclick="selezionaCliente(${p.id}, '${fullName}', '${fiscalCode}', '${phoneNo}')">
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










            // Gestione Enter nel campo codice fiscale
            document.addEventListener('DOMContentLoaded', function() {
                // document.getElementById('codiceFiscaleInput').addEventListener('keypress', function(e) {
                //     if (e.key === 'Enter') {
                //         e.preventDefault();
                //         cercaPerCodiceFiscale();
                //     }
                // });
            });
        </script>
    </div>

@endsection
