@extends('layout.master') @section('title')
    {{ __('messages.document_title_Patient') }} |{{ __('messages.title') }}
    @endsection @section('content')
    <div class="dashaboard-inner" ng-app="myApp" ng-controller="personCtrl" id="dhaboard" style="display:none;">
        <!-- header toolbar start -->
        <div class="header-toolbar d-lg-flex align-items-center">
            <div class="header-title">
                <h2 class="title01">{{ __('messages.document_create_generate_Documenti') }}-{{ $documentTypes->name }}</h2>
            </div>

        </div>
        <!-- header toolbar end -->
        <!-- documents section -->
        @include('admin.document.common')
        <!-- documents section -->




        <!-- Customer Model Balde -->
        @include('admin.document.generic')
        <!-- Customer Model Balde End -->
        

        <!-- Customer Model Balde -->
        @include('admin.document.customer')
        <!-- Customer Model Balde End -->


        <!-- Product Model Balde -->
        @include('admin.document.product')
        <!-- Product Model Balde End -->

        <!-- Stamp Model Balde -->
        @include('admin.document.stamp')
        <!-- Stamp Model Balde End -->

        <!-- Insurance Model Balde -->
        @include('admin.document.insurance')
        <!-- Insurance Model Balde End -->

        <!-- Insurance Model Balde -->
        @include('admin.document.payment')
        <!-- Insurance Model Balde End -->

        <!-- Create create_customer Model Balde -->
        @include('admin.document.create_customer')
        <!-- Create create_customer Model Balde End -->

</div>
        <!-- Create confirm Model Balde -->
        @include('admin.document.number_confirm')
        <!-- Create confirm Model Balde End -->



    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.9/angular.min.js"></script>

    <script>
        $(function() {
            $("#dhaboard").show();
        })

        var customers = JSON.parse(`<?php echo addslashes(json_encode($customers)); ?>`);
        var doctors = JSON.parse(`<?php echo addslashes(json_encode($doctors)); ?>`)
        var vats = JSON.parse(`<?php echo addslashes(json_encode($vats)); ?>`)
        var payment_mode = JSON.parse(`<?php echo addslashes(json_encode($payment_mode)); ?>`)
        var insurances = JSON.parse(`<?php echo addslashes(json_encode($insurances)); ?>`)
        var wallets = JSON.parse(`<?php echo addslashes(json_encode($wallets)); ?>`)
        var crfToken = '{{ csrf_token() }}';

        let err1 = "{{ __('messages.document_create_document_number_is_required') }}";
        let err2 = "{{ __('messages.document_create_document_create_is_required') }}";
        let err3 = "{{ __('messages.document_create_document_customer_is_required') }}";
        let err4 = "{{ __('messages.document_create_document_product_service_required') }}";
        let err5 = "{{ __('messages.document_create_document_product_exists_without_service') }}";
        let hrefCode = "/admin/document/{{ $documentOriginalType}}/{{ date('m') }}/{{ date('Y') }}/1";


        var documentObj = {
            id: '',
            type: '{!! addslashes($documentTypes->name) !!}',
            document_type_id: {{ $documentTypes->id }},
            document_create_date: '<?php echo date('d-m-Y', strtotime($document->document_create_date)); ?>',
            document_number: {{ $document->document_number }},
            document_suffix: '{!! addslashes($document->document_suffix) !!}',
            created_at: '{!! $document->created_at !!}',
            document_note:'{!! addslashes($document->document_notes) !!}',
            customer: {
                "id": {{ $document->customer_id }},
                "company_name": "{!! addslashes($document->customer_name) !!}",
                "first_name" : "{!! addslashes($document->customer_first_name) !!}",
                "last_name" : "{!! addslashes($document->customer_last_name) !!}",
                "address_line_1": "{!! addslashes($document->customer_address) !!}",
                "address_line_2": '',
                "city": "{!! addslashes($document->customer_city) !!}",
                "state": "{!! addslashes($document->customer_state) !!}",
                "country": "{!! addslashes($document->customer_province) !!}",
                "zip": "{!! addslashes($document->customer_zip) !!}",
                "vat_number": "{!! addslashes($document->customer_vat_number) !!}",
                "phone1": "{!! addslashes($document->customer_phone) !!}",
                "email": "{!! addslashes($document->customer_email) !!}",
                "fiscal_code": "{!! addslashes($document->customer_fiscal_code) !!}",
                "is_signed_privacy" : {{ $document->is_signed_privacy?'true':'false' }}
            },
            products: JSON.parse(`<?php echo addslashes(json_encode($productList)); ?>`),
            "expiry_date": '<?php echo date('d-m-Y', strtotime($payment->expire_date)); ?>',
            "payment_mode": {
                "id": {{ $payment->payment_mode_id }},
                "name": "",
            },
            "wallet_id": {{ !empty($payment->wallet_id) ?  $payment->wallet_id : 'null' }},
            "total_vat": 0,
            "total": 0,
            "total_with_vat": 0,
            "total_with_vat_stamp": 0,
            "stampAmount": 0,
            "stamp": '{!! addslashes($document->stamp) !!}',
            @if ($insu && isset($insu->id))
                "insurance_id": Number('{{ $insu->insurance_id }}'),
                "insurance_amount": Number('{{ $insu->amount }}'),
                "is_stamp": {{ $insu->is_stamp_covered ? 'true' : 'false' }},
                "insurance_number": "{!! addslashes($insu->insurance_number) !!}",
            @endif
            "stampAmount": 0,
            "totalvat1": 0,
            "totalvat0": 0,
            "totalWithoutVat1": 0,
            "totalWithoutVat0": 0,
            "total_with_vat": 0,
            "total_document": 0,
            "total_to_pay": 0,
        };

        documentObj.products = (documentObj.products || []).map(item => {
            item.amount = Number(item.amount);
            return item;
        })
    </script>

    <script src="/admin/js/document.js"></script>
    <script src="/admin/js/codice-fiscale-var.js"></script>

@endsection
