<aside class="pe-app-sidebar" id="sidebar">
    <div class="pe-app-sidebar-logo px-6 d-flex align-items-center position-relative">
        <!--begin::Brand Image-->
        <a href="index" class="fs-18 fw-semibold">
            <img height="30" class="pe-app-sidebar-logo-default d-none" alt="Logo" src="/assets/images/logo.png">
            <img height="30" class="pe-app-sidebar-logo-light d-none" alt="Logo" src="/assets/images/logo.png">
            <img height="30" class="pe-app-sidebar-logo-minimize d-none" alt="Logo" src="/assets/images/logo.png">
            <img height="30" class="pe-app-sidebar-logo-minimize-light d-none" alt="Logo" src="/assets/images/logo.png">
            <!-- FabKin -->
        </a>
        <!--end::Brand Image-->
    </div>
    <nav class="pe-app-sidebar-menu nav nav-pills" data-simplebar id="sidebar-simplebar">
        <ul class="pe-main-menu list-unstyled">
            <li class="pe-menu-title">
                Main
            </li>

            @if($roleName == 'super-admin' || $roleName == 'super admin' || $roleName == 'admin')
                <li class="pe-slide pe-has-sub">
                    <a href="/admin/admin-dashboard" class="pe-nav-link" >
                        <i class="bi bi-speedometer2 pe-nav-icon"></i>
                        <span class="pe-nav-content">Dashboard</span>
                        <i class="ri-arrow-down-s-line pe-nav-arrow"></i>
                    </a>
                </li>
                @else
                <li class="pe-slide pe-has-sub">
                    <a href="/student/student-dashboard" class="pe-nav-link" >
                        <i class="bi bi-speedometer2 pe-nav-icon"></i>
                        <span class="pe-nav-content">Dashboard</span>
                        <i class="ri-arrow-down-s-line pe-nav-arrow"></i>
                    </a>
                </li>
            @endif

             @if($roleName == 'super-admin' || $roleName == 'super admin' || $roleName == 'admin')
             <li class="pe-slide pe-has-sub">
                <a href="#collapseUsers" class="pe-nav-link" data-bs-toggle="collapse" aria-expanded="false" aria-controls="collapseUsers">
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">User</span>
                    <i class="ri-arrow-down-s-line pe-nav-arrow"></i>
                </a>
                <ul class="pe-slide-menu collapse" id="collapseUsers">
                   <li>
                    <a href="/admin/users" class="pe-nav-link"  >
                            <span class="pe-nav-sub-content">Users</span>

                        </a>
                    </li>
                    <li>
                    <a href="/admin/roles" class="pe-nav-link"  >
                            <span class="pe-nav-sub-content">Roles</span>

                        </a>
                    </li>

                    <li>
                    <a href="/admin/permissions" class="pe-nav-link"  >
                            <span class="pe-nav-sub-content">Permissions</span>
                        </a>
                    </li>

                </ul>
            </li>

            <li class="pe-menu-title">
                Website
            </li>

            <li class="pe-slide pe-has-sub">
                <a href="/courses" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Courses</span>
                </a>
            </li>

            <li class="pe-slide pe-has-sub">
                <a href="/news" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">News</span>
                </a>
            </li>

            {{--  <li class="pe-slide pe-has-sub">
                <a href="#" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Blogs</span>
                </a>
            </li>  --}}

            <li class="pe-slide pe-has-sub">
                <a href="/events" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Events</span>
                </a>
            </li>

            <li class="pe-slide pe-has-sub">
                <a href="/gallery" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Gallery</span>
                </a>
            </li>

             <li class="pe-slide pe-has-sub">
                <a href="#" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Placements</span>
                </a>
            </li>

            <li class="pe-slide pe-has-sub">
                <a href="#" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Alumni</span>
                </a>
            </li>

            <li class="pe-slide pe-has-sub">
                <a href="#" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Announcements</span>
                </a>
            </li>
            @endif

            {{--  <li class="pe-slide pe-has-sub">
                <a href="/student-dashboard" class="pe-nav-link" >
                    <i class="bi bi-speedometer2 pe-nav-icon"></i>
                    <span class="pe-nav-content">Student Dashboard</span>
                    <i class="ri-arrow-down-s-line pe-nav-arrow"></i>
                </a>

            </li>  --}}


             @if($roleName == 'student')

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
                   <li>
                    <a href="/student-courses" class="pe-nav-link"  >
                            <span class="pe-nav-sub-content">Courses</span>

                        </a>
                    </li>
                    <li>
                    <a href="/payment-history" class="pe-nav-link"  >
                            <span class="pe-nav-sub-content">Payment History</span>

                        </a>
                    </li>

                    <li>
                    <a href="/course-material" class="pe-nav-link"  >
                            <span class="pe-nav-sub-content">Course Materials</span>
                        </a>
                    </li>

                </ul>
            </li>

             @endif





        </ul>
    </nav>
</aside>
