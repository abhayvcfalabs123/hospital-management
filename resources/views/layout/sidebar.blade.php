<?php
  $admin = Auth::user();
  $companyData = DB::table('companies')->select('last_type_of_document_loaded_id')->where('id', $admin->last_selected_company)->first();
?>

<div class="app-sidebar sidebar-left" style="line-height: 0px !important">
    <div class="closeIcn">
       <span></span>
    </div>

    <div class="sidebar-inner">
       <div class="sidebar-list-item">

          <div class="account-user-avatar">
             <a href="">
                <span>
                   <img src={{asset("admin/images/ic-menu-1.svg") }}>
                </span>
                {{Session::get('email')}}
             </a>
          </div>
          <ul class="list-unstyled">
             {{-- <li>
                <a href=""><span><img src={{asset ("admin/images/ic-menu-2.svg") }}> </span>
                   <span>Pagamenti</span>
                </a>
             </li> --}}
             {{-- <li>
                <a href="{{route('admin.dashboard')}}"><span class="fa_icon"><i class="fa-solid fa-house-user"></i> </span>
                  {{ __('messages.dashboard') }}
                </a>
             </li> --}}
             {{-- <li>
               <a href="{{ route('specialist_index')}}"><span class="fa_icon"><i class="fa-solid fa-user-doctor"></i> </span>
                 Specialization
               </a>
            </li> --}}
             {{-- <li>
                <a href="{{route('patient')}}"><span class="fa_icon"><i class="fa-sharp fa-solid fa-user-nurse"></i></span>
                  {{ __('messages.patient_information') }}
                </a>
                </li> --}}

             {{-- <li>
                <a href="{{route('document',[$companyData->last_type_of_document_loaded_id,date('m'),date('Y'),1])}}"><span class="fa_icon"><i class="fa-sharp fa-solid fa-file-invoice"></i></span>
                  {{ __('messages.document') }}
                </a>
            </li> --}}

            {{-- <li>
                <a href="{{route('payment',[$companyData->last_type_of_document_loaded_id,date('m'),date('Y'),date('d')])}}"><span class="fa_icon"><i class="fa-solid fa-hospital-user"></i> </span>
                  {{ __('messages.payment') }}
                </a>
             </li> --}}


            {{-- <li>
                <a href="{{route('paymentbyserv',[$companyData->last_type_of_document_loaded_id,date('m'),date('Y'),date('d')])}}"><span class="fa_icon"><i class="fa-solid fa-hospital-user"></i> </span>
                  Servizi erogati
                </a>
             </li> --}}
              <li>
                <a href="{{route('visit.create')}}"><span class="fa_icon"><i class="fa-solid fa-plus-circle"></i> </span>
                  Nuova Visita
                </a>
             </li>
              <li>
                <a href="{{route('visit.index')}}"><span class="fa_icon"><i class="fa-solid fa-user-md"></i> </span>
                   Lista Visite
                </a>
             </li>
             <li>
                <a href="{{route('medical_calendar.index')}}"><span class="fa_icon"><i class="fa-solid fa-calendar-alt"></i> </span>
                  Calendario Medico
                </a>
             </li>
             <li>
                <a href="{{route('exams.create')}}"><span class="fa_icon"><i class="fa-solid fa-plus"></i> </span>
                  Nuovo Esame
                </a>
             </li>
              <li>
                <a href="{{route('exams.index')}}"><span class="fa_icon"><i class="fa-solid fa-flask"></i> </span>
                  Esami
                </a>
             </li>
             
             <li>
                <a href="{{route('invoices.create')}}"><span class="fa_icon"><i class="fa-solid fa-plus"></i> </span>
                  Nuovo Invoice
                </a>
             </li>
             <li>
                <a href="{{route('invoices.index')}}"><span class="fa_icon"><i class="fa-solid fa-plus"></i> </span>
                  Lista Invoice
                </a>
             </li>
          
             



             <!-- <li>
                <a href="{{route('ts-list',[date('m'),date('Y'),1])}}"><span class="fa_icon"><i class="fa-sharp fa-solid fa-tachometer"></i></span>
                  {{ __('messages.manage_ts_status_link') }}
                </a>
                </li>

             <li> -->



          </ul>
       </div>
    </div>
 </div>
