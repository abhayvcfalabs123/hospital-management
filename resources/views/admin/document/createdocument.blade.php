@extends("layout.master") @section("title") Patient | Centro Medico Lucano @endsection @section("content")
<div class="dashaboard-inner" ng-app="myApp" ng-controller="personCtrl" id="dhaboard" style="display:none;">
               <!-- header toolbar start -->
               <div class="header-toolbar d-lg-flex align-items-center">
                  <div class="header-title">
                     <h2 class="title01" >{{__('messages.document_create_New_Documenti')}}- {{$documentTypes->name}}</h2>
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
        <span class="text">{{__('messages.document_create_Generic_info')}}</span>
        </div>
    <div class="doc_cards_body">
        <div class="doc_cards_lsts">
            <ul>
                <li>{{__('messages.document_create_Generic_info_Type')}}: <span ng-bind="obj.type"></span></li>
                <li>{{__('messages.document_create_Generic_info_Date')}}: <span ng-bind="obj.document_create_date | date:'dd.MM.yyyy'"></span></li>
            <li> {{__('messages.document_create_Generic_info_Number')}}: <span ng-bind="obj.document_number"></span></li>
            <li>{{__('messages.document_create_Generic_info_Numeration')}}: <span ng-bind="obj.document_suffix"></span></li>
            </ul>
        </div>
        <button type="button" class="action_icons" ng-click="genericInfoModel()">
            <svg xmlns="http://www.w3.org/2000/svg" width="17.226" height="17.226" viewBox="0 0 17.226 17.226">
                <g id="Group_271" data-name="Group 271" transform="translate(-9.917 -10.25)">
                    <g id="Icon_feather-edit" data-name="Icon feather-edit" transform="translate(10.667 11)">
                        <path id="Path_150" data-name="Path 150"
                            d="M10.034,6H4.563A1.563,1.563,0,0,0,3,7.563V18.5a1.563,1.563,0,0,0,1.563,1.563H15.5A1.563,1.563,0,0,0,17.068,18.5V13.034"
                            transform="translate(-3 -4.342)" fill="none" stroke="#878686" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="1.5"></path>
                        <path id="Path_151" data-name="Path 151"
                            d="M20.206,3.3a1.658,1.658,0,0,1,2.345,2.345l-7.425,7.425L12,13.855l.782-3.126Z"
                            transform="translate(-7.311 -2.818)" fill="none" stroke="#878686" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="1.5"></path>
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
            <span class="text">{{__('messages.document_create_Customer_Details')}}</span>
        </div>
        <div class="doc_cards_body">
                <span class="text" ng-if="!obj.customer.id">{{__('messages.document_create_Customer_Info')}}</span>
               <span class="text" ng-if="obj.customer.id">
                <p>{{__('messages.document_create_Company_name')}}: @{{obj.customer.company_name}}</p>
                <p>{{__('messages.document_create_Address')}}: @{{obj.customer.address_line_1}} <br>
                @{{obj.customer.start}} @{{obj.customer.city}} @{{obj.customer.country}} @{{obj.customer.zip}}
            </p>
