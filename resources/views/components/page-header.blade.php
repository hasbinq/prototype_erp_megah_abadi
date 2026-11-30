@props(['title', 'tcode' => null, 'module' => null, 'badge' => null, 'subtitle' => null, 'crumbs' => []])
@php $modLabel = $module ? (config('erp.modules.'.$module.'.label') ?? $module) : null; @endphp
<div class="crumb">
    <a href="{{ route('dashboard') }}">Megah Abadi ERP</a>
    @if ($modLabel)<span class="sep">/</span><span>{{ $modLabel }}</span>@endif
    @foreach ($crumbs as $label => $url)<span class="sep">/</span><a href="{{ $url }}">{{ $label }}</a>@endforeach
    <span class="sep">/</span><span class="now">{{ $title }}</span>
</div>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        @if ($tcode)
            <div class="eyebrow"><i class="bi bi-terminal"></i> {{ $tcode }} @if($module)<span class="text-muted fw-semibold">· {{ $module }}</span>@endif</div>
        @endif
        <h1 class="page-title">{{ $title }}</h1>
        @if ($badge || $subtitle)
            <div class="page-sub">
                @if ($badge)<span class="chip">{{ $badge }}</span>@endif
                @if ($subtitle)<span>{{ $subtitle }}</span>@endif
            </div>
        @endif
    </div>
    <div class="d-flex gap-2 align-items-start">{{ $slot }}</div>
</div>
