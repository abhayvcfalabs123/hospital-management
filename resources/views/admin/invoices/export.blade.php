<table border="1" cellpadding="5" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Numero</th>
            <th>Tipo</th>
            <th>Paziente</th>
            <th>Codice Fiscale</th>
            <th>Data Emissione</th>
            <th>Importo</th>
            <th>Stato</th>
            <th>Pagamento</th>
        </tr>
    </thead>
    <tbody>
        @foreach($invoices as $invoice)
            <tr>
                <td>{{ $invoice->document_number }}</td>
                <td>{{ $invoice->documentType->name ?? 'Fattura' }}</td>
                <td>
                    @if($invoice->customer)
                        {{ $invoice->customer->first_name }} {{ $invoice->customer->last_name }}<br>
                      
                    @else
                        N/A
                    @endif
                </td>
                <td>
                @if($invoice->customer)
                        {{ $invoice->customer->fiscal_code }} 
                      
                    @else
                        N/A
                    @endif
                </td>
                <td>{{ \Carbon\Carbon::parse($invoice->document_create_date)->format('d/m/Y') }}</td>
                <td>{{ number_format($invoice->document_amount, 2, ',', '.') }}</td>
                <td>
                    @php
                        $status = $invoice->documentPayments ? $invoice->documentPayments->payment_status : 0;
                    @endphp
                    {{ $status ? 'Pagata' : 'Non Pagata' }}
                </td>
                <td>
                    @if($invoice->documentPaymentTransactions)
                        {{ \Carbon\Carbon::parse($invoice->documentPaymentTransactions->payment_date)->format('d/m/Y') }}
                        <br>
                        <!-- <small>{{ $invoice->documentPaymentTransactions->paymentMode->name }}</small> -->
                    @else
                        Non pagata
                    @endif
                </td>
            </tr>
        @endforeach
        @if($invoices->isEmpty())
            <tr><td colspan="7" align="center">Nessuna fattura trovata</td></tr>
        @endif
        <tr>
            <td colspan="4"></td>
            <td><strong>Totale:</strong></td>
            <td colspan="2"><strong>€{{ number_format($totalAmount, 2, ',', '.') }}</strong></td>
        </tr>
    </tbody>
</table>