</span>
            <button type="button" class="action_icons" ng-click="openCustomer()">
                <svg xmlns="http://www.w3.org/2000/svg" width="17.226" height="17.226" viewBox="0 0 17.226 17.226">
                    <g id="Group_271" data-name="Group 271" transform="translate(-9.917 -10.25)">
                        <g id="Icon_feather-edit" data-name="Icon feather-edit" transform="translate(10.667 11)">
                            <path id="Path_150" data-name="Path 150"
                                d="M10.034,6H4.563A1.563,1.563,0,0,0,3,7.563V18.5a1.563,1.563,0,0,0,1.563,1.563H15.5A1.563,1.563,0,0,0,17.068,18.5V13.034"
                                transform="translate(-3 -4.342)" fill="none" stroke="#878686" stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="1.5"></path>
                            <path id="Path_151" data-name="Path 151"
                                d="M20.206,3.3a1.658,1.658,0,0,1,2.345,2.345l-7.425,7.425L12,13.855l.782-3.126Z"
                                transform="translate(-7.311 -2.818)" fill="none" stroke="#878686" stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="1.5"></path>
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
            <span class="text">{{__('messages.document_create_Row_Document')}}</span>
        </div>
        <div class="doc_cards_body">
        <p class="text" ng-if="!obj.products[0].id">{{__('messages.document_create_Select_doctor_and_service')}}</p>
        <p class="text" ng-if="obj.products[0].id">@{{obj.products.length}} {{__('messages.document_create_services_selected ')}}</p>
            <button type="button" class="action_icons" ng-click="openModelProduct()">
                <svg xmlns="http://www.w3.org/2000/svg" width="17.226" height="17.226" viewBox="0 0 17.226 17.226">
                    <g id="Group_271" data-name="Group 271" transform="translate(-9.917 -10.25)">
                        <g id="Icon_feather-edit" data-name="Icon feather-edit" transform="translate(10.667 11)">
                            <path id="Path_150" data-name="Path 150"
                                d="M10.034,6H4.563A1.563,1.563,0,0,0,3,7.563V18.5a1.563,1.563,0,0,0,1.563,1.563H15.5A1.563,1.563,0,0,0,17.068,18.5V13.034"
                                transform="translate(-3 -4.342)" fill="none" stroke="#878686" stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="1.5"></path>
                            <path id="Path_151" data-name="Path 151"
                                d="M20.206,3.3a1.658,1.658,0,0,1,2.345,2.345l-7.425,7.425L12,13.855l.782-3.126Z"
                                transform="translate(-7.311 -2.818)" fill="none" stroke="#878686" stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="1.5"></path>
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
            <span class="icon"><img src="/admin/images/documents/pensionfund.svg" alt="icon"></span>
            <span class="text">{{__('messages.document_create_Payment')}}</span>
        </div>
        <div class="doc_cards_body">
            <div class="doc_cards_lsts">
                <ul>
                    <li ng-if="!obj.payment_mode">{{__('messages.document_create_Select_payment_mode')}}</li>
                    <li ng-if="obj.payment_mode">
                        @{{obj.document_create_date | date:'dd.MM.yyyy'}}
                        @{{getTotalWithoutVat()}} &euro;
                        @{{obj.payment_mode.name}}

                    </li>
                </ul>
            </div>
            <button type="button" class="action_icons" ng-click="openDocumentPayment()">
                <svg xmlns="http://www.w3.org/2000/svg" width="17.226" height="17.226" viewBox="0 0 17.226 17.226">
                    <g id="Group_271" data-name="Group 271" transform="translate(-9.917 -10.25)">
                        <g id="Icon_feather-edit" data-name="Icon feather-edit" transform="translate(10.667 11)">
                            <path id="Path_150" data-name="Path 150"
                                d="M10.034,6H4.563A1.563,1.563,0,0,0,3,7.563V18.5a1.563,1.563,0,0,0,1.563,1.563H15.5A1.563,1.563,0,0,0,17.068,18.5V13.034"
                                transform="translate(-3 -4.342)" fill="none" stroke="#878686" stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="1.5"></path>
                            <path id="Path_151" data-name="Path 151"
                                d="M20.206,3.3a1.658,1.658,0,0,1,2.345,2.345l-7.425,7.425L12,13.855l.782-3.126Z"
                                transform="translate(-7.311 -2.818)" fill="none" stroke="#878686" stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="1.5"></path>
                        </g>
                    </g>
                </svg>
            </button>
        </div>
    </div>
</div>
<!-- colm start -->
<div class="col-lg-4 col-md-6 col-12 doc_cards_col">
    <div class="documents_cards">
        <div class="doc_cards_head">
            <span class="icon"><img src="/admin/images/documents/document.svg" alt="icon"></span>
            <span class="text">STAMP</span>
        </div>
        <div class="doc_cards_body">
        <p class="text" ng-if="!obj.products[0].id">{{__('messages.document_create_Select_doctor_and_service')}}</p>
        <p class="text" ng-if="obj.products[0].id">@{{obj.products.length}} {{__('messages.document_create_services_selected ')}}</p>
            <button type="button" class="action_icons" ng-click="openModelStamp()">
                <svg xmlns="http://www.w3.org/2000/svg" width="17.226" height="17.226" viewBox="0 0 17.226 17.226">
                    <g id="Group_271" data-name="Group 271" transform="translate(-9.917 -10.25)">
                        <g id="Icon_feather-edit" data-name="Icon feather-edit" transform="translate(10.667 11)">
                            <path id="Path_150" data-name="Path 150"
                                d="M10.034,6H4.563A1.563,1.563,0,0,0,3,7.563V18.5a1.563,1.563,0,0,0,1.563,1.563H15.5A1.563,1.563,0,0,0,17.068,18.5V13.034"
                                transform="translate(-3 -4.342)" fill="none" stroke="#878686" stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="1.5"></path>
                            <path id="Path_151" data-name="Path 151"
                                d="M20.206,3.3a1.658,1.658,0,0,1,2.345,2.345l-7.425,7.425L12,13.855l.782-3.126Z"
                                transform="translate(-7.311 -2.818)" fill="none" stroke="#878686" stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="1.5"></path>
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
            <span class="text">INSURANCE</span>
        </div>
        <div class="doc_cards_body">
        <p class="text" ng-if="!obj.products[0].id">{{__('messages.document_create_Select_doctor_and_service')}}</p>
        <p class="text" ng-if="obj.products[0].id">@{{obj.products.length}} {{__('messages.document_create_services_selected ')}}</p>
            <button type="button" class="action_icons" ng-click="openModelInsurance()">
                <svg xmlns="http://www.w3.org/2000/svg" width="17.226" height="17.226" viewBox="0 0 17.226 17.226">
                    <g id="Group_271" data-name="Group 271" transform="translate(-9.917 -10.25)">
                        <g id="Icon_feather-edit" data-name="Icon feather-edit" transform="translate(10.667 11)">
                            <path id="Path_150" data-name="Path 150"
                                d="M10.034,6H4.563A1.563,1.563,0,0,0,3,7.563V18.5a1.563,1.563,0,0,0,1.563,1.563H15.5A1.563,1.563,0,0,0,17.068,18.5V13.034"
                                transform="translate(-3 -4.342)" fill="none" stroke="#878686" stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="1.5"></path>
                            <path id="Path_151" data-name="Path 151"
                                d="M20.206,3.3a1.658,1.658,0,0,1,2.345,2.345l-7.425,7.425L12,13.855l.782-3.126Z"
                                transform="translate(-7.311 -2.818)" fill="none" stroke="#878686" stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="1.5"></path>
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
<!-- colm start -->
<div class="col-lg-4 col-md-6 col-12 doc_cards_col">
    <div class="documents_total_card">
        <div class="doc_cards_body">
            <div class="doc_cards_lsts">
                <ul>
                    <li>{{__('messages.document_create_Total_Vat')}}: @{{gettotalVat()}} &euro;</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- colm end -->

