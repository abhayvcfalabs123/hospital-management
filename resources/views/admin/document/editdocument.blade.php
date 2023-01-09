@extends('layout.master') @section('title')
    {{ __('messages.document_title_Patient') }} |{{ __('messages.title') }}
    @endsection @section('content')
    <div class="dashaboard-inner" ng-app="myApp" ng-controller="personCtrl" id="dhaboard" style="display:none;">
        <!-- header toolbar start -->
        <div class="header-toolbar d-lg-flex align-items-center">
            <div class="header-title">
                <h2 class="title01">{{ __('messages.document_create_Edit_Documenti') }}-{{ $documentTypes->name }}</h2>
            </div>

        </div>
        <!-- header toolbar end -->
        <!-- documents section -->
        <section class="pac_documents_section">
            <div class="row doc_cards_row">
                <!-- colm start -->
                <div class="col-lg-4 col-md-6 col-12 doc_cards_col">
                    <div class="documents_cards">
                        <div class="doc_cards_head">
                            <span class="icon"><img src="/admin/images/documents/info.svg" alt="icon"></span>
                            <span class="text">{{ __('messages.document_create_Generic_info') }}</span>
                        </div>
                        <div class="doc_cards_body">
                            <div class="doc_cards_lsts">
                                <ul>
                                    <li>{{ __('messages.document_create_Generic_info_Type') }}: <span
                                            ng-bind="obj.type"></span></li>
                                    <li>{{ __('messages.document_create_Generic_info_Date') }}: <span
                                            ng-bind="obj.document_create_date | date:'dd.MM.yyyy'"></span></li>
                                    <li> {{ __('messages.document_create_Generic_info_Number') }}: <span
                                            ng-bind="obj.document_number"></span></li>
                                    <li>{{ __('messages.document_create_Generic_info_Numeration') }}: <span
                                            ng-bind="obj.document_suffix"></span></li>
                                </ul>
                            </div>
                            <button type="button" class="action_icons" ng-click="genericInfoModel()">
                                <svg xmlns="http://www.w3.org/2000/svg" width="17.226" height="17.226"
                                    viewBox="0 0 17.226 17.226">
                                    <g id="Group_271" data-name="Group 271" transform="translate(-9.917 -10.25)">
                                        <g id="Icon_feather-edit" data-name="Icon feather-edit"
                                            transform="translate(10.667 11)">
                                            <path id="Path_150" data-name="Path 150"
                                                d="M10.034,6H4.563A1.563,1.563,0,0,0,3,7.563V18.5a1.563,1.563,0,0,0,1.563,1.563H15.5A1.563,1.563,0,0,0,17.068,18.5V13.034"
                                                transform="translate(-3 -4.342)" fill="none" stroke="#878686"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                                            <path id="Path_151" data-name="Path 151"
                                                d="M20.206,3.3a1.658,1.658,0,0,1,2.345,2.345l-7.425,7.425L12,13.855l.782-3.126Z"
                                                transform="translate(-7.311 -2.818)" fill="none" stroke="#878686"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                                        </g>
                                    </g>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- colm end -->
                <!-- colm start -->
                <div class="col-lg-4 col-md-6 col-12 doc_cards_col">
                    <div class="documents_cards">
                        <div class="doc_cards_head">
                            <span class="icon"><img src="/admin/images/documents/location.svg" alt="icon"></span>
                            <span class="text">{{ __('messages.document_create_Customer_Details') }}</span>
                        </div>
                        <div class="doc_cards_body">
                            <span class="text"
                                ng-if="!obj.customer.id">{{ __('messages.document_create_Customer_Info') }}</span>
                            <span class="text" ng-if="obj.customer.id">
                                <p>{{ __('messages.document_create_Customer_Name') }}: @{{ obj.customer.company_name }}</p>
                                <p>{{ __('messages.document_create_Customer_Address') }}: @{{ obj.customer.address_line_1 }} <br>
                                    @{{ obj.customer.start }} @{{ obj.customer.city }} @{{ obj.customer.country }}
                                    @{{ obj.customer.zip }}
                                </p>
                            </span>
                            <button type="button" class="action_icons" ng-click="openCustomer()">
                                <svg xmlns="http://www.w3.org/2000/svg" width="17.226" height="17.226"
                                    viewBox="0 0 17.226 17.226">
                                    <g id="Group_271" data-name="Group 271" transform="translate(-9.917 -10.25)">
                                        <g id="Icon_feather-edit" data-name="Icon feather-edit"
                                            transform="translate(10.667 11)">
                                            <path id="Path_150" data-name="Path 150"
                                                d="M10.034,6H4.563A1.563,1.563,0,0,0,3,7.563V18.5a1.563,1.563,0,0,0,1.563,1.563H15.5A1.563,1.563,0,0,0,17.068,18.5V13.034"
                                                transform="translate(-3 -4.342)" fill="none" stroke="#878686"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                                            <path id="Path_151" data-name="Path 151"
                                                d="M20.206,3.3a1.658,1.658,0,0,1,2.345,2.345l-7.425,7.425L12,13.855l.782-3.126Z"
                                                transform="translate(-7.311 -2.818)" fill="none" stroke="#878686"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                                        </g>
                                    </g>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- colm end -->
                <!-- colm start -->
                <div class="col-lg-4 col-md-6 col-12 doc_cards_col">
                    <div class="documents_cards">
                        <div class="doc_cards_head">
                            <span class="icon"><img src="/admin/images/documents/document.svg" alt="icon"></span>
                            <span class="text">{{ __('messages.document_create_Row_Document') }}</span>
                        </div>
                        <div class="doc_cards_body">
                            <p class="text" ng-if="!obj.products[0].id">
                                {{ __('messages.document_create_Select_doctor_and_service') }}</p>
                            <p class="text" ng-if="obj.products[0].id">@{{ obj.products.length }}
                                {{ __('messages.document_create_services_selected ') }}</p>
                            <button type="button" class="action_icons" ng-click="openModelProduct()">
                                <svg xmlns="http://www.w3.org/2000/svg" width="17.226" height="17.226"
                                    viewBox="0 0 17.226 17.226">
                                    <g id="Group_271" data-name="Group 271" transform="translate(-9.917 -10.25)">
                                        <g id="Icon_feather-edit" data-name="Icon feather-edit"
                                            transform="translate(10.667 11)">
                                            <path id="Path_150" data-name="Path 150"
                                                d="M10.034,6H4.563A1.563,1.563,0,0,0,3,7.563V18.5a1.563,1.563,0,0,0,1.563,1.563H15.5A1.563,1.563,0,0,0,17.068,18.5V13.034"
                                                transform="translate(-3 -4.342)" fill="none" stroke="#878686"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                                            <path id="Path_151" data-name="Path 151"
                                                d="M20.206,3.3a1.658,1.658,0,0,1,2.345,2.345l-7.425,7.425L12,13.855l.782-3.126Z"
                                                transform="translate(-7.311 -2.818)" fill="none" stroke="#878686"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                                        </g>
                                    </g>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>


                <!-- colm end -->
                <!-- colm start -->
                <div class="col-lg-4 col-md-6 col-12 doc_cards_col">
                    <div class="documents_cards">
                        <div class="doc_cards_head">
                            <span class="icon"><img src="/admin/images/documents/pensionfund.svg"
                                    alt="icon"></span>
                            <span class="text">{{ __('messages.document_create_Payment') }}</span>
                        </div>
                        <div class="doc_cards_body">
                            <div class="doc_cards_lsts">
                                <ul>
                                    <li ng-if="!obj.payment_mode">{{ __('messages.document_create_Select_payment_mode') }}
                                    </li>
                                    <li ng-if="obj.payment_mode">
                                        @{{ obj.expiry_date | date: 'dd.MM.yyyy' }}
                                        @{{ getTotalWithVatStamp() }} &euro;
                                        @{{ obj.payment_mode.name }}

                                    </li>
                                </ul>
                            </div>
                            <button type="button" class="action_icons" ng-click="openDocumentPayment()">
                                <svg xmlns="http://www.w3.org/2000/svg" width="17.226" height="17.226"
                                    viewBox="0 0 17.226 17.226">
                                    <g id="Group_271" data-name="Group 271" transform="translate(-9.917 -10.25)">
                                        <g id="Icon_feather-edit" data-name="Icon feather-edit"
                                            transform="translate(10.667 11)">
                                            <path id="Path_150" data-name="Path 150"
                                                d="M10.034,6H4.563A1.563,1.563,0,0,0,3,7.563V18.5a1.563,1.563,0,0,0,1.563,1.563H15.5A1.563,1.563,0,0,0,17.068,18.5V13.034"
                                                transform="translate(-3 -4.342)" fill="none" stroke="#878686"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                                            <path id="Path_151" data-name="Path 151"
                                                d="M20.206,3.3a1.658,1.658,0,0,1,2.345,2.345l-7.425,7.425L12,13.855l.782-3.126Z"
                                                transform="translate(-7.311 -2.818)" fill="none" stroke="#878686"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                                        </g>
                                    </g>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- colm start -->
                <div class="col-lg-4 col-md-6 col-12 doc_cards_col" ng-if="obj.stampAmount > 0">
                    <div class="documents_cards">
                        <div class="doc_cards_head">
                            <span class="icon"><img src="/admin/images/documents/document.svg" alt="icon"></span>
                            <span class="text">{{ __('messages.document_create_Document_Stamp') }}</span>
                        </div>
                        <div class="doc_cards_body">
                            <p class="text" ng-if="!obj.stamp">{{ __('messages.document_create_Select_stamp_number') }}
                            </p>
                            <p class="text" ng-if="obj.stamp">
                                {{ __('messages.document_create_Document_Stamp_Number') }}: @{{ obj.stamp }}</p>
                            <button type="button" class="action_icons" ng-click="openModelStamp()">
                                <svg xmlns="http://www.w3.org/2000/svg" width="17.226" height="17.226"
                                    viewBox="0 0 17.226 17.226">
                                    <g id="Group_271" data-name="Group 271" transform="translate(-9.917 -10.25)">
                                        <g id="Icon_feather-edit" data-name="Icon feather-edit"
                                            transform="translate(10.667 11)">
                                            <path id="Path_150" data-name="Path 150"
                                                d="M10.034,6H4.563A1.563,1.563,0,0,0,3,7.563V18.5a1.563,1.563,0,0,0,1.563,1.563H15.5A1.563,1.563,0,0,0,17.068,18.5V13.034"
                                                transform="translate(-3 -4.342)" fill="none" stroke="#878686"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                                            <path id="Path_151" data-name="Path 151"
                                                d="M20.206,3.3a1.658,1.658,0,0,1,2.345,2.345l-7.425,7.425L12,13.855l.782-3.126Z"
                                                transform="translate(-7.311 -2.818)" fill="none" stroke="#878686"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                                        </g>
                                    </g>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>


                <!-- colm end -->

                <!-- colm start -->
                <div class="col-lg-4 col-md-6 col-12 doc_cards_col">
                    <div class="documents_cards">
                        <div class="doc_cards_head">
                            <span class="icon"><img src="/admin/images/documents/document.svg" alt="icon"></span>
                            <span class="text">{{ __('messages.document_create_Document_Insurance') }} </span>
                        </div>
                        <div class="doc_cards_body">
                            <p class="text" ng-if="!obj.insurance_id">
                                {{ __('messages.document_create_Select_insurance') }}</p>
                            <p class="text" ng-if="obj.insurance_id">@{{ obj.products.length }}
                                {{ __('messages.document_create_1_insurance_selected') }}</p>
                            <button type="button" class="action_icons" ng-click="openModelInsurance()">
                                <svg xmlns="http://www.w3.org/2000/svg" width="17.226" height="17.226"
                                    viewBox="0 0 17.226 17.226">
                                    <g id="Group_271" data-name="Group 271" transform="translate(-9.917 -10.25)">
                                        <g id="Icon_feather-edit" data-name="Icon feather-edit"
                                            transform="translate(10.667 11)">
                                            <path id="Path_150" data-name="Path 150"
                                                d="M10.034,6H4.563A1.563,1.563,0,0,0,3,7.563V18.5a1.563,1.563,0,0,0,1.563,1.563H15.5A1.563,1.563,0,0,0,17.068,18.5V13.034"
                                                transform="translate(-3 -4.342)" fill="none" stroke="#878686"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                                            <path id="Path_151" data-name="Path 151"
                                                d="M20.206,3.3a1.658,1.658,0,0,1,2.345,2.345l-7.425,7.425L12,13.855l.782-3.126Z"
                                                transform="translate(-7.311 -2.818)" fill="none" stroke="#878686"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                                        </g>
                                    </g>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>


                <!-- colm end -->

                <div class="col-md-9"></div>

                <!-- colm end -->
                <!-- colm  Without vat 0 start -->
                <div class="col-lg-4 col-md-6 col-12 doc_cards_col">
                    <div class="documents_total_card">
                        <div class="doc_cards_body">
                            <div class="doc_cards_lsts">
                                <ul>
                                    <li>{{ __('messages.document_create_Total_Without_Vat_0') }}: @{{ obj.totalWithoutVat1 }}
                                        &euro;</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- colm Without vat 0  end -->

                <!-- colm  Without vat 1 start -->
                <div class="col-lg-4 col-md-6 col-12 doc_cards_col">
                    <div class="documents_total_card">
                        <div class="doc_cards_body">
                            <div class="doc_cards_lsts">
                                <ul>
                                    <li>{{ __('messages.document_create_Total_With_Vat_1') }}: @{{ obj.totalWithoutVat0 }}
                                        &euro;</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- colm Without vat 1  end -->
                <!-- colm start -->
                <div class="col-lg-4 col-md-6 col-12 doc_cards_col">
                    <div class="documents_total_card">
                        <div class="doc_cards_body">
                            <div class="doc_cards_lsts">
                                <ul>
                                    <li>{{ __('messages.document_create_Total_Vat') }}: @{{ (obj.totalvat1 + obj.totalvat0).toFixed(2) }} &euro;</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- colm end -->

                <!-- colm start -->
                <div class="col-lg-3 col-md-6 col-12 doc_cards_col">
                    <div class="documents_total_card">
                        <div class="doc_cards_body">
                            <div class="doc_cards_lsts">
                                <ul>
                                    <li>{{ __('messages.document_create_stamp_amount') }}: @{{ (obj.stampAmount || 0).toFixed(2) }} &euro;
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- colm end -->
                <!-- colm   Total Coveredfrom Insurance start -->
                <div class="col-lg-3 col-md-6 col-12 doc_cards_col">
                    <div class="documents_total_card">
                        <div class="doc_cards_body">
                            <div class="doc_cards_lsts">
                                <ul>
                                    <li>{{ __('messages.document_create_Total_Coveredfrom_Insurance') }}: @{{ (obj.insurance_amount || 0).toFixed(2) }} &euro;</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- colm  Total Coveredfrom Insurance end -->

                <!-- colm end -->


                <!-- colm total Document start -->
                <div class="col-lg-3 col-md-6 col-12 doc_cards_col">
                    <div class="documents_total_card">
                        <div class="doc_cards_body">
                            <div class="doc_cards_lsts">
                                <ul>
                                    <li> {{ __('messages.document_create_Total_Document') }}: @{{ (obj.total_document || 0).toFixed(2) }} &euro;</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- colm total topay end -->

                <!-- colm total topay start -->
                <div class="col-lg-3 col-md-6 col-12 doc_cards_col">
                    <div class="documents_total_card">
                        <div class="doc_cards_body">
                            <div class="doc_cards_lsts">
                                <ul>
                                    <li>{{ __('messages.document_create_Total_Topay') }}: @{{ (obj.total_to_pay || 0).toFixed(2) }} &euro;</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- colm total topay end -->


                <div class="col-lg-4 col-md-6 col-12 doc_cards_col"></div>


                <button type="submit" class="btn-save w-25" ng-click="subMitDocument()"
                    style="
