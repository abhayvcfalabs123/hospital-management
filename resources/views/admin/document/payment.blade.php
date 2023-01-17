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
                        <label class="form_label">{{__('messages.document_create_Document_Payment_Info_Payment_Mode')}}</label>
                        <div class="input_btn_group">
                           <select ng-change="changeWallet()" class="form-control" ng-model="paymentObj.payment_mode">
                           <option selected>{{__('messages.document_create_Document_Payment_Info_Select_Payment_Mode')}}</option>
                           <option ng-repeat="option in payment_mode" ng-value="option">@{{option.name}}</option>
                           </select>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6 col-6">
                    <label class="form_label">{{__('messages.document_create_Document_Payment_Info_Payment_date')}}</label>
                        <input type="date" ng-model="paymentObj.expiry_date" id="payment_date" name="payment_date">
                  </div>
               </div>

               <div class="row">
                <div class="col-md-6 col-6">
                    <div class="form_group">
                        <label class="form_label">{{__('messages.document_create_Document_Payment_Info_Wallet')}}</label>
                        <div class="input_btn_group">
                           <select class="form-control" ng-model="paymentObj.wallet_id">
                               <option selected ng-value="0"> {{__('messages.document_create_Document_Payment_Info_Select_Wallet')}}</option>
                           <option ng-repeat="option in wallets" ng-value="option.id">@{{option.payment}}</option>
                           </select>

                        </div>
                     </div>
                </div>
               </div>

            </div>
         </div>
         <div class="modal-footer">
            <button class="btn btn-modal-save doc_savebtn" ng-click="closePaymentModel()" type="submit">{{__('messages.document_create_Document_Payment_Info_Save_Payment_Info')}}</button>
         </div>
     </div>
   </div>
 </div>
