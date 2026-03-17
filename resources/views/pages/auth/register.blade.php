@extends('partials.layouts.master_auth')

@section('title', 'Sign Up | Jeyanthinathar Academy of Marine Studies
 ')

@section('content')

    <!-- START -->
    <div>
        <img src="assets/images/auth/login_bg.jpg" alt="Auth Background"
            class="auth-bg light w-full h-full opacity-60 position-absolute top-0">
        <img src="assets/images/auth/auth_bg_dark.jpg" alt="Auth Background" class="auth-bg d-none dark">
        <div class="container">
            <div class="row justify-content-center align-items-center min-vh-100 py-10">
                <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                    <div class="card mx-xxl-8">
                        <div class="card-body py-12 px-8">
                            <img src="assets/images/logo.png" alt="Logo Dark" height="70"
                                class="mb-4 mx-auto d-block">
                            {{--  <h6 class="mb-3 mb-8 fw-medium text-center">Register to Unlock Your Benefits</h6>  --}}
                            @if (session('errors'))

        @endif

        @foreach ($errors->all() as $error)

        <div class="alert alert-danger  fade show" role="alert">
                    {{ $error }}
                </div>
@endforeach

                            <form action="{{ route('user-register') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row g-4">
                                    <div class="col-12">
                                        <label for="username" class="form-label">Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="name" id="name"
                                            placeholder="Enter your username" required>
                                    </div>
                                    <div class="col-12">
                                        <label for="username" class="form-label">E-mail <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="email" id="email"
                                            placeholder="Enter your username" required>
                                    </div>
                                    <div class="col-12">
                                        <label for="username" class="form-label">Mobile Number <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="mobile_number" id="mobile_number"
                                            placeholder="Enter your Mobile number" required>
                                    </div>
                                    <div class="col-12">
                                        <label for="password" class="form-label">Date Of Birth <span
                                                class="text-danger">*</span></label>
                                        <input type="date" class="form-control" name="date_of_birth" id="date_of_birth" required>
                                    </div>

                                    <div class="col-12 mt-8">
                                        <button type="submit" class="btn btn-primary w-full mb-4">Sign Up<i
                                                class="bi bi-box-arrow-in-right ms-1 fs-16"></i></button>

                                    </div>
                                </div>

                                </p>
                            </form>
                            <div class="text-center">
                                <a href="/login">Already have an account</a>
                            </div>
                        </div>
                    </div>
                    <p class="position-relative text-center fs-12 mb-0">© 2025 Jams. Crafted with by Sai Techno Solutions</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
@endsection
