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

                                    <li>{{ __('messages.document_create_Generic_info_note') }} : <span style="overflow-wrap: break-word;"
                                            ng-bind="obj.document_note"></span></li>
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
                                <p>{{ __('messages.document_create_Company_name') }}:  @{{ obj.customer.last_name }} @{{ obj.customer.first_name }} </p>
                                <p>{{ __('messages.document_create_Address') }}: @{{ obj.customer.address_line_1 }} <br>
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
                            <p class="text" ng-if="!obj.products[0].doctor_id">
                                {{ __('messages.document_create_Select_doctor_and_service') }}</p>
                            <p class="text" ng-if="obj.products.length > 0">
                                <p ng-repeat="d in obj.products" ng-if="$index < 5"> @{{d.service_name}}</p>

                                <p ng-if="obj.products.length > 5"> + @{{(obj.products.length-5)}} {{ __('messages.document_create_and_more_services') }}</p>
                            </p>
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
                                {{ __('messages.document_create_1_insurance_selected') }}</p>
                            <p class="text" ng-if="obj.insurance_id">
                                @{{getNameInsu(obj.insurance_id)}}</p> <button type="button"
                                class="action_icons" ng-click="openModelInsurance()">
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
                                    <li>{{ __('messages.document_create_Total_Without_Vat_0') }}: @{{ obj.totalWithoutVat1 }} &euro;</li>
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
                                    <li> {{ __('messages.document_create_Total_Coveredfrom_Insurance') }}: @{{ (obj.pay_from_insuarnce || 0).toFixed(2) }} &euro;</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- colm  Total Coveredfrom Insurance end -->



                <!-- colm total topay end -->

                <!-- colm total Document start -->
                <div class="col-lg-3 col-md-6 col-12 doc_cards_col">
                    <div class="documents_total_card">
                        <div class="doc_cards_body">
                            <div class="doc_cards_lsts">
                                <ul>
                                    <li> {{ __('messages.document_create_Total_Document') }}:  @{{ (obj.total_document || 0).toFixed(2) }} &euro;</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- colm total topay end -->

                 <!-- colm end -->
                <!-- colm total topay start -->
                <div class="col-lg-3 col-md-6 col-12 doc_cards_col">
                    <div class="documents_total_card">
                        <div class="doc_cards_body">
                            <div class="doc_cards_lsts">
                                <ul>
                                    <li>{{ __('messages.document_create_Total_Topay') }}: @{{ (obj.total_to_pay|| 0).toFixed(2)  }} &euro;</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>



                <div class="col-lg-4 col-md-6 col-12 doc_cards_col"></div>


                <button type="submit" class="btn-save w-25"
                    ng-click="subMitDocument()" style="
                    margin-left: -101px;">{{ __('messages.document_create_Save_Document') }}</button> &nbsp;
                <button type="submit" class="btn-save btn-save w-25"
                    ng-click="subMitDocument(1)">{{ __('messages.document_create_Save_&_Continue_Document') }}</button>

        </section>



</script>