<aside class="pe-app-sidebar" id="sidebar">
    <div class="pe-app-sidebar-logo px-6 d-flex align-items-center position-relative">
        <!--begin::Brand Image-->
        <a href="index" class="fs-18 fw-semibold">
            <img height="30" class="pe-app-sidebar-logo-default d-none" alt="Logo" src="assets/images/logo.png">
            <img height="30" class="pe-app-sidebar-logo-light d-none" alt="Logo" src="assets/images/logo.png">
            <img height="30" class="pe-app-sidebar-logo-minimize d-none" alt="Logo" src="assets/images/logo.png">
            <img height="30" class="pe-app-sidebar-logo-minimize-light d-none" alt="Logo" src="assets/images/logo.png">
            <!-- FabKin -->
        </a>
        <!--end::Brand Image-->
    </div>
    <nav class="pe-app-sidebar-menu nav nav-pills" data-simplebar id="sidebar-simplebar">
        <ul class="pe-main-menu list-unstyled">
            <li class="pe-menu-title">
                Main
            </li>
            <li class="pe-slide pe-has-sub">
                <a href="/dashboard" class="pe-nav-link" >
                    <i class="bi bi-speedometer2 pe-nav-icon"></i>
                    <span class="pe-nav-content">Dashboards</span>
                    <i class="ri-arrow-down-s-line pe-nav-arrow"></i>
                </a>

            </li>
            <li class="pe-menu-title">
                Students
            </li>


            <li class="pe-slide pe-has-sub">
                <a href="#collapseAcademy" class="pe-nav-link" data-bs-toggle="collapse" aria-expanded="false" aria-controls="collapseAcademy">
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Students</span>
                    <i class="ri-arrow-down-s-line pe-nav-arrow"></i>
                </a>
                <ul class="pe-slide-menu collapse" id="collapseAcademy">
                   <a href="/online-registered-students" class="pe-nav-link"  aria-expanded="false" aria-controls="collapseCourses">
                            <span class="pe-nav-sub-content">Online Registration</span>

                        </a>
                </ul>
            </li>





        </ul>
    </nav>
</aside>
