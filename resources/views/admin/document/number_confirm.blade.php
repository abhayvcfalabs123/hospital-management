<style>
  .confirmPopup .modal-open .modal {
	 overflow-x: hidden;
	 overflow-y: auto;
}
 .confirmPopup .alert-modal {
	 z-index: 2000 !important;
}
 .confirmPopup .d-block {
	 display: block !important;
}
 .confirmPopup .modal {
	 position: fixed;
	 top: 0;
	 left: 0;
	 z-index: 1050;
	 display: none;
	 width: 100%;
	 height: 100%;
	 overflow: hidden;
	 outline: 0;
}
 .confirmPopup .confirmatin-modal .modal-dialog {
	 max-width: 500px;
}
 .confirmPopup .modal.show .modal-dialog {
	 transform: none;
}
 .confirmPopup .modal-dialog {
	 position: relative;
	 width: auto;
	 margin: 0.5rem;
	 pointer-events: none;
}
 .confirmPopup .confirmatin-modal .modal-content {
	 border: 1px solid #ccc;
	 border-radius: 20px;
	 min-height: 300px;
}
 .confirmPopup .confirmatin-modal .modal-content {
	 background-image: url(/admin/images/delete.svg) !important;
	 background-position: left bottom -5px;
	 background-repeat: no-repeat;
	 position: relative;
	 background-size: 280px;
}
 .confirmPopup .modal-content {
	 display: flex;
	 -ms-flex-direction: column;
	 -webkit-box-orient: vertical;
	 -webkit-box-direction: normal;
	 flex-direction: column;
	 width: 100%;
	 pointer-events: auto;
	 background-color: #fff;
	 background-clip: padding-box;
	 outline: 0;
}
 .confirmPopup .confirmatin-modal .modal-header {
	 background: transparent;
	 border: none;
	 text-align: center;
	 justify-content: center;
}
 .confirmPopup .modal-header {
	 padding: 0.6rem 1rem;
}
 .confirmPopup .modal-header {
	 display: flex;
	 -ms-flex-align: start;
	 -webkit-box-align: start;
	 align-items: flex-start;
	 -webkit-box-pack: justify;
	 border-top-left-radius: 0.3rem;
	 border-top-right-radius: 0.3rem;
}
 .confirmPopup .confirmatin-modal .modal-header .modal-title {
	 text-transform: uppercase;
	 font-size: 20px;
}
 .confirmPopup .modal-title {
	 margin-bottom: 0;
	 line-height: 1.5;
}
 .confirmPopup .confirmatin-modal .modal-header {
	 text-align: center;
}
 .confirmPopup .dlt_popup {
	 position: absolute;
	 left: 33%;
}
 .confirmPopup .confirmatin-modal .modal-body {
	 padding: 30px 50px 10px;
}
 .confirmPopup .modal-body {
	 position: relative;
	 -webkit-box-flex: 1;
	 flex: 1 1 auto;
}
 .confirmPopup .confirmatin-modal .modal-content .modal-body p {
	 margin-bottom: 15px;
	 text-transform: uppercase;
}
 .confirmPopup p {
	 margin-top: 0;
}
 .confirmPopup .confirmatin-modal .modal-footer {
	 padding: 0;
	 border: none;
	 justify-content: center;
}
 .confirmPopup .modal-footer {
	 display: flex;
	 -webkit-box-align: center;
	 align-items: center;
	 -ms-flex-pack: end;
	 -webkit-box-pack: end;
	 border-bottom-right-radius: 0.3rem;
	 border-bottom-left-radius: 0.3rem;
}
 .confirmPopup .confirmatin-modal .modal-footer.cust .modal-footer-lead .btn {
	 margin: 0 10px;
	 min-width: 115px;
	 text-transform: uppercase;
}
 .confirmPopup .btn.btn-light-green {
	 background-image: linear-gradient(to right, #27bd69, #27c4aa);
	 font-size: 13px;
	 font-weight: 600;
	 color: #fff;
	 padding: 8px 20px;
}
 .confirmPopup button, .confirmPopup select {
	 outline: none !important;
}
 .confirmPopup #delete_confirm {
	 top: 12% !important;
}
 .confirmPopup button, .confirmPopup input {
	 overflow: visible;
}
 .confirmPopup .confirmatin-modal .modal-footer.cust .modal-footer-lead .btn {
	 margin: 0 10px;
	 min-width: 115px;
	 text-transform: uppercase;
}
 .confirmPopup .btn.btn-dark-blue {
	 background-image: linear-gradient(to right, #0d4257, #0d4257);
	 font-size: 13px;
	 font-weight: 600;
	 color: #fff;
	 padding: 8px 20px;
}
.confirmPopup .center-modal {
    position: fixed !important;
    top: 50%;
    transform: translateY(-50%);
    display:none;
}

</style>

<div class="confirmPopup">
   <div  id="confirmationModalId" role="dialog" tabindex="-1" aria-modal="true" class="alert-modal app-session-modal-window confirmatin-modal custom-modal custom-modal-button  center-modal dlt_popup">
      <div role="document" class="modal-dialog modal-dialog-centered modal-sm">
         <div class="modal-content">
            <div class="content-first confirmatin-modal confirmation_modal ng-star-inserted">
               <div class="content-second ng-star-inserted">
                  <div class="modal-header">
                     <h4 id="exampleModalLongTitle" class="modal-title">{{__('messages.document_create_confirm')}}</h4>
                  </div>
                  <div class="modal-body">
                     <p>{{__('messages.document_create_confirm_message')}}</p>
                  </div>
                  <div class="modal-footer cust">
                     <div class="modal-footer-lead">
                        <button class="btn btn-light-green delete_ok" ng-click="submitWithNewCode()">{{__('messages.document_create_confirm_yes')}}</button>
                        <button class="btn btn-dark-blue no_cancel" ng-click="submitWithOldCode()">{{__('messages.document_create_confirm_no')}}</button>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>