<!-- colm end -->
<!-- colm start -->
<div class="col-lg-4 col-md-6 col-12 doc_cards_col">
    <div class="documents_total_card">
        <div class="doc_cards_body">
            <div class="doc_cards_lsts">
                <ul>
                    <li>{{__('messages.document_create_Total_Without_Vat')}}: @{{getTotalWithoutVat()}} &euro;</li>

                </ul>
            </div>
        </div>
    </div>
</div>

<!-- colm end -->
<!-- colm start -->
<div class="col-lg-4 col-md-6 col-12 doc_cards_col">
    <div class="documents_total_card">
        <div class="doc_cards_body">
            <div class="doc_cards_lsts">
                <ul>
                    <li>{{__('messages.document_create_Total_With_Vat')}}: @{{getTotalWithVat()}} &euro;</li>
                </ul>
            </div>
        </div>
    </div>
</div>


<button type="submit" class="btn-save w-25" ng-click="subMitDocument()">{{__('messages.document_create_Save_Document')}}</button> &nbsp;
<button type="submit" class="btn-save btn-save w-25" ng-click="subMitDocument()">{{__('messages.document_create_Save_&_Continue_Document')}}</button>

</section>
<!-- documents section -->




<!-- Modal Generic Info Model -->
<div class="modal fade document_edit_modal" id="genericInfoModel" tabindex="-1" role="dialog" aria-labelledby="genericInfoModel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
     <div class="modal-content">
         <div class="modal-body">
            <span class="form_bg_icon">
               <img src="/admin/images/documents/form_bg_icon.svg" alt="bg icon">
            </span>
            <div class="modal-header">
               <h5 class="modal-title" id="document_edit_modal">{{__('messages.document_create_Document_Add_edit_Model')}}</h5>
               <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
               </button>
            </div>
            <div class="doc_cards_head">
               <span class="icon"><img src="/admin/images/documents/info.svg" alt="icon"></span>
               <span class="text">{{__('messages.document_create_Generic_info')}}</span>
            </div>
            <div class="document_edit_form">
               <div class="row">
                  <div class="col-md-6 col-12">
                     <div class="form_group">
                        <label class="form_label"> {{__('messages.document_create_generic_info_Document_Type')}}*</label>
                        <div class="input_btn_group">
                           <input type="text" name="" ng-model="obj.type" readonly id="documentType">

                        </div>
                     </div>
                  </div>
                  <div class="col-md-6 col-12">
                     <div class="form_group">
                        <label class="form_label">{{__('messages.document_create_generic_info_Date')}}*</label>
                        <div class="input_btn_group">
                           <input type="date" name="documentDate" ng-model="obj.document_create_date" id="documentDate">

                        </div>
                     </div>
                  </div>
                  <div class="col-md-6 col-12">
                     <div class="form_group">
                        <label class="form_label">{{__('messages.document_create_generic_info_Number')}}*</label>
                        <div class="input-group">
                        <input type="number" name="documentNumber" ng-model="obj.document_number"  id="documentNumber" value="">
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6 col-12">
                     <div class="form_group">
                        <label class="form_label">{{__('messages.document_create_generic_info_Suffix')}}</label>
                        <div class="input-group">
                        <input type="text" name="documentSuffix" ng-model="obj.document_suffix"  id="documentSuffix" value="">
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="modal-footer">
            <button class="btn btn-modal-save doc_savebtn" ng-click="genericInfoModelClose()" type="submit"> {{__('messages.document_create_generic_info_Save_Generic_Info')}}</button>
         </div>

     </div>
   </div>
 </div>

 <!-- Modal Generic Info Model -->
