
<style>
    .pt span.select2-container,.select2-container--default .select2-selection--single{
        width:155px !important;
    }
    .select2-results__options
    {
        overflow-x: hidden!important;
    }
</style>

<div class="modal fade document_edit_modal pt" id="productModel"  role="dialog" aria-labelledby="productModel" aria-hidden="true">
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


                  <div class="col-lg-12">
                    <table class="table table-response table-bordered">
                        <thead>
                            <tr>
                                <th style="width:20%">{{__('messages.document_create_Row_Document_Service_Name')}}</th>
                                <th style="width:20%">{{__('messages.document_create_Row_Document_Doctor_Name')}}</th>
                                <th>{{__('messages.document_create_Row_Document_Price')}}</th>
                                <th>{{__('messages.document_create_Row_Document_Vat')}}</th>
                                <th>{{__('messages.document_create_Row_Document_Total')}} </th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="p in productArray" >
                                <td>

                                    <select select2="" ng-model="p.service_id">
                                        <option  ng-value="0">{{__('messages.document_create_Row_Document_Select_Services')}}</option>
<option ng-repeat="option in services" ng-value="option.id" >@{{option.name}}</option>
                                    </select>
                                </td>

                                <td>
                                    <select select2="" ng-change="changeDoctor(p)" ng-model="p.doctor_id" id="doccCustId">
                                        <option ng-value='0'>{{__('messages.document_create_Row_Document_Select_doctor')}} </option>
                                        <option ng-repeat="option in getAllServices(p.service_id)" ng-value="option.id">@{{option.first_name}} @{{option.last_name}}</option>
                                        </select>
                                </td>
                                <td>

                                <input type="number" ng-change="changeVat(p.vat,p)" ng-model="p.amount">
                                </td>

                                <td>
                                <select ng-change="changeVat(p.vat,p)" ng-model="p.vat">
                                    <option ng-value="0">{{__('messages.document_create_Row_Document_Select_vat')}}</option>
<option ng-repeat="option in vats" ng-value="option.id" >@{{option.name}}</option>
                                </select>
                                </td>
                                <td>

                                <input ng-model="p.total_with_vat">
                                </td>
                                <td style="vertical-align: middle;">
                                    <a href="javascript:void(0)"  ng-click="removeIndex($index)" ng-if="$index > 0">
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
