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
                        <img src={{ asset('admin/images/admin.svg') }}>
                    </span>
                    {{ Session::get('email') }}
                </a>
            </div>
            @if (Session::get('user_type') ==1)

            <ul class="list-unstyled">
               <li class="nav-section">
                  <span class="nav-section-title">Visite Specialistiche</span>
               </li>
               <li class="{{ request()->routeIs('visit.create') ? 'active' : '' }}">
                  <a href="{{ route('visit.create') }}"><span class="fa_icon"><i class="fa-solid fa-plus-circle"></i>
                     </span>
                     Nuova Visita
                  </a>
               </li>
               <li class="{{ request()->routeIs('visit.index') ? 'active' : '' }}">
                  <a href="{{ route('visit.index') }}"><span class="fa_icon"><i class="fa-solid fa-user-md"></i>
                     </span>
                     Lista Visite
                  </a>
               </li>
               <li class="{{ request()->routeIs('medical_calendar.index') ? 'active' : '' }}">
                  <a href="{{ route('medical_calendar.index') }}"><span class="fa_icon"><i
                           class="fa-solid fa-calendar-alt"></i> </span>
                     Calendario Medico
                  </a>
               </li>
               <li class="nav-section">
                  <span class="nav-section-title">Esami di Laboratorio</span>
               </li>
               <li class="{{ request()->routeIs('exams.create') ? 'active' : '' }}">
                  <a href="{{ route('exams.create') }}"><span class="fa_icon"><i class="fa-solid fa-plus"></i> </span>
                     Nuova Esame
                  </a>
               </li>
               <li class="{{ request()->routeIs('exams.index') ? 'active' : '' }}">
                  <a href="{{ route('exams.index') }}"><span class="fa_icon"><i class="fa-solid fa-flask"></i> </span>
                     Esami
                  </a>
               </li>
               <li class="nav-section">
                  <span class="nav-section-title">Gestione</span>
               </li>
               <li class="{{ request()->routeIs('patient.index') ? 'active' : '' }}">
               <a href="{{ route('patient.index') }}"><span class="fa_icon mr-2"><i class="fas fa-users"></i>
                     </span>
                     Lista Pazienti
                  </a>

               </li>
               <li class="{{ request()->routeIs('doctor') ? 'active' : '' }}">
               <a href="{{ route('doctor') }}"><span class="fa_icon mr-2"><i class="fas fa-user-md"></i>
                     </span>
                     Lista Dottori
                  </a>

               </li>
               
             
               <li class="{{ request()->routeIs('invoices.create') ? 'active' : '' }}">
                  <a href="{{ route('invoices.create') }}"><span class="fa_icon mr-2"><i class="fa-solid fa-plus"></i>
                     </span>
                     Crea Fattura
                  </a>
               </li>
               <li class="{{ request()->routeIs('invoices.index') ? 'active' : '' }}">
                  <a href="{{ route('invoices.index') }}"><span class="fa_icon"><i class="fa-solid fa-file-invoice"></i>
                     </span>
                     Lista Fattura
                  </a>
                
               </li>
               
               <li class="{{ request()->routeIs('DoctorImportPage') ? 'active' : '' }}">
                  <a href="{{ route('DoctorImportPage') }}"><span class="fa_icon"><i class="fa-solid fa-file-invoice"></i>
                     </span>
                     DoctorImport
                  </a>
               </li>
            </ul>
            @else
            <ul class="list-unstyled">
            <li class="nav-section">
                  <span class="nav-section-title">Visite Specialistiche</span>
               </li>
               <li class="{{ request()->routeIs('medical_calendar.index') ? 'active' : '' }}">
                  <a href="{{ route('medical_calendar.index') }}"><span class="fa_icon"><i
                           class="fa-solid fa-calendar-alt"></i> </span>
                     Calendario Medico
                  </a>
               </li> 
               </ul>  

            @endif
        </div>
    </div>
</div>