<div class="modal fade document_edit_modal" id="customerInfoModel" tabindex="-1" role="dialog" aria-labelledby="customerInfoModel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
     <div class="modal-content">
         <div class="modal-body">
            <span class="form_bg_icon">
               <img src="/admin/images/documents/form_bg_icon.svg" alt="bg icon">
            </span>
            <div class="modal-header">
               <h5 class="modal-title" id="document_edit_modal">{{__('messages.document_create_Document_Add_edit_Model')}}</h5>
               <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
               </button>
            </div>

            <div style="display: inline-flex;">
            <div class="doc_cards_head ">
               <span class="icon"><img src="/admin/images/documents/info.svg" alt="icon"></span>
               <span class="text"> {{__('messages.document_create_Customer_Info')}}</span>
            </div>
            <div class="card-category-product-footer d-flex" style="height:25px; margin-left:470px;">
                <a href="" class="btn-new-subcategory ml-auto" ng-click="addCustomer()">
                   <img src="{{asset('admin/images/ic-new-category.svg')}}" alt=""> {{ __('messages.document_create_add_Customer_Info') }}
                </a>
             </div>
            </div>
            <div class="document_edit_form">
               <div class="row">
                  <div class="col-md-6 col-12">
                     <div class="form_group">
                        <input type="hidden" id="docCustName">
                        <input type="hidden" id="docCustorId">
                        <label class="form_label">{{__('messages.document_create_Customer_Name')}}</label>
                        <div class="input_btn_group">
                           <select class="form-control" ng-model="obj.customer">
                           <option ng-repeat="option in customers" ng-value="option">@{{option.company_name}}</option>
                           </select>
                        </div>
                     </div>
                  </div>

                  <div class="col-md-6 col-12">
                     <div class="form_group">
                        <label class="form_label">{{__('messages.document_create_Customer_Address')}}</label>
                        <input type="text" ng-model="obj.customer.address_line_1" id="doccCustAddress">
                     </div>
                   </div>

                   <div class="col-md-6 col-12">
                     <div class="form_group">
                        <label class="form_label">{{__('messages.document_create_Customer_State')}}</label>
                        <input type="text" ng-model="obj.customer.state" id="doccCustState">
                     </div>
                   </div>

                   <div class="col-md-6 col-12">
                     <div class="form_group">
                        <label class="form_label">{{__('messages.document_create_Customer_Country')}}</label>
                        <input type="text" ng-model="obj.customer.country" id="doccCustCountry">
                     </div>
                   </div>

                   <div class="col-md-6 col-12">
                     <div class="form_group">
                        <label class="form_label">{{__('messages.document_create_Customer_City')}}</label>
                        <input type="text" ng-model="obj.customer.city" id="doccCustCity">
                     </div>
                   </div>

                   <div class="col-md-6 col-12">
                     <div class="form_group">
                        <label class="form_label">{{__('messages.document_create_Customer_Zip')}}</label>
                        <input type="text" ng-model="obj.customer.zip" id="doccCustZip">
                     </div>
                   </div>


               </div>
            </div>
         </div>
         <div class="modal-footer">
            <button class="btn btn-modal-save doc_savebtn" ng-click="closeModel()" type="submit">{{__('messages.document_create_Customer_Save_Customer_Info')}}</button>
         </div>

     </div>
   </div>
 </div>


 <div class="modal fade document_edit_modal" id="productModel" tabindex="-1" role="dialog" aria-labelledby="productModel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
     <div class="modal-content">
         <div class="modal-body">
            <span class="form_bg_icon">
               <img src="/admin/images/documents/form_bg_icon.svg" alt="bg icon">
            </span>
            <div class="modal-header">
               <h5 class="modal-title" id="document_edit_modal">{{__('messages.document_create_Document_Add_edit_Model')}}</h5>
               <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
               </button>
            </div>
            <div class="doc_cards_head">
               <span class="icon"><img src="/admin/images/documents/info.svg" alt="icon"></span>
               <span class="text">{{__('messages.document_create_Row_Document_Select_Products')}}</span>
            </div>
            <div class="document_edit_form">
               <div class="row">
                  <div class="col-md-6 col-12">
                     <div class="form_group">
                        <input type="hidden" id="docCustName">
                        <input type="hidden" id="docCustorId">
                        {{-- <label class="form_label">{{__('messages.document_create_Row_Document_Doctor_Name')}}</label>
                        <div class="input_btn_group">
                           <select class="form-control" ng-change="changeServices()" ng-model="obj.doctorId" id="doccCustId">
                           <option value=''>{{__('messages.document_create_Row_Document_Select_doctor')}} </option>
                           <option ng-repeat="option in doctors" ng-value="option.id">@{{option.first_name}} @{{option.last_name}}</option>
                           </select>
                        </div> --}}
                     </div>
                  </div>

                  <div class="col-lg-12">
                    <table class="table table-response table-bordered">
                        <thead>
                            <tr>
                                <th width="20%">{{__('messages.document_create_Row_Document_Service_Name')}}</th>
                                <th  width="20%">{{__('messages.document_create_Row_Document_Doctor_Name')}}</th>
                                <th>{{__('messages.document_create_Row_Document_Price')}}</th>
                                {{-- <th  width="20%">{{__('messages.document_create_Row_Document_Commision')}}</th> --}}
                                <th>{{__('messages.document_create_Row_Document_Vat')}}</th>
                                <th>{{__('messages.document_create_Row_Document_Total')}} </th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="p in obj.products" >
                                <td>
                                    <select ng-change="selectService(p,services)" ng-model="p.id">
                                        <option ng-value="0">{{__('messages.document_create_Row_Document_Select_Services')}}</option>
