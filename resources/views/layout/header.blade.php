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


           <div class="header-right ml-auto">
              <div class="top-area d-flex align-items-center">




                 <div class="user-img">
                    <div class="dropdown">
                       <span class="ic-avatar d-flex align-items-center dropdown-toggle" data-toggle="dropdown">
                          <img src={{ asset("admin/images/icon-user.svg") }} data-bs-toggle="tooltip" data-bs-placement="top" title="Profile" alt="">
                       </span>
                       <div class="dropdown-menu dropdown-menu-right">
                          {{-- <a href="#" class="dropdown-item"><i class="fa fa-user" aria-hidden="true"></i> My
                             Profile</a>
                          <div class="dropdown-divider"></div> --}}



                          <a href="{{ url('admin/logout') }}" class="dropdown-item"><i class="fa fa-sign-in" aria-hidden="true"></i> Log
                             Out</a>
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
