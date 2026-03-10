@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard ')
@section('pagetitle', 'Dashboard')
@section('content')

    <!-- begin::App -->
    <div id="layout-wrapper">

        <div class="row">
            <div class="col-xxl col-sm-6">
                <div class="card overflow-hidden">
                    <div class="card-body position-relative z-1">
                        <div class="d-flex gap-2 justify-content-between">
                            <div>
                                <span class="d-block mb-5">Students</span>
                                <h4 class="mb-4 fw-semibold">23.15K</h4>
                                <p class="mb-0 fw-medium">24.24%<i class="bi bi-arrow-up-right text-success ms-1"></i></p>
                                <p class="mb-0 fs-12">Since last week</p>
                            </div>
                            <div
                                class="h-50px w-50px d-flex justify-content-center align-items-center bg-info rounded-pill text-white fs-4">
                                <i class="ri-graduation-cap-line"></i>
                            </div>
                        </div>
                    </div>
                    <img src="assets/images/dashboard/academy-bg1.png" alt="Academy Image"
                        class="position-absolute bottom-0 right  h-100 w-100 object-fit-cover  opacity-5">
                </div>
            </div>
            <div class="col-xxl col-sm-6">
                <div class="card overflow-hidden">
                    <div class="card-body position-relative z-1">
                        <div class="d-flex gap-2 justify-content-between">
                            <div>
                                <span class="d-block mb-5">Teachers</span>
                                <h4 class="mb-4 fw-semibold">2.01K</h4>
                                <p class="mb-0 fw-medium">24.24%<i class="bi bi-arrow-up-right text-success ms-1"></i></p>
                                <p class="mb-0 fs-12">Since last week</p>
                            </div>
                            <div
                                class="h-50px w-50px d-flex justify-content-center align-items-center bg-primary rounded-pill text-white fs-4">
                                <i class="ri-presentation-line"></i>
                            </div>
                        </div>
                    </div>
                    <img src="assets/images/dashboard/academy-bg3.png" alt="Academy Image"
                        class="position-absolute bottom-0 right  h-100 w-100 object-fit-cover  opacity-5">
                </div>
            </div>
            <div class="col-xxl col-sm-6">
                <div class="card overflow-hidden">
                    <div class="card-body position-relative z-1">
                        <div class="d-flex gap-2 justify-content-between">
                            <div>
                                <span class="d-block mb-5">Parents</span>
                                <h4 class="mb-4 fw-semibold">6.21K</h4>
                                <p class="mb-0 fw-medium">24.24%<i class="bi bi-arrow-up-right text-success ms-1"></i></p>
                                <p class="mb-0 fs-12">Since last week</p>
                            </div>
                            <div
                                class="h-50px w-50px d-flex justify-content-center align-items-center bg-secondary rounded-pill text-white fs-4">
                                <i class="ri-group-line"></i>
                            </div>
                        </div>
                    </div>
                    <img src="assets/images/dashboard/academy-bg2.png" alt="Academy Image"
                        class="position-absolute bottom-0 right  h-100 w-100 object-fit-cover  opacity-5">
                </div>
            </div>
            <div class="col-xxl col-sm-6">
                <div class="card overflow-hidden">
                    <div class="card-body position-relative z-1">
                        <div class="d-flex gap-2 justify-content-between">
                            <div>
                                <span class="d-block mb-5">Earnings</span>
                                <h4 class="mb-4 fw-semibold">$59.9K</h4>
                                <p class="mb-0 fw-medium">24.24%<i class="bi bi-arrow-up-right text-success ms-1"></i></p>
                                <p class="mb-0 fs-12">Since last week</p>
                            </div>
                            <div
                                class="h-50px w-50px d-flex justify-content-center align-items-center bg-warning rounded-pill text-white fs-4">
                                <i class="ri-wallet-line"></i>
                            </div>
                        </div>
                    </div>
                    <img src="assets/images/dashboard/academy-bg4.png" alt="Academy Image"
                        class="position-absolute bottom-0 right  h-100 w-100 object-fit-cover  opacity-5">
                </div>
            </div>
            <div class="col-xxl col-sm-6">
                <div class="card overflow-hidden">
                    <div class="card-body">
                        <div class="d-flex gap-2 justify-content-between">
                            <div>
                                <span class="d-block mb-5">Awards</span>
                                <h4 class="mb-4 fw-semibold">132</h4>
                                <p class="mb-0 fw-medium">24.24%<i class="bi bi-arrow-up-right text-success ms-1"></i></p>
                                <p class="mb-0 fs-12">Since last week</p>
                            </div>
                            <div
                                class="h-50px w-50px d-flex justify-content-center align-items-center bg-success rounded-pill text-white fs-4">
                                <i class="ri-award-line"></i>
                            </div>
                        </div>
                    </div>
                    <img src="assets/images/dashboard/academy-bg5.png" alt="Academy Image"
                        class="position-absolute bottom-0 right  h-100 w-100 object-fit-cover  opacity-5">
                </div>
            </div>
        </div>


    </div><!--End container-fluid-->
    </main><!--End app-wrapper-->

@endsection

@section('js')
    <script src="assets/libs/apexcharts/apexcharts.min.js"></script>

    <script src="assets/js/dashboard/academy.init.js"></script>

    <!-- App js -->
    <script type="module" src="assets/js/app.js"></script>
@endsection