<option ng-repeat="option in services" ng-value="option.id" >@{{option.name}}</option>
                                    </select>
                                </td>
                               
                                <td>
                                    <select ng-change="changeServices()" ng-model="obj.doctorId" id="doccCustId">
                                        <option value=''>{{__('messages.document_create_Row_Document_Select_doctor')}} </option>
                                        <option ng-repeat="option in doctors" ng-value="option.id">@{{option.first_name}} @{{option.last_name}}</option>
                                        </select>
                                </td>
                                <td>
                                <input type="number" ng-change="changeVat(p.vat,p)" ng-model="p.amount">
                                </td>
                                {{-- <td>
                                <input type="number" ng-model="p.percent">
                                </td> --}}
                                <td>
                                <select ng-change="changeVat(p.vat,p)" ng-model="p.vat">
                                    <option ng-value="0">{{__('messages.document_create_Row_Document_Select_vat')}}</option>
<option ng-repeat="option in vats" ng-value="option.id" >@{{option.name}}</option>
                                </select>
                                </td>
                                <td>

                                <input ng-model="p.total_with_vat">
                                </td>
                                <td>
                                    <a href="javascript:void(0)" ng-click="removeIndex($index)" ng-if="$index > 0">
                                    <i class="fa fa-trash-o" style="color: red"></i>
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="toolbar-button-group ml-auto">
                     <ul class="d-flex align-items-center flex-wrap">
                     <li> <a href="javascript:void(0)" ng-click="addRow()" class="btn-item btn-create-page">
                        <span>
                            <img src="/admin/images/iocn-add.svg" alt="">{{__('messages.document_create_Row_Document_Crea_row')}}</span></a></li>
                     </ul>
                  </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="modal-footer">
            <button class="btn btn-modal-save doc_savebtn" id="saveCustInfo" ng-click="closeProduct()" type="submit">{{__('messages.document_create_Row_Document_Save_Service_Info')}}</button>
         </div>

     </div>
   </div>
 </div>

