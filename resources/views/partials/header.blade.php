<style>
.dropdown {
    position: relative;
    display: inline-block;
}

.dropdown-toggle {
    display: flex;
    align-items: center;
    cursor: pointer;
    background: #fff;
    padding: 8px 12px;
    border-radius: 50px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

.dropdown-toggle img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    margin-right: 10px;
}

.user-info .name {
    font-weight: bold;
    font-size: 14px;
}

.user-info .role {
    font-size: 12px;
    color: #777;
}

/* Dropdown hidden by default */
.dropdown-menu {
    position: absolute;
    top: 110%;
    right: 0;
    width: 200px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);

    display: none;
    z-index: 999;
}

.dropdown-menu a {
    display: block;
    padding: 12px 15px;
    text-decoration: none;
    color: #333;
}

.dropdown-menu a:hover {
    background: #f1f1f1;
}

/* SHOW CLASS */
.dropdown-menu.show {
    display: block;
}

</style>

<!-- Begin Header -->
<header class="app-header" id="appHeader">
    <div class="container-fluid w-100">
        <div class="d-flex align-items-center">
            <div class="me-auto">
                <div class="d-inline-flex align-items-center gap-5">
                    <a href="index" class="fs-18 fw-semibold">
                        <img height="30" class="header-sidebar-logo-default d-none" alt="Logo" src="/assets/images/logo-dark.png">
                        <img height="30" class="header-sidebar-logo-light d-none" alt="Logo" src="/assets/images/logo-light.png">
                        <img height="30" class="header-sidebar-logo-small d-none" alt="Logo" src="/assets/images/logo-md.png">
                        <img height="30" class="header-sidebar-logo-small-light d-none" alt="Logo" src="../assets/images/logo-md-light.png">
                    </a>
                    <button type="button" class="vertical-toggle btn btn-light-light text-muted icon-btn fs-5 rounded-pill" id="toggleSidebar">
                        <i class="bi bi-arrow-bar-left header-icon"></i>
                    </button>
                    <button type="button" class="horizontal-toggle btn btn-light-light text-muted icon-btn fs-5 rounded-pill d-none" id="toggleHorizontal">
                        <i class="ri-menu-2-line header-icon"></i>
                    </button>

                </div>
            </div>
            <div class="flex-shrink-0 d-flex align-items-center gap-1">

                <div style="display:flex; justify-content:flex-end;">

    <div class="dropdown">

        <div class="dropdown-toggle" onclick="toggleDropdown()">
            <img src="https://i.pravatar.cc/100">
            <div class="user-info">
                <div class="name">{{ Auth::user()->name }}</div>
                <div class="role" style="text-transform: capitalize">{{ $roleName }}</div>
            </div>
        </div>

        <div class="dropdown-menu" id="dropdownMenu">
            {{--  <a href="/profile">My Profile</a>  --}}
            {{--  <a href="/contact">Contact Us</a>  --}}
            <a href="/logout">Logout</a>
        </div>

    </div>

</div>

                {{--  <div class="dropdown pe-dropdown-mega d-none d-md-block">
                    <button class="header-profile-btn btn gap-1 text-start" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="header-btn btn position-relative">
                            <img src="/assets/images/avatar/avatar-10.jpg" alt="Avatar Image" class="img-fluid rounded-circle">
                            <span class="position-absolute translate-middle badge border border-light rounded-circle bg-success"><span class="visually-hidden">unread messages</span></span>
                        </span>
                        <div class="d-none d-lg-block pe-2">
                            <span class="d-block mb-0 fs-13 fw-semibold">{{ Auth::user()->name }}</span>
                            <span class="d-block mb-0 fs-12 text-muted">Founder</span>
                        </div>
                    </button>
                    <div class="dropdown-menu dropdown-mega-sm header-dropdown-menu p-3">
                        <div class="border-bottom pb-2 mb-2 d-flex align-items-center gap-2">
                            <img src="/assets/images/avatar/avatar-10.jpg" alt="Avatar Image" class="avatar-md">
                            <div>
                                <a href="javascript:void(0)">
                                    <h6 class="mb-0 lh-base">{{ Auth::user()->name }}</h6>
                                </a>
                                <p class="mb-0 fs-13 text-muted">{{ Auth::user()->email }}</p>
                            </div>
                        </div>


                        <ul class="list-unstyled mb-0">
                            <li><a class="dropdown-item"  href="{{ route('logout') }}"><i class="bi bi-box-arrow-right me-1"></i> Sign Out</a></li>
                        </ul>
                    </div>
                </div>  --}}
            </div>
        </div>
    </div>
</header>
<!-- END Header -->

<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 bg-transparent">
            <div class="d-flex justify-content-between align-items-center bg-body">
                <div class="d-flex align-items-center border-0 px-3">
                    <i class="bi bi-search me-2"></i>
                    <input class="d-flex w-full py-3 bg-transparent border-0 focus-ring" placeholder="Search Here.." autocomplete="off" autocorrect="off" spellcheck="false" aria-autocomplete="list" role="combobox" aria-expanded="true" type="text">
                </div>
                <button type="button" class="btn-close pe-3" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-body mt-4">
                <p class="font-normal mb-2">Searching For...</p>
                <span class="badge bg-light-subtle border text-body">Analytics <i class="ri-close-line"></i></span>
                <span class="badge bg-light-subtle border text-body">Project <i class="ri-close-line"></i></span>
                <span class="badge bg-light-subtle border text-body">Eccomerce <i class="ri-close-line"></i></span>
                <span class="badge bg-light-subtle border text-body">CRM <i class="ri-close-line"></i></span>
                <span class="badge bg-light-subtle border text-body">Logistics <i class="ri-close-line"></i></span>
                <span class="badge bg-light-subtle border text-body">Academy <i class="ri-close-line"></i></span>
            </div>
        </div>
    </div>
</div>
