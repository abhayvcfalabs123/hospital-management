@extends("layout.master") @section("title") Patient | Centro Medico Lucano @endsection @section("content") 
<div class="dashaboard-inner">
               <!-- header toolbar start -->
               <div class="header-toolbar d-lg-flex align-items-center">
                  <div class="header-title">
                     <h2 class="title01">New Documenti- {{$documentTypes->name}}</h2>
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
        <span class="text">Generic info</span>
        </div>
    <div class="doc_cards_body">
        <div class="doc_cards_lsts">
            <ul>
                <li>Type: <span id="docTypeId"></span></li>
                <li>Date: <span id="docDateId"></span></li>
            <li>Number: <span id="docNumberId"></span></li>
            <li>Numeration: <span id="docSuffixId"></span></li>
            </ul>
        </div>
        <button type="button" class="action_icons" id="genericInfoButton" data-toggle="modal" data-target="#genericInfoModel">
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
            <span class="text">Customer Details</span>
        </div>
        <div class="doc_cards_body">
           <p id="customerId">select patient </p>
            <button type="button" class="action_icons" data-toggle="modal" data-target="#document_edit_modal">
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
            <span class="text">Row Document</span>
        </div>
        <div class="doc_cards_body">
            <p>You Have insert 14 Product</p>
            <button type="button" class="action_icons" data-toggle="modal" data-target="#document_edit_modal">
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
            <span class="text">Payment</span>
        </div>
        <div class="doc_cards_body">
            <div class="doc_cards_lsts">
                <ul>
                    <li>15.000,00 10/12/2022</li>
                    <li>15.000,00 10/12/2022</li>
                    <li>15.000,00 10/12/2022</li>
                    <li>15.000,00 10/12/2022</li>
                </ul>
            </div>
            <button type="button" class="action_icons" data-toggle="modal" data-target="#document_edit_modal">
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

<div class="col-md-9"></div>
<!-- colm end -->
<!-- colm start -->
<div class="col-lg-4 col-md-6 col-12 doc_cards_col">
    <div class="documents_total_card">
        <div class="doc_cards_body">
            <div class="doc_cards_lsts">
                <ul>
                    <li>Total pension Fund Total</li>
                    <li>Withholding tax Stamp</li>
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
                    <li>Total Without Vat</li>
                    <li>Total With Vat</li>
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
                    <li>Total to Pay</li>
                    <li>Total Paid</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- colm end -->
</div>
</section>
<!-- documents section -->
</div>



<!-- Modal Generic Info Model -->
<div class="modal fade document_edit_modal" id="genericInfoModel" tabindex="-1" role="dialog" aria-labelledby="genericInfoModel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
     <div class="modal-content">
         <div class="modal-body">
            <span class="form_bg_icon">
               <img src="/admin/images/documents/form_bg_icon.svg" alt="bg icon">
            </span>
            <div class="modal-header">
               <h5 class="modal-title" id="document_edit_modal">Document Add edit Model</h5>
               <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
               </button>
            </div>
            <div class="doc_cards_head">
               <span class="icon"><img src="/admin/images/documents/info.svg" alt="icon"></span>
               <span class="text">Generic info</span>
            </div>
            <div class="document_edit_form">
               <div class="row">
                  <div class="col-md-6 col-12">
                     <div class="form_group">
                        <label class="form_label">Document Type*</label>
                        <div class="input_btn_group">
                           <input type="text" name="" readonly id="documentType" value="561">
                          
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6 col-12">
                     <div class="form_group">
                        <label class="form_label">Date*</label>
                        <div class="input_btn_group">
                           <input type="date" name="documentDate" id="documentDate">
                           <span class="button_group">
                              <img src="/admin/images/documents/calendar.svg" alt="calendar">
                           </span>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6 col-12">
                     <div class="form_group">
                        <label class="form_label">Number*</label>
                        <div class="input-group">
                        <input type="number" name="documentNumber"  id="documentNumber" value="">
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6 col-12">
                     <div class="form_group">
                        <label class="form_label">Suffix</label>
                        <div class="input-group">
                        <input type="text" name="documentSuffix"  id="documentSuffix" value="">
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="modal-footer">
            <button class="btn btn-modal-save doc_savebtn" id="saveGenInfo" type="submit">Save Generic Info</button>
         </div>
      
     </div>
   </div>
 </div>





<script>
    $(function () {
        const documentObj = {
            type: '{{$documentTypes->name}}',
            document_type_id: {{ $documentTypes-> id
    }},
        document_create_date: '<?php echo date('d-m-Y') ?>',
        document_number: {{ $documentNumber-> number}},
        document_suffix: '{{$companyData->default_numeration}}'

        };

    applyChanges();

    function applyChanges() {
        $("#docTypeId").html(documentObj.type);
        $("#docDateId").html(documentObj.document_create_date);
        $("#docNumberId").html(documentObj.document_number);
        $("#docSuffixId").html(documentObj.document_suffix);
        
    }

    $("#genericInfoButton").click(function(){
        var parts =documentObj.document_create_date.split('-');
        var mydate = new Date(parts[2], parts[1] - 1, parts[0]); 
        $("#documentType").val(documentObj.type);
        $("#documentDate").val(mydate.toISOString().split('T')[0]);
        $("#documentNumber").val(documentObj.document_number);
        $("#documentSuffix").val(documentObj.document_suffix);
    })

    $("#saveGenInfo").click(function(){
        let obj =  $("#documentDate").val().split('-');
        documentObj.document_create_date =  obj[2] + '-' + obj[1]+'-'+obj[0];
        documentObj.document_number =  $("#documentNumber").val();
        documentObj.document_suffix =  $("#documentSuffix").val();
        applyChanges();
        $('#genericInfoModel').modal('hide');
    });

    })
</script>
@endsection