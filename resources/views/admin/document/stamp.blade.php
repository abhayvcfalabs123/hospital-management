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
                <span class="text">{{__('messages.document_create_Document_Stamp')}}</span>
             </div>
             <div class="document_edit_form">
                <div class="row">
                   <div class="col-md-6 col-12">
                       
                   </div>
 
                   <div class="col-lg-12">
                     
                     <div class="toolbar-button-group ml-auto">
                        <div class="col-md-6 col-12">
                            <div class="form_group">
                               <label class="form_label">{{__('messages.document_create_Document_Stamp')}}</label>
                               <div class="input-group">
                               <input ng-model="obj.stamp" type="number" name="stamp" ng-model="obj.document_stamp"  id="stamp" value="">
                               </div>
                            </div>
                         </div>
                      
                   </div>
                   </div>
                </div>
             </div>
          </div>
          <div class="modal-footer">
             <button class="btn btn-modal-save doc_savebtn" id="saveCustInfo" ng-click="closeStamp()" type="submit">{{__('messages.document_create_Row_Document_Save_Service_Info')}}</button>
          </div>
 
      </div>
    </div>
  </div>
{{-- End Stamp model --}}