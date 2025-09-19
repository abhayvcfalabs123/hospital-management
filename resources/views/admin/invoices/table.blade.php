@php
function getTipoDocumentoBadge($tipo) {
switch($tipo) {
case 'Fattura':
return '<span class="tipo-doc fattura"><i class="fas fa-file-invoice"></i> Fattura</span>';
case 'ricevuta':
return '<span class="tipo-doc ricevuta"><i class="fas fa-receipt"></i> Ricevuta</span>';
case 'nota_credito':
return '<span class="tipo-doc nota-credito"><i class="fas fa-file-invoice-dollar"></i> Nota Credito</span>';
default:
return '<span class="tipo-doc">Documento</span>';
}
}
function getStatoFatturaBadge($stato) {
    switch ($stato) {
        // Example for other statuses (optional)
        // case 'bozza':
        //     return '<span class="badge badge-secondary"><i class="fas fa-edit"></i> Bozza</span>';
        // case 'emessa':
        //     return '<span class="badge badge-info"><i class="fas fa-file-invoice"></i> Emessa</span>';
        // case 'inviata':
        //     return '<span class="badge badge-primary"><i class="fas fa-paper-plane"></i> Inviata</span>';

        case 1:
            return '<span class="badge badge-success"><i class="fas fa-check-circle"></i> Pagata</span>';
        case 0:
            return '<span class="badge badge-warning"><i class="fas fa-undo"></i> Non Pagata</span>';
        default:
            return '<span class="badge badge-secondary">Sconosciuto</span>';
    }
}

@endphp
<div class="table-container">
    <table class="table table-striped" id="fattureTable">
        <thead>
            <tr>
                <th>Numero</th>
                <th>Tipo</th>
                <th>Paziente</th>
                <th>Data Emissione</th>
                <th>Importo</th>
                <th>Stato</th>
                <th style="min-width: 150px;">Pagamento</th>
                <th>Azioni</th>
            </tr>
        </thead>
        <tbody>
            @if ($invoices->isNotEmpty() )
            @foreach ($invoices as $invoice)
            <tr>

                <td>
                    <div class="invoice-number">
                        <strong>{{ $invoice->document_number}}</strong>

                    </div>
                </td>
               

                <td>{!! getTipoDocumentoBadge($invoice->documentType?$invoice->documentType->name:'Fattura') !!}</td>

                <td>
                    <div class="patient-info">
                        @if (!empty($invoice->customer))
                        <strong>{{ $invoice->customer->first_name." ".$invoice->customer->last_name}}</strong>
                        <small>{{$invoice->customer->fiscal_code}}</small>
                        @else
                        <strong>N/A</strong>
                        @endif

                    </div>
                </td>

                <td>{{ \Carbon\Carbon::parse($invoice->document_create_date)->format('d/m/Y') }}</td>

                <td>
                    
                    @php
                        $paymentStatus = $invoice->documentPayments ? $invoice->documentPayments->payment_status : 0;
                        $totalAmount = $invoice->documentPayments->amount??0;
                        $paidAmount= $invoice->document_amount??0;
                        $insuranceAmount=$totalAmount-$paidAmount
                   @endphp
                    <div class="amount-info">
                        <strong class="total-amount">€{{ number_format($totalAmount, 2, ',', '.') }}</strong>
                        <small class="net-amount">Imp. €{{ number_format($insuranceAmount, 2, ',', '.') }}</small>
                    </div>
                </td>
<td>{!! getStatoFatturaBadge($paymentStatus) !!}</td>


                <td>
                    @if ($invoice->documentPaymentTransactions)
                    <div class="payment-info">
                        <span class="payment-date">
                            <i class="fas fa-calendar-check"></i>
                            {{ \Carbon\Carbon::parse( $invoice->documentPaymentTransactions->payment_date)->format('d/m/Y') }}
                            
                        </span>
                        <b style="color:var(--success-color)">&#8364;  {{ number_format($paidAmount, 2, ',', '.') }}</b>
                        <small class="payment-method">{{ $invoice->documentPaymentTransactions->paymentMode->name}}</small>
                    </div>
                    @else
                    <span class="text-muted">Non pagata</span>
                    @endif
                </td>

                <td>
               
                    <div class="action-buttons">

                        <a class="btn btn-info btn-sm" href="{{route('invoices.show',['invoice'=>$invoice->id])}}" title="Dettagli">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a class="btn btn-info btn-sm" href="{{route('print',['id'=>$invoice->id,'action'=>'print'])}}"  target="_blank" title="Stampa">
                        <i class="fa-solid fa-print"></i>
                        </a>

                        </a>
                        <a class="btn btn-primary btn-sm" href="{{ route('invoices.edit', ['invoice' => $invoice->id]) }}" title="Modifica">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="javascript:void(0)"
   class="btn btn-danger btn-sm delete-exam-btn"
   data-id="{{ $invoice->id }}"
   data-url="{{ route('invoices.destroy', ['invoice' => $invoice->id]) }}"
   title="Cancella">
    <i class="fas fa-trash"></i>
</a>
<a class="btn btn-danger btn-sm"
   href="{{ route('print', ['id' => $invoice->id, 'action' => 'download']) }}"
   title="Download">
   <i class="fa-solid fa-download"></i>
</a>

                    </div>

                </td>
            </tr>
            @endforeach
            @else
            <tr>
                <td colspan="9" class="text-center">Nessuna fattura trovata</td>
            </tr>
            @endif
        </tbody>
    </table>
    @if ($invoices->hasPages())
    <div class="pagination-wrapper d-flex justify-content-center mt-3">
        <ul class="pagination">

            {{-- Previous Page Link --}}
            <li class="page-item {{ $invoices->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="javascript:void(0)" onclick="invoiceFilters({{ $invoices->currentPage() - 1 }})">
                    ‹
                </a>
            </li>

            {{-- Dynamic Pagination Links --}}
            @php
            $currentPage = $invoices->currentPage();
            $lastPage = $invoices->lastPage();
            $start = max(1, $currentPage - 4);
            $end = min($lastPage, $start + 9);

            if ($end - $start < 9) {
                $start=max(1, $end - 9);
                }
                @endphp

                @for ($i=$start; $i <=$end; $i++)
                <li class="page-item {{ $currentPage == $i ? 'active' : '' }}">
                <a class="page-link" href="javascript:void(0)" onclick="invoiceFilters({{ $i }})">
                    {{ $i }}
                </a>
                </li>
                @endfor

                {{-- Next Page Link --}}
                <li class="page-item {{ !$invoices->hasMorePages() ? 'disabled' : '' }}">
                    <a class="page-link" href="javascript:void(0)" onclick="invoiceFilters({{ $invoices->currentPage() + 1 }})">
                        ›
                    </a>
                </li>

        </ul>
    </div>
    @endif


</div>