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
                <span class="text">{{__('messages.document_create_Document_Insurance')}}</span>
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
                                  
                                  <label class="form_label">{{__('messages.document_create_Document_Insurance_Select_Insurance')}}</label>
                                  <div class="input_btn_group">
                                     <select class="form-control" ng-model="obj.insurance_id">
                                     <option ng-repeat="option in insurances" ng-value="option.id" >@{{option.name}}</option>
                                     </select>
                                     
                                  </div>
                                  
                               </div>
                               
                            </div>
          
                            <div class="col-md-6 col-6">
                              <label class="form_label">{{__('messages.document_create_Document_Insurance_Insurance_Amount')}}</label>
                                  <input type="number" ng-model="obj.insurance_amount" id="payment_date" name="payment_date">
                            </div>
                        
          
                         </div>
                        <div class="col-md-6 col-6" style="
                        display: flex;
                    ">
                           
                              <div>
                             <input style="width: 20px;height: 20px;padding-left: 0;margin-left: -15px;" type="checkbox" ng-model="obj.is_stamp" ng-checked="obj.is_stamp?2:0" >
                              </div>
                             <div style="
                             margin-left: 8px;
                         ">
                             {{__('messages.document_create_Document_Insurance_Is_Stamp_Cover')}}
                             </div>
                        </div> 
                         
                      
                   </div>
                   </div>
                </div>
             </div>
          </div>
          <div class="modal-footer">
             <button class="btn btn-modal-save doc_savebtn" id="saveCustInfo" ng-click="closeInsurance()" type="submit">{{__('messages.document_create_Row_Document_Save_Service_Info')}}</button>
          </div>
 
      </div>
    </div>
  </div>
{{-- End Insurance model --}}