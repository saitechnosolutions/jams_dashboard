{{-- Step Progress Wizard --}}
@php
    $steps = [
        1 => ['label' => 'Program',     'icon' => 'bi-mortarboard'],
        2 => ['label' => 'Personal',    'icon' => 'bi-person'],
        3 => ['label' => 'Family',      'icon' => 'bi-people'],
        4 => ['label' => 'Education',   'icon' => 'bi-book'],
        5 => ['label' => 'Higher Edu',  'icon' => 'bi-award'],
        6 => ['label' => 'Documents',   'icon' => 'bi-paperclip'],
        7 => ['label' => 'Declaration', 'icon' => 'bi-pen'],

    ];
@endphp

<div class="card shadow-sm mb-4">
    <div class="card-body py-3 px-4">
        <div class="d-flex align-items-center justify-content-between position-relative step-wizard">
            {{-- Progress line --}}
            <div class="position-absolute top-50 start-0 end-0 translate-middle-y"
                 style="height:2px; background:#e9ecef; z-index:0; margin:0 5%;"></div>
            <div class="position-absolute top-50 start-0 translate-middle-y"
                 style="height:2px; background:#0d6efd; z-index:1; margin-left:5%;
                        width:{{ max(0, ($currentStep - 1) / (count($steps) - 1) * 90) }}%;
                        transition: width .4s ease;"></div>

            @foreach($steps as $num => $step)
            <div class="d-flex flex-column align-items-center position-relative" style="z-index:2; min-width:60px;">
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold
                            {{ $num < $currentStep ? 'bg-primary text-white' :
                               ($num == $currentStep ? 'bg-primary text-white border border-3 border-primary-subtle' :
                               'bg-white border border-2 border-secondary-subtle text-muted') }}"
                     style="width:38px;height:38px;font-size:13px;
                            box-shadow: {{ $num == $currentStep ? '0 0 0 4px rgba(13,110,253,.15)' : 'none' }}">
                    @if($num < $currentStep)
                        <i class="bi bi-check-lg"></i>
                    @else
                        <i class="bi {{ $step['icon'] }}" style="font-size:14px;"></i>
                    @endif
                </div>
                <span class="mt-1 text-nowrap small fw-semibold
                             {{ $num == $currentStep ? 'text-primary' :
                                ($num < $currentStep ? 'text-muted' : 'text-muted') }}"
                      style="font-size:11px;">
                    {{ $step['label'] }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
</div>
