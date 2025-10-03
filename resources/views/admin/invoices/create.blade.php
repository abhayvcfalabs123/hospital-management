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
                                <input type="text" class="form-control" id="document_create_date" name="document_create_date"  placeholder="dd/mm/yyyy"
                                    value="<?php echo date('d-m-Y'); ?>">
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
                @if (!empty($type) &&  !empty($appointment))
                <div id="clienteSelezionato" class="cliente-card" >
                @php
    $address = $appointment->customer->customerAddress ?? null;

    $addressLine1 = $address->address_line_1 ?? '';
    $city = $address->city ?? '';
    $province = $address->state ?? '';
    $country = $address->country ?? '';
    $postalCode = $address->zip ?? '';

    $fullAddress = collect([$addressLine1, $city, $province, $country, $postalCode])
        ->filter(fn($part) => trim($part) !== '')
        ->join(', ');
@endphp

<div class="cliente-info">
    <h5 id="nomeCliente">{{ $appointment->customer->first_name }} {{ $appointment->customer->last_name }}</h5>
    <p><i class="fas fa-id-card"></i> <span id="cfCliente">{{ $appointment->customer->fiscal_code }}</span></p>
    <p><i class="fas fa-phone"></i> <span id="telCliente">{{ $appointment->customer->phone1 }}</span></p>
    <p><i class="fas fa-solid fa-location-dot"></i> <span id="addressCliente">{{ $fullAddress }}</span></p>
</div>

<input type="hidden" id="clienteId" name="customer_id" value="{{ $appointment->customer->id }}">
@elseif (!empty($type) &&  !empty($exam))
<div id="clienteSelezionato" class="cliente-card" >
                @php
    $address = $exam->customer->customerAddress ?? null;

    $addressLine1 = $address->address_line_1 ?? '';
    $city = $address->city ?? '';
    $province = $address->state ?? '';
    $country = $address->country ?? '';
    $postalCode = $address->zip ?? '';

    $fullAddress = collect([$addressLine1, $city, $province, $country, $postalCode])
        ->filter(fn($part) => trim($part) !== '')
        ->join(', ');
@endphp

<div class="cliente-info">
    <h5 id="nomeCliente">{{ $exam->customer->first_name }} {{ $exam->customer->last_name }}</h5>
    <p><i class="fas fa-id-card"></i> <span id="cfCliente">{{ $exam->customer->fiscal_code }}</span></p>
    <p><i class="fas fa-phone"></i> <span id="telCliente">{{ $exam->customer->phone1 }}</span></p>
    <p><i class="fas fa-solid fa-location-dot"></i> <span id="addressCliente">{{ $fullAddress }}</span></p>
