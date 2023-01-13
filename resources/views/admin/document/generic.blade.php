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
                                            <input type="text" name="" ng-model="genericInfoObj.type" readonly
                                                id="documentType">

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-12">
                                    <div class="form_group">
                                        <label
                                            class="form_label">{{ __('messages.document_create_generic_info_Date') }}*</label>
                                        <div class="input_btn_group">
                                            <input type="date" name="documentDate" ng-model="genericInfoObj.document_create_date"
                                                id="documentDate">

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-12">
                                    <div class="form_group">
                                        <label
                                            class="form_label">{{ __('messages.document_create_generic_info_Number') }}*</label>
                                        <div class="input-group">
                                            <input type="number" name="documentNumber" ng-model="genericInfoObj.document_number"
                                                id="documentNumber" value="">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-12">
                                    <div class="form_group">
                                        <label
                                            class="form_label">{{ __('messages.document_create_generic_info_Suffix') }}</label>
                                        <div class="input-group">
                                            <input type="text" name="documentSuffix" ng-model="genericInfoObj.document_suffix"
                                                id="documentSuffix" value="">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12 col-12">
                                    <div class="form_group">
                                        <label
                                            class="form_label">{{ __('messages.document_create_generic_info_textarea_note') }}</label>
                                        <div class="input-group">
                                            <textarea class="form-control" name="document_note" ng-model="genericInfoObj.document_note"
                                                id="document_note" value=""></textarea>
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