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

            @if($roleName == 'super-admin' || $roleName == 'super admin' || $roleName == 'admin' || $roleName == 'agent')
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




            @can('users.view')
            <li class="pe-slide pe-has-sub">
                <a href="/admin/users" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Users</span>
                </a>
            </li>
            @endcan


            @can('students.view')
             <li class="pe-slide pe-has-sub">
                <a href="/admin/students" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Students</span>
                </a>
            </li>
            @endcan

            @can('agents.view')
            <li class="pe-slide pe-has-sub">
                <a href="/admin/agents" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Agents</span>
                </a>
            </li>
            @endcan

            @can('applications.view')
            <li class="pe-slide pe-has-sub">
                <a href="/application" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Applications</span>
                </a>
            </li>
            @endcan


            @can('paymenthistory.view')
             <li class="pe-slide pe-has-sub">
                <a href="/student-payment-history" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Payment History</span>
                </a>
            </li>

            @endcan

            @if($roleName == 'super-admin' || $roleName == 'super admin')
            <li class="pe-menu-title">
                Website
            </li>
            @endif

            @can('courses.view')
            <li class="pe-slide pe-has-sub">
                <a href="/courses" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Courses</span>
                </a>
            </li>
            @endcan

            @can('news.view')
            <li class="pe-slide pe-has-sub">
                <a href="/news" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">News</span>
                </a>
            </li>
            @endcan

            {{--  <li class="pe-slide pe-has-sub">
                <a href="#" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Blogs</span>
                </a>
            </li>  --}}

            @can('events.view')
            <li class="pe-slide pe-has-sub">
                <a href="/events" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Events</span>
                </a>
            </li>
            @endcan

            @can('gallery.view')
            <li class="pe-slide pe-has-sub">
                <a href="/gallery" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Gallery</span>
                </a>
            </li>
            @endcan

            @can('batches.view')
            <li class="pe-slide pe-has-sub">
                <a href="/batches" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Batches</span>
                </a>
            </li>
            @endcan

            {{--  <li class="pe-slide pe-has-sub">
                <a href="/contact-submission" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Contact Submission</span>
                </a>
            </li>  --}}

            @can('placements.view')
             <li class="pe-slide pe-has-sub">
                <a href="/placement" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Placements</span>
                </a>
            </li>
            @endcan

            @can('staff.view')
              <li class="pe-slide pe-has-sub">
                <a href="/organization-staff" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Staff</span>
                </a>
            </li>
            @endcan

            @can('alumni.view')
            <li class="pe-slide pe-has-sub">
                <a href="/alumni" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Alumni</span>
                </a>
            </li>
            @endcan

            @can('announcements.view')
            <li class="pe-slide pe-has-sub">
                <a href="/announcements" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Announcements</span>
                </a>
            </li>
            @endcan


            @can('recruiters.view')
             <li class="pe-slide pe-has-sub">
                <a href="/recruiters" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Recruiters</span>
                </a>
            </li>
            @endcan

            @can('testimonials.view')
            <li class="pe-slide pe-has-sub">
                <a href="/testimonials" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Testimonials</span>
                </a>
            </li>
            @endcan



            {{--  <li class="pe-slide pe-has-sub">
                <a href="/student-dashboard" class="pe-nav-link" >
                    <i class="bi bi-speedometer2 pe-nav-icon"></i>
                    <span class="pe-nav-content">Student Dashboard</span>
                    <i class="ri-arrow-down-s-line pe-nav-arrow"></i>
                </a>

            </li>  --}}



            @can('student-menu-view.view')


            <li class="pe-menu-title">
                Students
            </li>


            <li class="pe-slide pe-has-sub">
                <a href="/student-courses" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Courses</span>
                </a>
            </li>
            <li class="pe-slide pe-has-sub">
                <a href="/student-payment-history" class="pe-nav-link" >
                    <i class="bi bi-mortarboard pe-nav-icon"></i>
                    <span class="pe-nav-content">Payment History</span>
                </a>
            </li>
            @endcan



        </ul>
    </nav>
</aside>
