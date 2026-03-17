@extends('partials.layouts.master')

@section('title', 'Dashboard | Jeyanthinathar Academy of Marine Studies')
@section('title-sub', 'Dashboard')
@section('pagetitle', 'Online Registered Students')
@section('content')

    <!-- begin::App -->
    <div id="layout-wrapper">

       <div class="container-fluid py-4">

        <div class="card">
            <div class="card-header">
        <div class="d-flex justify-content-between">
            <h4 class="align-content-lg-between">Role : {{ $role->name }}</h4>
            <a href="{{ URL::previous() }}" class="btn btn-primary">Back</a>
        </div>
    </div>

    <div class="card-body">
        <form class="forms-sample" action="{{ route('roles.givePermissionToRole', $role->id) }}" method="POST">
            @csrf
            @method('put')
            {{--  <div class="row">
                <label for="exampleInputUsername1" class="form-label">Permissions</label>
                @foreach ($permissions as $permission)
                <div class="col-lg-3">
                    <div class="mb-3">
                        <input type="checkbox" name="permission[]" value="{{ $permission->name }}" {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                        {{ $permission->name }}

                    </div>
                </div>
                @endforeach
            </div>  --}}
            @if($departments)
            <div class="row">

                    @foreach ($departments as $department)
                    <div class="col-lg-4">
                <div class="accordion" id="accordionExample">
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#{{ removeSpaceAddHyphen($department->name) }}" aria-expanded="true" aria-controls="collapseOne">
                          {{ $department->name }}
                          @php
                          $checkedPrinted = false;
                          @endphp

                          @if($permissions = App\Models\Permission::where('department_id', $department->id)->get())
                              @foreach ($permissions as $permission)

                                          @if(in_array($permission->id, $rolePermissions) && !$checkedPrinted)
                                          <i class="fa fa-check" style="font-size:20px;margin-left:20px;color:green" aria-hidden="true"></i>
                                              @php
                                              $checkedPrinted = true;
                                              @endphp
                                          @endif

                              @endforeach
                          @endif

                        </button>
                      </h2>
                      <div id="{{ removeSpaceAddHyphen($department->name) }}" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="row">
                            @if($permissions = App\Models\Permission::where('department_id', $department->id)->get())
                                @foreach ($permissions as $permission)
                                {{--  <div class="col-lg-3">  --}}
                                    <div class="mb-3">
                                        <input type="checkbox" class="form-check-input" name="permission[]" value="{{ $permission->name }}" {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                                        {{ $permission->name }}
                                    </div>
                                {{--  </div>  --}}
                                @endforeach
                            @endif
                        </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                @endforeach

            </div>

            @endif


            <button type="submit" class="btn btn-primary mt-4">Submit</button>
        </form>



    </div>
        </div>


</div>

        </div>
    </main>

@endsection

@section('js')
    {{--  <script src="assets/libs/apexcharts/apexcharts.min.js"></script>

    <script src="assets/js/dashboard/academy.init.js"></script>

    <!-- App js -->
    <script type="module" src="assets/js/app.js"></script>  --}}

@endsection