{{-- stamp modal --}}
<div class="modal fade document_edit_modal" id="stampModel" tabindex="-1" role="dialog" aria-labelledby="stampModel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
          <div class="modal-body">
             <span class="form_bg_icon">
                <img src="/admin/images/documents/form_bg_icon.svg" alt="bg icon">
             </span>
             <div class="modal-header">
                <h5 class="modal-title" id="document_edit_modal">{{__('messages.document_create_Document_Add_edit_Model')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
             </div>
             <div class="doc_cards_head">
                <span class="icon"><img src="/admin/images/documents/info.svg" alt="icon"></span>
                <span class="text">Stamp</span>
             </div>
             <div class="document_edit_form">
                <div class="row">
                   <div class="col-md-6 col-12">
                       
                   </div>
 
                   <div class="col-lg-12">
                     
                     <div class="toolbar-button-group ml-auto">
                        <div class="col-md-6 col-12">
                            <div class="form_group">
                               <label class="form_label">Stamp</label>
                               <div class="input-group">
                               <input type="text" name="stamp" ng-model="obj.document_stamp"  id="stamp" value="">
                               </div>
                            </div>
                         </div>
                      
                   </div>
                   </div>
                </div>
             </div>
          </div>
          <div class="modal-footer">
             <button class="btn btn-modal-save doc_savebtn" id="saveCustInfo" ng-click="closeProduct()" type="submit">{{__('messages.document_create_Row_Document_Save_Service_Info')}}</button>
          </div>
 
      </div>
    </div>
  </div>
{{-- End Stamp model --}}
{{-- Insurance modal --}}
<div class="modal fade document_edit_modal" id="insuranceModel" tabindex="-1" role="dialog" aria-labelledby="insuranceModel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
          <div class="modal-body">
             <span class="form_bg_icon">
                <img src="/admin/images/documents/form_bg_icon.svg" alt="bg icon">
             </span>
             <div class="modal-header">
                <h5 class="modal-title" id="document_edit_modal">{{__('messages.document_create_Document_Add_edit_Model')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
             </div>
             <div class="doc_cards_head">
                <span class="icon"><img src="/admin/images/documents/info.svg" alt="icon"></span>
                <span class="text">Insurance</span>
             </div>
             <div class="document_edit_form">
                <div class="row">
                   <div class="col-md-6 col-12">
                       
                   </div>
 
                   <div class="col-lg-12">
                     
                     <div class="toolbar-button-group ml-auto">
                        <div class="row">
                            <div class="col-md-6 col-6">
                               <div class="form_group">
                                  <input type="hidden" id="docCustName" autocomplete="off">
                                  <input type="hidden" id="docCustorId" autocomplete="off">
                                  <label class="form_label">Select Insurance</label>
                                  <div class="input_btn_group">
                                     <select class="form-control ng-pristine ng-untouched ng-valid ng-not-empty" ng-model="">
                                     <option value="select Payment Mode">select Insurance</option>
                                     {{-- <!-- ngRepeat: option in payment_mode --><option ng-repeat="" ng-value="" class="" value="" selected="selected">Contanti</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:16">Bonifico</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:17">Assegno</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:18">Assegno Circolare</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:19">Contanti presso Tesoreria</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:20">Vaglia Cambiario</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:21">Bollettino Bancario</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:22">Carta di Pagamento</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:23">RID</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:24">RID Utenze</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:25">RID Veloce</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:26">RIBA</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:27">MAV</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:28">Quietanza Erario</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:29">Giroconto su conti di contabilità speciale</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:30">Domiciliazione Bancaria</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:31">Domiciliazione Postale</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:32">Bollettino di c/c Postale</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:33">SEPA Direct Debit</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:34">SEPA Direct Debit CORE</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:35">SEPA Direct Debit B2B</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:36">Trattenuta su somme già riscosse</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:37">PagoPA</option><!-- end ngRepeat: option in payment_mode --> --}}
                                     </select>
                                     
                                  </div>
                                  
                               </div>
                               
                            </div>
          
                            <div class="col-md-6 col-6">
                              <label class="form_label">Insurance Amount</label>
                                  <input type="text" id="payment_date" name="payment_date">
                            </div>
                        
          
                         </div>
                        {{-- <div>
                            <input type="checkbox" >
                        </div> --}}
                         
                      
                   </div>
                   </div>
                </div>
             </div>
          </div>
          <div class="modal-footer">
             <button class="btn btn-modal-save doc_savebtn" id="saveCustInfo" ng-click="closeProduct()" type="submit">{{__('messages.document_create_Row_Document_Save_Service_Info')}}</button>
          </div>
 
      </div>
    </div>
  </div>
{{-- End Insurance model --}}

{{-- Add customer modal --}}
<div class="modal fade document_edit_modal" id="addcustomer" tabindex="-1" role="dialog" aria-labelledby="addcustomerModel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
          <div class="modal-body">
             <span class="form_bg_icon">
                <img src="/admin/images/documents/form_bg_icon.svg" alt="bg icon">
             </span>
             <div class="modal-header">
                <h5 class="modal-title" id="document_edit_modal">{{__('messages.document_create_Document_Add_edit_Model')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
             </div>
             <div class="doc_cards_head">
                <span class="icon"><img src="/admin/images/documents/info.svg" alt="icon"></span>
                <span class="text">add customer</span>
             </div>
             <div class="document_edit_form">
                <div class="row">
                   <div class="col-md-6 col-12">
                       
                   </div>
 
                   <div class="col-lg-12">
                     
                     <div class="toolbar-button-group ml-auto">
                        <div class="row">
                            <div class="col-md-6 col-6">
                               <div class="form_group">
                                  <input type="hidden" id="docCustName" autocomplete="off">
                                  <input type="hidden" id="docCustorId" autocomplete="off">
                                  <label class="form_label">Payment Mode</label>
                                  <div class="input_btn_group">
                                     <select class="form-control ng-pristine ng-untouched ng-valid ng-not-empty" ng-model="">
                                     <option value="select Payment Mode">select Payment Mode</option>
                                     {{-- <!-- ngRepeat: option in payment_mode --><option ng-repeat="" ng-value="" class="" value="" selected="selected">Contanti</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:16">Bonifico</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:17">Assegno</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:18">Assegno Circolare</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:19">Contanti presso Tesoreria</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:20">Vaglia Cambiario</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:21">Bollettino Bancario</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:22">Carta di Pagamento</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:23">RID</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:24">RID Utenze</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:25">RID Veloce</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:26">RIBA</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:27">MAV</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:28">Quietanza Erario</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:29">Giroconto su conti di contabilità speciale</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:30">Domiciliazione Bancaria</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:31">Domiciliazione Postale</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:32">Bollettino di c/c Postale</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:33">SEPA Direct Debit</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:34">SEPA Direct Debit CORE</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:35">SEPA Direct Debit B2B</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:36">Trattenuta su somme già riscosse</option><!-- end ngRepeat: option in payment_mode --><option ng-repeat="option in payment_mode" ng-value="option" class="ng-binding ng-scope" value="object:37">PagoPA</option><!-- end ngRepeat: option in payment_mode --> --}}
                                     </select>
                                     
                                  </div>
                                  
                               </div>
                               
                            </div>
          
                            <div class="col-md-6 col-6">
                              <label class="form_label">Payment date</label>
                                  <input type="text" id="payment_date" name="payment_date">
                            </div>
                        
          
                         </div>
                        {{-- <div>
                            <input type="checkbox" >
                        </div> --}}
                         
                      
                   </div>
                   </div>
                </div>
             </div>
          </div>
          <div class="modal-footer">
             <button class="btn btn-modal-save doc_savebtn" id="saveCustInfo" ng-click="closeProduct()" type="submit">{{__('messages.document_create_Row_Document_Save_Service_Info')}}</button>
          </div>
 
      </div>
    </div>
  </div>
{{-- End Add customer model --}}

  <!-- Modal Generic Info Model -->
<div class="modal fade document_edit_modal" id="paymentModel" tabindex="-1" role="dialog" aria-labelledby="customerInfoModel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
     <div class="modal-content">
         <div class="modal-body">
            <span class="form_bg_icon">
               <img src="/admin/images/documents/form_bg_icon.svg" alt="bg icon">
            </span>
            <div class="modal-header">
               <h5 class="modal-title" id="document_edit_modal">{{__('messages.document_create_Document_Add_edit_Model')}}</h5>
               <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
               </button>
            </div>
            <div class="doc_cards_head">
               <span class="icon"><img src="/admin/images/documents/info.svg" alt="icon"></span>
               <span class="text">{{__('messages.document_create_Document_Payment_Info')}}</span>
            </div>
            <div class="document_edit_form">
               <div class="row">
                  <div class="col-md-6 col-6">
                     <div class="form_group">
                        <input type="hidden" id="docCustName">
                        <input type="hidden" id="docCustorId">
                        <label class="form_label">{{__('messages.document_create_Document_Payment_Info_Payment_Mode')}}</label>
                        <div class="input_btn_group">
                           <select class="form-control" ng-model="obj.payment_mode">
                           <option selected>{{__('messages.document_create_Document_Payment_Info_Select_Payment_Mode')}}</option>
                           <option ng-repeat="option in payment_mode" ng-value="option">@{{option.name}}</option>
                           </select>
                           
                        </div>
                        
                     </div>
                     
                  </div>

                  <div class="col-md-6 col-6">
                    <label class="form_label">Payment date</label>
                        <input type="date" id="payment_date" name="payment_date">
                  </div>
                  

               </div>
               
            </div>
         </div>
         <div class="modal-footer">
            <button class="btn btn-modal-save doc_savebtn" ng-click="closePaymentModel()" type="submit">Save Payment Info{{__('messages.document_create_Document_Payment_Info_Save_Payment_Info')}}</button>
         </div>

     </div>
   </div>
 </div>


 </div>

 <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.9/angular.min.js"></script>

<script>
    $(function(){
        $("#dhaboard").show();
    })
    const documentObj = {
            type: '{{$documentTypes->name}}',
            document_type_id: {{ $documentTypes-> id}},
        document_create_date: '<?php echo date('d-m-Y') ?>',
        document_number: {{ $documentNumber-> number}},
        document_suffix: '{{$companyData->default_numeration}}',
        customer: {
            "id": null,
            "company_name": "",
            "address_line_1": "",
            "address_line_2": '',
            "city": "",
            "state": "",
            "country": "",
            "zip": ""
        },
        doctorId:'',
        products:[{
            id:0,
            name:'',
            percent:0,
            vat:0,
            amount:0,
            total_vat:0,
            total_with_vat:0
        }]

        };

</script>


<script>
var app = angular.module('myApp', []);
app.controller('personCtrl', function($scope,$http,$filter) {
 $scope.obj = documentObj;
 var parts =documentObj.document_create_date.split('-');
 var mydate = new Date(parts[2], parts[1] - 1, parts[0]);
 $scope.obj.document_create_date = mydate;
 $scope.customers = JSON.parse('<?php echo json_encode($customers); ?>');
 $scope.doctors = JSON.parse('<?php echo json_encode($doctors); ?>')
 $scope.vats = JSON.parse('<?php echo json_encode($vats); ?>')
 $scope.payment_mode = JSON.parse('<?php echo json_encode($payment_mode); ?>')
 $scope.services = [];
 $scope.obj.payment_mode = $scope.payment_mode[0];

 //$scope.obj.customer = $scope.customers[0];
 $scope.obj.doctorId = $scope.doctors[0].id;
 $scope.services = $scope.doctors[0].services;
 $scope.genericInfoModel = function(){
    $("#genericInfoModel").modal('show');
 }

 $scope.genericInfoModelClose = function (){
    $("#genericInfoModel").modal('hide');
 }

 $scope.openCustomer = function (){
    $("#customerInfoModel").modal('show');
 }

 $scope.closeModel = function(){
    $("#customerInfoModel").modal('hide');
 }
 $scope.openModeladdcustomer = function(){
    $("#addcustomer").modal('hide');
 }

 $scope.openModelProduct = function(){
    $("#productModel").modal('show');
 }
 $scope.openModelStamp = function(){
    $("#stampModel").modal('show');
 }
 $scope.openModelInsurance = function(){
    $("#insuranceModel").modal('show');
 }
 $scope.openModeladdcustomer = function(){
    $("#addcustomer").modal('show');
 }

 $scope.changeServices = function (){
    for(let i =0; i < $scope.doctors.length; i++){
        if($scope.doctors[i].id == $scope.obj.doctorId){
            $scope.services = $scope.doctors[i].services;
        }
    }
 }

 $scope.selectService = function(p,s){
    $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
console.log(p.id);
    $.ajax({
                    type: "post",
                    url: "{{ route('document_doctor_service') }}",
                    data: {
                        'id': p.id
                    },
                    success: function(response) {
                        console.log(response.data);
                        p.doctors = response.data

                  
                    }

                });

    for(let i = 0; i < s.length; i++){
        if(s[i].id == p.id){
            
            p.name = s[i].name;
            p.amount = s[i].amount;
            p.percent = s[i].percent;
            p.total_with_vat = p.amount;
        }
    }
 }

 $scope.addRow = function (){
    $scope.obj.products.push({
            id:0,
            name:'',
            amount:0,
            percent:0,
            vat:0,
            total_vat:0,
            total_with_vat:0
        })
 }

 $scope.removeIndex = function (i){
    $scope.obj.products.splice(i,1)
 }

 $scope.changeVat = function (vat, p){
    if(!vat){
        return
    }
    let v = {};
    for(let i = 0; i < $scope.vats.length; i++){
        if(vat === $scope.vats[i].id){
            v = $scope.vats[i];
        }
    }
    p.total_vat =  ((v.value/100)*p.amount);
    p.total_with_vat = p.amount + p.total_vat;
 }

 $scope.closeProduct = function (){
    $("#productModel").modal('hide');
 }
 $scope.closeStamp = function (){
    $("#stampModel").modal('hide');
 }

 $scope.getTotalWithoutVat = function (){
    let total = 0;
    for(let i = 0; i < $scope.obj.products.length; i++){
        total += ($scope.obj.products[i].amount || 0);
    }
    $scope.obj.total = total;
    return total.toFixed(2);
 }

 $scope.getTotalWithVat = function (){
    let total = 0;
    for(let i = 0; i < $scope.obj.products.length; i++){
        total += ($scope.obj.products[i].total_with_vat || 0);
    }

    $scope.obj.total_with_vat = total;

    return total.toFixed(2);
 }

 $scope.gettotalVat = function (){
    let total = 0;
    for(let i = 0; i < $scope.obj.products.length; i++){
        total += ($scope.obj.products[i].total_vat || 0);
    }
    $scope.obj.total_vat = total;
    return total.toFixed(2);
 }

 $scope.openDocumentPayment = function (){
    $("#paymentModel").modal('show');
 }

 $scope.closeStampModel = function (){
    $("#stampModel").modal('hide');
 }
 $scope.closeInsuranceModel = function (){
    $("#insuranceModel").modal('hide');
 }


$scope.subMitDocument = function (){
    if(!$scope.obj.document_number){
        toastr.error("{{__('messages.document_create_document_number_is_required')}}");
        return;
    }

    if(!$scope.obj.document_create_date){
        toastr.error("{{__('messages.document_create_document_create_is_required')}}");
        return;
    }

    if(!$scope.obj.customer.id){
        toastr.error("{{__('messages.document_create_document_customer_is_required')}}");
        return;
    }

    let isProduct = false;
    for(let i = 0; i < $scope.obj.products.length; i++){
        if($scope.obj.products[i].id){
            isProduct = true;
        }
    }

    if(!isProduct){
        toastr.error("{{__('messages.document_create_document_service_is_required')}}");
        return;
    }

    $scope.obj.document_create_date = $filter('date')($scope.obj.document_create_date,'yyyy-MM-dd');
    $.post("/admin/document-save", { "_token": "{{ csrf_token() }}",...$scope.obj}, function(result){
    result = JSON.parse(result);
    if(result.status){
        window.location.href = "/admin/document/{{$documentTypes-> id}}/{{date('m')}}/{{date('Y')}}/1"
    }
  });
}


});

</script>
@endsection
