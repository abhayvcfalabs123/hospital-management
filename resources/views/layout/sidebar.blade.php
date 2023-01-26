<?php
  $admin = Auth::user();
  $companyData = DB::table('companies')->select('last_type_of_document_loaded_id')->where('id', $admin->last_selected_company)->first();
?>

<div class="app-sidebar sidebar-left" style="line-height: 0px !important">
    <div class="closeIcn">
       <div class="mob-select-area d-block align-items-center">
          <select class="form-control">
             <option selected="">Lorem ipsum docet lorem</option>
             <option value="1">Lorem ipsum docet lorem-01</option>
             <option value="2">Lorem ipsum docet lorem-02</option>
             <option value="3">Lorem ipsum docet lorem-03</option>
          </select>
       </div>
       <span></span>
    </div>

    <div class="sidebar-inner">
       <div class="sidebar-list-item">
          <div class="sidebar-mobile-item d-md-none">
             <div class="top-area d-flex align-items-center justify-content-between">
                <div class="user-comment">
                   <span class="usrauth">
                      <img src={{asset ("admin/images/icon-comment-blue.svg") }} alt="">
                   </span>
                </div>

                <div class="bell">
                   <div class="dropdown">
                      <span class="ic-notification" data-toggle="dropdown">
                         <img src={{ asset("admin/images/icon-bell-blue.svg") }} alt="">
                         <span class="ic-budght">3</span>
                      </span>
                      <div class="dropdown-menu dropdown-menu-right">
                         <ul>
                            <li class="dropdown-item d-flex align-items-center">
                               <span class="ic-text">
                                  <a href="">Aayat Ridley commented on your post</a>
                                  <a href="">"Some freestyle fun..".</a>
                                  <small class="ic-clock">4 mins ago</small>
                               </span>
                            </li>
                            <li class="dropdown-item d-flex align-items-center">
                               <span class="ic-text">
                                  <a href="">Aayat Ridley liked on your post</a>
                                  <a href="">"Yahoo! 😆..".</a>
                                  <small class="ic-clock">10 mins ago</small>
                               </span>
                            </li>
                            <li class="dropdown-item d-flex align-items-center">
                               <span class="ic-text">
                                  <a href="">Aayat Ridley commented on your post</a>
                                  <a href="">"Some freestyle fun..".</a>
                                  <small class="ic-clock">4 mins ago</small>
                               </span>
                            </li>
                            <li class="dropdown-item d-flex align-items-center">
                               <span class="ic-text">
                                  <a href="">Aayat Ridley commented on your post</a>
                                  <a href="">"Some freestyle fun..".</a>
                                  <small class="ic-clock">4 mins ago</small>
                               </span>
                            </li>
                            <li class="dropdown-item d-flex align-items-center">
                               <span class="ic-text">
                                  <a href="">Aayat Ridley liked on your post</a>
                                  <a href="">"Yahoo! 😆..".</a>
                                  <small class="ic-clock">10 mins ago</small>
                               </span>
                            </li>
                         </ul>
                         <div class="ic-view-more col text-center">
                            <a href="">See all recent notifications</a>
                         </div>
                      </div>
                   </div>
                </div>

                <div class="user-img">
                   <div class="dropdown">
                      <span class="ic-avatar d-flex align-items-center dropdown-toggle" data-toggle="dropdown">
                         <img src={{ asset("admin/images/icon-user.svg") }} alt="">
                      </span>
                      <div class="dropdown-menu dropdown-menu-right">
                         <a href="#" class="dropdown-item"><i class="fa fa-user" aria-hidden="true"></i> My
                            Profile</a>
                         <div class="dropdown-divider"></div>
                         <a href="#" class="dropdown-item"><i class="fa fa-user" aria-hidden="true"></i> Account
                            Setting</a>
                         <div class="dropdown-divider"></div>
                         <a href="#" class="dropdown-item"><i class="fa fa-shopping-cart"
                               aria-hidden="true"></i>
                            Order History</a>
                         <div class="dropdown-divider"></div>
                         <a href="#" class="dropdown-item"><i class="fa fa-sign-in" aria-hidden="true"></i> Log
                            Out</a>
                      </div>
                   </div>
                </div>
             </div>
          </div>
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
             <li>
                <a href="{{route('admin.dashboard')}}"><span class="fa_icon"><i class="fa-solid fa-house-user"></i> </span>
                  {{ __('messages.dashboard') }}
                </a>
             </li>
             {{-- <li>
               <a href="{{ route('specialist_index')}}"><span class="fa_icon"><i class="fa-solid fa-user-doctor"></i> </span>
                 Specialization
               </a>
            </li> --}}
             <li>
                <a href="{{route('patient')}}"><span class="fa_icon"><i class="fa-sharp fa-solid fa-user-nurse"></i></span>
                  {{ __('messages.patient_information') }}
                </a>
                </li>
             {{-- <li>
                <a href="{{route('doctor')}}"><span class="fa_icon"><i class="fa-solid fa-user-doctor"></i></span>
                  {{ __('messages.doctor_info') }}
                </a>
             </li> --}}

             {{-- <li>
                <a href="{{route('sub-specialist')}}"><span class="fa_icon"><i class="fa-solid fa-syringe"></i></span>
                  {{ __('messages.specialization') }}
                </a>
             </li> --}}
             <li>
                <a href="{{route('document',[$companyData->last_type_of_document_loaded_id,date('m'),date('Y'),1])}}"><span class="fa_icon"><i class="fa-sharp fa-solid fa-file-invoice"></i></span>
                  {{ __('messages.document') }}
                {{-- <a href="{{route('document',[1,1,2022,1])}}"><span class="fa_icon"><i class="fa-sharp fa-solid fa-file-invoice"></i></span>
                    {{ __('messages.document') }} --}}
                </a>
            </li>

            <li>
                <a href="{{route('payment',[$companyData->last_type_of_document_loaded_id,date('m'),date('Y'),date('d')])}}"><span class="fa_icon"><i class="fa-solid fa-hospital-user"></i> </span>
                  {{ __('messages.payment') }}
                </a>
             </li>
           <!-- <li>
                <a href="{{route('customer_detail',[$companyData->last_type_of_document_loaded_id,date('m'),date('Y')])}}"><span class="fa_icon"><i class="fa-solid fa-hospital-user"></i></span>
                  Customer detail
                </a>
             </li> -->
             {{--  <li>
                <a href=""><span><img src={{ asset("admin/images/ic-menu-9.svg") }}> </span>
                   Aliquote
                </a>
             </li>
             <li>
                <a href=""><span><img src={{asset ("admin/images/ic-menu-10.svg") }}> </span>
                   Conti e Risorse
                </a>
             </li>
             <li>
                <a href=""><span><img src={{ asset("admin/images/ic-menu-11.svg") }}> </span>
                   Tipi di pagamento
                </a>
             </li>
             <li>
                <a href=""><span><img src={{ asset("admin/images/ic-menu-12.svg") }}> </span>
                   Gestione categorie spese
                </a>
             </li>
             <li>
                <a href=""><span><img src={{ asset("admin/images/ic-menu-13.svg") }}> </span>
                   Scadenzario
                </a>
             </li>
             <li>
                <a href=""><span><img src={{ asset("admin/images/ic-menu-14.svg") }}> </span>
                   Fascicoli e pratiche
                </a>
             </li>
             <li>
                <a href=""><span><img src={{ asset("admin/images/ic-menu-15.svg") }}> </span>
                   Ordini e commesse
                </a>
             </li>
             <li>
                <a href=""><span><img src={{asset ("admin/images/ic-menu-16.svg") }}> </span>
                   Webmail
                </a>
             </li> --}}
          </ul>
       </div>
    </div>
 </div>
