{{-- Pemilih dokumen referensi: $action (route), $param, $label, $placeholder, $options (collection [number => text]) --}}
<form method="get" action="{{ $action }}" class="card-erp mb-3">
    <div class="card-body d-flex flex-wrap gap-2 align-items-end">
        <div style="min-width:260px" class="flex-grow-1">
            <label class="form-label">{{ $label }}</label>
            <input name="{{ $param }}" list="{{ $param }}List" class="form-control req mono scan-input" placeholder="{{ $placeholder }}" value="{{ request($param) }}" autofocus>
            <datalist id="{{ $param }}List">@foreach ($options as $num => $text)<option value="{{ $num }}">{{ $text }}</option>@endforeach</datalist>
        </div>
        <button class="btn btn-navy"><i class="bi bi-arrow-return-left me-1"></i> Enter</button>
    </div>
    @if (count($options))
        <div class="px-3 pb-3 d-flex flex-wrap gap-2">
            @foreach ($options as $num => $text)
                <a href="{{ $action }}?{{ $param }}={{ $num }}" class="chip navy"><span class="mono">{{ $num }}</span> <span class="fw-normal">{{ $text }}</span></a>
            @endforeach
        </div>
    @endif
</form>
