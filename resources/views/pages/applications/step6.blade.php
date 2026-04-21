{{-- Step 6: Upload Documents --}}
@php $a = $app ?? null; @endphp

<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-paperclip text-primary me-2"></i>Upload Documents</h6>
        <small class="text-muted">Accepted: JPG, PNG, PDF — Max 2 MB each</small>
    </div>
    <div class="card-body">
        <div class="row g-4">

            @php
                $docs = [
                    ['field'=>'doc_passport_photo',        'label'=>'Passport Size Photo',         'accept'=>'image/*',    'required'=>true,  'icon'=>'bi-person-badge'],
                    ['field'=>'doc_passport',        'label'=>'Passport',         'accept'=>'.jpg,.jpeg,.png,.pdf',    'required'=>false,  'icon'=>'bi-person-badge'],
                    ['field'=>'doc_signature',        'label'=>'Signature',         'accept'=>'.jpg,.jpeg,.png,.pdf',    'required'=>true,  'icon'=>'bi-person-badge'],
                    ['field'=>'doc_imect_rank_card',        'label'=>'IMU CET Rank Card',         'accept'=>'.jpg,.jpeg,.png,.pdf',    'required'=>false,  'icon'=>'bi-person-badge'],
                    ['field'=>'doc_tenth_marksheet',        'label'=>'10th Mark Sheet',              'accept'=>'.jpg,.jpeg,.png,.pdf', 'required'=>true,  'icon'=>'bi-file-earmark-text'],
                    ['field'=>'doc_twelfth_marksheet',      'label'=>'12th Mark Sheet',              'accept'=>'.jpg,.jpeg,.png,.pdf', 'required'=>false, 'icon'=>'bi-file-earmark-text'],
                    ['field'=>'doc_degree_certificate',     'label'=>'Diploma Overall Mark Sheet and Certificate','accept'=>'.jpg,.jpeg,.png,.pdf', 'required'=>false, 'icon'=>'bi-award'],
                    ['field'=>'doc_degree_overall_marksheet_and_certificate',     'label'=>'Degree Overall Mark Sheet and Certificate','accept'=>'.jpg,.jpeg,.png,.pdf', 'required'=>false, 'icon'=>'bi-award'],
                    ['field'=>'doc_iti_overall_marksheet_and_certificate',     'label'=>'ITI Overall Mark Sheet and Certificate','accept'=>'.jpg,.jpeg,.png,.pdf', 'required'=>false, 'icon'=>'bi-award'],
                    ['field'=>'doc_tc_migration',           'label'=>'TC or Migration Certificate',  'accept'=>'.jpg,.jpeg,.png,.pdf', 'required'=>false, 'icon'=>'bi-file-earmark-arrow-up'],
                    ['field'=>'doc_community_certificate',  'label'=>'Community Certificate',        'accept'=>'.jpg,.jpeg,.png,.pdf', 'required'=>false, 'icon'=>'bi-people'],
                    ['field'=>'doc_birth_certificate',      'label'=>'Birth Certificate',            'accept'=>'.jpg,.jpeg,.png,.pdf', 'required'=>false, 'icon'=>'bi-calendar-heart'],
                    ['field'=>'doc_medical_fitness',        'label'=>'Medical Fitness Certificate',  'accept'=>'.jpg,.jpeg,.png,.pdf', 'required'=>false, 'icon'=>'bi-heart-pulse'],
                ];
            @endphp

            @foreach($docs as $doc)
            <div class="col-md-4">
                <div class="border rounded p-3 h-100 position-relative
                            {{ $errors->has($doc['field']) ? 'border-danger' : '' }}">

                    {{-- Required badge --}}
                    @if($doc['required'])
                        <span class="badge bg-danger-subtle text-danger position-absolute top-0 end-0 me-2 mt-2"
                              style="font-size:10px;">Required</span>
                    @endif

                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi {{ $doc['icon'] }} text-primary fs-5"></i>
                        <span class="fw-semibold">{{ $doc['label'] }}</span>
                    </div>

                    {{-- Show existing file --}}
                    @if($a && $a->{$doc['field']})
                        <div class="d-flex align-items-center gap-2 mb-2 p-2 bg-success-subtle rounded">
                            <i class="bi bi-check-circle-fill text-success"></i>
                            <a href="{{ asset('storage/'.$a->{$doc['field']}) }}"
                               target="_blank" class="text-success text-decoration-none small">
                                View uploaded file
                            </a>
                            <span class="text-muted small ms-auto">Upload new to replace</span>
                        </div>
                    @endif

                    <input type="file"
                           name="{{ $doc['field'] }}"
                           accept="{{ $doc['accept'] }}"
                            onchange="previewFile(this, 'preview_{{ $doc['field'] }}')"
                           class="form-control form-control-sm @error($doc['field']) is-invalid @enderror"
                           {{ $doc['required'] && (!$a || !$a->{$doc['field']}) ? 'required' : '' }}>

                           <img
    id="preview_{{ $doc['field'] }}"
    src="{{ ($a && $a->{$doc['field']}) ? asset('storage/'.$a->{$doc['field']}) : '' }}"
    class="img-fluid mt-2 rounded d-none"
    style="max-height:120px; object-fit:cover;">

                    @error($doc['field'])
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="text-muted mt-1" style="font-size:11px;">
                        {{ $doc['accept'] === 'image/*' ? 'JPG or PNG only' : 'JPG, PNG or PDF' }} — max 2 MB
                    </div>
                </div>
            </div>
            @endforeach

        </div>
    </div>
</div>

@section('js')
<script>
function previewFile(input, previewId) {
    const file = input.files[0];
    const preview = document.getElementById(previewId);

    if (!file) return;

    // Check if image
    if (!file.type.startsWith('image/')) {
        preview.classList.add('d-none');
        preview.src = '';
        return;
    }

    const reader = new FileReader();

    reader.onload = function (e) {
        preview.src = e.target.result;
        preview.classList.remove('d-none');
    };

    reader.readAsDataURL(file);
}
</script>

@endsection
