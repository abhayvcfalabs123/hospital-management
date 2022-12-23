<header class="dashboard-header">
    <div class="container-header">
        <div class="header-inner d-flex align-items-center">
        <div class="logo">
            <a href=""><img class="header_logo" width="200" src={{asset("admin/images/main_logo.png")}}  alt=""></a>
        </div>
        <div class="mobile-nav">
            <img src={{asset("admin/images/icon-toggle.svg") }} alt="">
        </div>
        <div class="navbar-full d-flex align-items-center">
            <div class="select-area">
                <form class="d-sms-inline-block">
                    <div class="form-group m-0">
                    <select class="form-control">
                        <option selected>Lorem ipsum docet lorem</option>
                        <option value="1">Lorem ipsum docet lorem-01</option>
                        <option value="2">Lorem ipsum docet lorem-02</option>
                        <option value="3">Lorem ipsum docet lorem-03</option>
                    </select>
                    </div>
                </form>
            </div>

           <div class="header-right ml-auto">
              <div class="top-area d-flex align-items-center">
                 <div class="user-comment">
                    <span class="usrauth">
                       <img src={{ asset("admin/images/icon-comment.svg") }} alt="">
                    </span>
                 </div>

                 <div class="bell">
                    <div class="dropdown">
                       <span class="ic-notification" data-toggle="dropdown">
                          <img src={{asset("admin/images/icon-bell.svg") }} alt="">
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
                          <img src={{ asset("images/icon-user.svg") }} alt="">
                       </span>
                       <div class="dropdown-menu dropdown-menu-right">
                          <a href="#" class="dropdown-item"><i class="fa fa-user" aria-hidden="true"></i> My
                             Profile</a>
                          <div class="dropdown-divider"></div>
                          <a href="#" class="dropdown-item"><i class="fa fa-user" aria-hidden="true"></i> Account
                             Setting</a>
                          <div class="dropdown-divider"></div>
                          <a href="#" class="dropdown-item"><i class="fa fa-shopping-cart" aria-hidden="true"></i>
                             Order History</a>
                          <div class="dropdown-divider"></div>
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
