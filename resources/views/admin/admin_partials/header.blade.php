<div class="container-fluid">
          <!--begin::Start Navbar Links-->
          
          <!--end::Start Navbar Links-->
          <!--begin::End Navbar Links-->
          <ul class="navbar-nav ms-auto">
            <!--begin::Navbar Search-->
            <li class="nav-item">
              <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                <i class="bi bi-search"></i>
              </a>
            </li>
            <!--end::Navbar Search-->
            <!--begin::Messages Dropdown Menu-->
            
            <!--end::Messages Dropdown Menu-->
            <!--begin::Notifications Dropdown Menu-->
            
            <!--end::Notifications Dropdown Menu-->
            <!--begin::Fullscreen Toggle-->
           
            <!--end::Fullscreen Toggle-->
            <!--begin::User Menu Dropdown-->
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img
                    src="{{ asset('storage/' . auth()->user()->profile_image) }}" height="30" width="30"
                    class="rounded-circle shadow"
                    alt="User Image"
                  />
                <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <!--begin::User Image-->
                <li class="user-header text-bg-primary">
                  <img
                    src="{{ auth()->user()->profile_image 
                            ? asset('storage/' . auth()->user()->profile_image) 
                            : asset('admin_assets/dist/assets/img/user2-160x160.jpg') }}"
                    class="rounded-circle shadow"
                    alt="User Image"
                  />
                  <p>
                    Admin - Manager
                    <small>{{auth()->user()->name}}</small>
                  </p>
                </li>
                <!--end::User Image-->
                <!--begin::Menu Body-->
                
                <!--end::Menu Body-->
                <!--begin::Menu Footer-->
                <li class="user-footer">
                  <a href="{{ route('profile.edit') }}" class="btn btn-default btn-flat">Profile</a>
                  
                  <form method="POST" class="float-end" action="{{ route('logout') }}">
                    @csrf

                        <x-dropdown-link :href="route('logout')" class="btn btn-default btn-flat float-end"
                                onclick="event.preventDefault();
                                    this.closest('form').submit();">
                                {{ __('Log Out') }}
                        </x-dropdown-link>
                </form>
                  
                </li>
                <a href="#"
   
                <!--end::Menu Footer-->
              </ul>
            </li>
            <!--end::User Menu Dropdown-->
          </ul>
          <!--end::End Navbar Links-->
        </div>