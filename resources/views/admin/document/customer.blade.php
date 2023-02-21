<!-- Modal Generic Info Model -->
<style>
   .button-box [class*="btn-"] {
    border-radius: 2px;
    background-image: linear-gradient(90deg, #246fbc 0%, #2f9bc3 100%);
    display: flex;
    width: 100%;
    color: #fff;
    text-align: center;
    align-items: center;
    justify-content: center;
    padding: 5px 10px;
    font-size: 13px;
    margin: 0px;
}
input[type="checkbox"] {
    width: 25px;
    margin-left: 10px;
    height: 20px;
}
.button-box {
    padding: 0;
    -ms-flex-preferred-size: 0;
    flex-basis: auto;
    -webkit-box-flex: unset;
    -ms-flex-positive: 1;
    flex-grow: unset;
    max-width: 100%;
    margin-left: 20px;
}
</style>

<div class="modal fade document_edit_modal" id="customerInfoModel" role="dialog" aria-labelledby="customerInfoModel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
     <div class="modal-content">
         <div class="modal-body">
            <span class="form_bg_icon">
               <img src="/admin/images/documents/form_bg_icon.svg" alt="bg icon">
            </span>
            <div class="modal-header">
               <h5 class="modal-title" id="document_edit_modal">{{__('messages.document_create_Customer_Info')}}</h5>
               <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
               </button>
            </div>

            <div style="display: inline-flex;">
            <div class="doc_cards_head " style="width: 193px !important">
               <span class="icon"><img src="/admin/images/documents/info.svg" alt="icon"></span>
               <span class="text"> {{__('messages.document_create_Customer_Info')}}</span>
            </div>
            <div class="card-category-product-footer d-flex" style="height:25px; margin-left:395px;">
                <a href="javascript:void(0)" class="btn-new-subcategory ml-auto" id="addCustomer">
                   <img src="{{asset('admin/images/ic-new-category.svg')}}" alt=""> {{ __('messages.document_create_add_Customer_Info') }}
                </a>
             </div>
            </div>
            <div class="document_edit_form">
               <div class="row">
                  <div class="col-md-6 col-12 cust">
                     <div class="form_group">
                        <label class="form_label">{{__('messages.document_create_Customer_Name')}}</label>
                        <div class="input_btn_group">
                           <select select2="" id="customerss" class="form-control" ng-change="changeCustomer()" ng-model="customerInfoObj.id">
                              <option  ng-value="0" selected>{{__('messages.document_create_Select_Customer')}}</option>
                           <option ng-repeat="option in customers" ng-value="option.id">@{{option.last_name }} @{{option.first_name}}</option>
                           </select>

                        </div>
                     </div>
                  </div>

                  <div class="col-md-6 col-12">
                     <div class="form_group">
                        <label class="form_label">{{__('messages.document_create_Customer_Address')}}</label>
                        <input type="text" ng-model="customerInfoObj.address_line_1" id="doccCustAddress">
                     </div>
                   </div>

                   <div class="col-md-6 col-12">
                     <div class="form_group">
                        <label class="form_label">{{__('messages.document_create_Customer_State')}}</label>
                        <input type="text" id="Customer_State"  ng-model="customerInfoObj.state" id="doccCustState">
                     </div>
                   </div>

                   <div class="col-md-6 col-12">
                     <div class="form_group">
                        <label class="form_label">{{__('messages.document_create_Customer_Country')}}</label>
                        <input type="text" id="Customer_Country" ng-model="customerInfoObj.country" id="doccCustCountry">
                     </div>
                   </div>

                   <div class="col-md-6 col-12">
                     <div class="form_group">
                        <label class="form_label">{{__('messages.document_create_Customer_City')}}</label>
                        <input type="text" id="Customer_City" ng-model="customerInfoObj.city" id="doccCustCity">
                     </div>
                   </div>

                   <div class="col-md-6 col-12">
                     <div class="form_group">
                        <label class="form_label">{{__('messages.document_create_Customer_Zip')}}</label>
                        <input type="text" id="Customer_Zip" ng-model="customerInfoObj.zip" id="doccCustZip">
                     </div>
                   </div>
                   <div class="col-md-6 col-12">
                     <div class="form_group">
                        <label class="form_label">{{__('messages.document_create_Fiscal_code')}}</label>
                        <input class="fiscalcode" type="text" ng-model="customerInfoObj.fiscal_code" id="doccCustCity">
                     </div>
                   </div>

                   <!-- <div class="col-md-6 col-12">
                     <div class="form_group">
                        <label class="form_label">{{__('messages.document_create_Vat')}}</label>
                        <input type="text" id="Customer_vat_number" ng-model="customerInfoObj.vat_number" id="doccCustZip">
                     </div>
                   </div> -->

                   <div class="col-md-12 col-12">
                     <div class="form_group" style="display:flex;" >
                        <label class="form_label">{{__('messages.document_customer_privacy_sign')}}

                        </label>

                        <input  type="checkbox" value="true" name="is_signed_privacy" ng-model="customerInfoObj.is_signed_privacy" >

                        <div class="button-box custom_color">
                                    <a class="btn-modify" ng-click="downloadPrivacy(1)"  href="javascript:void(0)">
                                      <img src="/admin/images/ic-print.svg" alt="">{{__('messages.document_customer_privacy_download')}}
                                    </a>


                        </div>

                        <div class="button-box custom_color">

                                    <a class="btn-modify" ng-click="downloadPrivacy(2)"  href="javascript:void(0)">
                                      <img src="/admin/images/ic-print.svg" alt="">{{__('messages.document_customer_privacy_print')}}
                                    </a>
                        </div>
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


 <script>
//    $('.fiscalcode').on('change', function () {
// });
 </script>