<header class="dashboard-header">
    <div class="container-header">
        <div class="header-inner d-flex align-items-center">
        <div class="logo">
            <a href=""><img class="header_logo" width="200" src={{asset("admin/images/main_logo.png")}}  alt=""></a>
        </div>
        <div class="mobile-nav">
            <img src={{asset("admin/images/icon-toggle.svg") }} data-bs-toggle="tooltip" data-bs-placement="top" title="Sidebar" alt="">
        </div>
        <div class="navbar-full d-flex align-items-center">
         <div class="select-area">
            <form class="d-sms-inline-block">
               <div class="form-group m-0">
                  {{-- <select class="form-control changeLang">
                     <option selected>Language</option>
                     <option value="en" {{ session()->get('locale') == 'en' ? 'selected="selected"' : '' }}>English</option>
                     <option value="itl" {{ session()->get('locale') == 'itl' ? 'selected="selected"' : '' }}>italian</option>
                  </select> --}}
               </div>
            </form>
         </div>

           <div class="header-right ml-auto">
              <div class="top-area d-flex align-items-center">




                 <div class="user-img">
                    <div class="dropdown">
                       <span class="ic-avatar d-flex align-items-center dropdown-toggle" data-toggle="dropdown">
                          <img src={{ asset("admin/images/icon-user.svg") }} data-toggle="tooltip" data-placement="top" title="Profile" alt="">
                       </span>
                       <div class="dropdown-menu dropdown-menu-right">
                          {{-- <a href="#" class="dropdown-item"><i class="fa fa-user" aria-hidden="true"></i> My
                             Profile</a>
                          <div class="dropdown-divider"></div> --}}


                          {{-- <div class="dropdown-divider"></div> --}}


                          <a href="{{route('doctor')}}" class="dropdown-item {{ Request::routeIs('doctor') ? 'active' : '' }}" ><span class="fa_icon"><i class="fa-solid fa-user-doctor"></i></span>
                           {{ __('messages.doctor_info') }}
                         </a>
                         <div class="dropdown-divider"></div>

                        <a href="{{route('sub-specialist')}}" class="dropdown-item {{ Request::routeIs('sub-specialist') ? 'active' : '' }}"><span class="fa_icon"><i class="fa-solid fa-syringe"></i></span>
                           {{ __('messages.specialization') }}
                         </a>
                         <div class="dropdown-divider"></div>

                        <a href="{{route('doctor-service')}}" class="dropdown-item {{ Request::routeIs('doctor-service') ? 'active' : '' }}"><span class="fa_icon"><i class="fa-solid fa-hospital-user"></i> </span>
                           {{ __('messages.doctor_service') }}
                         </a>
                         <div class="dropdown-divider"></div>
                        <a href="{{ url('admin/logout') }}" class="dropdown-item"><i class="fa fa-sign-in" aria-hidden="true"></i> {{ __('messages.log_out') }}
                        </a>
                       </div>
                    </div>
                 </div>
              </div>

           </div>
        </div>
     </div>
  </div>
  <div class="overlay"></div>
</header>
