<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="./index.html" class="brand-link">
            <!--begin::Brand Image-->
            <img
              src="{{asset('admin_assets/dist/assets/img/AdminLTELogo.png')}}"
              alt="AdminLTE Logo"
              class="brand-image opacity-75 shadow"
            />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">AdminPanel</span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->
        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              role="navigation"
              aria-label="Main navigation"
              data-accordion="false"
              id="navigation"
            >
                <li class="nav-item menu-open">
                    <a href="#" class="nav-link active">
                    <i class="nav-icon bi bi-speedometer"></i>
                    <p>
                        Dashboard
                        <i class="nav-arrow bi bi-chevron-right"></i>
                    </p>
                    </a>
                </li>
                <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-box-seam-fill"></i>
                  <p>
                    Department
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{ route('department.create') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Add Department</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ route('department.index') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p> Department List </p>
                    </a>
                  </li>
                  
                </ul>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-box-seam-fill"></i>
                  <p>
                    Doctor 
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{ route('doctor.create') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Add Doctor</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ route('doctor.index') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p> Doctor List </p>
                    </a>
                  </li>
                  
                </ul>
              </li>
               <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-box-seam-fill"></i>
                  <p>
                    patient 
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{ route('patient.create') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p> Add Patient </p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ route('patient.index') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p> Patient List </p>
                    </a>
                  </li>
                  
                </ul>
              </li>
               <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-box-seam-fill"></i>
                  <p>
                    Appointment 
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="#" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p> Add Appointment </p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ route('admin.appointment.list') }}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p> Appointment List </p>
                    </a>
                  </li>
                  
                </ul>
              </li>
            </ul>
            <!--end::Sidebar Menu-->
          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>