<div class="column-3" id="docSidebar" style="height: 100%;">
    <div class="card-document">
       <div class="block-header">
          <h3 class="px-0"> {{__('messages.document_render_Fattura')}} 19/10/2022- 17/</h3>
          <p>
             <a>{{__('messages.document_render_RIFUGIO_S_R_L')}}</a>
          </p>
       </div>
       <div class="sec-service-cost">
          <div class="service-cost-inner">
             <div class="card-payment block-simple">
                <div class="block-title-header">
                   <div class="d-flex align-items-center">
                      <div class="block-title">{{__('messages.document_Pagamenti')}}</div>
                      <!-- <div class="ml-auto custom_color">
                         <button class="btn-register-payment" style="border: 0px;">
                             <img src="/admin/images/ic-register-payment.svg" alt=""> Registra pagamento
                         </button>
                         </div> -->
                   </div>
                </div>
                <div class="body-item">
                   <div class="table-responsive">
                      <div class="col-12">
                            <div class="row">
                               </div></div><table class="table table-small-main table-bordered payment-table-small">
                         </table><table class="table table-bordered text-center">
                                  <thead>
                                     <tr>
                                        <th>{{__('messages.document_table_Data')}}</th>
                                        <th>{{__('messages.document_Modalità')}}</th>
                                        <th style="text-align: right;">{{__('messages.document_Importo')}}</th>
                                        <th style="width: 83px;">&nbsp;</th>
                                     </tr>
                                  </thead>
                                  <tbody id="table_data">
                                     <tr><td colspan="7" class="empty-list">{{__('messages.document_Non_ci_sono_pagamenti')}}..</td>
                                  </tr></tbody>
                               </table>
                            </div>
                         </div>

                   </div>
                </div>
                <div class="footer-item">
                   <div class="button-group-top">
                      <div class="button-group-row d-flex align-items-center">
                         <!-- <div class="button-box custom_color">
                            <a class="btn-duplicate">
                                <img src="/admin/images/ic-duplicate.svg" alt=""> Duplica </a>
                            </div>
                            <div class="button-box custom_color">
                            <a class="btn-print">
                                <img src="/admin/images/ic-print.svg" alt=""> Stampa </a>
                            </div> -->
                         <div class="button-box custom_color">
                            <a class="btn-modify">
                            <img src="/admin/images/ic-modify.svg" alt="">{{__('messages.document_Modifica')}} </a>
                         </div>
                         <div class="btn-box-middle">
                            <a class="btn-remove custom_pointer" style="color: #e84655;">
                            <img src="/admin/images/ic-remove.svg" alt="">{{__('messages.document_Elimina')}}</a>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
          </div>
       </div>