margin-left: -101px;">{{ __('messages.document_create_Update_Document') }}</button> &nbsp;
                <button type="submit" class="btn-save btn-save w-25"
                    ng-click="subMitDocument(1)">{{ __('messages.document_create_Update_&_Continue_Document') }}</button>

        </section>
        <!-- documents section -->




        <!-- Modal Generic Info Model -->
        <div class="modal fade document_edit_modal" id="genericInfoModel" tabindex="-1" role="dialog"
            aria-labelledby="genericInfoModel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <span class="form_bg_icon">
                            <img src="/admin/images/documents/form_bg_icon.svg" alt="bg icon">
                        </span>
                        <div class="modal-header">
                            <h5 class="modal-title" id="document_edit_modal">
                                {{ __('messages.document_create_Document_Add_edit_Model') }}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="doc_cards_head">
                            <span class="icon"><img src="/admin/images/documents/info.svg" alt="icon"></span>
                            <span class="text">{{ __('messages.document_create_Generic_info') }}</span>
                        </div>
                        <div class="document_edit_form">
                            <div class="row">
                                <div class="col-md-6 col-12">
                                    <div class="form_group">
                                        <label class="form_label">
                                            {{ __('messages.document_create_generic_info_Document_Type') }}*</label>
                                        <div class="input_btn_group">
                                            <input type="text" name="" ng-model="obj.type" readonly
                                                id="documentType">

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-12">
                                    <div class="form_group">
                                        <label
                                            class="form_label">{{ __('messages.document_create_generic_info_Date') }}*</label>
                                        <div class="input_btn_group">
                                            <input type="date" name="documentDate" ng-model="obj.document_create_date"
                                                id="documentDate">

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-12">
                                    <div class="form_group">
                                        <label
                                            class="form_label">{{ __('messages.document_create_generic_info_Number') }}*</label>
                                        <div class="input-group">
                                            <input type="number" name="documentNumber" ng-model="obj.document_number"
                                                id="documentNumber" value="">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-12">
                                    <div class="form_group">
                                        <label
                                            class="form_label">{{ __('messages.document_create_generic_info_Suffix') }}</label>
                                        <div class="input-group">
                                            <input type="text" name="documentSuffix" ng-model="obj.document_suffix"
                                                id="documentSuffix" value="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-modal-save doc_savebtn" ng-click="genericInfoModelClose()" type="submit">
                            {{ __('messages.document_create_generic_info_Save_Generic_Info') }}</button>
                    </div>

                </div>
            </div>
        </div>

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

    <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.9/angular.min.js"></script>

    <script>
        $(function() {
            $("#dhaboard").show();
        })

        var customers = JSON.parse(`<?php echo str_replace("'","", json_encode($customers)); ?>`);
        var doctors = JSON.parse('<?php echo json_encode($doctors); ?>')
        var vats = JSON.parse('<?php echo json_encode($vats); ?>')
        var payment_mode = JSON.parse('<?php echo json_encode($payment_mode); ?>')
        var insurances = JSON.parse('<?php echo json_encode($insurances); ?>')
        var wallets = JSON.parse('<?php echo json_encode($wallets); ?>')
        var crfToken = '{{ csrf_token() }}';

        let err1 = "{{ __('messages.document_create_document_number_is_required') }}";
        let err2 = "{{ __('messages.document_create_document_create_is_required') }}";
        let err3 = "{{ __('messages.document_create_document_customer_is_required') }}";
        let hrefCode = "/admin/document/{{ $documentTypes->id }}/{{ date('m') }}/{{ date('Y') }}/1";


        var documentObj = {
            id: {{ $document->id }},
            type: '{{ $documentTypes->name }}',
            document_type_id: {{ $documentTypes->id }},
            document_create_date: '<?php echo date('d-m-Y', strtotime($document->document_create_date)); ?>',
            document_number: {{ $document->document_number }},
            document_suffix: '{{ $document->document_suffix }}',
            created_at: '{{ $document->created_at }}',
            customer: {
                "id": {{ $document->customer_id }},
                "company_name": "{{ $document->customer_name }}",
                "address_line_1": "{{ $document->customer_address }}",
                "address_line_2": '',
                "city": "{{ $document->customer_city }}",
                "state": "{{ $document->customer_state }}",
                "country": "{{ $document->customer_province }}",
                "zip": "{{ $document->customer_zip }}",
                "vat_number": "{{ $document->customer_vat_number }}",
                "phone1": "{{ $document->customer_phone }}",
                "email": "{{ $document->customer_email }}",
                "fiscal_code": "{{ $document->customer_fiscal_code }}"
            },
            products: <?php echo json_encode($productList); ?>,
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
            "stamp": Number('{{ $document->stamp }}'),
            @if ($insu && isset($insu->id))
                "insurance_id": Number('{{ $insu->insurance_id }}'),
                "insurance_amount": Number('{{ $insu->amount }}'),
                "is_stamp": {{ $insu->is_stamp_covered ? true : false }},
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
@endsection
