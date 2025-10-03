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
                                <select disabled class="form-control form-select" name="document_type">
                                    @if (!empty($invoice->documentType))
                                        <option selected value="">{{ $invoice->documentType->name }}</option>
                                    @else
                                        <option value="">N/A</option>
                                    @endif

                                </select>
                            </div>
                        </div>
                        <div class="form-col-3">
                            <div class="form-group">
                                <label class="form-label">Data</label>
                                <input type="date" disabled class="form-control disableInput" name="document_create_date"
                                    value="{{ $invoice?->document_create_date }}">
                            </div>
                        </div>

                        <div class="form-col-3">
                            <div class="form-group">
                                <label class="form-label">Numero</label>
                                <input type="text" class="form-control" name="document_number"
                                    value="{{ $invoice?->document_number }}" readonly>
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
                                @if (!empty($invoice->customer))
                                    <h5 id="nomeCliente">
                                        {{ $invoice->customer->first_name . ' ' . $invoice->customer->last_name }}</h5>
                                    <p><i class="fas fa-id-card"></i> <span
                                            id="cfCliente">{{ $invoice->customer->fiscal_code }}</span></p>
                                    <p><i class="fas fa-phone"></i> <span
                                            id="telCliente">{{ $invoice->customer->phone1 }}</span></p>
                                @else
                                    <h5 id="nomeCliente">N/A</h5>
                                    <p><i class="fas fa-id-card"></i> <span id="cfCliente">N/A</span></p>
                                    <p><i class="fas fa-phone"></i> <span id="telCliente">N/A</span></p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Prestazioni -->
            <div class="card">

                <div class="card-body">
                    <div id="prestazioniContainer">
                        @if (!empty($invoice->products) && count($invoice->products) > 0)
                            @if ($invoice->type=='exam')
                            @foreach ($invoice->products as $index => $product)
                                <div class="service-item" data-id="${serviceCounter}">
                                    <div class="service-header">
                                        <span class="service-number">{{ $index + 1 }}</span>

                                    </div>
                                    <div class="form-row">
                                        <div class="form-col-2">
                                            <div class="form-group">
                                                <label class="form-label">Categoria Esami *</label>
                                                <select class="form-control specialization-select" disabled name=""
                                                    id="specialization">
                                                    <option value="">{{ $product?->examType?->examCategory?->title }}
                                                    </option>


                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-col-4">
                                            <div class="form-group">
                                                <label class="form-label">Esami</label>
                                                <select disabled class="form-control doctor-select">
                                                    <option value="">
                                                        {{ $product?->examType?->name}}
                                                    </option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-col-2">
                                            <div class="form-group">
                                                <label class="form-label">Price (€)</label>
                                                <input type="number" data-price="{{ $product->price }}"
                                                    class="form-control price-input" disabled
                                                    name="services[${serviceCounter}][price]" value="{{ $product->price }}"
                                                    step="0.01">
                                            </div>
                                        </div>
                                        <div class="form-col-2">
                                            <div class="form-group">
                                                <label class="form-label">VAT</label>
                                                <select data-vat="{{ (int) ($product->total_vat ?? 0) }}"
                                                    class="form-control vat-select" disabled name=""
                                                    onchange="calculateTotals()">
                                                    <option value="">{{ (int) ($product->total_vat ?? 0) }}%</option>


                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            @else
                            @foreach ($invoice->products as $index => $product)
                                <div class="service-item" data-id="${serviceCounter}">
                                    <div class="service-header">
                                        <span class="service-number">{{ $index + 1 }}</span>

                                    </div>
                                    <div class="form-row">
                                        <div class="form-col-2">
                                            <div class="form-group">
                                                <label class="form-label">Specialization</label>
                                                <select class="form-control specialization-select" disabled name=""
                                                    id="specialization">
                                                    <option value="">{{ $product?->service?->specialization?->name }}
                                                    </option>


                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-col-4">
                                            <div class="form-group">
                                                <label class="form-label">Doctor</label>
                                                <select disabled class="form-control doctor-select">
                                                    <option value="">
                                                        {{ $product?->service?->doctor?->first_name && $product?->service?->doctor?->last_name ? $product?->service->doctor->first_name . ' ' . $product?->service->doctor->last_name : 'N/A' }}
                                                    </option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-col-2">
                                            <div class="form-group">
                                                <label class="form-label">Price (€)</label>
                                                <input type="number" data-price="{{ $product->price }}"
                                                    class="form-control price-input" disabled
                                                    name="services[${serviceCounter}][price]" value="{{ $product->price }}"
                                                    step="0.01">
                                            </div>
                                        </div>
                                        <div class="form-col-2">
                                            <div class="form-group">
                                                <label class="form-label">VAT</label>
                                                <select data-vat="{{ (int) ($product->total_vat ?? 0) }}"
                                                    class="form-control vat-select" disabled name=""
                                                    onchange="calculateTotals()">
                                                    <option value="">{{ (int) ($product->total_vat ?? 0) }}%</option>


                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            @endif
                        @else
                            <h2>Data Not Found</h2>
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
                            <div class="form-group">
                                <label class="form-label">Modalità di Pagamento</label>
                                <select class="form-control form-select" name="payment_mode">
                                    <option value="">{{ $invoice?->documentPayments?->paymentMode->name }}</option>

                                </select>
                            </div>
                        </div>
                        <div class="form-col-4">
                            <div class="form-group">
                                <label class="form-label">Data Pagamento</label>
                                <input type="date" class="form-control disableInput" disabled name="payment_date"
                                    value="{{ optional($invoice?->documentPaymentTransactions)->payment_date
                                        ? \Carbon\Carbon::parse($invoice->documentPaymentTransactions->payment_date)->format('Y-m-d')
                                        : '' }}">

                            </div>
                        </div>
                        <div class="form-col-4">
                            <div class="form-group">
                                <label class="form-label">Conto</label>
                                <select class="form-control form-select" name="account_type_id">
                                    <option value="">{{ $invoice?->documentPayments?->walletItem->payment }}
                                    </option>

                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if (!empty($invoice->insurance))
                <!-- Assicurazione -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title"><i class="fas fa-shield-alt"></i> Assicurazione</h4>
                    </div>
                    <div class="card-body">


                        <div id="assicurazioneDetails" class="assicurazione-details">
                            <div class="form-row">
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Assicurazione</label>
                                        <select class="form-control form-select" name="insurance_id">
                                            <option value="">{{ $invoice?->insurance?->insuranceType?->name }}
                                            </option>


                                        </select>
                                    </div>
                                </div>
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Numero Assicurazione</label>
                                        <input type="text" disabled class="form-control" name="insurance_number"
                                            value="{{ $invoice?->insurance?->insurance_number }}"
                                            placeholder="Es. POL123456789">
                                    </div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-col-2">
                                    <div class="form-group">
                                        <label class="form-label">Franchigia (€)</label>
                                        <input type="number" disabled class="form-control"
                                            id="insurance_deductible_amount" name="deductible_amount"
                                            data-deductible-amount="{{ $invoice?->insurance?->amount }}"
                                            value="{{ $invoice?->insurance?->amount }}" step="0.01" min="0"
                                            value="0" oninput="calculateTotals()">
                                    </div>
                                </div>
                               
                            <div class="form-col-2">
                                <div class="form-group">
                                       <label for="">
                                       <div class="form-check" style="margin-bottom: 0px;padding-left:0px" >
                                            <input type="checkbox" id="copreBollo" name="is_stamp" {{ $invoice?->insurance?->is_stamp_covered ? 'checked' : '' }} class="form-check-input"
                                                onchange="calculateTotals()">
                                            <label for="copreBollo" class="form-check-label">L'assicurazione copre il
                                                bollo</label>
                                        </div>
                                       </label>
                                       <input type="text"  disabled class="form-control {{ $invoice?->insurance?->is_stamp_covered ? '' : 'd-none' }}" id="stamp_number"  placeholder="Numero bollo" name="stamp_number"  value="{{$invoice->stamp}}"
                                      >
                                       
                                       
                                    </div>
                            </div>
                            <div class="card-body">
        <div class="form-row">
            <div class="form-col-4">
                <div class="form-group">
                    <label class="form-label" for="stampNumber">Numero Bollo</label>
                    <input type="text" class="form-control" id="stampNumber" name="stamp_number"
                        placeholder="Inserisci numero bollo">
                </div>
            </div>
        </div>
    </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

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
                            <div class="totale-item assicurazione-item" id="caricoAssicurazione">
                                <span class="totale-label">A carico Assicurazione:</span>
                                <span class="totale-value" id="importoAssicurazione">€0.00</span>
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
                                    <input type="text" class="form-control" name="fiscal_code">

                                </div>
                            </div>
                            <div class="form-col-2">
                                <div class="form-group">
                                    <label class="form-label">Data di Nascita</label>
                                    <input type="date" class="form-control disableInput" name="date_of_birth">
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
                                <option value="uomo">Uomo</option>
                                <option value="donna">Donna</option>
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
                                    <label class="form-label">Provincia Residenza</label>
                                    <input type="text" class="form-control" name="province" maxlength="2"
                                        pattern="[A-Z]{2}" style="text-transform:uppercase">
                                </div>
                            </div>
                            <div class="form-col-2">
                                <div class="form-group">
                                    <label class="form-label">CAP Residenza</label>
                                    <input type="text" class="form-control" maxlength="5" pattern="\d{5}"
                                        name="postal_code">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Stato Residenza</label>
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
            let serviceCounter = 0;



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
                chiudiModal('modalClienti');
            }

            function cambiaCliente() {
                document.getElementById('clienteSelezionato').style.display = 'none';
                document.getElementById('clienteId').value = '';
            }

            // function salvaCliente() {
            //     const form = document.getElementById('formNuovoCliente');
            //     const formData = new FormData(form);

            //     if (!formData.get('nome') || !formData.get('cognome') || !formData.get('cf')) {
                    // alert('Compila tutti i campi obbligatori');
            //         return;
            //     }

            //     const nome = formData.get('nome') + ' ' + formData.get('cognome');
            //     const cf = formData.get('cf');
            //     const tel = formData.get('telefono');
            //     const id = Date.now();

            //     selezionaCliente(id, nome, cf, tel);
            //     form.reset();
            //     chiudiModal('modalNuovoCliente');
                // alert('Cliente salvato!');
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
                            .html('Customer Registered Successfully!');

                        // Append data via your helper
                        selezionaCliente(response.data.id, response.data.full_name, response.data.fiscal_code,
                            response.data.phone);

                        // Close modal after short delay
                        setTimeout(() => {
                            chiudiModal('modalNuovoCliente');
                            form[0].reset();
                        }, 1500);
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
                                .html('Compila tutti i campi obbligatori..');

                        } else {
                            alertBox
                                .removeClass('d-none')
                                .addClass('alert-danger')
                                .html('Something went wrong. Please try again later.');

                        }
                    }
                });
            }




            function calculateTotals() {
                const $prestazioniItems = $('.service-item');

                let imponibile = 0;
                let nonImponibile = 0;
                let totaleIva = 0;

                $prestazioniItems.each(function() {
                    const $item = $(this);
                    const prezzo = parseFloat($item.find('.price-input').data('price')) || 0;
                    const ivaPerc = parseFloat($item.find('.vat-select').data('vat')) || 0;

                    if (ivaPerc === 0) {
                        nonImponibile += prezzo;
                    } else {
                        imponibile += prezzo;
                        totaleIva += prezzo * (ivaPerc / 100);
                    }
                });

    const totalAmount = imponibile + nonImponibile + totaleIva;
    const bollo = totalAmount > 77.47 ? 2.00 : 0.00;
    const totaleDocumento = totalAmount + bollo;
    if (bollo) {
    $('#stamp_card').removeClass('d-none');
} else {
    $('#stamp_card').addClass('d-none');
    $('#stampNumber').val('');
}

    // Get franchigia (deductible)
    const franchigiaInput = $('#insurance_deductible_amount');
    const franchigia = franchigiaInput.length ? parseFloat(franchigiaInput.data('deductible-amount')) || 0 : 0;

    const totaleDaPagare = Math.max(0, totaleDocumento - franchigia);

    function formatEuro(value) {
        return '€' + value
            .toFixed(2)
            .replace('.', ',')
            .replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    $('#imponibile').text(formatEuro(imponibile));
    $('#nonImponibile').text(formatEuro(nonImponibile));
    $('#totaleIva').text(formatEuro(totaleIva));
    $('#bollo').text(formatEuro(bollo));
    $('#importoAssicurazione').text(formatEuro(franchigia));
    $('#totaleDocumento').text(formatEuro(totaleDocumento));
    $('#totaleDaPagare').text(formatEuro(totaleDaPagare));
    $('#final_amount').val(totaleDaPagare.toFixed(2));
    // $('#caricoAssicurazione').hide();
}




            // Gestione modals
            function chiudiModal(id) {
                document.getElementById(id).classList.remove('show');
            }
            $(document).on('change', '.price-input, .vat-select, #hasAssicurazione, #copreBollo, [name="deductible_amount"]',
                function() {
                    calculateTotals();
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
                if (!cf) {
                    // alert('Inserisci un codice fiscale');
                    return;
                }

                $.ajax({
                    url: "{{ route('patient-search') }}",
                    method: 'GET',
                    data: {
                        search_text: cf
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (!response || !response.data || response.data.length === 0) {
                            // Cliente non trovato, apri popup nuovo cliente con autocompilazione
                            compilaDatiDaCodiceFiscale(cf);
                            nuovoCliente();
                            return;
                        }

                        // Cliente trovato, seleziona automaticamente il primo
                        const cliente = response.data[0];
                        const fullName = cliente.first_name + " " + cliente.last_name;
                        const fiscalCode = cliente.fiscal_code || 'Non specificato';
                        const phoneNo = cliente.phone1 || 'Non specificato';

                        selezionaCliente(cliente.id, fullName, fiscalCode, phoneNo);
                        $('#codiceFiscaleInput').val('');
                    },
                    error: function() {
                        // alert('Errore nella ricerca');
                    }
                });
            }


            // Funzione per autocompilare dati dal codice fiscale
            function compilaDatiDaCodiceFiscale(cf) {
                if (cf.length !== 16) return;

                // Estrai informazioni dal codice fiscale
                const sesso = cf.charAt(9);
                const anno = cf.substring(6, 8);
                const mese = cf.substring(8, 10);
                const giorno = cf.substring(10, 12);

                // Determina il secolo (assumiamo che 00-50 sia 2000-2050, 51-99 sia 1951-1999)
                let annoCompleto = parseInt(anno);
                if (annoCompleto <= 50) {
                    annoCompleto += 2000;
                } else {
                    annoCompleto += 1900;
                }

                // Determina il sesso
                let genere = '';
                if (sesso >= '0' && sesso <= '9') {
                    genere = 'uomo';
                } else {
                    genere = 'donna';
                }

                // Calcola la data di nascita
                const dataNascita = `${annoCompleto}-${mese}-${giorno}`;

                // Salva i dati per il popup
                window.datiAutocompilati = {
                    cf: cf,
                    dataNascita: dataNascita,
                    genere: genere
                };
            }

            // Modifica la funzione nuovoCliente per autocompilare
            function nuovoCliente() {
                document.getElementById('modalNuovoCliente').classList.add('show');

                // Se ci sono dati autocompilati, compila i campi
                if (window.datiAutocompilati) {
                    document.querySelector('#formNuovoCliente [name="cf"]').value = window.datiAutocompilati.cf;
                    document.querySelector('#formNuovoCliente [name="data_nascita"]').value = window.datiAutocompilati
                        .dataNascita;
                    document.querySelector('#formNuovoCliente [name="genere"]').value = window.datiAutocompilati.genere;

                    // Pulisci i dati autocompilati
                    window.datiAutocompilati = null;
                }
            }

            // Gestione Enter nel campo codice fiscale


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
