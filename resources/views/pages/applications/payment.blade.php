@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')

<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0 fw-bold">Payments</h4>
            <p class="text-muted mb-0 small">Student Payments</p>
        </div>
        <a href="" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-semibold"><i class="bi bi-mortarboard text-primary me-2"></i>Application Details</h6>
        </div>

        <div class="card-body">
            <div class="row g-3 " style="justify-content: center">
                    <div class="col-lg-6 ">
                        <table class="table table-bordered table-striped table-danger">
                        <tr>
                            <th>Name</th>
                            <td>{{ $application->first_name }} {{ $application->last_name }}</td>
                        </tr>
                        <tr>
                            <th>E-mail</th>
                            <td>{{ $application->email }}</td>
                        </tr>
                        <tr>
                            <th>Mobile Number</th>
                            <td>{{ $application->phone_number }}</td>
                        </tr>
                        <tr>
                            <th>Applied Course</th>
                            <td>{{ $application->course?->name }}</td>
                        </tr>
                        <tr>
                            <th>Application Fees</th>
                            <td>1000.00</td>
                        </tr>
                        <tr>
                            <th>Initial Fees</th>
                            <td>10000.00</td>
                        </tr>
                        <tr>
                            <th>Total Fees</th>
                            <td>11000.00</td>
                        </tr>
                        <tr>
                            <td colspan="2" class="text-center">
                                <a href="" class="btn btn-success">Goto Payment</a>
                            </td>
                        </tr>
                    </table>
                    </div>

            </div>
        </div>
    </div>

</div>

        </div>
    </main>

@endsection

