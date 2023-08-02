@extends('layout.master') @section('title')
    {{ __('messages.document_title_Patient') }} |{{ __('messages.title') }}
    @endsection @section('content')
    <div class="dashaboard-inner" ng-app="myApp" ng-controller="personCtrl" id="dhaboard" style="display:none;">
        <!-- header toolbar start -->
        <div class="header-toolbar d-lg-flex align-items-center">
            <div class="header-title">
                <h2 class="title01">{{ __('messages.document_create_New_Documenti') }}- {{ $documentTypes->name }}</h2>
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
        const documentObj = {
            type: '{!! addslashes($documentTypes->name) !!}',
            document_type_id: {{ $documentTypes->id }},
            document_create_date: '<?php echo date('d-m-Y'); ?>',
            document_number: {{ addslashes($documentNumber->number) }},
            document_suffix: '{!! addslashes($companyData->default_numeration) !!}',
            document_note:'',
            customer: {
                "id": 0,
                "company_name": "",
                "first_name": "",
                "last_name": "",
                "address_line_1": "",
                "address_line_2": '',
                "city": "",
                "state": "",
                "country": "",
                "zip": "",
                "vat_number": "", 
                "phone1": "",
                "email": "",
                "fiscal_code": "",
                "is_signed_privacy":0
            },
            products: [{
                service_id: 0,
                doctor_id: 0,
                name: '',
                percent: 0,
                vat: 35,
                amount: 0,
                total_vat: 0,
                total_with_vat: 0,
                doctor_name: '',
                service_name: ''
            }],
            "expiry_date": '<?php echo date('d-m-Y'); ?>',
            "payment_mode": {
                "id": 0,
                "name": "",
                "sdi_modality": "",
            },
            "wallet_id": 2,
            "total_vat": 0,

            "stampAmount": 0,
            "stamp": "",
            "totalvat1": 0,
            "totalvat0": 0,
            "totalWithoutVat1": 0,
            "totalWithoutVat0": 0,
            "total_with_vat":0,
            "total_document": 0,
            "total_to_pay": 0,
            "insurance_id":null,
            "insurance_amount":0,
            "insurance_number":'',
            "is_stamp":false
        };
        
        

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
        let hrefCode = "/admin/document/{{ $documentTypes->id }}/{{ date('m') }}/{{ date('Y') }}/1";
    </script>
    

    <script src="/admin/js/document.js"></script>
    <script src="/admin/js/codice-fiscale-var.js"></script>


    
@endsection