</div>
<input type="hidden" id="clienteId" name="customer_id" value="{{ $exam->customer->id }}">


                @else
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
                @endif
            </div>
           <input type="hidden" name="invoice_type" value="{{isset($type) && !empty($type)?$type:'invoice'}}">
            <!-- Prestazioni -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fas fa-clipboard-list"></i> Prestazioni</h4>
                    <button  type="button" class="btn btn-primary btn-sm {{$type=='appointment' || $type=='exam'?'d-none':''}}" onclick="addService()">
                        <i class="fas fa-plus"></i> Aggiungi
                    </button>
                </div>
       
                <div class="card-body">
                    <div id="prestazioniContainer">
                        @if (!empty($type) && $type == 'appointment' && !empty($appointment->appointmentProducts) && count($appointment->appointmentProducts) >0)
                            @foreach ($appointment->appointmentProducts as $index=>$product)
                                @php
                                    $doctorService = \App\Models\DoctorService::query()
                                                                ->where('doctor_id', $product->doctor_id)
                                                                ->where('sub_specialization', $product->category_id)
                                                                ->first();
                                @endphp
               
                                <div class="service-item" data-uuid="{{ $index }}">
                                    <div class="service-header">
                                        <span class="service-number">{{ $index + 1 }}</span>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-col-2">
                                            <div class="form-group">
                                                <label class="form-label">Specializzazione</label>
                                                <select class="form-control specialization-select"
                                                        name="services[{{ $index }}][specialization]"
                                                        id="specialization_{{ $index }}">
                                                    <option value="{{ $doctorService->sub_specialization }}">{{ $doctorService->specialization->name }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-col-4">
                                            <div class="form-group">
                                                <label class="form-label">Medico</label>
                                                <select class="form-control doctor-select"
                                                        name="services[{{ $index }}][doctor]"
                                                        id="doctor_{{ $index }}">
                                                    <option value="{{ $doctorService->doctor_id }}">{{ $doctorService->doctor->first_name }} {{ $doctorService->doctor->last_name }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-col-2">
                                            <div class="form-group">
                                                <label class="form-label">Prezzo (€)</label>
                                                <input type="number" class="form-control price-input"
                                                    name="services[{{ $index }}][price]"
                                                    value="{{ $doctorService->amount ?? 0 }}"
                                                    id="price_{{ $index }}" step="0.01"
                                                    onchange="calculateTotals()">
                                            </div>
                                        </div>
                                        <div class="form-col-2">
                                            <div class="form-group">
                                                <label class="form-label">IVA</label>
                                                <select class="form-control vat-select"
                                                        name="services[{{ $index }}][vat_id]"
                                                        id="vat_{{ $index }}" onchange="calculateTotals()">
                                                    <option value="">Seleziona</option>
                                                    @foreach ($vats as $vat)
                                                        <option data-value="{{$vat->value}}" {{ $vat->id == 35 ? 'selected' : '' }} value="{{ $vat->id }}">{{ $vat->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="services[{{ $index }}][service_id]" id="service_id_{{ $index }}" value="{{$doctorService->id}}">
                                    <input type="hidden" name="services[{{ $index }}][vat_amount]" id="vat_amount_{{ $index }}" value="0">
                                    <input type="hidden" name="services[{{ $index }}][product_total]" id="product_total_{{ $index }}" value="0">
                                </div>
                            @endforeach
                        @elseif (!empty($type) && $type == 'exam' && !empty($exam->examTypes) && count($exam->examTypes) >0)
                        @foreach ($exam->examTypes as $index=>$type)
                                
               
                                <div class="service-item" data-uuid="{{ $index }}">
                                    <div class="service-header">
                                        <span class="service-number">{{ $index + 1 }}</span>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-col-2">
                                            <div class="form-group">
                                                <label class="form-label">Categoria Esami *</label>
                                                <select class="form-control specialization-select"
                                                        name="exam_category[{{ $index }}][specialization]"
                                                        id="specialization_{{ $index }}">
                                                    <option value="{{ $type->examCategory->id }}">{{$type->examCategory->title}}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-col-4">
                                            <div class="form-group">
                                                <label class="form-label">Esami *</label>
                                               
                                                <select class="form-control doctor-select"
                                                        name="exam_type[{{ $index }}][doctor]"
                                                        id="doctor_{{ $index }}">
                                                        @php
                                                            $categoryId = $type->examCategory->id;
                                                            $examTypeOptions = $examTypes->filter(function ($type) use (
                                                                $categoryId,
                                                            ) {
                                                                return $type->examCategory->id == $categoryId;
                                                            });
                                                        @endphp

                                                        @foreach ($examTypeOptions as $typeoptions)
                                                            <option value="{{ $type->id }}"
                                                                {{ $typeoptions->id == $type->id ? 'selected' : '' }}>
                                                                {{ $typeoptions->name }}
                                                            </option>
                                                        @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-col-2">
                                            <div class="form-group">
                                                <label class="form-label">Prezzo (€)</label>
                                                <input type="number" class="form-control price-input"
                                                    name="services[{{ $index }}][price]"
                                                    value="{{ 1 }}"
                                                    id="price_{{ $index }}" step="0.01"
                                                    onchange="calculateTotals()">
                                            </div>
                                        </div>
                                        <div class="form-col-2">
                                            <div class="form-group">
                                                <label class="form-label">IVA</label>
                                                <select class="form-control vat-select"
                                                        name="services[{{ $index }}][vat_id]"
                                                        id="vat_{{ $index }}" onchange="calculateTotals()">
                                                    <option value="">Seleziona</option>
                                                    @foreach ($vats as $vat)
                                                        <option data-value="{{$vat->value}}" {{ $vat->id == 35 ? 'selected' : '' }} value="{{ $vat->id }}">{{ $vat->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="services[{{ $index }}][exam_type_id]" id="exam_type_id_{{ $index }}" value="{{$type->id}}">
                                    <input type="hidden" name="services[{{ $index }}][vat_amount]" id="vat_amount_{{ $index }}" value="0">
                                    <input type="hidden" name="services[{{ $index }}][product_total]" id="product_total_{{ $index }}" value="0">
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
                                <input type="text" class="form-control" id="payment_date" name="payment_date"  placeholder="dd/mm/yyyy"
                                    value="<?php echo date('d-m-Y'); ?>">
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
                                    <div class="form-check" style="margin-top: 25px;">
                                        <input type="checkbox" id="copreBollo" name="is_stamp" class="form-check-input"
                                            onchange="">
                                        <label for="copreBollo" class="form-check-label">L'assicurazione copre il
                                            bollo</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card d-none" id="stamp_card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fas fa-file"></i> Numero Bollo</h4>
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
  <label class="form-label">Data di Nascita</label>
  <input type="text" 
         class="form-control" 
         id="date_of_birth" 
         name="date_of_birth" 
         placeholder="dd/mm/yyyy">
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
            /* Change selected date background to red */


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
            

setTimeout(() => {
                    flatpickr("#document_create_date", {
                        dateFormat: "d/m/Y",
                        allowInput: true,
                        minDate: "01/01/1900",
                        // maxDate: "today"
                    });
                }, 200);
                $('#document_create_date').on('input', function() {
                let val = $(this).val().replace(/\D/g, '');
                if (val.length >= 2) val = val.substring(0,2) + '/' + val.substring(2);
                if (val.length >= 5) val = val.substring(0,5) + '/' + val.substring(5,9);
                $(this).val(val);
            });
            setTimeout(() => {
                    flatpickr("#payment_date", {
                        dateFormat: "d/m/Y",
                        allowInput: true,
                        minDate: "01/01/1900",
                        // maxDate: "today"
                    });
                }, 200);
                $('#payment_date').on('input', function() {
                let val = $(this).val().replace(/\D/g, '');
                if (val.length >= 2) val = val.substring(0,2) + '/' + val.substring(2);
                if (val.length >= 5) val = val.substring(0,5) + '/' + val.substring(5,9);
                $(this).val(val);
            });
      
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
                initializeUpdateFields();
            });
            let serviceUUID = 0;
            const specializations = @json($specializations);
            const vats = @json($vats);

            function generateServiceHTML(uuid) {
                return `
        <div class="service-item" data-uuid="${uuid}">
            <div class="service-header">
                <span class="service-number">1</span>
                <button type="button" class="remove-service" onclick="removeService(${uuid})">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="form-row">
                <div class="form-col-2">
                    <div class="form-group">
                        <label class="form-label">Specializzazione</label>
                        <select class="form-control specialization-select"
                                name="services[${uuid}][specialization]"
                                id="specialization_${uuid}">
                            <option value="">Seleziona</option>
                            ${specializations.map(s => `<option value="${s.id}">${s.name}</option>`).join('')}
                        </select>
                    </div>
                </div>
                <div class="form-col-4">
                    <div class="form-group">
                        <label class="form-label">Medico</label>
                        <select class="form-control doctor-select"
                                name="services[${uuid}][doctor]"
                                id="doctor_${uuid}">
                            <option value="">Seleziona</option>
                        </select>
                    </div>
                </div>
                <div class="form-col-2">
                    <div class="form-group">
                        <label class="form-label">Prezzo (€)</label>
                        <input type="number" class="form-control price-input"
                               name="services[${uuid}][price]"
                               id="price_${uuid}" step="0.01"
                               onchange="calculateTotals()">
                    </div>
                </div>
                <div class="form-col-2">
                    <div class="form-group">
                        <label class="form-label">IVA</label>
                        <select class="form-control vat-select"
                                name="services[${uuid}][vat_id]"
                                id="vat_${uuid}" onchange="calculateTotals()">
                            <option value="">Seleziona</option>
                            ${vats.map(v => `<option value="${v.id}" data-value="${v.value}" ${v.id == 35 ? 'selected' : ''}>${v.name}</option>`).join('')}
                        </select>
                    </div>
                </div>
            </div>
            <input type="hidden" name="services[${uuid}][service_id]" id="service_id_${uuid}">
            <input type="hidden" name="services[${uuid}][vat_amount]" id="vat_amount_${uuid}" value="0">
            <input type="hidden" name="services[${uuid}][product_total]" id="product_total_${uuid}" value="0">
        </div>
    `;
            }

            function addService() {
                const uuid = serviceUUID++;
                const html = generateServiceHTML(uuid);
                const container = $('#prestazioniContainer');

                // Remove the empty message if it exists
                container.find('.prestazioni-vuoto').remove();

                container.append(html);
                initializeSelects(uuid);
                renumberServices();
                calculateTotals();
            }

            function removeService(uuid) {
                const container = $('#prestazioniContainer');

                // If no service-items left, show empty message
                if (container.find('.service-item').length === 0) {
                    container.html(`
        <div class="prestazioni-vuoto">
            <i class="fas fa-clipboard-list"></i>
            <p>Nessuna prestazione aggiunta</p>
        </div>
    `);
                }
                $(`.service-item[data-uuid="${uuid}"]`).remove();
                renumberServices();
                calculateTotals();
            }

            function renumberServices() {
                $('#prestazioniContainer .service-item').each(function(index) {
                    const $item = $(this);
                    $item.find('.service-number').text(index + 1);
                });
            }

            function initializeSelects(uuid) {
                const $specialization = $(`#specialization_${uuid}`);
                const $doctor = $(`#doctor_${uuid}`);

                $specialization.select2({
                    width: '100%',
                    placeholder: 'Seleziona'
                });
                $doctor.select2({
                    width: '100%',
                    placeholder: 'Seleziona'
                });

                $specialization.on('change', function() {
                    updateDoctorOptions(uuid, this.value);
                });

                $doctor.on('select2:select', function() {
                    const selectedOption = $(this).find('option:selected');
                    const amount = selectedOption.data('amount');
                    const serviceId = selectedOption.data('service-id');

                    if (amount) {
                        $(`#price_${uuid}`).val(amount).trigger('change');
                    }
                    $(`#service_id_${uuid}`).val(serviceId);
                });
            }

            function updateDoctorOptions(uuid, specializationId) {
                const $doctorSelect = $(`#doctor_${uuid}`);

                if ($doctorSelect.hasClass("select2-hidden-accessible")) {
                    $doctorSelect.select2('destroy');
                }

                $doctorSelect.html('<option value="">Caricamento...</option>');

                $.ajax({
                    url: "{{ route('doctor.by.category') }}",
                    method: 'GET',
                    data: {
                        category_id: specializationId
                    },
                    success: function(response) {
                        if (!response.data || response.data.length === 0) {
                            $doctorSelect.html('<option value="">Nessun medico trovato</option>');
                        } else {
                            const options = response.data.map(item => {
                                const doctor = item.doctor;
                                if (!doctor) return '';
                                return `<option data-amount="${item.amount}" data-service-id="${item.id}" value="${doctor.id}">
                        ${doctor.first_name} ${doctor.last_name}</option>`;
                            }).join('');

                            $doctorSelect.html(`<option value="">Seleziona</option>${options}`);
                        }

                        $doctorSelect.select2({
                            width: '100%',
                            placeholder: 'Seleziona'
                        });
                    },
                    error: function() {
                        $doctorSelect.html('<option value="">Errore nel caricamento</option>');
                        $doctorSelect.select2({
                            width: '100%',
                            placeholder: 'Seleziona'
                        });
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
                                .html('Compila tutti i campi obbligatori.');

                        } else {
                            alertBox
                                .removeClass('d-none')
                                .addClass('alert-danger')
                                .html('Something went wrong. Please try again later.');

                        }
                    }
                });
            }
            $('#date_of_birth').on('input', function() {
                let val = $(this).val().replace(/\D/g, '');
                if (val.length >= 2) val = val.substring(0,2) + '/' + val.substring(2);
                if (val.length >= 5) val = val.substring(0,5) + '/' + val.substring(5,9);
                $(this).val(val);
            });


          
            function calculateTotals() {
                const $serviceItems = $('.service-item');

                let taxable = 0;
                let nonTaxable = 0;
                let totalVat = 0;
                let totalAmount = 0;

                $serviceItems.each(function() {
                    const $item = $(this);
                    const uuid = $item.data('uuid'); // fixed here
                    const price = parseFloat($item.find('.price-input').val()) || 0;
                    const $vatOption = $item.find('.vat-select option:selected');
                    const vatPercent = parseFloat($vatOption.data('value')) || 0;

                    let vatAmount = 0;
                    if (vatPercent === 0) {
                        nonTaxable += price;
                    } else {
                        taxable += price;
                        vatAmount = price * (vatPercent / 100);
                        totalVat += vatAmount;
                    }

                    const productTotal = price + vatAmount;
                    totalAmount += productTotal;

                    $(`#vat_amount_${uuid}`).val(vatAmount.toFixed(2));
                    $(`#product_total_${uuid}`).val(productTotal.toFixed(2));
                });

                const shouldApplyStamp = totalAmount > 77.47;
                const stamp = shouldApplyStamp ? 2.00 : 0.00;
                const documentTotal = totalAmount + stamp;
                // console.log("runned by",totalAmount);
                if (shouldApplyStamp) {
                    $('#stamp_card').removeClass('d-none');
                } else {
                    $('#stamp_card').addClass('d-none');
                    $('#stampNumber').val('');
                }



                let insuranceAmount = 0;
                let amountToPay = documentTotal;

                const hasInsurance = $('#hasAssicurazione').is(':checked');
                const coversStamp = $('#copreBollo').is(':checked');
                const deductible = parseFloat($('[name="deductible_amount"]').val()) || 0;

                if (hasInsurance) {
                    const uncoveredStamp = coversStamp ? 0 : stamp;
                    insuranceAmount = Math.max(0, documentTotal - deductible - uncoveredStamp);
                    amountToPay = documentTotal - insuranceAmount;
                    $('#caricoAssicurazione').show();
                } else {
                    $('#caricoAssicurazione').hide();
                }

                const formatEuro = (value) =>
                    '€' + value.toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');

                // Update totals
                $('#imponibile').text(formatEuro(taxable));
                $('#nonImponibile').text(formatEuro(nonTaxable));
                $('#totaleIva').text(formatEuro(totalVat));
                $('#bollo').text(formatEuro(stamp));
                $('#totaleDocumento').text(formatEuro(documentTotal));
                $('#importoAssicurazione').text(formatEuro(insuranceAmount));
                $('#totaleDaPagare').text(formatEuro(amountToPay));

                // Hidden inputs
                $('#final_amount').val(amountToPay.toFixed(2));
                $('#total_amount').val(documentTotal.toFixed(2));
            }

            function initializeUpdateFields() {
    $('.service-item').each(function () {
        const $item = $(this);
        const id = $item.data('uuid');


        const $specialization = $(`#specialization_${id}`);
        const $doctor = $(`#doctor_${id}`);

        // Initialize Select2
        $specialization.select2({ width: '100%', placeholder: 'Seleziona' });
        $doctor.select2({ width: '100%', placeholder: 'Seleziona' });

        // On specialization change
        $specialization.on('change', function () {
            updateDoctorOptions(id, this.value);
        });

        // On doctor change
        $doctor.on('select2:select', function () {
            const selected = $(this).find('option:selected');
            const price = selected.data('amount');
            const serviceId = selected.data('service-id');

            if (price !== undefined) {
                $(`#price_${id}`).val(price).trigger('change');
            }

            $(`#service_id_${id}`).val(serviceId);
        });
    });
}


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
                    'A': '01',
                    'B': '02',
                    'C': '03',
                    'D': '04',
                    'E': '05',
                    'H': '06',
                    'L': '07',
                    'M': '08',
                    'P': '09',
                    'R': '10',
                    'S': '11',
                    'T': '12',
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
                var data = {
                    cf: cf,
                    dataNascita: birthDate,
                    genere: gender
                }
                console.log("Autocompleted data:", data);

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
                    document.querySelector('#formNuovoCliente [name="gender"]').value = window.datiAutocompilati.genere;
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
            
            $(document).on('click', 'button[onclick="nuovoCliente()"]', function() {
                setTimeout(() => {
                    flatpickr("#date_of_birth", {
                        dateFormat: "d/m/Y",
                        allowInput: true,
                        minDate: "01/01/1900",
                        maxDate: "today"
                    });
                }, 200);
            });
        </script>

      
    </div>

@endsection
