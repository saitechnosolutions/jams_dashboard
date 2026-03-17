<!-- Modal -->
<div class="modal fade" id="createRolesModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">


    <div class="modal-content">
        <form id="roleCreate" action="{{ route('roles.store') }}" data-datatable-id="role-table">
            @csrf
      <div class="modal-header">
        <h6 class="modal-title" id="exampleModalLabel">Create Role</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 mb-4">
                    <x-text-box
                        label="Name"
                        name="name"
                    />
                </div>

            </div>
        </div>



      </div>
      <div class="modal-footer">
        {!! SubmitButton("Submit", "fa fa-save", "btn btn-lilac-600", ["id" => "save-btn"]) !!}
      </div>
    </div>
</form>
  </div>
</div>
