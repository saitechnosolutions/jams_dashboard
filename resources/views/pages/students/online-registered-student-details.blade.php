@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')

    <!-- begin::App -->
    <div id="layout-wrapper">

        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-2">
                    <h6 class="card-header">Online Registration Students</h6>
                    <div class="card-header">
                        <div class="table-responsive">
                            {{ $dataTable->table(['id' => 'default_datatable', 'class' => 'table table-nowrap table-striped table-bordered w-100 dataTable no-footer']) }}
                    </div>
                    </div>
                </div>
            </div>

        </div>

        </div>
    </main>

@endsection

@section('js')
    <script src="assets/libs/apexcharts/apexcharts.min.js"></script>

    <script src="assets/js/dashboard/academy.init.js"></script>

    <!-- App js -->
    <script type="module" src="assets/js/app.js"></script>

    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
@endsection
